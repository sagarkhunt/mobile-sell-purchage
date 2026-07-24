@extends('layouts.app')

@section('title', 'Sales Management')
@section('page-title', 'Sales Management')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h4 class="mb-0">
                <i class="bi bi-cart-check me-2"></i>
                Sales Records
            </h4>
            <p class="text-muted mb-0">Manage all sales transactions and generate bills</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('sales.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-2"></i>New Sale
            </a>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('sales.index') }}" class="row g-3">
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
                <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-circle me-2"></i>
                    Clear Filters
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Sales Table -->
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-table me-2"></i>
                Sales List ({{ $sales->total() }} records)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Invoice No</th>
                            <th>Customer</th>
                            <th>Mobile Model</th>
                            <th>IMEI</th>
                            <th>Price</th>
                            <th>Profit/Loss</th>
                            <th>Exchange</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td>
                                <span class="badge bg-success">{{ $sale->invoice_no }}</span>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $sale->customer_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $sale->customer_mobile }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $sale->mobile_model }}</span>
                            </td>
                            <td>
                                @if($sale->imei_no)
                                <code>{{ $sale->imei_no }}</code>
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
                                    <span class="badge {{ $pl > 0 ? 'bg-success' : ($pl < 0 ? 'bg-danger' : 'bg-secondary') }}" title="Purchase: ₹{{ number_format($sale->purchase_price, 2) }}">
                                        {{ $pl >= 0 ? '+' : '' }}₹{{ number_format(abs($pl), 2) }}
                                    </span>
                                @else
                                    <span class="text-muted small">Manual</span>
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
                                <small>{{ $sale->created_at->format('M d, Y') }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('sales.show', $sale) }}"
                                        class="btn btn-sm btn-outline-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('sales.edit', $sale) }}"
                                        class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('sales.bill', $sale) }}"
                                        class="btn btn-sm btn-outline-primary" title="Download Bill">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    @php
                                        $waMessage = "📱 *Honey Mobile Sell & Purchase* 📱\n\n"
                                                   . "*Invoice No:* " . $sale->invoice_no . "\n"
                                                   . "*Customer:* " . $sale->customer_name . "\n"
                                                   . "*Mobile Model:* " . $sale->mobile_model . "\n"
                                                   . "*Selling Price:* ₹" . number_format($sale->sell_price, 2) . "\n";
                                        if ($sale->hasExchange()) {
                                            $waMessage .= "*Exchange Value:* -₹" . number_format($sale->exchange_price, 2) . "\n"
                                                       . "*Net Amount:* ₹" . number_format($sale->sell_price - $sale->exchange_price, 2) . "\n";
                                        }
                                        $waMessage .= "\nThank you for your business! 🙏";

                                        // Format phone number: remove non-digits
                                        $cleanPhone = preg_replace('/\D/', '', $sale->customer_mobile);
                                        if (strlen($cleanPhone) === 10) {
                                            $cleanPhone = '91' . $cleanPhone;
                                        }
                                        if (empty($cleanPhone)) {
                                            $cleanPhone = '918000018890';
                                        }
                                        $waUrl = "https://api.whatsapp.com/send?phone=" . $cleanPhone . "&text=" . urlencode($waMessage);
                                    @endphp
                                    <a href="{{ $waUrl }}" target="_blank" class="btn btn-sm btn-outline-success" title="Send via WhatsApp Web">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                    <form action="{{ route('sales.destroy', $sale) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this sale?')">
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
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-4"></i>
                                <p class="mt-3">No sales found</p>
                                <a href="{{ route('sales.create') }}" class="btn btn-success">
                                    <i class="bi bi-plus-circle me-2"></i>
                                    Add First Sale
                                </a>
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