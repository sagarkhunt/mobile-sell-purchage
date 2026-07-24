<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report</title>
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

        .report-title {
            font-size: 20px;
            font-weight: bold;
            margin: 20px 0;
            color: #333;
        }

        .summary-section {
            margin-bottom: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .summary-label {
            font-weight: bold;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 12px;
        }

        .items-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            background-color: #28a745;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
        }

        .exchange-badge {
            background-color: #17a2b8;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
        }
        .profit-badge {
            background-color: #198754;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
        }
        .loss-badge {
            background-color: #dc3545;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('images/logo.jpg') }}" alt="Logo" style="height: 55px; margin-bottom: 8px;">
        <div class="company-name">Mobile Sell Purchase System</div>
        <div class="company-tagline">Your Trusted Mobile Partner</div>
    </div>

    <div class="report-title">Sales Report</div>

    <div class="summary-section">
        <div class="summary-row">
            <span class="summary-label">Total Sales:</span>
            <span>{{ $totalCount }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Total Amount:</span>
            <span>₹{{ number_format($totalAmount, 2) }}</span>
        </div>
        @php $totalPL = collect($sales)->filter(fn($s) => $s->profit_loss !== null)->sum('profit_loss'); @endphp
        <div class="summary-row">
            <span class="summary-label">Total Profit / Loss:</span>
            <span style="color: {{ $totalPL >= 0 ? '#198754' : '#dc3545' }}; font-weight: bold;">
                {{ $totalPL >= 0 ? '+' : '' }}₹{{ number_format(abs($totalPL), 2) }}
            </span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Report Generated:</span>
            <span>{{ date('M d, Y \at g:i A') }}</span>
        </div>
    </div>

    <table class="items-table">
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
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td><span class="badge">{{ $sale->invoice_no }}</span></td>
                <td>{{ $sale->created_at->format('M d, Y') }}</td>
                <td>
                    <div><strong>{{ $sale->customer_name }}</strong></div>
                    <div style="font-size: 10px; color: #666;">{{ $sale->customer_mobile }}</div>
                </td>
                <td>{{ $sale->mobile_model }}</td>
                <td>
                    @if($sale->imei_no)
                    <code>{{ $sale->imei_no }}</code>
                    @else
                    <span style="color: #999;">-</span>
                    @endif
                </td>
                <td class="text-right">
                    {{ $sale->purchase_price !== null ? '₹'.number_format($sale->purchase_price, 2) : '-' }}
                </td>
                <td class="text-right">₹{{ number_format($sale->sell_price, 2) }}</td>
                <td class="text-right">
                    @if($sale->profit_loss !== null)
                        @php $pl = $sale->profit_loss; @endphp
                        <span class="{{ $pl > 0 ? 'profit-badge' : ($pl < 0 ? 'loss-badge' : '') }}">
                            {{ $pl >= 0 ? '+' : '' }}₹{{ number_format(abs($pl), 2) }}
                        </span>
                    @else
                        <span style="color:#999;">-</span>
                    @endif
                </td>
                <td>
                    @if($sale->hasExchange())
                    <span class="exchange-badge">Yes</span>
                    <div style="font-size: 10px; color: #666;">
                        {{ $sale->exchange_model }}<br>
                        ₹{{ number_format($sale->exchange_price, 2) }}
                    </div>
                    @else
                    <span style="color: #999;">-</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>This report was generated automatically by the Mobile Sell Purchase System.</p>
        <p>For any queries, please contact the system administrator.</p>
    </div>
</body>

</html>