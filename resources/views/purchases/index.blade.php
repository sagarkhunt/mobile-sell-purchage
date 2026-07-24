@extends('layouts.app')

@section('title', 'Purchase Management')
@section('page-title', 'Purchase Management')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h4 class="mb-0">
                <i class="bi bi-cart-plus me-2"></i>
                Purchase Records
            </h4>
            <p class="text-muted mb-0">Manage all mobile purchase transactions</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('purchases.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-2"></i>New Purchase
            </a>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('purchases.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" class="form-control" id="search" name="search"
                        value="{{ request('search') }}" placeholder="Customer, Model, IMEI...">
                </div>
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
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-2"></i>Search
                        </button>
                    </div>
                </div>
            </form>

            @if(request('search') || request('date_from') || request('date_to'))
            <div class="mt-3">
                <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-circle me-2"></i>
                    Clear Filters
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Purchases Table -->
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-table me-2"></i>
                Purchase List ({{ $purchases->total() }} records)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Purchase ID</th>
                            <th>Customer</th>
                            <th>Mobile Model</th>
                            <th>IMEI</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchases as $purchase)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $purchase->invoice_no }}</span>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $purchase->customer_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $purchase->customer_mobile }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $purchase->mobile_model }}</span>
                            </td>
                            <td>
                                @if($purchase->imei_no)
                                <code>{{ $purchase->imei_no }}</code>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-primary">₹{{ number_format($purchase->purchase_price, 2) }}</span>
                            </td>
                            <td>
                                @if($purchase->is_sold)
                                    <span class="badge bg-danger">
                                        <i class="bi bi-bag-check me-1"></i>Sold
                                    </span>
                                    @if($purchase->sold_at)
                                        <br><small class="text-muted">{{ $purchase->sold_at->format('M d, Y') }}</small>
                                    @endif
                                @else
                                    <span class="badge bg-success">
                                        <i class="bi bi-box-seam me-1"></i>In Stock
                                    </span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $purchase->created_at->format('M d, Y') }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('purchases.show', $purchase) }}"
                                        class="btn btn-sm btn-outline-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('purchases.edit', $purchase) }}"
                                        class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('purchases.destroy', $purchase) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this purchase?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-4"></i>
                                <p class="mt-3">No purchases found</p>
                                <a href="{{ route('purchases.create') }}" class="btn btn-success">
                                    <i class="bi bi-plus-circle me-2"></i>
                                    Add First Purchase
                                </a>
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
        const searchInput = document.getElementById('search');
        const form = searchInput ? searchInput.closest('form') : null;

        if (searchInput && form) {
            let debounceTimer;

            // Auto-focus and place cursor at end if search has value
            if (searchInput.value.trim() !== '') {
                searchInput.focus();
                const len = searchInput.value.length;
                searchInput.setSelectionRange(len, len);
            }

            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    form.submit();
                }, 400);
            });
        }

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