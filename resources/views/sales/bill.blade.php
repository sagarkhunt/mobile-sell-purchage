<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sale Bill - {{ $sale->invoice_no }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .company-tagline {
            font-size: 14px;
            color: #666;
        }

        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .invoice-info,
        .customer-info {
            flex: 1;
        }

        .invoice-info h3,
        .customer-info h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #333;
        }

        .info-row {
            margin-bottom: 5px;
            font-size: 14px;
        }

        .info-label {
            font-weight: bold;
            color: #666;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .items-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .total-section {
            text-align: right;
            margin-bottom: 30px;
        }

        .total-row {
            margin-bottom: 10px;
            font-size: 16px;
        }

        .total-label {
            font-weight: bold;
            margin-right: 20px;
        }

        .grand-total {
            font-size: 20px;
            font-weight: bold;
            border-top: 2px solid #333;
            padding-top: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
        }

        .exchange-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .exchange-details h4 {
            margin: 0 0 10px 0;
            color: #495057;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('images/logo.jpg') }}" alt="Logo" style="height: 55px; margin-bottom: 8px;">
        <div class="company-name">Mobile Sell Purchase System</div>
        <div class="company-tagline">Your Trusted Mobile Partner</div>
    </div>

    <div class="invoice-details">
        <div class="invoice-info">
            <h3>Invoice Details</h3>
            <div class="info-row">
                <span class="info-label">Invoice No:</span> {{ $sale->invoice_no }}
            </div>
            <div class="info-row">
                <span class="info-label">Date:</span> {{ $sale->created_at->format('M d, Y') }}
            </div>
            <div class="info-row">
                <span class="info-label">Time:</span> {{ $sale->created_at->format('h:i A') }}
            </div>
        </div>

        <div class="customer-info">
            <h3>Customer Details</h3>
            <div class="info-row">
                <span class="info-label">Name:</span> {{ $sale->customer_name }}
            </div>
            <div class="info-row">
                <span class="info-label">Mobile:</span> {{ $sale->customer_mobile }}
            </div>
            <div class="info-row">
                <span class="info-label">Address:</span> {{ $sale->address }}
            </div>
        </div>
    </div>

    @if($sale->hasExchange())
    <div class="exchange-details">
        <h4>Exchange Details</h4>
        <div class="info-row">
            <span class="info-label">Exchange Model:</span> {{ $sale->exchange_model }}
        </div>
        <div class="info-row">
            <span class="info-label">Exchange IMEI:</span> {{ $sale->exchange_imei }}
        </div>
        <div class="info-row">
            <span class="info-label">Exchange Price:</span> ₹{{ number_format($sale->exchange_price, 2) }}
        </div>
        <div class="info-row">
            <span class="info-label">Condition:</span> {{ $sale->exchange_condition }}
        </div>
    </div>
    @endif

    <table class="items-table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Model</th>
                <th>IMEI</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Mobile Phone</td>
                <td>{{ $sale->mobile_model }}</td>
                <td>{{ $sale->imei_no ?: 'N/A' }}</td>
                <td>₹{{ number_format($sale->sell_price, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span class="total-label">Subtotal:</span>
            <span>₹{{ number_format($sale->sell_price, 2) }}</span>
        </div>

        @if($sale->hasExchange())
        <div class="total-row">
            <span class="total-label">Exchange Value:</span>
            <span>-₹{{ number_format($sale->exchange_price, 2) }}</span>
        </div>
        @endif

        <div class="total-row grand-total">
            <span class="total-label">Net Amount:</span>
            <span>₹{{ number_format($sale->sell_price - ($sale->exchange_price ?? 0), 2) }}</span>
        </div>
    </div>

    <div class="footer">
        <p>Thank you for your business!</p>
        <p>This is a computer generated invoice. No signature required.</p>
        <p>Generated on: {{ now()->format('M d, Y h:i A') }}</p>
    </div>
</body>

</html>