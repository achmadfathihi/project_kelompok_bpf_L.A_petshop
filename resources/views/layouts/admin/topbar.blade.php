<nav class="navbar navbar-top navbar-expand-md navbar-dark" id="navbar-main">
    <div class="container-fluid">
        <div class="ps-crumb d-none d-lg-block">
            {{ config('app.name') }}
            <span class="ps-crumb-sep">/</span>
            <strong>Panel {{ ucfirst(auth()->user()->role) }}</strong>
        </div>

        <ul class="navbar-nav align-items-center d-none d-md-flex ml-auto">
            @include('layouts.admin.bell')

            <li class="nav-item dropdown ml-2">
                <a class="ps-userpill" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Menu akun">
                    <span class="ps-avatar-sm">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="d-none d-lg-inline">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</span>
                    <span class="ps-role-chip">{{ auth()->user()->role }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">{{ auth()->user()->email }}</h6>
                    </div>
                    @if (Route::has('akun.password'))
                        <a class="dropdown-item" href="{{ route('akun.password') }}"><i class="ni ni-key-25"></i><span>Ganti Password</span></a>
                    @endif
                    <a class="dropdown-item" href="{{ route('beranda') }}"><i class="ni ni-shop"></i><span>Lihat Toko</span></a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ni ni-user-run"></i><span>Keluar</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>