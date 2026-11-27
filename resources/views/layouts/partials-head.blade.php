{{-- Shared <head> contents + window.CW bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Coworking — Espaços & Reservas</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors coworking/react src/data + stores).
    window.CW = {
        spaces: @json(\App\Support\CwData::spaces()),
        reservations: @json(\App\Support\CwData::reservations()),
        members: @json(\App\Support\CwData::members()),
        plans: @json(\App\Support\CwData::plans()),
        invoices: @json(\App\Support\CwData::invoices()),
        spaceTypes: @json(\App\Support\CwData::spaceTypes()),
        occupancySeries: @json(\App\Support\CwData::occupancySeries()),
        user: @json(session('user')),
    };
</script>
@stack('head')
