<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #1f2937;
            background: #f4f6f9;
        }

        .invoice-page {
            width: 100%;
            padding: 20px;
            box-sizing: border-box;
        }

        .invoice-wrapper {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #dcdfe4;
            color: #1f2937;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-radius: 8px;
            overflow: hidden;
        }

        .invoice-header,
        .invoice-body,
        .invoice-footer {
            padding: 30px 35px;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 4px solid #111827;
        }

        .invoice-title h1 {
            margin: 0;
            font-size: 30px;
            font-weight: 800;
            color: #111827;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .invoice-title p {
            margin: 6px 0 0;
            font-size: 13px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .invoice-meta {
            text-align: right;
            font-size: 13px;
            color: #374151;
        }

        .invoice-meta strong {
            display: block;
            font-size: 18px;
            color: #111827;
            margin-bottom: 6px;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            color: #111827;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
            margin-bottom: 14px;
            letter-spacing: 0.6px;
        }

        .info-row {
            display: flex;
            gap: 20px;
            margin-bottom: 14px;
        }

        .info-box {
            flex: 1;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            padding: 14px 16px;
            min-height: 70px;
        }

        .label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 6px;
            letter-spacing: 0.4px;
        }

        .value {
            font-size: 14px;
            font-weight: 700;
            color: #111827;
            line-height: 1.5;
            word-break: break-word;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .invoice-table th,
        .invoice-table td {
            padding: 12px;
            border: 1px solid #e5e7eb;
            font-size: 14px;
            color: #111827;
            text-align: left;
            vertical-align: top;
        }

        .invoice-table th {
            background: #111827;
            color: #ffffff;
            font-size: 12px;
            text-transform: uppercase;
        }

        .color-line {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .color-badge {
            width: 18px;
            height: 18px;
            border: 1px solid #9ca3af;
            display: inline-block;
        }

        .note-box {
            border: 1px solid #d1d5db;
            background: #ffffff;
            padding: 14px 16px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.6;
            color: #111827;
        }

        .invoice-footer {
            padding: 20px 35px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-status {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            color: #374151;
            letter-spacing: 0.5px;
        }

        .verified {
            font-size: 13px;
            font-weight: 800;
            color: #047857;
            border: 1px solid #a7f3d0;
            background: #ecfdf5;
            padding: 8px 14px;
            border-radius: 30px;
        }

        @media print {
            body {
                background: #ffffff;
            }
            .invoice-wrapper {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-page">
        <div class="invoice-wrapper">
            <div class="invoice-header">
                <div class="invoice-title">
                    <h1>Invoice</h1>
                    <p>Airbrush Order</p>
                </div>

                <div class="invoice-meta">
                    <strong>Order #{{ $label['order_number'] }}</strong>
                    <div>{{ $label['created_at'] }}</div>
                </div>
            </div>

            <div class="invoice-body">
                <div class="section">
                    <div class="section-title">Customer Information</div>
                    <div class="info-row">
                        <div class="info-box">
                            <span class="label">Customer Name</span>
                            <div class="value">{{ $label['customer_name'] }}</div>
                        </div>
                        <div class="info-box">
                            <span class="label">Phone Number</span>
                            <div class="value">{{ $label['phone_number'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="section">
                    <div class="section-title">Order Details</div>
                    <table class="invoice-table">
                        <thead>
                            <tr>
                                <th style="width: 30%;">Product Type</th>
                                <th style="width: 25%;">Product Size</th>
                                <th style="width: 45%;">Design</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $label['product_type'] }}</td>
                                <td>{{ $label['product_size'] }}</td>
                                <td>{{ $label['design'] }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="section">
                    <div class="section-title">Colors</div>
                    <table class="invoice-table">
                        <thead>
                            <tr>
                                <th style="width: 50%;">Color 1</th>
                                <th style="width: 50%;">Color 2</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="color-line">
                                        <span class="color-badge" style="background-color: {{ strtolower($label['color_1']) }};"></span>
                                        {{ $label['color_1'] }}
                                    </div>
                                </td>
                                <td>
                                    <div class="color-line">
                                        <span class="color-badge" style="background-color: {{ strtolower($label['color_2']) }};"></span>
                                        {{ $label['color_2'] }}
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if($label['name_on_product'])
                    <div class="section">
                        <div class="section-title">Name On Product</div>
                        <div class="note-box">{{ $label['name_on_product'] }}</div>
                    </div>
                @endif

                @if($label['special_instructions'])
                    <div class="section">
                        <div class="section-title">Special Instructions</div>
                        <div class="note-box">{{ $label['special_instructions'] }}</div>
                    </div>
                @endif
            </div>

            <div class="invoice-footer">
                <div class="footer-status">Ready For Production</div>
                <div class="verified">✓ Verified & Ready</div>
            </div>
        </div>
    </div>
</body>
</html>
