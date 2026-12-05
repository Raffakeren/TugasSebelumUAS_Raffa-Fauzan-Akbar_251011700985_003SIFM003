{{-- Logo Raffa Thrift: label gantung (hang tag) dengan monogram R. Param: $uid (id unik gradient), $size --}}
@php($uid = $uid ?? 'logo')
@php($size = $size ?? 40)
@if (config('company.logo_url'))
    {{-- Logo hasil upload dari admin (Profil Perusahaan) --}}
    <img src="{{ config('company.logo_url') }}" alt="" width="{{ $size }}" height="{{ $size }}" style="object-fit:contain;" aria-hidden="true">
@else
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="{{ $uid }}-g" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#2e2e2e"/>
            <stop offset="1" stop-color="#0e0e0e"/>
        </linearGradient>
    </defs>
    <path d="M9 14L19 4H40V44H9z" fill="url(#{{ $uid }}-g)" stroke="#d4d4d4" stroke-width="2" stroke-linejoin="round"/>
    <circle cx="19" cy="12" r="2.6" stroke="#d4d4d4" stroke-width="1.8"/>
    <path d="M13 19.5H36" stroke="#8c8c8c" stroke-width="1" stroke-dasharray="2 2"/>
    <path d="M18 38V24h8a4.5 4.5 0 010 9h-8M25 33l6 5" stroke="#ececec" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
@endif
