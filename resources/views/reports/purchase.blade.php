@extends('layouts.app')

@section('title', 'Purchase Report')
@section('page-title', 'Purchase Report')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h4 class="mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>
                Purchase Report
            </h4>
            <p class="text-muted mb-0">Generate and view purchase reports with filtering options</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('reports.purchase') }}?{{ http_build_query(request()->query()) }}&download=pdf"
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
            <form method="GET" action="{{ route('reports.purchase') }}" class="row g-3">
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
                    <a href="{{ route('reports.purchase') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Clear Filters
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="bi bi-cart-plus display-4"></i>
                    <h3 class="mt-2">{{ $purchases->total() }}</h3>
                    <p class="mb-0">Total Purchases</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-currency-rupee display-4"></i>
                    <h3 class="mt-2">₹{{ number_format($totalAmount, 2) }}</h3>
                    <p class="mb-0">Total Amount</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="bi bi-calendar display-4"></i>
                    <h6 class="mt-2">
                        {{ request('date_from', 'All Time') }} to {{ request('date_to', 'Now') }}
                    </h6>
                    <p class="mb-0">Report Period</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase Details Table -->
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-list me-2"></i>
                Purchase Details ({{ $purchases->total() }} records)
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
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchases as $purchase)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $purchase->invoice_no }}</span>
                            </td>
                            <td>{{ $purchase->created_at->format('M d, Y') }}</td>
                            <td>
                                <div>
                                    <strong>{{ $purchase->customer_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $purchase->customer_mobile }}</small>
                                </div>
                            </td>
                            <td>{{ $purchase->mobile_model }}</td>
                            <td>
                                @if($purchase->imei_no)
                                <code>{{ $purchase->imei_no }}</code>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-success">₹{{ number_format($purchase->purchase_price, 2) }}</span>
                            </td>
                            <td>
                                <a href="{{ route('purchases.show', $purchase) }}"
                                    class="btn btn-sm btn-outline-info" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-4"></i>
                                <p class="mt-3">No purchases found for the selected criteria</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Improved Pagination -->
            @if($purchases->hasPages())
            <div class="pagination-container">
                <div class="pagination-info">
                    Showing {{ $purchases->firstItem() ?? 0 }} to {{ $purchases->lastItem() ?? 0 }} of {{ $purchases->total() }} results
                </div>
                {{ $purchases->appends(request()->query())->links() }}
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