<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Modulo Cobranza')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('styles')
    <style>
        :root { --bg-image: url('{{ asset('fondo-ivss.png') }}'); }
    </style>
</head>
<body class="layout-body">
<header class="top-banner" role="banner">
    <img src="{{ asset('membrete2.jpg') }}" alt="Membrete" />
    <div class="top-banner-shadow" aria-hidden="true"></div>
    </header>
<div class="layout">
    @include('templates.sidebar')
    <main class="layout-content">
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
