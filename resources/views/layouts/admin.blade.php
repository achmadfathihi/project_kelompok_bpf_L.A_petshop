<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1F4E5F">
    <title>@hasSection('title')@yield('title') · @endif{{ config('app.name') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="{{ asset('argon/vendor/nucleo/css/nucleo.css') }}" rel="stylesheet">
    <link href="{{ asset('argon/vendor/@fortawesome/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('argon/css/argon.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin-petshop.css') }}?v={{ @filemtime(public_path('css/admin-petshop.css')) }}" rel="stylesheet">
    @stack('css')
</head>
<body class="ps-admin">
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    @include('layouts.partials.icons')
    @include('layouts.admin.sidebar')

    <div class="main-content">
        @include('layouts.admin.topbar')
        @yield('content')
    </div>

    <script src="{{ asset('argon/vendor/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('argon/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    @stack('js')
    <script src="{{ asset('argon/js/argon.js') }}"></script>
</body>
</html>