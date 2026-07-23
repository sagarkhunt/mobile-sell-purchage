@extends('layouts.app')

@section('title', 'Edit Sale')
@section('page-title', 'Edit Sale')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil me-2"></i>
                        Edit Sale - {{ $sale->invoice_no }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('sales.update', $sale) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Invoice Number -->
                            <div class="col-md-6 mb-3">
                                <label for="invoice_no" class="form-label">Invoice Number</label>
                                <input type="text" class="form-control" id="invoice_no" name="invoice_no"
                                    value="{{ $sale->invoice_no }}" readonly>
                                <div class="form-text">Invoice number cannot be changed</div>
                            </div>

                            <!-- Selling Price -->
                            <div class="col-md-6 mb-3">
                                <label for="sell_price" class="form-label">Selling Price <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" class="form-control @error('sell_price') is-invalid @enderror"
                                        id="sell_price" name="sell_price" step="0.01" min="0"
                                        value="{{ old('sell_price', $sale->sell_price) }}" required>
                                </div>
                                @error('sell_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Customer Name -->
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror"
                                    id="customer_name" name="customer_name" value="{{ old('customer_name', $sale->customer_name) }}" required>
                                @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Customer Mobile -->
                            <div class="col-md-6 mb-3">
                                <label for="customer_mobile" class="form-label">Customer Mobile <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('customer_mobile') is-invalid @enderror"
                                    id="customer_mobile" name="customer_mobile" value="{{ old('customer_mobile', $sale->customer_mobile) }}" required>
                                @error('customer_mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mb-3">
                            <label for="address" class="form-label">Address </label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address"
                                name="address" rows="3">{{ old('address', $sale->address) }}</textarea>
                            @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Mobile Model -->
                            <div class="col-md-6 mb-3">
                                <label for="mobile_model" class="form-label">Mobile Model <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('mobile_model') is-invalid @enderror"
                                    id="mobile_model" name="mobile_model" value="{{ old('mobile_model', $sale->mobile_model) }}" required>
                                @error('mobile_model')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- IMEI Number -->
                            <div class="col-md-6 mb-3">
                                <label for="imei_no" class="form-label">IMEI Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('imei_no') is-invalid @enderror"
                                    id="imei_no" name="imei_no" value="{{ old('imei_no', $sale->imei_no) }}" required>
                                @error('imei_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Invoice Bill Photo -->
                        <div class="mb-3">
                            <label for="invoice_bill_photo" class="form-label">Invoice Bill Photo</label>
                            <input type="file" class="form-control @error('invoice_bill_photo') is-invalid @enderror"
                                id="invoice_bill_photo" name="invoice_bill_photo" accept="image/*">
                            <div class="form-text">Upload the sale invoice/bill image (leave empty to keep existing)</div>
                            @error('invoice_bill_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Exchange Details Section -->
                        <div class="card border-primary mb-4">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">
                                    <i class="bi bi-arrow-left-right me-2"></i>
                                    Exchange Details (Optional)
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Exchange Model -->
                                    <div class="col-md-6 mb-3">
                                        <label for="exchange_model" class="form-label">Exchange Model</label>
                                        <input type="text" class="form-control @error('exchange_model') is-invalid @enderror"
                                            id="exchange_model" name="exchange_model" value="{{ old('exchange_model', $sale->exchange_model) }}">
                                        @error('exchange_model')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Exchange IMEI -->
                                    <div class="col-md-6 mb-3">
                                        <label for="exchange_imei" class="form-label">Exchange IMEI</label>
                                        <input type="text" class="form-control @error('exchange_imei') is-invalid @enderror"
                                            id="exchange_imei" name="exchange_imei" value="{{ old('exchange_imei', $sale->exchange_imei) }}">
                                        @error('exchange_imei')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Exchange Price -->
                                    <div class="col-md-6 mb-3">
                                        <label for="exchange_price" class="form-label">Exchange Price</label>
                                        <div class="input-group">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" class="form-control @error('exchange_price') is-invalid @enderror"
                                                id="exchange_price" name="exchange_price" step="0.01" min="0"
                                                value="{{ old('exchange_price', $sale->exchange_price) }}">
                                        </div>
                                        @error('exchange_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Exchange Condition -->
                                    <div class="col-md-6 mb-3">
                                        <label for="exchange_condition" class="form-label">Exchange Condition</label>
                                        <select class="form-select @error('exchange_condition') is-invalid @enderror"
                                            id="exchange_condition" name="exchange_condition">
                                            <option value="">Select Condition</option>
                                            <option value="Excellent" {{ old('exchange_condition', $sale->exchange_condition) == 'Excellent' ? 'selected' : '' }}>Excellent</option>
                                            <option value="Good" {{ old('exchange_condition', $sale->exchange_condition) == 'Good' ? 'selected' : '' }}>Good</option>
                                            <option value="Fair" {{ old('exchange_condition', $sale->exchange_condition) == 'Fair' ? 'selected' : '' }}>Fair</option>
                                            <option value="Poor" {{ old('exchange_condition', $sale->exchange_condition) == 'Poor' ? 'selected' : '' }}>Poor</option>
                                        </select>
                                        @error('exchange_condition')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Update Sale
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

        // Exchange details toggle
        const exchangeModel = document.getElementById('exchange_model');
        const exchangeImei = document.getElementById('exchange_imei');
        const exchangePrice = document.getElementById('exchange_price');
        const exchangeCondition = document.getElementById('exchange_condition');

        function toggleExchangeFields() {
            const hasModel = exchangeModel.value.trim() !== '';
            const hasPrice = exchangePrice.value.trim() !== '';

            if (hasModel || hasPrice) {
                exchangeImei.required = true;
                exchangePrice.required = true;
                exchangeCondition.required = true;
            } else {
                exchangeImei.required = false;
                exchangePrice.required = false;
                exchangeCondition.required = false;
            }
        }

        [exchangeModel, exchangePrice].forEach(input => {
            input.addEventListener('input', toggleExchangeFields);
        });

        // Initial check
        toggleExchangeFields();
    });
</script>
@endsection