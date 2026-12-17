@props(['class' => 'h-10 w-10', 'setting' => null])

@php
    $org = $setting ?? ($orgSetting ?? null);
    $logoUrl = $org && $org->logo_path
        ? asset('storage/' . $org->logo_path)
        : asset('images/logo-pmii.png');
@endphp

<img src="{{ $logoUrl }}"
     alt="Logo {{ $org->nama_organisasi ?? 'PC PMII Wonosobo' }}"
     {{ $attributes->merge(['class' => $class . ' object-contain']) }}>
