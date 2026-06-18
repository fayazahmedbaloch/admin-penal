@extends('layouts.admin')

@section('title', 'Order Receipt')
@section('page-title', 'Print Receipt - Order #' . $order->order_number)

@section('styles')
<style>
    .invoice-page {
        background: #f4f6f9;
        padding: 25px 0;
        min-height: 100vh;
    }

    .print-actions {
        /* max-width: 800px; */
        margin: 0 auto 15px auto;
        display: flex;
        gap: 10px;
        justify-content: center;
    }

    /* Receipt layout: ~80mm wide */
    .invoice-wrapper {
        width: 80mm;
        max-width: 80mm;
        margin: 0 auto;
        background: #ffffff;
        border: none;
        font-family: Arial, Helvetica, sans-serif;
        color: #1f2937;
        box-shadow: none;
    }

    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 10px 12px;
        border-bottom: none;
    }

    .invoice-title h1 {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: #111827;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .invoice-title p {
        margin: 4px 0 0 0;
        font-size: 10px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .invoice-meta {
        text-align: right;
        font-size: 11px;
        color: #374151;
    }

    .invoice-meta strong {
        display: block;
        font-size: 14px;
        color: #111827;
        margin-bottom: 4px;
    }

    .invoice-body {
        padding: 10px 12px;
    }

    .receipt-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }

    .receipt-card {
        width: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 26px;
        background: #ffffff;
        padding: 14px 16px;
        display: flex;
        justify-content: space-between;
    }

    .receipt-card-half {
        flex: 1;
        min-width: 60mm;
    }

    .label {
        display: block;
        font-size: 9px;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        margin-bottom: 6px;
        letter-spacing: 0.3px;
    }

    .value {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
        line-height: 1.4;
        word-break: break-word;
    }

    .color-line {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .color-badge {
        width: 18px;
        height: 18px;
        border: 1px solid #9ca3af;
        display: inline-block;
        border-radius: 4px;
    }

    .note-box {
        width: 100%;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        padding: 14px 16px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.6;
        color: #111827;
        border-radius: 26px;
    }

    .invoice-footer {
        padding: 10px 12px 18px 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
            border-top: 1px solid #e5e7eb;
        color: #374151;
        letter-spacing: 0.4px;
    }

    .verified {
        font-size: 11px;
        font-weight: 700;
        color: #047857;
        border: 1px solid #a7f3d0;
        background: #ecfdf5;
        padding: 6px 12px;
        border-radius: 999px;
    }

    @media print {
        @page {
            size: 80mm auto;
            margin: 4mm;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
        }

        body * {
            visibility: hidden !important;
        }

        #printInvoice,
        #printInvoice * {
            visibility: visible !important;
        }

        #printInvoice {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 80mm !important;
            max-width: 80mm !important;
            margin: 0 !important;
            box-shadow: none !important;
            border: 1px solid #111827 !important;
        }

        .no-print,
        .print-actions,
        header,
        nav,
        aside,
        footer,
        .sidebar,
        .navbar,
        .main-sidebar,
        .main-header,
        .content-header {
            display: none !important;
            visibility: hidden !important;
        }

        .invoice-page {
            background: #ffffff !important;
            padding: 0 !important;
            margin: 0 !important;
            min-height: auto !important;
        }

        .invoice-wrapper {
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        .invoice-header {
            padding: 8px 10px !important;
        }

        .invoice-body {
            padding: 8px 10px !important;
        }

        .invoice-footer {
            padding: 8px 10px !important;
        }

        .info-box {
            background: #ffffff !important;
        }

        .invoice-table th {
            background: #111827 !important;
            color: #ffffff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            font-size: 10px !important;
            padding: 6px !important;
        }

        .verified {
            background: #ecfdf5 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>
@endsection

@section('content')
<div class="invoice-page">

    <div class="no-print print-actions">
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Print Receipt
        </button>

        <a href="{{ route('admin.orders.label.download', $order) }}" class="btn btn-success">
            <i class="bi bi-download"></i> Download Receipt PDF
        </a>

        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
            Back to Order
        </a>
    </div>

    <div class="invoice-wrapper" id="printInvoice">

        <div class="invoice-header">
            <div class="invoice-title">
                <h1>Receipt</h1>
                <p>Airbrush Order</p>
            </div>

            <div class="invoice-meta">
                <strong>Receipt #{{ $label['order_number'] }}</strong>
                <div>{{ $label['created_at'] }}</div>
            </div>
        </div>

        <div class="invoice-body">

            <div class="section">
                <!-- <div class="section-title">Customer Information</div> -->

                <div class="receipt-row">
                    <div class="receipt-card receipt-card-half">
                        <span class="label">Contact Name</span>
                        <div class="value">{{ $label['customer_name'] }}</div>
                    </div>

                    <div class="receipt-card receipt-card-half">
                        <span class="label">Phone</span>
                        <div class="value">{{ $label['phone_number'] }}</div>
                    </div>
                </div>
            </div>

            <div class="section">
                <!-- <div class="section-title">Order Details</div> -->

                <div class="receipt-row">
                    <div class="receipt-card receipt-card-half">
                        <span class="label">Product</span>
                        <div class="value">{{ $label['product_type'] }}</div>
                    </div>

                    <div class="receipt-card receipt-card-half">
                        <span class="label">Size</span>
                        <div class="value">{{ $label['product_size'] }}</div>
                    </div>
                </div>

                @if(isset($label['price']))
                    <div class="receipt-card">
                        <span class="label">Price</span>
                        <div class="value">
                            @php
                                $symbols = ['PKR' => '₨', 'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'INR' => '₹'];
                                $symbol = $symbols[strtoupper($label['currency'] ?? '')] ?? strtoupper($label['currency']);
                            @endphp
                            {{ $symbol }}$ {{ number_format($label['price'], 2) }}
                        </div>
                    </div>
                @endif

                <div class="receipt-card">
                    <span class="label">Style</span>
                    <div class="value">{{ $label['design'] }}</div>
                </div>
            </div>

            <div class="section">
                <!-- <div class="section-title">Colors</div> -->

                <div class="receipt-row">
                    <div class="receipt-card receipt-card-half">
                        <span class="label">Color 1</span>
                        <div class="color-line">
                            <span class="color-badge" style="background-color: {{ strtolower($label['color_1']) }};"></span>
                            <span class="value">{{ $label['color_1'] }}</span>
                        </div>
                    </div>

                    <div class="receipt-card receipt-card-half">
                        <span class="label">Color 2</span>
                        <div class="color-line">
                            <span class="color-badge" style="background-color: {{ strtolower($label['color_2']) }};"></span>
                            <span class="value">{{ $label['color_2'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($label['name_on_product'] || $label['special_instructions'])
                <div class="section">
                    @if($label['name_on_product'])
                        <div class="receipt-card">
                            <span class="label">Name on Product</span>
                            <div class="value">{{ $label['name_on_product'] }}</div>
                        </div>
                    @endif

                    @if($label['special_instructions'])
                        <div class="receipt-card" style="margin-top: 10px;">
                            <span class="label">Special Requests</span>
                            <div class="value">{{ $label['special_instructions'] }}</div>
                        </div>
                    @endif
                </div>
            @endif

        </div>

        <!-- <div class="invoice-footer">
            <div class="footer-status">
                Ready For Production
            </div>

            <div class="verified">
                ✓ Verified & Ready
            </div>
        </div> -->

    </div>

    <div class="no-print print-actions" style="margin-top: 15px;">
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Print Receipt
        </button>

        <a href="{{ route('admin.orders.label.download', $order) }}" class="btn btn-success">
            <i class="bi bi-download"></i> Download Receipt PDF
        </a>
    </div>

</div>
@endsection