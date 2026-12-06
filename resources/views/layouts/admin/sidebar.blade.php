@php
    $user    = auth()->user();
    $inisial = mb_strtoupper(mb_substr($user->name, 0, 1));

    $perluTindakan  = $user->isRole('kasir', 'owner')
        ? \App\Models\Order::whereIn('status', ['menunggu_ongkir', 'menunggu_verifikasi'])->count() : 0;
    $perluDisiapkan = $user->isRole('karyawan', 'owner')
        ? \App\Models\Order::where('channel', 'online')->where('status', 'diproses')->count() : 0;

    // [nama rute, pola menu aktif, label, ikon, angka di samping label]
    $grup = [];

    if ($user->isRole('owner')) {
        $grup['Owner'] = [
            ['owner.home',                'owner.home',                'Dashboard Owner',     'ni ni-tv-2',             0],
            ['owner.laporan.penjualan',   'owner.laporan.penjualan',   'Laporan Penjualan',   'ni ni-chart-bar-32',     0],
            ['owner.laporan.stok',        'owner.laporan.stok',        'Laporan Stok',        'ni ni-archive-2',        0],
            ['owner.laporan.kedaluwarsa', 'owner.laporan.kedaluwarsa', 'Laporan Kedaluwarsa', 'ni ni-calendar-grid-58', 0],
            ['owner.staf.index',          'owner.staf.*',              'Akun Staf',           'ni ni-badge',            0],
            ['owner.member.index',        'owner.member.*',            'Daftar Member',       'ni ni-single-02',        0],
            ['owner.pengaturan.edit',     'owner.pengaturan.*',        'Pengaturan Toko',     'ni ni-settings-gear-65', 0],
        ];
    }

    if ($user->isRole('kasir', 'owner')) {
        $grup['Kasir'] = [
            ['kasir.home',             'kasir.home',        'Dashboard Kasir',   'ni ni-tv-2',          0],
            ['kasir.pesanan.index',    'kasir.pesanan.*',   'Pesanan',           'ni ni-bullet-list-67', $perluTindakan],
            ['kasir.transaksi.create', 'kasir.transaksi.*', 'Transaksi di Toko', 'ni ni-credit-card',    0],
            ['member.index',           'member.*',          'Member',            'ni ni-single-02',      0],
        ];
    }

    if ($user->isRole('karyawan', 'owner')) {
        $grup['Karyawan'] = [
            ['karyawan.home',           'karyawan.home',        'Dashboard',          'ni ni-tv-2',             0],
            ['karyawan.pesanan.index',  'karyawan.pesanan.*',   'Pesanan Online',     'ni ni-delivery-fast',    $perluDisiapkan],
            ['karyawan.kategori.index', 'karyawan.kategori.*',  'Kategori',           'ni ni-tag',              0],
            ['karyawan.produk.index',   'karyawan.produk.*',    'Produk',             'ni ni-box-2',            0],
            ['karyawan.stok.index',     'karyawan.stok.*',      'Stok Masuk/Keluar',  'ni ni-collection',       0],
            ['karyawan.batch.index',    'karyawan.batch.*',     'Batch & Kedaluwarsa', 'ni ni-calendar-grid-58', 0],
        ];
    }
@endphp

<nav class="navbar navbar-vertical fixed-left navbar-expand-md navbar-dark ps-sidebar" id="sidenav-main">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#sidenav-collapse-main"
                aria-controls="sidenav-main" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <a class="navbar-brand pt-0" href="{{ route('home') }}" aria-label="{{ config('app.name') }}">
            <span class="ps-brand">
                <span class="ps-brand-mark"><svg width="24" height="24"><use href="#i-paw"/></svg></span>
                <span><span class="ps-brand-name">L.A Petshop</span><span class="ps-brand-sub">Rumbai</span></span>
            </span>
        </a>

        {{-- Lonceng dan menu pengguna (layar kecil) --}}
        <ul class="nav align-items-center d-md-none">
            @include('layouts.admin.bell')
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Menu akun">
                    <span class="ps-avatar-sm">{{ $inisial }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class="dropdown-header noti-title"><h6 class="text-overflow m-0">{{ $user->name }}</h6></div>
                    <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ni ni-user-run"></i><span>Keluar</span>
                    </a>
                </div>
            </li>
        </ul>

        <div class="collapse navbar-collapse" id="sidenav-collapse-main">
            <div class="navbar-collapse-header d-md-none">
                <div class="row">
                    <div class="col-6 collapse-brand">
                        <a href="{{ route('home') }}" class="ps-brand">
                            <span class="ps-brand-mark"><svg width="24" height="24"><use href="#i-paw"/></svg></span>
                            <span><span class="ps-brand-name">L.A Petshop</span></span>
                        </a>
                    </div>
                    <div class="col-6 collapse-close">
                        <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#sidenav-collapse-main"
                                aria-controls="sidenav-main" aria-expanded="false" aria-label="Tutup menu">
                            <span></span><span></span>
                        </button>
                    </div>
                </div>
            </div>

            @foreach ($grup as $judul => $daftar)
                <h6 class="navbar-heading">{{ $judul }}</h6>
                <ul class="navbar-nav">
                    @foreach ($daftar as [$rute, $pola, $label, $ikon, $jumlah])
                        @if (Route::has($rute))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs($pola) ? 'active' : '' }}" href="{{ route($rute) }}">
                                    <i class="{{ $ikon }}"></i><span>{{ $label }}</span>
                                    @if ($jumlah > 0)
                                        <span class="ps-nav-badge">{{ $jumlah > 99 ? '99+' : $jumlah }}</span>
                                    @endif
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            @endforeach

            <hr>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('beranda') }}"><i class="ni ni-shop"></i><span>Lihat Toko</span></a>
                </li>
                @if (Route::has('akun.password'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('akun.password*') ? 'active' : '' }}" href="{{ route('akun.password') }}">
                            <i class="ni ni-key-25"></i><span>Ganti Password</span>
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ni ni-user-run"></i><span>Keluar</span>
                    </a>
                </li>
            </ul>

            <div class="ps-usercard">
                <span class="ps-avatar-sm">{{ $inisial }}</span>
                <div>
                    <div class="ps-usercard-name">{{ \Illuminate\Support\Str::limit($user->name, 20) }}</div>
                    <div class="ps-role">{{ $user->role }}</div>
                </div>
            </div>
        </div>
    </div>
</nav>