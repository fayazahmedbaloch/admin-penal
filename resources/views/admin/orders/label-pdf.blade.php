<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }}</title>

    <style>
        @page {
            margin: 18px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background: #ffffff;
            font-size: 13px;
        }

        .invoice-page {
            width: 100%;
            padding: 0;
            margin: 0;
        }

        .invoice-wrapper {
            width: 100%;
            background: #ffffff;
            border: 1px solid #111827;
            color: #111827;
            overflow: hidden;
        }

        .invoice-header {
            width: 100%;
            border-bottom: 4px solid #111827;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .header-left {
            width: 62%;
            vertical-align: top;
            text-align: left;
            padding: 34px 30px 34px 50px;
        }

        .header-right {
            width: 38%;
            vertical-align: top;
            text-align: right;
            padding: 40px 35px 34px 10px;
            overflow: hidden;
        }

        .invoice-title h1 {
            margin: 0;
            padding: 0;
            font-size: 30px;
            font-weight: bold;
            color: #111827;
            letter-spacing: 1px;
            text-transform: uppercase;
            line-height: 1.1;
        }

        .invoice-title p {
            margin: 8px 0 0 0;
            padding: 0;
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .invoice-meta {
            width: 100%;
            overflow: hidden;
        }

        .invoice-meta strong {
            display: block;
            font-size: 16px;
            color: #111827;
            margin-bottom: 6px;
            font-weight: bold;
            line-height: 1.3;
            word-break: break-all;
            overflow-wrap: break-word;
        }

        .invoice-meta div {
            font-size: 11px;
            color: #374151;
            line-height: 1.4;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .invoice-body {
            padding: 28px 50px 24px 50px;
        }

        .section {
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #111827;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
            margin-bottom: 14px;
            letter-spacing: 0.6px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .info-table td {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }

        .info-table td:first-child {
            padding-right: 10px;
        }

        .info-table td:last-child {
            padding-left: 10px;
        }

        .info-box {
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            padding: 14px 16px;
            min-height: 58px;
        }

        .label {
            display: block;
            font-size: 10px;
            font-weight: bold;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 6px;
            letter-spacing: 0.4px;
        }

        .value {
            font-size: 13px;
            font-weight: bold;
            color: #111827;
            line-height: 1.5;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            table-layout: fixed;
        }

        .invoice-table th {
            background: #111827;
            color: #ffffff;
            font-size: 11px;
            text-transform: uppercase;
            padding: 11px 12px;
            text-align: left;
            border: 1px solid #111827;
            font-weight: bold;
        }

        .invoice-table td {
            padding: 12px;
            border: 1px solid #e5e7eb;
            font-size: 13px;
            font-weight: bold;
            color: #111827;
            text-align: left;
            vertical-align: top;
            line-height: 1.5;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .color-badge {
            width: 16px;
            height: 16px;
            border: 1px solid #9ca3af;
            display: inline-block;
            vertical-align: middle;
            margin-right: 8px;
        }

        .note-box {
            border: 1px solid #d1d5db;
            background: #ffffff;
            padding: 14px 16px;
            font-size: 13px;
            font-weight: bold;
            line-height: 1.6;
            color: #111827;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .invoice-footer {
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
            padding: 18px 50px;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .footer-left {
            width: 50%;
            text-align: left;
            vertical-align: middle;
        }

        .footer-right {
            width: 50%;
            text-align: right;
            vertical-align: middle;
        }

        .footer-status {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            color: #374151;
            letter-spacing: 0.5px;
        }

        .verified {
            display: inline-block;
            font-size: 12px;
            font-weight: bold;
            color: #047857;
            border: 1px solid #a7f3d0;
            background: #ecfdf5;
            padding: 8px 14px;
        }
    </style>
</head>

<body>
    <div class="invoice-page">
        <div class="invoice-wrapper">

            <div class="invoice-header">
                <table class="header-table">
                    <tr>
                        <td class="header-left">
                            <div class="invoice-title">
                                <h1>Invoice</h1>
                                <p>Airbrush Order</p>
                            </div>
                        </td>

                        <td class="header-right">
                            <div class="invoice-meta">
                                <strong>Order #{{ $label['order_number'] }}</strong>
                                <div>{{ $label['created_at'] }}</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="invoice-body">

                <div class="section">
                    <div class="section-title">Customer Information</div>

                    <table class="info-table">
                        <tr>
                            <td>
                                <div class="info-box">
                                    <span class="label">Customer Name</span>
                                    <div class="value">{{ $label['customer_name'] }}</div>
                                </div>
                            </td>

                            <td>
                                <div class="info-box">
                                    <span class="label">Phone Number</span>
                                    <div class="value">{{ $label['phone_number'] }}</div>
                                </div>
                            </td>
                        </tr>
                    </table>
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
                                    <span class="color-badge" style="background-color: {{ strtolower($label['color_1']) }};"></span>
                                    {{ $label['color_1'] }}
                                </td>

                                <td>
                                    <span class="color-badge" style="background-color: {{ strtolower($label['color_2']) }};"></span>
                                    {{ $label['color_2'] }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if(!empty($label['name_on_product']))
                    <div class="section">
                        <div class="section-title">Name On Product</div>

                        <div class="note-box">
                            {{ $label['name_on_product'] }}
                        </div>
                    </div>
                @endif

                @if(!empty($label['special_instructions']))
                    <div class="section">
                        <div class="section-title">Special Instructions</div>

                        <div class="note-box">
                            {{ $label['special_instructions'] }}
                        </div>
                    </div>
                @endif

            </div>

            <div class="invoice-footer">
                <table class="footer-table">
                    <tr>
                        <td class="footer-left">
                            <div class="footer-status">Ready For Production</div>
                        </td>

                        <td class="footer-right">
                            <div class="verified">✓ Verified & Ready</div>
                        </td>
                    </tr>
                </table>
            </div>

        </div>
    </div>
</body>
</html>