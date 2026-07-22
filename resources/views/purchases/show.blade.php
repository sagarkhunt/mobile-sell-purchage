@extends('layouts.app')

@section('title', 'Purchase Details')
@section('page-title', 'Purchase Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-xl-10 mx-auto">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                        Purchase Details - {{ $purchase->invoice_no }}
                    </h5>
                    <div>
                        <a href="{{ route('purchases.edit', $purchase) }}" class="btn btn-outline-warning btn-sm me-2">
                            <i class="bi bi-pencil me-1"></i> Edit Record
                        </a>
                        <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary btn-sm">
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
                                        <td><span class="badge bg-soft-primary px-2.5 py-1.5 fs-6">{{ $purchase->invoice_no }}</span></td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Purchase Date:</td>
                                        <td class="fw-semibold text-dark">{{ $purchase->created_at->format('M d, Y \a\t g:i A') }}</td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Mobile Model:</td>
                                        <td><span class="fw-semibold text-dark fs-5">{{ $purchase->mobile_model }}</span></td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Purchase Price:</td>
                                        <td><span class="fw-bold text-success fs-4">₹{{ number_format($purchase->purchase_price, 2) }}</span></td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">IMEI Number:</td>
                                        <td>
                                            @if($purchase->imei_no)
                                            <code class="fs-5 px-2 py-1 bg-white border rounded text-dark">{{ $purchase->imei_no }}</code>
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
                                        <td class="fw-semibold text-dark">{{ $purchase->customer_name }}</td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Mobile Number:</td>
                                        <td class="fw-semibold text-dark">{{ $purchase->customer_mobile }}</td>
                                    </tr>
                                    <tr style="height: 10px;"></tr>
                                    <tr>
                                        <td class="text-muted fw-medium">Address:</td>
                                        <td class="fw-semibold text-secondary leading-relaxed">{{ $purchase->address }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Documents Section -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-dark fw-bold mb-3">
                                <i class="bi bi-images me-2 text-primary"></i>
                                Documents & Photos
                            </h6>
                            <div class="row g-3">
                                @if($purchase->id_proof_front)
                                <div class="col-sm-6 col-md-3">
                                    <label class="form-label fw-semibold">ID Proof Front</label>
                                    @php
                                        $idFrontPath = Str::startsWith($purchase->id_proof_front, ['http://', 'https://']) 
                                            ? $purchase->id_proof_front 
                                            : (Str::startsWith($purchase->id_proof_front, '/') 
                                                ? $purchase->id_proof_front 
                                                : asset('storage/' . $purchase->id_proof_front));
                                    @endphp
                                    <div class="card preview-card">
                                        <img src="{{ $idFrontPath }}" class="preview-img" alt="ID Proof Front" onerror="this.onerror=null; this.src='https://placehold.co/400x300?text=ID+Proof+Front';">
                                        <div class="preview-overlay">
                                            <a href="{{ $idFrontPath }}" target="_blank" class="btn btn-light btn-sm text-dark fw-bold">
                                                <i class="bi bi-eye me-1"></i> View Full
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if($purchase->id_proof_back)
                                <div class="col-sm-6 col-md-3">
                                    <label class="form-label fw-semibold">ID Proof Back</label>
                                    @php
                                        $idBackPath = Str::startsWith($purchase->id_proof_back, ['http://', 'https://']) 
                                            ? $purchase->id_proof_back 
                                            : (Str::startsWith($purchase->id_proof_back, '/') 
                                                ? $purchase->id_proof_back 
                                                : asset('storage/' . $purchase->id_proof_back));
                                    @endphp
                                    <div class="card preview-card">
                                        <img src="{{ $idBackPath }}" class="preview-img" alt="ID Proof Back" onerror="this.onerror=null; this.src='https://placehold.co/400x300?text=ID+Proof+Back';">
                                        <div class="preview-overlay">
                                            <a href="{{ $idBackPath }}" target="_blank" class="btn btn-light btn-sm text-dark fw-bold">
                                                <i class="bi bi-eye me-1"></i> View Full
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if($purchase->invoice_bill_photo)
                                <div class="col-sm-6 col-md-3">
                                    <label class="form-label fw-semibold">Invoice Bill Photo</label>
                                    @php
                                        $billPath = Str::startsWith($purchase->invoice_bill_photo, ['http://', 'https://']) 
                                            ? $purchase->invoice_bill_photo 
                                            : (Str::startsWith($purchase->invoice_bill_photo, '/') 
                                                ? $purchase->invoice_bill_photo 
                                                : asset('storage/' . $purchase->invoice_bill_photo));
                                    @endphp
                                    <div class="card preview-card">
                                        <img src="{{ $billPath }}" class="preview-img" alt="Invoice Bill" onerror="this.onerror=null; this.src='https://placehold.co/400x300?text=Invoice+Bill';">
                                        <div class="preview-overlay">
                                            <a href="{{ $billPath }}" target="_blank" class="btn btn-light btn-sm text-dark fw-bold">
                                                <i class="bi bi-eye me-1"></i> View Full
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if($purchase->live_photo)
                                <div class="col-sm-6 col-md-3">
                                    <label class="form-label fw-semibold">Live Photo</label>
                                    @php
                                        $livePath = Str::startsWith($purchase->live_photo, ['http://', 'https://']) 
                                            ? $purchase->live_photo 
                                            : (Str::startsWith($purchase->live_photo, '/') 
                                                ? $purchase->live_photo 
                                                : asset('storage/' . $purchase->live_photo));
                                    @endphp
                                    <div class="card preview-card">
                                        <img src="{{ $livePath }}" class="preview-img" alt="Live Photo" onerror="this.onerror=null; this.src='https://placehold.co/400x300?text=Live+Photo';">
                                        <div class="preview-overlay">
                                            <a href="{{ $livePath }}" target="_blank" class="btn btn-light btn-sm text-dark fw-bold">
                                                <i class="bi bi-eye me-1"></i> View Full
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Additional Details -->
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-12">
                            <span class="text-muted small me-4"><strong class="text-secondary">Created:</strong> {{ $purchase->created_at->format('M d, Y \a\t g:i A') }}</span>
                            <span class="text-muted small"><strong class="text-secondary">Last Updated:</strong> {{ $purchase->updated_at->format('M d, Y \a\t g:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection