<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Metis</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/icons/favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/icons/favicon.png') }}">

    @vite('resources/admin/scripts/main.js')
</head>

<body data-page="@yield('page', 'products')" class="product-management">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <div class="admin-app">
        <div class="admin-wrapper" id="admin-wrapper">
            @include('admin.partials.chrome')
            @yield('content')

    @stack('scripts')
</body>
</html>
