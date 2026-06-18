<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Receipt #{{ $order->order_number }}</title>

    <style>
        @page {
            size: 80mm auto;
            margin: 0;
        }

        html {
            width: 80mm;
            height: auto;
        }

        * {
            box-sizing: border-box;
        }

        body {
            width: 80mm;
            height: auto;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background: #f3f4f6;
            font-size: 13px;
        }

        .invoice-page {
            width: 80mm;
            height: auto;
            padding: 0;
            margin: 0;
            background: #f3f4f6;
        }

        .invoice-wrapper {
            width: 70mm;
            height: auto;
            background: #f3f4f6;
            border: none;
            color: #111827;
            margin: 0;
        }

        /* Top green strip */
        .top-strip {
            width: 100%;
            height: 5px;
            background: #34d399;
        }

        .invoice-header {
            width: 100%;
            background: #f3f4f6;
            padding: 14px 14px 10px 14px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .header-left {
            width: 40%;
            vertical-align: top;
            text-align: left;
            padding: 0;
        }

        .header-right {
            width: 50%;
            vertical-align: top;
            text-align: right;
            padding: 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
            margin-right: 10px;
        }

        .invoice-title h1 {
            margin: 0;
            padding: 0;
            font-size: 14px;
            font-weight: 800;
            color: #111827;
            letter-spacing: 0.1px;
            line-height: 1.1;
        }

        .invoice-title p {
            margin: 4px 0 0 0;
            padding: 0;
            font-size: 9px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 600;
        }

        .invoice-meta strong {
            display: block;
            font-size: 10px;
            color: #111827;
            margin-bottom: 4px;
            font-weight: 700;
            line-height: 1.3;
        }

        .invoice-meta div {
            font-size: 11px;
            color: #6b7280;
            line-height: 1.4;
        }

        .invoice-body {
            padding: 4px 14px 10px 14px;
        }

        /* Spacer row between cards */
        .card-spacer {
            height: 12px;
            line-height: 12px;
            font-size: 0;
        }

        /* Card replaces flexbox .receipt-card - full pill shape */
        .card-table {
             width: 70mm;
            border: 1px solid #e5e7eb;
            border-radius: 999px;
            background: #ffffff;
            /* border-collapse: collapse; */
        }

        .card-table td {
            padding: 13px 18px;
            vertical-align: middle;
        }

        .card-table .td-label {
            text-align: left;
            white-space: nowrap;
            width: 1%;
        }

        .card-table .td-value {
            text-align: right;
        }

        /* Row table for 2 cards side by side */
        .row-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            table-layout: fixed;
        }

        .row-table td {
            vertical-align: top;
            padding: 0;
            width: 50%;
        }

        /* Stacked label+value inside a half card */
        .stack-label {
            display: block;
            font-size: 9px;
            font-weight: 700;
            color: #9ca3af;
            text-transform: uppercase;
            margin-bottom: 5px;
            letter-spacing: 0.3px;
        }

        .stack-value {
            font-size: 13px;
            font-weight: 700;
            color: #111827;
            line-height: 1.3;
        }

        .label {
            display: block;
            font-size: 9px;
            font-weight: 700;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .value {
            font-size: 13px;
            font-weight: 700;
            color: #111827;
            line-height: 1.3;
        }

        /* Color line replaces flexbox .color-line */
        .color-table {
            border-collapse: collapse;
        }

        .color-table td {
            vertical-align: middle;
            padding: 0;
        }

        .color-badge {
            width: 16px;
            height: 16px;
            border: 1px solid #9ca3af;
            border-radius: 4px;
            font-size: 0;
            line-height: 0;
        }

        .color-spacer {
            width: 8px;
            font-size: 0;
        }

        .invoice-footer {
            padding: 10px 14px 16px 14px;
            border-top: 1px solid #e5e7eb;
        }

        .footer-table {
            width: 70mm;
            border-collapse: collapse;
        }

        .footer-left {
            text-align: left;
            vertical-align: middle;
            width: 55%;
        }

        .footer-right {
            text-align: right;
            vertical-align: middle;
            width: 45%;
        }

        .footer-status {
            font-size: 15px;
            font-weight: 600;
            color: #374151;
            line-height: 1.3;
        }

        .verified {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            color: #047857;
            border: 1px solid #a7f3d0;
            background: #ecfdf5;
            padding: 8px 16px;
            border-radius: 999px;
            line-height: 1.4;
            text-align: center;
        }

        /* Bottom green strip */
        .bottom-strip {
            width: 100%;
            height: 5px;
            background: #34d399;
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
                                <h1>RECEIPT</h1>
                                <p>Airbrush Order</p>
                            </div>
                        </td>

                        <td class="header-right">
                            <div class="invoice-meta">
                                <strong>Receipt #{{ $label['order_number'] }}</strong>
                                <div>{{ $label['created_at'] }}</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="invoice-body">

                <!-- Contact Name -->
                <table class="card-table">
                    <tr>
                        <td class="td-label">
                            <span class="label">Contact Name</span>
                        </td>
                        <td class="td-value">
                            <span class="value">{{ $label['customer_name'] }}</span>
                        </td>
                    </tr>
                </table>
                <div class="card-spacer">&nbsp;</div>

                <!-- Phone -->
                <table class="card-table">
                    <tr>
                        <td class="td-label">
                            <span class="label">Phone</span>
                        </td>
                        <td class="td-value">
                            <span class="value">{{ $label['phone_number'] }}</span>
                        </td>
                    </tr>
                </table>
                <div class="card-spacer">&nbsp;</div>

                <!-- Product -->
                <table class="card-table">
                    <tr>
                        <td class="td-label">
                            <span class="label">Product</span>
                        </td>
                        <td class="td-value">
                            <span class="value">{{ $label['product_type'] }}</span>
                        </td>
                    </tr>
                </table>
                <div class="card-spacer">&nbsp;</div>

                <!-- Size -->
                <table class="card-table">
                    <tr>
                        <td class="td-label">
                            <span class="label">Size</span>
                        </td>
                        <td class="td-value">
                            <span class="value">{{ $label['product_size'] }}</span>
                        </td>
                    </tr>
                </table>
                <div class="card-spacer">&nbsp;</div>

                @if(isset($label['price']))
                    <table class="card-table">
                        <tr>
                            <td class="td-label">
                                <span class="label">Price</span>
                            </td>
                            <td class="td-value">
                                @php
                                    $symbols = ['PKR' => '₨', 'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'INR' => '₹'];
                                    $symbol = $symbols[strtoupper($label['currency'] ?? '')] ?? strtoupper($label['currency']);
                                @endphp
                                <span class="value">{{ $symbol }} ${{ number_format($label['price'], 2) }}</span>
                            </td>
                        </tr>
                    </table>
                    <div class="card-spacer">&nbsp;</div>
                @endif

                <!-- Style -->
                <table class="card-table">
                    <tr>
                        <td class="td-label">
                            <span class="label">Style</span>
                        </td>
                        <td class="td-value">
                            <span class="value">{{ $label['design'] }}</span>
                        </td>
                    </tr>
                </table>
                <div class="card-spacer">&nbsp;</div>

                <!-- Color 1 -->
                <table class="card-table">
                    <tr>
                        <td class="td-label">
                            <span class="label">Color 1</span>
                        </td>
                        <td class="td-value">
                            <table class="color-table" style="margin-left:auto;">
                                <tr>
                                    <td>
                                        <div class="color-badge" style="background-color: {{ strtolower($label['color_1']) }};">&nbsp;</div>
                                    </td>
                                    <td class="color-spacer"></td>
                                    <td>
                                        <span class="value">{{ $label['color_1'] }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <div class="card-spacer">&nbsp;</div>

                <!-- Color 2 -->
                <table class="card-table">
                    <tr>
                        <td class="td-label">
                            <span class="label">Color 2</span>
                        </td>
                        <td class="td-value">
                            <table class="color-table" style="margin-left:auto;">
                                <tr>
                                    <td>
                                        <div class="color-badge" style="background-color: {{ strtolower($label['color_2']) }};">&nbsp;</div>
                                    </td>
                                    <td class="color-spacer"></td>
                                    <td>
                                        <span class="value">{{ $label['color_2'] }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                @if(!empty($label['name_on_product']))
                    <div class="card-spacer">&nbsp;</div>
                    <table class="card-table">
                        <tr>
                            <td class="td-label">
                                <span class="label">Name on Product</span>
                            </td>
                            <td class="td-value">
                                <span class="value">{{ $label['name_on_product'] }}</span>
                            </td>
                        </tr>
                    </table>
                @endif

                @if(!empty($label['special_instructions']))
                    <div class="card-spacer">&nbsp;</div>
                    <table class="card-table">
                        <tr>
                            <td class="td-label">
                                <span class="label">Special Requests</span>
                            </td>
                            <td class="td-value">
                                <span class="value">{{ $label['special_instructions'] }}</span>
                            </td>
                        </tr>
                    </table>
                @endif

            </div>

            <!-- <div class="invoice-footer">
                <table class="footer-table">
                    <tr>
                        <td class="footer-left">
                            <div class="footer-status">Ready For<br>Production</div>
                        </td>

                        <td class="footer-right">
                            <div class="verified">&#10003; Verified &amp;<br>Ready</div>
                        </td>
                    </tr>
                </table>
            </div> -->


        </div>
    </div>
</body>
</html>