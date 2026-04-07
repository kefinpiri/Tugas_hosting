<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    <div class="sidebar-brand">
        <a href="{{ route('admin.index') }}" class="brand-link">
            <img src="{{ asset('storage/assets/img/AdminLTELogo.png') }}" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">Admin Kefin</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column">

                {{-- DASHBOARD --}}
                <li class="nav-item">
                    <a href="{{ route('admin.index') }}" class="nav-link">
                        <i class="bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- ADMIN ONLY --}}
                @role('admin')
                    <li class="nav-item">
                        <a href="{{ route('admin.user.index') }}" class="nav-link">
                            <i class="bi bi-people"></i>
                            <p>User</p>
                        </a>

                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.roles.index') }}" class="nav-link">
                            <i class="bi bi-person-badge"></i>
                            <p>Roles</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.permissions.index') }}" class="nav-link">
                            <i class="bi bi-shield-lock"></i>
                            <p>Permissions</p>
                        </a>
                    </li>
                @endrole

                {{-- KARYAWAN ONLY --}}
                @role('karyawan')
                    <li class="nav-item">
                        <a href="{{ route('karyawan.barang.index') }}" class="nav-link">
                            <i class="bi bi-box"></i>
                            <p>Data Barang</p>
                        </a>
                    </li>
                @endrole
                {{-- KARYAWAN ONLY --}}
                @role('kasir')
                    <li class="nav-item">
                        <a href="{{ route('kasir.penjualan.index') }}" class="nav-link">
                            <i class="bi bi-box"></i>
                            <p>Data Penjualan</p>
                        </a>
                    </li>
                @endrole

                {{-- LOGOUT --}}
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link border-0 w-100 text-start text-danger bg-transparent">
                            <i class="bi bi-box-arrow-right text-danger"></i>
                            <p class="text-danger">Logout</p>
                        </button>
                    </form>
                </li>

            </ul>

        </nav>
    </div>

</aside>
