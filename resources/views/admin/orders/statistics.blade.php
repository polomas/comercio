@extends('admin.layout.layout')
@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Orders Statistics</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Orders</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Statistics</li>
                        </ol>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <!-- Period Filter -->
                    <div class="col-12 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Filter by Period</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <a href="{{ request()->fullUrlWithQuery(['period' => 'week']) }}"
                                            class="btn btn-outline-primary w-100 {{ request('period', 'month') == 'week' ? 'active' : '' }}">
                                            Last 7 Days
                                        </a>
                                    </div>
                                    <div class="col-md-3">
                                        <a href="{{ request()->fullUrlWithQuery(['period' => 'month']) }}"
                                            class="btn btn-outline-primary w-100 {{ request('period', 'month') == 'month' ? 'active' : '' }}">
                                            Last 30 Days
                                        </a>
                                    </div>
                                    <div class="col-md-3">
                                        <a href="{{ request()->fullUrlWithQuery(['period' => 'year']) }}"
                                            class="btn btn-outline-primary w-100 {{ request('period', 'month') == 'year' ? 'active' : '' }}">
                                            Last Year
                                        </a>
                                    </div>
                                    <div class="col-md-3">
                                        <a href="{{ request()->fullUrlWithQuery(['period' => 'all']) }}"
                                            class="btn btn-outline-primary w-100 {{ request('period', 'month') == 'all' ? 'active' : '' }}">
                                            All Time
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Key Metrics -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Orders</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_orders'] }}
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Revenue</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            ${{ number_format($stats['total_revenue'], 2) }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Average Order Value</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            ${{ number_format($stats['average_order_value'], 2) }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Conversion Rate</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            @php
                                                $completedRate =
                                                    $stats['total_orders'] > 0
                                                        ? ($stats['completed_orders'] / $stats['total_orders']) * 100
                                                        : 0;
                                            @endphp
                                            {{ number_format($completedRate, 1) }}%
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-percentage fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Distribution -->
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Orders by Status</h6>
                            </div>
                            <div class="card-body">
                                <div class="chart-pie pt-4 pb-2">
                                    <canvas id="statusChart"></canvas>
                                </div>
                                <div class="mt-4 text-center small">
                                    @php
                                        $statusData = [
                                            'Pending' => $stats['pending_orders'],
                                            'Processing' => $stats['processing_orders'],
                                            'Shipped' => $stats['shipped_orders'] ?? 0,
                                            'Delivered' => $stats['completed_orders'],
                                            'Cancelled' => $stats['cancelled_orders'],
                                        ];
                                    @endphp
                                    @foreach ($statusData as $status => $count)
                                        @if ($count > 0)
                                            <span class="mr-3">
                                                <i class="fas fa-circle"
                                                    style="color: {{ $statusColors[$status] ?? '#6c757d' }}"></i>
                                                {{ $status }} ({{ $count }})
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-primary">Recent Orders</h6>
                                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">View All</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Order #</th>
                                                <th>Customer</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentOrders as $order)
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('orders.show', $order->id) }}"
                                                            class="text-primary">
                                                            {{ $order->order_number }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                                                    <td>${{ number_format($order->total, 2) }}</td>
                                                    <td>
                                                        <span
                                                            class="badge 
                                                            @if ($order->status == 'pending') bg-warning text-dark
                                                            @elseif($order->status == 'processing') bg-primary
                                                            @elseif($order->status == 'shipped') bg-secondary
                                                            @elseif($order->status == 'delivered') bg-success
                                                            @elseif($order->status == 'cancelled') bg-danger
                                                            @else bg-secondary @endif">
                                                            {{ ucfirst($order->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center">No recent orders</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Revenue Chart -->
                    <div class="col-12 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Revenue Overview</h6>
                            </div>
                            <div class="card-body">
                                <div class="chart-bar">
                                    <canvas id="revenueChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </main>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Status Distribution Pie Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            const statusChart = new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'],
                    datasets: [{
                        data: [
                            {{ $stats['pending_orders'] }},
                            {{ $stats['processing_orders'] }},
                            {{ $stats['shipped_orders'] ?? 0 }},
                            {{ $stats['completed_orders'] }},
                            {{ $stats['cancelled_orders'] }}
                        ],
                        backgroundColor: ['#ffc107', '#0d6efd', '#6c757d', '#198754', '#dc3545'],
                        hoverBackgroundColor: ['#e0a800', '#0b5ed7', '#5c636a', '#157347',
                            '#bb2d3b'],
                        hoverBorderColor: "rgba(234, 236, 244, 1)",
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    cutout: '50%',
                },
            });

            // Revenue Bar Chart (simplified)
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            const revenueChart = new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov',
                        'Dec'
                    ],
                    datasets: [{
                        label: 'Revenue',
                        backgroundColor: '#4e73df',
                        hoverBackgroundColor: '#2e59d9',
                        borderColor: '#4e73df',
                        data: [
                            {{ $stats['total_revenue'] * 0.8 }},
                            {{ $stats['total_revenue'] * 1.2 }},
                            {{ $stats['total_revenue'] * 0.9 }},
                            {{ $stats['total_revenue'] * 1.1 }},
                            {{ $stats['total_revenue'] * 1.3 }},
                            {{ $stats['total_revenue'] * 1.0 }},
                            {{ $stats['total_revenue'] * 0.7 }},
                            {{ $stats['total_revenue'] * 1.4 }},
                            {{ $stats['total_revenue'] * 1.1 }},
                            {{ $stats['total_revenue'] * 0.9 }},
                            {{ $stats['total_revenue'] * 1.2 }},
                            {{ $stats['total_revenue'] * 1.5 }}
                        ],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>

    <style>
        .chart-pie,
        .chart-bar {
            position: relative;
            height: 300px;
        }

        .border-left-primary {
            border-left: 0.25rem solid #4e73df !important;
        }

        .border-left-success {
            border-left: 0.25rem solid #1cc88a !important;
        }

        .border-left-info {
            border-left: 0.25rem solid #36b9cc !important;
        }

        .border-left-warning {
            border-left: 0.25rem solid #f6c23e !important;
        }

        .text-xs {
            font-size: 0.7rem;
        }

        .text-gray-800 {
            color: #5a5c69 !important;
        }

        .text-gray-300 {
            color: #dddfeb !important;
        }
    </style>
@endsection
