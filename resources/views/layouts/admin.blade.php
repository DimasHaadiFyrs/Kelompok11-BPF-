<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Metis</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/icons/favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/icons/favicon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite('resources/admin/scripts/main.js')
    @stack('styles')
</head>

<body data-page="@yield('page', 'products')" class="product-management">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <div class="admin-app">
        <div class="admin-wrapper" id="admin-wrapper">
            {{-- Sidebar Navigasi (Sudah Digabung) --}}
            <aside class="admin-sidebar border-end">
                <div class="sidebar-content p-3">
                    <ul class="nav flex-column">
                        {{-- Semua Peran: Dashboard --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        {{-- Kasir & Owner: Kasir (Transaksi Baru) --}}
                        @if(in_array(auth()->user()->role, ['owner', 'kasir']))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('kasir.*') ? 'active' : '' }}" href="{{ route('kasir.index') }}">
                                <i class="bi bi-cart-plus"></i>
                                <span>Kasir (Transaksi Baru)</span>
                            </a>
                        </li>
                        @endif

                        {{-- Semua Peran: Daftar Pesanan / Antrean Cucian --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}" href="{{ route('pesanan.index') }}">
                                <i class="bi bi-list-check"></i>
                                <span>Antrean Cucian</span>
                            </a>
                        </li>

                        {{-- Kasir & Owner: Data Pelanggan --}}
                        @if(in_array(auth()->user()->role, ['owner', 'kasir']))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                                <i class="bi bi-people"></i>
                                <span>Data Pelanggan</span>
                            </a>
                        </li>
                        @endif

                        {{-- Semua Peran: Stok Bahan Baku --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('stok.*') ? 'active' : '' }}" href="{{ route('stok.index') }}">
                                <i class="bi bi-box-seam"></i>
                                <span>Stok Bahan Baku</span>
                            </a>
                        </li>

                        {{-- Khusus Owner --}}
                        @if(auth()->user()->role === 'owner')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}" href="{{ route('layanan.index') }}">
                                <i class="bi bi-tags"></i>
                                <span>Layanan & Harga</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}" href="{{ route('karyawan.index') }}">
                                <i class="bi bi-person-badge"></i>
                                <span>Kelola Karyawan</span>
                            </a>
                        </li>
                        @endif

                        {{-- Tombol Logout --}}
                        <li class="nav-item mt-3">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="nav-link border-0 bg-transparent text-danger w-100 text-start">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Keluar ({{ strtoupper(auth()->user()->role) }})</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </aside>

            {{-- Area Konten Halaman --}}
            <main class="admin-main" id="main-content">
                <div class="container-fluid p-4">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>