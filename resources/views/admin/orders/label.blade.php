@extends('layouts.admin')

@section('title', 'Order Invoice')
@section('page-title', 'Print Invoice - Order #' . $order->order_number)

@section('styles')
<style>
    .invoice-page {
        background: #f4f6f9;
        padding: 25px 0;
        min-height: 100vh;
    }

    .print-actions {
        max-width: 800px;
        margin: 0 auto 15px auto;
        display: flex;
        gap: 10px;
    }

    .invoice-wrapper {
        max-width: 800px;
        margin: 0 auto;
        background: #ffffff;
        border: 1px solid #dcdfe4;
        font-family: Arial, Helvetica, sans-serif;
        color: #1f2937;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 30px 35px;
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
        margin: 6px 0 0 0;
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

    .invoice-body {
        padding: 30px 35px;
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

    .invoice-table th {
        background: #111827;
        color: #ffffff;
        font-size: 12px;
        text-transform: uppercase;
        padding: 12px;
        text-align: left;
        border: 1px solid #111827;
    }

    .invoice-table td {
        padding: 13px 12px;
        border: 1px solid #e5e7eb;
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        vertical-align: top;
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
        @page {
            size: A4;
            margin: 10mm;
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
            width: 100% !important;
            max-width: 100% !important;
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
            padding: 22px 25px !important;
        }

        .invoice-body {
            padding: 22px 25px !important;
        }

        .invoice-footer {
            padding: 18px 25px !important;
        }

        .info-box {
            background: #ffffff !important;
        }

        .invoice-table th {
            background: #111827 !important;
            color: #ffffff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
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
            <i class="bi bi-printer"></i> Print Invoice
        </button>

        <a href="{{ route('admin.orders.label.download', $order) }}" class="btn btn-success">
            <i class="bi bi-download"></i> Download PDF
        </a>

        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
            Back to Order
        </a>
    </div>

    <div class="invoice-wrapper" id="printInvoice">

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

                    <div class="note-box">
                        {{ $label['name_on_product'] }}
                    </div>
                </div>
            @endif

            @if($label['special_instructions'])
                <div class="section">
                    <div class="section-title">Special Instructions</div>

                    <div class="note-box">
                        {{ $label['special_instructions'] }}
                    </div>
                </div>
            @endif

        </div>

        <div class="invoice-footer">
            <div class="footer-status">
                Ready For Production
            </div>

            <div class="verified">
                ✓ Verified & Ready
            </div>
        </div>

    </div>

    <div class="no-print print-actions" style="margin-top: 15px;">
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Print Invoice
        </button>

        <a href="{{ route('admin.orders.label.download', $order) }}" class="btn btn-success">
            <i class="bi bi-download"></i> Download PDF
        </a>
    </div>

</div>
@endsection