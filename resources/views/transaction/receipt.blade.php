<!DOCTYPE html>
<html>

<head>
    <title>Receipt #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            margin: 0;
            padding: 15px;
            width: 100%;
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }

        .store-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .details {
            margin-bottom: 10px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .total-section {
            border-top: 1px dashed #000;
            padding-top: 5px;
            margin-top: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
            color: #555;
        }

        .btn-print {
            display: block;
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            text-align: center;
            background: #eee;
            border: 1px solid #ccc;
            cursor: pointer;
        }

        @media print {
            .btn-print {
                display: none;
            }

            body {
                padding: 0;
                width: 100%;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <button onclick="window.print()" class="btn-print">Print Receipt</button>

    <div class="header">
        <div class="store-name">POS Sovereign</div>
        <!-- <div>Jl. Example Street No. 123</div> -->
        <div>Tel: 0812-3456-7890</div>
    </div>

    <div class="details">
        <div class="row">
            <span>Date:</span>
            <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="row">
            <span>No:</span>
            <span>#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</span>
        </div>
        <div class="row">
            <span>Cust:</span>
            <span>{{ $transaction->customer ? $transaction->customer->name : 'Walk-in' }}</span>
        </div>
    </div>

    <div style="border-bottom: 1px dashed #000; margin-bottom: 10px;"></div>

    @foreach($transaction->details as $detail)
        <div class="row" style="margin-bottom: 8px;">
            <div style="flex: 1;">
                <div>{{ $detail->product->product_name }}</div>
                <div style="font-size: 10px; color: #555;">{{ $detail->total_product }} x
                    {{ number_format($detail->product->price, 0, ',', '.') }}</div>
            </div>
            <div style="font-weight: bold;">
                {{ number_format($detail->subtotal, 0, ',', '.') }}
            </div>
        </div>
    @endforeach

    <div class="total-section">
        <div class="row" style="font-size: 14px;">
            <strong>TOTAL</strong>
            <strong>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="footer">
        THANK YOU FOR YOUR VISIT!<br>
        Items purchased cannot be returned.
    </div>
</body>

</html>