@extends('layouts.app')

@section('title', 'Edit Purchase')
@section('page-title', 'Edit Purchase')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil me-2"></i>
                        Edit Purchase - {{ $purchase->invoice_no }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('purchases.update', $purchase) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Invoice Number -->
                            <div class="col-md-6 mb-3">
                                <label for="invoice_no" class="form-label">Invoice Number</label>
                                <input type="text" class="form-control" id="invoice_no" name="invoice_no"
                                    value="{{ $purchase->invoice_no }}" readonly>
                                <div class="form-text">Invoice number cannot be changed</div>
                            </div>

                            <!-- Purchase Price -->
                            <div class="col-md-6 mb-3">
                                <label for="purchase_price" class="form-label">Purchase Price <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" class="form-control @error('purchase_price') is-invalid @enderror"
                                        id="purchase_price" name="purchase_price" step="0.01" min="0"
                                        value="{{ old('purchase_price', $purchase->purchase_price) }}" required>
                                </div>
                                @error('purchase_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Customer Name -->
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror"
                                    id="customer_name" name="customer_name" value="{{ old('customer_name', $purchase->customer_name) }}" required>
                                @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Customer Mobile -->
                            <div class="col-md-6 mb-3">
                                <label for="customer_mobile" class="form-label">Customer Mobile <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('customer_mobile') is-invalid @enderror"
                                    id="customer_mobile" name="customer_mobile" value="{{ old('customer_mobile', $purchase->customer_mobile) }}" required>
                                @error('customer_mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mb-3">
                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address"
                                name="address" rows="3" required>{{ old('address', $purchase->address) }}</textarea>
                            @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Mobile Model -->
                            <div class="col-md-6 mb-3">
                                <label for="mobile_model" class="form-label">Mobile Model <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('mobile_model') is-invalid @enderror"
                                    id="mobile_model" name="mobile_model" value="{{ old('mobile_model', $purchase->mobile_model) }}" required>
                                @error('mobile_model')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- IMEI Number -->
                            <div class="col-md-6 mb-3">
                                <label for="imei_no" class="form-label">IMEI Number</label>
                                <input type="text" class="form-control @error('imei_no') is-invalid @enderror"
                                    id="imei_no" name="imei_no" value="{{ old('imei_no', $purchase->imei_no) }}">
                                @error('imei_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- File Uploads -->
                        <div class="row">
                            <!-- ID Proof Front -->
                            <div class="col-md-6 mb-3">
                                <label for="id_proof_front" class="form-label">ID Proof Front (Aadhaar)</label>
                                <input type="file" class="form-control @error('id_proof_front') is-invalid @enderror"
                                    id="id_proof_front" name="id_proof_front" accept="image/*">
                                <div class="form-text">Upload Aadhaar card front image (leave empty to keep existing)</div>
                                @error('id_proof_front')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- ID Proof Back -->
                            <div class="col-md-6 mb-3">
                                <label for="id_proof_back" class="form-label">ID Proof Back (Aadhaar)</label>
                                <input type="file" class="form-control @error('id_proof_back') is-invalid @enderror"
                                    id="id_proof_back" name="id_proof_back" accept="image/*">
                                <div class="form-text">Upload Aadhaar card back image (leave empty to keep existing)</div>
                                @error('id_proof_back')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Invoice Bill Photo -->
                            <div class="col-md-6 mb-3">
                                <label for="invoice_bill_photo" class="form-label">Invoice Bill Photo</label>
                                <input type="file" class="form-control @error('invoice_bill_photo') is-invalid @enderror"
                                    id="invoice_bill_photo" name="invoice_bill_photo" accept="image/*">
                                <div class="form-text">Upload the purchase invoice/bill image (leave empty to keep existing)</div>
                                @error('invoice_bill_photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Live Photo -->
                            <div class="col-md-6 mb-3">
                                <label for="live_photo" class="form-label">Live Photo</label>
                                <input type="file" class="form-control @error('live_photo') is-invalid @enderror"
                                    id="live_photo" name="live_photo" accept="image/*">
                                <div class="form-text">Upload customer live photo (leave empty to keep existing)</div>
                                @error('live_photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('purchases.show', $purchase) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Update Purchase
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Preview images before upload
        const imageInputs = document.querySelectorAll('input[type="file"]');
        imageInputs.forEach(input => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    // Validate file size (2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('File size must be less than 2MB');
                        this.value = '';
                        return;
                    }

                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        alert('Please select an image file');
                        this.value = '';
                        return;
                    }
                }
            });
        });

        // Auto-format mobile number
        const mobileInput = document.getElementById('customer_mobile');
        mobileInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length > 10) {
                value = value.substring(0, 10);
            }
            this.value = value;
        });
    });
</script>
@endsection