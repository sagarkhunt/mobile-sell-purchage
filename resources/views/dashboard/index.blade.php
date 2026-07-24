@extends('layouts.app')

@section('title', 'Dashboard - Mobile Sell Purchase System')
@section('page-title', 'Dashboard')

@section('content')
<!-- Date Filter Card -->
<div class="card mb-4 border-0 shadow-sm rounded-4" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);">
    <div class="card-body p-3">
        <form action="{{ route('dashboard') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="preset" class="form-label small fw-bold text-secondary">
                    <i class="bi bi-calendar-event me-1"></i> Date Filter Preset
                </label>
                <select name="preset" id="preset" class="form-select border-0 bg-light rounded-3 font-semibold" style="height: 42px;" onchange="toggleCustomDates(this.value)">
                    <option value="all" {{ $preset === 'all' ? 'selected' : '' }}>All Time</option>
                    <option value="today" {{ $preset === 'today' ? 'selected' : '' }}>Today</option>
                    <option value="yesterday" {{ $preset === 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                    <option value="this_week" {{ $preset === 'this_week' ? 'selected' : '' }}>This Week</option>
                    <option value="this_month" {{ $preset === 'this_month' ? 'selected' : '' }}>This Month</option>
                    <option value="last_30_days" {{ $preset === 'last_30_days' ? 'selected' : '' }}>Last 30 Days</option>
                    <option value="this_year" {{ $preset === 'this_year' ? 'selected' : '' }}>This Year</option>
                    <option value="custom" {{ $preset === 'custom' ? 'selected' : '' }}>Custom Range</option>
                </select>
            </div>
            
            <div class="col-md-3 custom-date-field" style="display: {{ $preset === 'custom' ? 'block' : 'none' }};">
                <label for="start_date" class="form-label small fw-bold text-secondary">
                    <i class="bi bi-calendar-range me-1"></i> Start Date
                </label>
                <input type="date" name="start_date" id="start_date" class="form-control border-0 bg-light rounded-3" style="height: 42px;" value="{{ request('start_date') }}">
            </div>
            
            <div class="col-md-3 custom-date-field" style="display: {{ $preset === 'custom' ? 'block' : 'none' }};">
                <label for="end_date" class="form-label small fw-bold text-secondary">
                    <i class="bi bi-calendar-range-fill me-1"></i> End Date
                </label>
                <input type="date" name="end_date" id="end_date" class="form-control border-0 bg-light rounded-3" style="height: 42px;" value="{{ request('end_date') }}">
            </div>
            
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold" style="height: 42px;">
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-3 px-3 d-flex align-items-center justify-content-center fw-semibold" style="height: 42px;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-widget primary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-desc">Total Purchase Amount</div>
                    <div class="stat-icon-box">
                        <i class="bi bi-cart-plus"></i>
                    </div>
                </div>
                <div class="stat-val">₹{{ number_format($stats['total_purchase_amount'], 2) }}</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-widget success h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-desc">Total Selling Amount</div>
                    <div class="stat-icon-box">
                        <i class="bi bi-cart-check"></i>
                    </div>
                </div>
                <div class="stat-val">₹{{ number_format($stats['total_selling_amount'], 2) }}</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-widget info h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-desc">Total Mobile Selling Count</div>
                    <div class="stat-icon-box">
                        <i class="bi bi-phone"></i>
                    </div>
                </div>
                <div class="stat-val">{{ $stats['total_mobile_selling_count'] }}</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-widget warning h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-desc">Total Purchase Count</div>
                    <div class="stat-icon-box">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
                <div class="stat-val">{{ $stats['total_purchase_count'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-2">
    {{-- Profit/Loss Summary Card --}}
    <div class="col-12 mb-4">
        @php
            $pl = $stats['total_profit_loss'];
            $isProfit = $pl > 0;
            $isLoss   = $pl < 0;
        @endphp
        <div class="card border-0 shadow-sm"
            style="background: {{ $isProfit ? 'linear-gradient(135deg,#198754,#20c997)' : ($isLoss ? 'linear-gradient(135deg,#dc3545,#fd7e14)' : 'linear-gradient(135deg,#6c757d,#adb5bd)') }}; color: #fff; border-radius: 14px;">
            <div class="card-body py-3">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <i class="bi {{ $isProfit ? 'bi-graph-up-arrow' : ($isLoss ? 'bi-graph-down-arrow' : 'bi-dash-circle') }} display-4 opacity-75"></i>
                    </div>
                    <div class="col">
                        <div class="fw-semibold opacity-80 small text-uppercase letter-spacing-1">
                            Total Profit / Loss (Linked Sales)
                        </div>
                        <div class="display-5 fw-bold">
                            {{ $pl >= 0 ? '+' : '' }}₹{{ number_format(abs($pl), 2) }}
                        </div>
                        <div class="opacity-75 small mt-1">
                            @if($isProfit) 🟢 You are in profit! @elseif($isLoss) 🔴 You are in loss. @else ⚪ Break even. @endif
                            Based on sales linked to purchases.
                        </div>
                    </div>
                    <div class="col-auto text-end">
                        <a href="{{ route('reports.sales') }}" class="btn btn-light btn-sm text-dark fw-bold opacity-90">
                            <i class="bi bi-file-earmark-text me-1"></i>View Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart Section -->
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2 text-primary"></i>
                    Monthly Overview
                </h5>
            </div>
            <div class="card-body">
                <div style="height: 300px; position: relative;">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-lightning me-2 text-warning"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="row g-3">
                    <div class="col-12">
                        <a href="{{ route('purchases.create') }}" class="quick-action-btn">
                            <i class="bi bi-cart-plus text-primary"></i>
                            <div>
                                <div class="quick-action-title">New Purchase</div>
                                <div class="quick-action-desc">Record a mobile purchase from a customer</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="{{ route('sales.create') }}" class="quick-action-btn">
                            <i class="bi bi-cart-check text-success"></i>
                            <div>
                                <div class="quick-action-title">New Sale</div>
                                <div class="quick-action-desc">Sell a mobile or handle an exchange</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="{{ route('reports.purchase') }}" class="quick-action-btn">
                            <i class="bi bi-file-earmark-text text-info"></i>
                            <div>
                                <div class="quick-action-title">Purchase Report</div>
                                <div class="quick-action-desc">Generate purchase summaries and PDFs</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="{{ route('reports.sales') }}" class="quick-action-btn">
                            <i class="bi bi-file-earmark-text text-warning"></i>
                            <div>
                                <div class="quick-action-title">Sales Report</div>
                                <div class="quick-action-desc">Generate sales and exchange summaries</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stock Status -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-boxes me-2 text-primary"></i>
                    Current Stock Status
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Mobile Model</th>
                                <th class="text-center">Purchase Count</th>
                                <th class="text-center">Sale Count</th>
                                <th class="text-center">Current Stock</th>
                                <th class="text-center">Purchase Amount</th>
                                <th class="text-center">Sale Amount</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stats['current_stock'] as $stock)
                            <tr>
                                <td>
                                    <strong>{{ $stock['model'] }}</strong>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-soft-primary">{{ $stock['purchase_count'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-soft-success">{{ $stock['sale_count'] }}</span>
                                </td>
                                <td class="text-center">
                                    @if($stock['stock_count'] > 0)
                                    <span class="badge bg-soft-info">{{ $stock['stock_count'] }}</span>
                                    @else
                                    <span class="badge bg-soft-danger">Out of Stock</span>
                                    @endif
                                </td>
                                <td class="text-center">₹{{ number_format($stock['total_purchase_amount'], 2) }}</td>
                                <td class="text-center">₹{{ number_format($stock['total_sale_amount'], 2) }}</td>
                                <td class="text-center">
                                    @if($stock['stock_count'] > 5)
                                    <span class="badge bg-soft-success">High Stock</span>
                                    @elseif($stock['stock_count'] > 0)
                                    <span class="badge bg-soft-warning">Low Stock</span>
                                    @else
                                    <span class="badge bg-soft-danger">No Stock</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox display-6"></i>
                                    <p class="mt-2 mb-0">No stock data available</p>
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
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyData = @json($stats['monthly_overview']);

        const purchasesGradient = ctx.createLinearGradient(0, 0, 0, 300);
        purchasesGradient.addColorStop(0, 'rgba(11, 27, 61, 0.25)');
        purchasesGradient.addColorStop(1, 'rgba(11, 27, 61, 0)');

        const salesGradient = ctx.createLinearGradient(0, 0, 0, 300);
        salesGradient.addColorStop(0, 'rgba(0, 82, 204, 0.25)');
        salesGradient.addColorStop(1, 'rgba(0, 82, 204, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: monthlyData.labels,
                datasets: [{
                    label: 'Purchases',
                    data: monthlyData.purchases,
                    borderColor: '#0b1b3d',
                    backgroundColor: purchasesGradient,
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointBackgroundColor: '#0b1b3d',
                    pointHoverRadius: 7
                }, {
                    label: 'Sales',
                    data: monthlyData.sales,
                    borderColor: '#0052cc',
                    backgroundColor: salesGradient,
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointBackgroundColor: '#0052cc',
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                family: 'Plus Jakarta Sans',
                                weight: '600'
                            }
                        }
                    },
                    tooltip: {
                        padding: 12,
                        backgroundColor: '#0f172a',
                        titleFont: { family: 'Plus Jakarta Sans', weight: '700' },
                        bodyFont: { family: 'Plus Jakarta Sans' },
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.dataset.label + ': ₹' + context.raw.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#e2e8f0',
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    });

    function toggleCustomDates(value) {
        const customFields = document.querySelectorAll('.custom-date-field');
        customFields.forEach(field => {
            field.style.display = value === 'custom' ? 'block' : 'none';
        });
    }
</script>
@endsection