@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('content')

    <div class="container-fluid px-4 py-3">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0" style="color:#2d3a4a;">Dashboard Admin</h2>
                <small class="text-muted">Selamat datang kembali! Berikut ringkasan data terkini.</small>
            </div>
            <div class="text-muted small bg-white px-3 py-2 rounded shadow-sm">
                <i class="fas fa-calendar-alt me-1"></i>
                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </div>
        </div>

        {{-- Stat Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100"
                    style="border-left:4px solid #4e73df !important;border-radius:10px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;background:#eef0fb;flex-shrink:0;">
                            <i class="fas fa-users" style="color:#4e73df;font-size:1.3rem;"></i>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Total User</div>
                            <div class="fw-bold fs-5" style="color:#2d3a4a;">
                                {{ \App\Models\User::where('role', '!=', 'admin')->count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100"
                    style="border-left:4px solid #1cc88a !important;border-radius:10px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;background:#e6faf4;flex-shrink:0;">
                            <i class="fas fa-user-shield" style="color:#1cc88a;font-size:1.3rem;"></i>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Total Admin</div>
                            <div class="fw-bold fs-5" style="color:#2d3a4a;">
                                {{ \App\Models\User::where('role', 'admin')->count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100"
                    style="border-left:4px solid #f6c23e !important;border-radius:10px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;background:#fef9ec;flex-shrink:0;">
                            <i class="fas fa-user-plus" style="color:#f6c23e;font-size:1.3rem;"></i>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">User Bulan Ini</div>
                            <div class="fw-bold fs-5" style="color:#2d3a4a;">
                                {{ \App\Models\User::where('role', '!=', 'admin')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100"
                    style="border-left:4px solid #e74a3b !important;border-radius:10px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;background:#fdecea;flex-shrink:0;">
                            <i class="fas fa-database" style="color:#e74a3b;font-size:1.3rem;"></i>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Total Semua</div>
                            <div class="fw-bold fs-5" style="color:#2d3a4a;">
                                {{ \App\Models\User::count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2 Grafik --}}
        <div class="row g-3 mb-4">

            {{-- Bar Chart: User & Admin per Bulan --}}
            <div class="col-12 col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <h6 class="fw-bold mb-0" style="color:#2d3a4a;">
                            <i class="fas fa-chart-bar me-2" style="color:#4e73df;"></i>
                            Perbandingan User &amp; Admin per Bulan (12 Bulan Terakhir)
                        </h6>
                    </div>
                    <div class="card-body">
                        <canvas id="chartUserBulan" height="200"></canvas>
                    </div>
                </div>
            </div>

            {{-- Doughnut Chart: Perbandingan Role --}}
            <div class="col-12 col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <h6 class="fw-bold mb-0" style="color:#2d3a4a;">
                            <i class="fas fa-chart-pie me-2" style="color:#e74a3b;"></i>
                            Perbandingan Role User
                        </h6>
                    </div>
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">

                        <div class="position-relative" style="width:210px;height:210px;">
                            <canvas id="chartRole"></canvas>
                            <div class="position-absolute top-50 start-50 translate-middle text-center">
                                @php $total = \App\Models\User::count(); @endphp
                                <div class="fw-bold" style="font-size:1.7rem;color:#2d3a4a;line-height:1;">
                                    {{ $total }}
                                </div>
                                <div class="text-muted" style="font-size:0.7rem;">Total</div>
                            </div>
                        </div>

                        @php
                            $totalUser = \App\Models\User::where('role', '!=', 'admin')->count();
                            $totalAdmin = \App\Models\User::where('role', 'admin')->count();
                            $pctUser = $total > 0 ? round(($totalUser / $total) * 100) : 0;
                            $pctAdmin = $total > 0 ? round(($totalAdmin / $total) * 100) : 0;
                        @endphp
                        <div class="d-flex flex-column gap-2 mt-3 w-100 px-2">
                            <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded"
                                style="background:#fdecea;">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle"
                                        style="width:10px;height:10px;background:#e74a3b;display:inline-block;"></span>
                                    <small class="fw-semibold" style="color:#e74a3b;">User</small>
                                </div>
                                <div>
                                    <span class="fw-bold" style="color:#2d3a4a;">{{ $totalUser }}</span>
                                    <small class="text-muted ms-1">({{ $pctUser }}%)</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded"
                                style="background:#eef0fb;">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle"
                                        style="width:10px;height:10px;background:#4e73df;display:inline-block;"></span>
                                    <small class="fw-semibold" style="color:#4e73df;">Admin</small>
                                </div>
                                <div>
                                    <span class="fw-bold" style="color:#2d3a4a;">{{ $totalAdmin }}</span>
                                    <small class="text-muted ms-1">({{ $pctAdmin }}%)</small>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- Tabel Admin Terdaftar --}}
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius:10px;">
                    <div class="card-header bg-white border-0 pt-3 d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold mb-0" style="color:#2d3a4a;">
                            <i class="fas fa-table me-2" style="color:#1cc88a;"></i>
                            Admin Terdaftar
                        </h6>
                        <a href="{{ route('admin.user.index') }}" class="btn btn-sm text-white px-3"
                            style="background:#1cc88a;border-radius:20px;font-size:0.8rem;">
                            <i class="fas fa-cog me-1"></i> Kelola Admin
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead style="background:#f8f9fc;">
                                    <tr>
                                        <th class="ps-4 py-3 text-muted small fw-semibold border-0" style="width:55px;">No
                                        </th>
                                        <th class="py-3 text-muted small fw-semibold border-0">Nama</th>
                                        <th class="py-3 text-muted small fw-semibold border-0">Email</th>
                                        <th class="py-3 text-muted small fw-semibold border-0">Role</th>
                                        <th class="py-3 text-muted small fw-semibold border-0">Terdaftar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $admins = \App\Models\User::where('role', 'admin')->latest()->get();
                                    @endphp
                                    @forelse ($admins as $admin)
                                        <tr>
                                            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                                        style="width:34px;height:34px;font-size:0.85rem;
                                                            background:#4e73df;flex-shrink:0;">
                                                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                                                    </div>
                                                    <span class="fw-semibold" style="color:#2d3a4a;">
                                                        {{ $admin->name }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-muted small">{{ $admin->email }}</td>
                                            <td>
                                                <span class="badge px-3 py-1"
                                                    style="background:#e6faf4;color:#1cc88a;
                                                         border-radius:20px;font-size:0.78rem;">
                                                    <i class="fas fa-shield-alt me-1"></i>Admin
                                                </span>
                                            </td>
                                            <td class="text-muted small">
                                                {{ $admin->created_at->translatedFormat('d M Y') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-5">
                                                <i class="fas fa-inbox fs-3 d-block mb-2 opacity-25"></i>
                                                Belum ada admin terdaftar
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            @php
                $bulanLabel = [];
                $dataUser = [];
                $dataAdmin = [];
                for ($i = 11; $i >= 0; $i--) {
                    $bulanLabel[] = now()->subMonths($i)->translatedFormat('M');
                    $dataUser[] = \App\Models\User::where('role', '!=', 'admin')
                        ->whereMonth('created_at', now()->subMonths($i)->month)
                        ->whereYear('created_at', now()->subMonths($i)->year)
                        ->count();
                    $dataAdmin[] = \App\Models\User::where('role', 'admin')
                        ->whereMonth('created_at', now()->subMonths($i)->month)
                        ->whereYear('created_at', now()->subMonths($i)->year)
                        ->count();
                }
            @endphp

            // 1. Bar Chart 2 Dataset: User vs Admin per Bulan
            new Chart(document.getElementById('chartUserBulan'), {
                type: 'bar',
                data: {
                    labels: @json($bulanLabel),
                    datasets: [{
                            label: 'User',
                            data: @json($dataUser),
                            backgroundColor: 'rgba(231,74,59,0.85)',
                            hoverBackgroundColor: '#e74a3b',
                            borderRadius: 5,
                            borderSkipped: false,
                        },
                        {
                            label: 'Admin',
                            data: @json($dataAdmin),
                            backgroundColor: 'rgba(133,193,233,0.85)',
                            hoverBackgroundColor: '#85c1e9',
                            borderRadius: 5,
                            borderSkipped: false,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                boxWidth: 12,
                                boxHeight: 12,
                                borderRadius: 6,
                                useBorderRadius: true,
                                color: '#555',
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#2d3a4a',
                            padding: 10,
                            callbacks: {
                                label: ctx => `  ${ctx.dataset.label}: ${ctx.parsed.y} orang`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                color: '#aaa'
                            },
                            grid: {
                                color: '#f0f0f0'
                            }
                        },
                        x: {
                            ticks: {
                                color: '#aaa'
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // 2. Doughnut Chart: Perbandingan Role
            new Chart(document.getElementById('chartRole'), {
                type: 'doughnut',
                data: {
                    labels: ['User', 'Admin'],
                    datasets: [{
                        data: [{{ $totalUser }}, {{ $totalAdmin }}],
                        backgroundColor: ['#e74a3b', '#4e73df'],
                        borderWidth: 4,
                        borderColor: '#fff',
                        hoverOffset: 6,
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '72%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#2d3a4a',
                            padding: 10,
                            and
                            callbacks: {
                                label: ctx => `  ${ctx.label}: ${ctx.parsed} orang`
                            }
                        }
                    }
                }
            });

        });
    </script>

@endsection
