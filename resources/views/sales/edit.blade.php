@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
<style>
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 42px;
        border-radius: 8px;
        border: 1.5px solid #dee2e6;
        font-size: 0.97rem;
    }
    .select2-container--bootstrap-5.select2-container--focus .select2-selection {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
    }
    .select2-container--bootstrap-5 .select2-dropdown {
        border-radius: 10px;
        border: 1.5px solid #dee2e6;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        font-size: 0.93rem;
    }
    .select2-container--bootstrap-5 .select2-results__option--highlighted {
        background-color: #4f46e5;
    }
    .select2-container--bootstrap-5 .select2-search__field {
        border-radius: 6px;
        border: 1.5px solid #dee2e6;
        padding: 6px 10px;
        font-size: 0.92rem;
    }
    .select2-container { width: 100% !important; }
</style>
@endpush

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

                        {{-- ====== PURCHASE LINK SECTION ====== --}}
                        <div class="card border-0 mb-4" style="background: linear-gradient(135deg, rgba(var(--bs-primary-rgb),0.06) 0%, rgba(var(--bs-primary-rgb),0.02) 100%); border-left: 4px solid var(--bs-primary) !important;">
                            <div class="card-body py-3">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bi bi-box-seam me-2"></i>
                                    Linked Purchase / Inventory
                                    <span class="badge bg-secondary fw-normal ms-2" style="font-size:0.75rem;">Optional</span>
                                </h6>
                                <div class="row align-items-end">
                                    <div class="col-md-8 mb-3 mb-md-0">
                                        <label for="purchase_id" class="form-label">Available Purchased Mobiles</label>
                                        <select class="form-select select2-purchase" id="purchase_id" name="purchase_id">
                                            <option value="">— Manual Entry (No Purchase Link) —</option>
                                            @foreach($unsoldPurchases as $p)
                                                <option value="{{ $p->id }}"
                                                    data-model="{{ $p->mobile_model }}"
                                                    data-imei="{{ $p->imei_no }}"
                                                    data-price="{{ $p->purchase_price }}"
                                                    {{ (old('purchase_id', $sale->purchase_id) == $p->id) ? 'selected' : '' }}>
                                                    {{ $p->invoice_no }} — {{ $p->mobile_model }}
                                                    @if($p->imei_no) (IMEI: {{ $p->imei_no }}) @endif
                                                    — ₹{{ number_format($p->purchase_price, 2) }}
                                                    @if($sale->purchase_id == $p->id) ✓ Currently Linked @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="form-text">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Changing the linked purchase will recalculate profit/loss automatically.
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div id="purchase_info_card" class="{{ $sale->purchase_id ? '' : 'd-none' }}">
                                            <div class="alert alert-success py-2 mb-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-check-circle-fill me-2 text-success"></i>
                                                    <div>
                                                        <div class="fw-bold" id="info_model">{{ $sale->purchase?->mobile_model ?? '—' }}</div>
                                                        <small class="text-muted" id="info_imei">
                                                            {{ $sale->purchase?->imei_no ? 'IMEI: '.$sale->purchase->imei_no : 'No IMEI on record' }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Invoice Number -->
                            <div class="col-md-4 mb-3">
                                <label for="invoice_no" class="form-label">Invoice Number</label>
                                <input type="text" class="form-control" id="invoice_no" name="invoice_no"
                                    value="{{ $sale->invoice_no }}" readonly>
                                <div class="form-text">Invoice number cannot be changed</div>
                            </div>

                            <!-- Purchase Price (read-only, auto-filled) -->
                            <div class="col-md-4 mb-3">
                                <label for="purchase_price_display" class="form-label">
                                    Purchase Price
                                    <span class="badge bg-secondary fw-normal ms-1" style="font-size:0.7rem;">Read-only</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="text" class="form-control bg-light" id="purchase_price_display"
                                        value="{{ $sale->purchase_price ? number_format($sale->purchase_price, 2) : '—' }}" readonly>
                                    <input type="hidden" id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $sale->purchase_price) }}">
                                </div>
                            </div>

                            <!-- Selling Price -->
                            <div class="col-md-4 mb-3">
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

                        <!-- Profit / Loss Display -->
                        <div class="row mb-3" id="profit_loss_row" style="{{ $sale->purchase_id ? '' : 'display:none !important;' }}">
                            <div class="col-12">
                                <div class="alert py-2 mb-0
                                    {{ $sale->profit_loss > 0 ? 'alert-success' : ($sale->profit_loss < 0 ? 'alert-danger' : 'alert-secondary') }}"
                                    id="profit_loss_alert">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <i class="bi {{ $sale->profit_loss > 0 ? 'bi-graph-up-arrow text-success' : ($sale->profit_loss < 0 ? 'bi-graph-down-arrow text-danger' : 'bi-dash-circle text-secondary') }} me-2" id="profit_loss_icon"></i>
                                            <strong id="profit_loss_label">
                                                {{ $sale->profit_loss > 0 ? '🟢 Profit' : ($sale->profit_loss < 0 ? '🔴 Loss' : '⚪ Break Even') }}
                                            </strong>
                                        </div>
                                        <span class="fw-bold fs-5 {{ $sale->profit_loss > 0 ? 'text-success' : ($sale->profit_loss < 0 ? 'text-danger' : 'text-secondary') }}"
                                            id="profit_loss_value">
                                            {{ $sale->profit_loss !== null ? (($sale->profit_loss >= 0 ? '+' : '') . '₹' . number_format(abs($sale->profit_loss), 2)) : '—' }}
                                        </span>
                                    </div>
                                </div>
                                <input type="hidden" id="profit_loss" name="profit_loss" value="{{ old('profit_loss', $sale->profit_loss) }}">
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
                                name="address" rows="2">{{ old('address', $sale->address) }}</textarea>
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
                                <label for="imei_no" class="form-label">IMEI Number</label>
                                <input type="text" class="form-control @error('imei_no') is-invalid @enderror"
                                    id="imei_no" name="imei_no" value="{{ old('imei_no', $sale->imei_no) }}">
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
                                    <div class="col-md-6 mb-3">
                                        <label for="exchange_model" class="form-label">Exchange Model</label>
                                        <input type="text" class="form-control @error('exchange_model') is-invalid @enderror"
                                            id="exchange_model" name="exchange_model" value="{{ old('exchange_model', $sale->exchange_model) }}">
                                        @error('exchange_model')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 on the purchase dropdown
    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2-purchase').select2({
            theme: 'bootstrap-5',
            placeholder: '🔍 Search mobile by model, IMEI, invoice...',
            allowClear: true,
            width: '100%',
        });

        // Bridge Select2 events to our native handler
        $('.select2-purchase').on('select2:select select2:clear', function() {
            onPurchaseChange();
        });
    }

    const purchaseSelect    = document.getElementById('purchase_id');
    const mobileModelInput  = document.getElementById('mobile_model');
    const imeiInput         = document.getElementById('imei_no');
    const purchasePriceHid  = document.getElementById('purchase_price');
    const purchasePriceDisp = document.getElementById('purchase_price_display');
    const sellPriceInput    = document.getElementById('sell_price');
    const profitLossRow     = document.getElementById('profit_loss_row');
    const profitLossAlert   = document.getElementById('profit_loss_alert');
    const profitLossValue   = document.getElementById('profit_loss_value');
    const profitLossLabel   = document.getElementById('profit_loss_label');
    const profitLossIcon    = document.getElementById('profit_loss_icon');
    const profitLossHid     = document.getElementById('profit_loss');
    const infoCard          = document.getElementById('purchase_info_card');
    const infoModel         = document.getElementById('info_model');
    const infoImei          = document.getElementById('info_imei');

    let currentPurchasePrice = @json($sale->purchase_price) ?? null;

    function updateProfitLoss() {
        if (currentPurchasePrice === null) {
            profitLossRow.style.setProperty('display', 'none', 'important');
            profitLossHid.value = '';
            return;
        }
        const sellPrice = parseFloat(sellPriceInput.value) || 0;
        const pl = sellPrice - currentPurchasePrice;
        profitLossHid.value = pl.toFixed(2);
        profitLossValue.textContent = (pl >= 0 ? '+' : '') + '₹' + Math.abs(pl).toLocaleString('en-IN', {minimumFractionDigits: 2});

        if (pl > 0) {
            profitLossAlert.className = 'alert alert-success py-2 mb-0';
            profitLossIcon.className  = 'bi bi-graph-up-arrow me-2 text-success';
            profitLossLabel.textContent = '🟢 Profit';
            profitLossValue.className = 'fw-bold fs-5 text-success';
        } else if (pl < 0) {
            profitLossAlert.className = 'alert alert-danger py-2 mb-0';
            profitLossIcon.className  = 'bi bi-graph-down-arrow me-2 text-danger';
            profitLossLabel.textContent = '🔴 Loss';
            profitLossValue.className = 'fw-bold fs-5 text-danger';
        } else {
            profitLossAlert.className = 'alert alert-secondary py-2 mb-0';
            profitLossIcon.className  = 'bi bi-dash-circle me-2 text-secondary';
            profitLossLabel.textContent = '⚪ Break Even';
            profitLossValue.className = 'fw-bold fs-5 text-secondary';
        }
        profitLossRow.style.removeProperty('display');
    }

    function onPurchaseChange() {
        const selected   = purchaseSelect.options[purchaseSelect.selectedIndex];
        const purchaseId = purchaseSelect.value;

        if (!purchaseId) {
            currentPurchasePrice = null;
            purchasePriceDisp.value = '—';
            purchasePriceHid.value  = '';
            profitLossRow.style.setProperty('display', 'none', 'important');
            profitLossHid.value = '';
            infoCard.classList.add('d-none');
            return;
        }

        const model = selected.dataset.model || '';
        const imei  = selected.dataset.imei  || '';
        const price = parseFloat(selected.dataset.price) || 0;

        mobileModelInput.value  = model;
        imeiInput.value         = imei;
        currentPurchasePrice    = price;
        purchasePriceDisp.value = '₹' + price.toLocaleString('en-IN', {minimumFractionDigits: 2});
        purchasePriceHid.value  = price;

        infoModel.textContent = model;
        infoImei.textContent  = imei ? ('IMEI: ' + imei) : 'No IMEI on record';
        infoCard.classList.remove('d-none');

        updateProfitLoss();
    }

    purchaseSelect.addEventListener('change', onPurchaseChange);
    sellPriceInput.addEventListener('input', updateProfitLoss);

    // Init: update P/L display if existing purchase linked
    if (currentPurchasePrice !== null) {
        updateProfitLoss();
    }

    // Auto-format mobile number
    const mobileInput = document.getElementById('customer_mobile');
    mobileInput.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');
        if (value.length > 10) value = value.substring(0, 10);
        this.value = value;
    });
});
</script>
@endsection