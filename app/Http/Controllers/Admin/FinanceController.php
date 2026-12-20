<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\FinancialTransaction;
use App\Models\OrganizationSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('q');
        $jenis = $request->get('jenis_transaksi');
        $tanggalDari = $request->get('tanggal_dari');
        $tanggalSampai = $request->get('tanggal_sampai');

        $query = FinancialTransaction::orderByDesc('tanggal_transaksi')->orderByDesc('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($jenis && in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
            $query->where('jenis_transaksi', $jenis);
        }

        if ($tanggalDari) {
            $query->whereDate('tanggal_transaksi', '>=', $tanggalDari);
        }

        if ($tanggalSampai) {
            $query->whereDate('tanggal_transaksi', '<=', $tanggalSampai);
        }

        $transactions = $query->paginate(15)->withQueryString();

        $totalPemasukan = (float) FinancialTransaction::pemasukan()->sum('nominal');
        $totalPengeluaran = (float) FinancialTransaction::pengeluaran()->sum('nominal');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('admin.finances.index', compact(
            'transactions',
            'search',
            'jenis',
            'tanggalDari',
            'tanggalSampai',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ));
    }

    public function create(Request $request): View
    {
        $defaultJenis = in_array($request->get('jenis'), ['pemasukan', 'pengeluaran'], true)
            ? $request->get('jenis')
            : 'pemasukan';

        return view('admin.finances.create', compact('defaultJenis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTransaction($request, true);

        if ($request->hasFile('bukti')) {
            $validated['bukti_path'] = $request->file('bukti')->store('keuangan/bukti', 'public');
        }

        $validated['created_by'] = auth()->id();
        $transaction = FinancialTransaction::create($validated);

        ActivityLog::record(
            'Keuangan',
            'create',
            "Mencatat {$transaction->jenis_transaksi} Rp " . number_format((float) $transaction->nominal, 0, ',', '.') . " ({$transaction->keterangan})"
        );

        return redirect()->route('admin.finances.index')
            ->with('success', 'Transaksi keuangan berhasil dicatat ke buku kas.');
    }

    public function edit(FinancialTransaction $finance): View
    {
        return view('admin.finances.edit', ['transaction' => $finance]);
    }

    public function update(Request $request, FinancialTransaction $finance): RedirectResponse
    {
        $validated = $this->validateTransaction($request, empty($finance->bukti_path));

        if ($request->hasFile('bukti')) {
            if ($finance->bukti_path) {
                Storage::disk('public')->delete($finance->bukti_path);
            }
            $validated['bukti_path'] = $request->file('bukti')->store('keuangan/bukti', 'public');
        }

        $finance->update($validated);
        ActivityLog::record('Keuangan', 'update', "Memperbarui transaksi kas: {$finance->keterangan}");

        return redirect()->route('admin.finances.index')
            ->with('success', 'Transaksi keuangan berhasil diperbarui.');
    }

    public function destroy(FinancialTransaction $finance): RedirectResponse
    {
        $ket = $finance->keterangan;
        if ($finance->bukti_path) {
            Storage::disk('public')->delete($finance->bukti_path);
        }

        $finance->delete();
        ActivityLog::record('Keuangan', 'delete', "Menghapus transaksi kas: {$ket}");

        return redirect()->route('admin.finances.index')
            ->with('success', 'Transaksi keuangan berhasil dihapus.');
    }

    public function report(Request $request): View
    {
        $data = $this->buildReportData($request);

        return view('admin.finances.report', $data);
    }

    public function exportPdf(Request $request): Response
    {
        $data = $this->buildReportData($request);
        $data['setting'] = OrganizationSetting::current();

        $pdf = Pdf::loadView('admin.finances.pdf', $data)->setPaper('a4', 'portrait');
        $suffix = $data['periodeLabel'] ? str_replace(' ', '-', strtolower($data['periodeLabel'])) : 'semua';

        return $pdf->download("laporan-keuangan-pmii-wonosobo-{$suffix}.pdf");
    }

    private function buildReportData(Request $request): array
    {
        $mode = $request->get('mode', 'bulanan'); // bulanan | tahunan
        $bulan = (int) $request->get('bulan', date('n'));
        $tahun = (int) $request->get('tahun', date('Y'));

        $query = FinancialTransaction::orderBy('tanggal_transaksi')->orderBy('id');

        if ($mode === 'tahunan') {
            $query->whereYear('tanggal_transaksi', $tahun);
            $periodeLabel = "Tahun {$tahun}";
        } else {
            $mode = 'bulanan';
            $query->whereYear('tanggal_transaksi', $tahun)
                ->whereMonth('tanggal_transaksi', $bulan);
            $periodeLabel = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y');
        }

        $transactions = $query->get();
        $totalPemasukan = (float) $transactions->where('jenis_transaksi', 'pemasukan')->sum('nominal');
        $totalPengeluaran = (float) $transactions->where('jenis_transaksi', 'pengeluaran')->sum('nominal');
        $saldoPeriode = $totalPemasukan - $totalPengeluaran;

        // Grafik bulanan untuk tahun yang dipilih
        $yearlyTransactions = FinancialTransaction::whereYear('tanggal_transaksi', $tahun)->get();
        $chartLabels = [];
        $chartPemasukan = [];
        $chartPengeluaran = [];

        for ($m = 1; $m <= 12; $m++) {
            $chartLabels[] = Carbon::createFromDate($tahun, $m, 1)->translatedFormat('M');
            $monthItems = $yearlyTransactions->filter(fn ($t) => (int) $t->tanggal_transaksi->format('n') === $m);
            $chartPemasukan[] = (float) $monthItems->where('jenis_transaksi', 'pemasukan')->sum('nominal');
            $chartPengeluaran[] = (float) $monthItems->where('jenis_transaksi', 'pengeluaran')->sum('nominal');
        }

        return compact(
            'mode',
            'bulan',
            'tahun',
            'periodeLabel',
            'transactions',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoPeriode',
            'chartLabels',
            'chartPemasukan',
            'chartPengeluaran'
        );
    }

    private function validateTransaction(Request $request, bool $requireBukti = true): array
    {
        return $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'jenis_transaksi' => ['required', Rule::in(['pemasukan', 'pengeluaran'])],
            'kategori' => ['required', 'string', 'max:100'],
            'keterangan' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'bukti' => [$requireBukti ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ], [
            'bukti.required' => 'Bukti transaksi wajib diunggah.',
            'bukti.mimes' => 'Bukti transaksi harus berformat JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran maksimal bukti transaksi adalah 3 MB.',
        ]);
    }
}
