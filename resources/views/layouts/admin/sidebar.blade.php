<aside class="app-sidebar shadow" style="background: #0f1623; min-height: 100vh;">

    {{-- BRAND --}}
    <div
        style="padding: 18px 20px 14px; display: flex; align-items: center; gap: 10px; border-bottom: 0.5px solid rgba(255,255,255,0.08);">
        <div
            style="width: 32px; height: 32px; background: #3b82f6; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <img src="{{ asset('storage/assets/img/AdminLTEogo.png') }}"
                style="width: 20px; height: 20px; object-fit: contain; filter: brightness(10);" />
        </div>
        <a href="{{ route('admin.index') }}"
            style="font-size: 15px; font-weight: 500; color: #f1f5f9; text-decoration: none;">
            Admin Kefin
        </a>
    </div>

    {{-- NAV --}}
    <div style="padding: 16px 12px;">
        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 2px;">

            {{-- DASHBOARD --}}
            <li>
                <a href="{{ route('admin.index') }}"
                    class="sb-link {{ request()->routeIs('admin.index') ? 'sb-active' : '' }}">
                    <i class="bi bi-speedometer" style="font-size: 15px;"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- ADMIN ONLY --}}
            @role('admin')
                <li>
                    <a href="{{ route('admin.user.index') }}"
                        class="sb-link {{ request()->routeIs('admin.user.*') ? 'sb-active' : '' }}">
                        <i class="bi bi-people" style="font-size: 15px;"></i>
                        <span>User</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.roles.index') }}"
                        class="sb-link {{ request()->routeIs('admin.roles.*') ? 'sb-active' : '' }}">
                        <i class="bi bi-person-badge" style="font-size: 15px;"></i>
                        <span>Roles</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.permissions.index') }}"
                        class="sb-link {{ request()->routeIs('admin.permissions.*') ? 'sb-active' : '' }}">
                        <i class="bi bi-shield-lock" style="font-size: 15px;"></i>
                        <span>Permissions</span>
                    </a>
                </li>
            @endrole

            {{-- KARYAWAN ONLY --}}
            @role('karyawan')
                <li>
                    <a href="{{ route('karyawan.barang.index') }}"
                        class="sb-link {{ request()->routeIs('karyawan.barang.*') ? 'sb-active' : '' }}">
                        <i class="bi bi-box" style="font-size: 15px;"></i>
                        <span>Data Barang</span>
                    </a>
                </li>
            @endrole

            {{-- KASIR ONLY --}}
            @role('kasir')
                <li>
                    <a href="{{ route('kasir.penjualan.index') }}"
                        class="sb-link {{ request()->routeIs('kasir.penjualan.*') ? 'sb-active' : '' }}">
                        <i class="bi bi-receipt" style="font-size: 15px;"></i>
                        <span>Data Penjualan</span>
                    </a>
                </li>
            @endrole

            {{-- DIVIDER --}}
            <li style="margin: 8px 0;">
                <div style="height: 0.5px; background: rgba(255,255,255,0.07);"></div>
            </li>

            {{-- LOGOUT --}}
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sb-link sb-logout"
                        style="width: 100%; background: transparent; border: none; cursor: pointer; text-align: left;">
                        <i class="bi bi-box-arrow-right" style="font-size: 15px;"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>

        </ul>
    </div>

</aside>

{{-- Sidebar CSS --}}
<style>
    .app-sidebar {
        background: #0f1623 !important;
    }

    .sb-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 8px;
        text-decoration: none;
        color: #94a3b8;
        font-size: 13.5px;
        transition: background 0.15s, color 0.15s;
    }

    .sb-link:hover {
        background: rgba(255, 255, 255, 0.07);
        color: #cbd5e1;
    }

    .sb-link.sb-active {
        background: #1e3a5f;
        color: #93c5fd;
    }

    .sb-link.sb-active i {
        color: #93c5fd;
    }

    .sb-logout {
        color: #f87171 !important;
    }

    .sb-logout:hover {
        background: rgba(83, 69, 69, 0.08) !important;
        color: #fca5a5 !important;
    }
</style>
