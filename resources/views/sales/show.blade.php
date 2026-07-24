@extends('layouts.app')

@section('title', 'Sale Details')
@section('page-title', 'Sale Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-xl-10 mx-auto">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-file-earmark-check me-2 text-primary"></i>
                        Sale Details - {{ $sale->invoice_no }}
                    </h5>
                    <div>
                        <a href="{{ route('sales.bill', $sale) }}" class="btn btn-outline-primary btn-sm me-2">
                            <i class="bi bi-download me-1"></i> Download Bill
                        </a>
                        <a href="{{ route('sales.edit', $sale) }}" class="btn btn-outline-warning btn-sm me-2">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 bg-light h-100">
                                <h6 class="text-primary fw-bold mb-3 d-flex align-items-center">
                                    <i class="bi bi-info-circle-fill me-2"></i>
                                    Basic Information
                                </h6>
                                <table class="table table-borderless table-sm mb-0">
                                    <tr>
                                        <td class="text-muted fw-medium" style="width: 150px;">Invoice No:</td>
                                        <td><span class="badge bg-soft-success px-2.5 py-1.5 fs-6">{{ $sale->invoice_no }}</span></td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Sale Date:</td>
                                        <td class="fw-semibold text-dark">{{ $sale->created_at->format('M d, Y \a\t g:i A') }}</td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Mobile Model:</td>
                                        <td><span class="fw-semibold text-dark fs-5">{{ $sale->mobile_model }}</span></td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Selling Price:</td>
                                        <td><span class="fw-bold text-success fs-4">₹{{ number_format($sale->sell_price, 2) }}</span></td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">IMEI Number:</td>
                                        <td>
                                            @if($sale->imei_no)
                                            <code class="fs-5 px-2 py-1 bg-white border rounded text-dark">{{ $sale->imei_no }}</code>
                                            @else
                                            <span class="text-muted">Not provided</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Customer Information -->
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 bg-light h-100">
                                <h6 class="text-primary fw-bold mb-3 d-flex align-items-center">
                                    <i class="bi bi-person-fill me-2"></i>
                                    Customer Information
                                </h6>
                                <table class="table table-borderless table-sm mb-0">
                                    <tr>
                                        <td class="text-muted fw-medium" style="width: 150px;">Customer Name:</td>
                                        <td class="fw-semibold text-dark">{{ $sale->customer_name }}</td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Mobile Number:</td>
                                        <td class="fw-semibold text-dark">{{ $sale->customer_mobile }}</td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Address:</td>
                                        <td class="fw-semibold text-secondary leading-relaxed">{{ $sale->address }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    @if($sale->hasExchange())
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-warning bg-soft-warning border-0">
                                <div class="card-body">
                                    <h6 class="text-warning fw-bold mb-3 d-flex align-items-center">
                                        <i class="bi bi-arrow-left-right me-2 fs-5"></i>
                                        Exchange Details
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <table class="table table-borderless table-sm mb-0 bg-transparent">
                                                <tr>
                                                    <td class="text-secondary fw-semibold" style="width: 150px;">Exchange Model:</td>
                                                    <td class="fw-bold text-dark">{{ $sale->exchange_model }}</td>
                                                </tr>
                                                <tr style="height: 10px;"></tr>
                                                <tr>
                                                    <td class="text-secondary fw-semibold">Exchange IMEI:</td>
                                                    <td><code class="fs-5 px-2 py-0.5 bg-white border rounded text-dark">{{ $sale->exchange_imei }}</code></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-borderless table-sm mb-0 bg-transparent">
                                                <tr>
                                                    <td class="text-secondary fw-semibold" style="width: 150px;">Exchange Value:</td>
                                                    <td><span class="fw-bold text-warning fs-5">₹{{ number_format($sale->exchange_price, 2) }}</span></td>
                                                </tr>
                                                <tr style="height: 10px;"></tr>
                                                <tr>
                                                    <td class="text-secondary fw-semibold">Condition:</td>
                                                    <td><span class="badge bg-warning text-dark px-2.5 py-1.5">{{ $sale->exchange_condition }}</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- ====== PURCHASE LINK & PROFIT/LOSS SECTION ====== --}}
                    @if($sale->hasPurchaseLink())
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 h-100" style="background: linear-gradient(135deg, rgba(13,110,253,0.05) 0%, rgba(13,110,253,0.01) 100%); border-color: rgba(13,110,253,0.2) !important;">
                                <h6 class="text-primary fw-bold mb-3 d-flex align-items-center">
                                    <i class="bi bi-box-seam me-2 fs-5"></i>
                                    Linked Purchase Record
                                </h6>
                                <table class="table table-borderless table-sm mb-0">
                                    <tr>
                                        <td class="text-muted fw-medium" style="width: 150px;">Purchase Invoice:</td>
                                        <td>
                                            <a href="{{ route('purchases.show', $sale->purchase) }}" class="badge bg-primary text-decoration-none fs-6">
                                                {{ $sale->purchase->invoice_no }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr style="height: 8px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Seller Name:</td>
                                        <td class="fw-semibold">{{ $sale->purchase->customer_name }}</td>
                                    </tr>
                                    <tr style="height: 8px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Purchased On:</td>
                                        <td class="fw-semibold">{{ $sale->purchase->created_at->format('M d, Y') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @php
                                $pl = $sale->profit_loss;
                                $isProfit = $pl > 0;
                                $isLoss   = $pl < 0;
                            @endphp
                            <div class="p-3 rounded-3 h-100 {{ $isProfit ? 'bg-success bg-opacity-10 border border-success border-opacity-25' : ($isLoss ? 'bg-danger bg-opacity-10 border border-danger border-opacity-25' : 'bg-secondary bg-opacity-10 border') }}">
                                <h6 class="fw-bold mb-3 d-flex align-items-center {{ $isProfit ? 'text-success' : ($isLoss ? 'text-danger' : 'text-secondary') }}">
                                    <i class="bi {{ $isProfit ? 'bi-graph-up-arrow' : ($isLoss ? 'bi-graph-down-arrow' : 'bi-dash-circle') }} me-2 fs-5"></i>
                                    Profit / Loss Analysis
                                </h6>
                                <table class="table table-borderless table-sm mb-0 bg-transparent">
                                    <tr>
                                        <td class="text-muted fw-medium" style="width: 150px;">Purchase Price:</td>
                                        <td class="fw-semibold">₹{{ number_format($sale->purchase_price, 2) }}</td>
                                    </tr>
                                    <tr style="height: 8px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Selling Price:</td>
                                        <td class="fw-semibold">₹{{ number_format($sale->sell_price, 2) }}</td>
                                    </tr>
                                    <tr><td colspan="2"><hr class="my-1"></td></tr>
                                    <tr>
                                        <td class="fw-bold">{{ $isProfit ? 'Profit:' : ($isLoss ? 'Loss:' : 'Result:') }}</td>
                                        <td>
                                            <span class="fw-bold fs-4 {{ $isProfit ? 'text-success' : ($isLoss ? 'text-danger' : 'text-secondary') }}">
                                                {{ $pl !== null ? (($pl >= 0 ? '+' : '') . '₹' . number_format(abs($pl), 2)) : '—' }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Invoice Bill Photo -->
                    @if($sale->invoice_bill_photo)
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <h6 class="text-dark fw-bold mb-3">
                                <i class="bi bi-image me-2 text-primary"></i>
                                Invoice Bill Photo
                            </h6>
                            @php
                                $saleBillPath = Str::startsWith($sale->invoice_bill_photo, ['http://', 'https://']) 
                                    ? $sale->invoice_bill_photo 
                                    : (Str::startsWith($sale->invoice_bill_photo, '/') 
                                        ? $sale->invoice_bill_photo 
                                        : asset('storage/' . $sale->invoice_bill_photo));
                            @endphp
                            <div class="card preview-card">
                                <img src="{{ $saleBillPath }}" class="preview-img" alt="Invoice Bill Photo" onerror="this.onerror=null; this.src='https://placehold.co/400x300?text=Invoice+Bill';">
                                <div class="preview-overlay">
                                    <a href="{{ $saleBillPath }}" target="_blank" class="btn btn-light btn-sm text-dark fw-bold">
                                        <i class="bi bi-eye me-1"></i> View Full
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Financial Summary -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-0 bg-soft-success">
                                <div class="card-body">
                                    <h6 class="text-success fw-bold mb-4 d-flex align-items-center">
                                        <i class="bi bi-calculator-fill me-2 fs-5"></i>
                                        Financial Summary
                                    </h6>
                                    <div class="row text-center g-3">
                                        <div class="col-md-4">
                                            <div class="p-3 bg-white rounded-3 shadow-sm border border-light">
                                                <h6 class="text-muted mb-2 font-semibold small text-uppercase">Selling Price</h6>
                                                <h3 class="text-success fw-bold mb-0">₹{{ number_format($sale->sell_price, 2) }}</h3>
                                            </div>
                                        </div>
                                        @if($sale->hasExchange())
                                        <div class="col-md-4">
                                            <div class="p-3 bg-white rounded-3 shadow-sm border border-light">
                                                <h6 class="text-muted mb-2 font-semibold small text-uppercase">Exchange Value</h6>
                                                <h3 class="text-warning fw-bold mb-0">-₹{{ number_format($sale->exchange_price, 2) }}</h3>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 bg-white rounded-3 shadow-sm border border-light">
                                                <h6 class="text-muted mb-2 font-semibold small text-uppercase">Net Amount Received</h6>
                                                <h3 class="text-primary fw-bold mb-0">₹{{ number_format($sale->sell_price - $sale->exchange_price, 2) }}</h3>
                                            </div>
                                        </div>
                                        @else
                                        <div class="col-md-8">
                                            <div class="p-3 bg-white rounded-3 shadow-sm border border-light">
                                                <h6 class="text-muted mb-2 font-semibold small text-uppercase">Net Amount Received</h6>
                                                <h3 class="text-primary fw-bold mb-0">₹{{ number_format($sale->sell_price, 2) }}</h3>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Details -->
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-12">
                            <span class="text-muted small me-4"><strong class="text-secondary">Created:</strong> {{ $sale->created_at->format('M d, Y \a\t g:i A') }}</span>
                            <span class="text-muted small"><strong class="text-secondary">Last Updated:</strong> {{ $sale->updated_at->format('M d, Y \a\t g:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection