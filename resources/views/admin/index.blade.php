@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

    @php
        $totalUser = \App\Models\User::where('role', '!=', 'admin')->count();
        $totalAdmin = \App\Models\User::where('role', 'admin')->count();
        $totalAll = \App\Models\User::count();
        $userMonth = \App\Models\User::whereMonth('created_at', now()->month)->count();
    @endphp

    <style>
        body {
            background: #f8fafc;
        }

        #admin-dashboard {
            padding: 2rem;
        }

        /* STAT */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            padding: 1.2rem;
            border-radius: 12px;
            color: white;
        }

        .stat1 {
            background: #3b82f6;
        }

        .stat2 {
            background: #14b8a6;
        }

        .stat3 {
            background: #f59e0b;
        }

        .stat4 {
            background: #8b5cf6;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
        }

        /* CARD */
        .card-box {
            background: white;
            border-radius: 12px;
            padding: 1rem;
            border: 1px solid #e5e7eb;
        }

        .card-title {
            font-weight: 600;
            margin-bottom: 10px;
        }

        /* PIE */
        .chart-box {
            width: 140px;
            height: 140px;
            margin: auto;
        }

        #pieChart {
            width: 100% !important;
            height: 100% !important;
        }

        /* BAR */
        .bar-box {
            height: 140px;
            padding: 0.8rem;
        }
    </style>

    <div id="admin-dashboard">

        <h3>Dashboard</h3>

        <div class="stats-grid">
            <div class="stat-card stat1">
                Users <br>
                <span class="stat-value">{{ $totalUser }}</span>
            </div>
            <div class="stat-card stat2">
                Admin <br>
                <span class="stat-value">{{ $totalAdmin }}</span>
            </div>
            <div class="stat-card stat3">
                Month <br>
                <span class="stat-value">{{ $userMonth }}</span>
            </div>
            <div class="stat-card stat4">
                Total <br>
                <span class="stat-value">{{ $totalAll }}</span>
            </div>
        </div>

        <div class="row g-3">

            <!-- BAR -->
            <div class="col-lg-8">
                <div class="card-box">
                    <div class="card-title">Traffic</div>
                    <div class="bar-box">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- PIE -->
            <div class="col-lg-4">
                <div class="card-box text-center">
                    <div class="card-title">Distribution</div>

                    <div class="chart-box">
                        <canvas id="pieChart"></canvas>
                    </div>

                </div>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // BAR
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    data: [40, 70, 55, 80, 60, 45, 65],
                    backgroundColor: '#3b82f6',
                    borderRadius: 6,
                    barThickness: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        display: true,
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 10
                            }
                        }
                    },
                    y: {
                        display: true,
                        grid: {
                            color: '#e5e7eb'
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });

        // PIE (NO PINK)
        new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [60, 20, 20],
                    backgroundColor: [
                        '#3b82f6', // biru
                        '#14b8a6', // hijau
                        '#f59e0b' // orange
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: false
                    }
                }
            }
        });
    </script>

@endsection
