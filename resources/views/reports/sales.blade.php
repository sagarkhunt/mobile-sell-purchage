@extends('layouts.app')

@section('title', 'Sales Report')
@section('page-title', 'Sales Report')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h4 class="mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>
                Sales Report
            </h4>
            <p class="text-muted mb-0">Generate and view sales reports with filtering options</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('reports.sales') }}?{{ http_build_query(request()->query()) }}&download=pdf"
                class="btn btn-danger">
                <i class="bi bi-file-pdf me-2"></i>Download PDF
            </a>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-funnel me-2"></i>
                Filter Options
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.sales') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="date_from" class="form-label">Date From</label>
                    <input type="date" class="form-control" id="date_from" name="date_from"
                        value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">Date To</label>
                    <input type="date" class="form-control" id="date_to" name="date_to"
                        value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <label for="customer_name" class="form-label">Customer Name</label>
                    <input type="text" class="form-control" id="customer_name" name="customer_name"
                        value="{{ request('customer_name') }}" placeholder="Search customer...">
                </div>
                <div class="col-md-3">
                    <label for="mobile_model" class="form-label">Mobile Model</label>
                    <input type="text" class="form-control" id="mobile_model" name="mobile_model"
                        value="{{ request('mobile_model') }}" placeholder="Search model...">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>Apply Filters
                    </button>
                    <a href="{{ route('reports.sales') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Clear Filters
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-cart-check display-4"></i>
                    <h3 class="mt-2">{{ $sales->total() }}</h3>
                    <p class="mb-0">Total Sales</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="bi bi-currency-rupee display-4"></i>
                    <h3 class="mt-2">₹{{ number_format($totalAmount, 2) }}</h3>
                    <p class="mb-0">Total Amount</p>
                </div>
            </div>
        </div>
        @php
            $totalPL = $sales->filter(fn($s) => $s->profit_loss !== null)->sum('profit_loss');
            $isPLProfit = $totalPL > 0;
        @endphp
        <div class="col-md-4">
            <div class="card text-white" style="background: {{ $isPLProfit ? '#198754' : ($totalPL < 0 ? '#dc3545' : '#6c757d') }};">
                <div class="card-body text-center">
                    <i class="bi {{ $isPLProfit ? 'bi-graph-up-arrow' : 'bi-graph-down-arrow' }} display-4"></i>
                    <h3 class="mt-2">{{ $totalPL >= 0 ? '+' : '' }}₹{{ number_format(abs($totalPL), 2) }}</h3>
                    <p class="mb-0">Total Profit / Loss</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Details Table -->
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-list me-2"></i>
                Sales Details ({{ $sales->total() }} records)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Invoice No</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Mobile Model</th>
                            <th>IMEI</th>
                            <th>Purchase Price</th>
                            <th>Sell Price</th>
                            <th>Profit/Loss</th>
                            <th>Exchange</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td>
                                <span class="badge bg-success">{{ $sale->invoice_no }}</span>
                            </td>
                            <td>{{ $sale->created_at->format('M d, Y') }}</td>
                            <td>
                                <div>
                                    <strong>{{ $sale->customer_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $sale->customer_mobile }}</small>
                                </div>
                            </td>
                            <td>{{ $sale->mobile_model }}</td>
                            <td>
                                @if($sale->imei_no)
                                <code>{{ $sale->imei_no }}</code>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($sale->purchase_price !== null)
                                    <span class="text-primary">₹{{ number_format($sale->purchase_price, 2) }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-success">₹{{ number_format($sale->sell_price, 2) }}</span>
                            </td>
                            <td>
                                @if($sale->profit_loss !== null)
                                    @php $pl = $sale->profit_loss; @endphp
                                    <span class="badge {{ $pl > 0 ? 'bg-success' : ($pl < 0 ? 'bg-danger' : 'bg-secondary') }}">
                                        {{ $pl >= 0 ? '+' : '' }}₹{{ number_format(abs($pl), 2) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($sale->hasExchange())
                                <span class="badge bg-info" title="Exchange: {{ $sale->exchange_model }} - ₹{{ $sale->exchange_price }}">
                                    <i class="bi bi-arrow-left-right me-1"></i>
                                    Exchange
                                </span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('sales.show', $sale) }}"
                                    class="btn btn-sm btn-outline-info" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-4"></i>
                                <p class="mt-3">No sales found for the selected criteria</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Improved Pagination -->
            @if($sales->hasPages())
            <div class="pagination-container">
                <div class="pagination-info">
                    Showing {{ $sales->firstItem() ?? 0 }} to {{ $sales->lastItem() ?? 0 }} of {{ $sales->total() }} results
                </div>
                {{ $sales->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const textInputs = document.querySelectorAll('form input[type="text"]');
        let debounceTimer;

        textInputs.forEach(input => {
            if (document.activeElement === input || input.value.trim() !== '') {
                // Keep focus on the active input after page reload
                if (input.value.trim() !== '' && !document.querySelector('form input[type="text"]:focus')) {
                    input.focus();
                    const len = input.value.length;
                    input.setSelectionRange(len, len);
                }
            }

            input.addEventListener('input', function() {
                const form = this.closest('form');
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    form.submit();
                }, 400);
            });
        });

        // Auto-submit form when date inputs change
        const dateInputs = document.querySelectorAll('input[type="date"]');
        dateInputs.forEach(input => {
            input.addEventListener('change', function() {
                this.closest('form').submit();
            });
        });
    });
</script>
@endsection