@extends('layouts.admin')

@section('title', 'Order Label')
@section('page-title', 'Print Label - Order #' . $order->order_number)

@section('styles')
<style>
    @media print {
        body, html {
            margin: 0;
            padding: 0;
        }
        .no-print {
            display: none !important;
        }
        .label-container {
            padding: 0;
            max-width: 100%;
        }
    }

    .label-container {
        max-width: 600px;
        background: white;
        padding: 40px;
        border: 2px solid #333;
        font-family: Arial, sans-serif;
        margin: 20px auto;
    }

    .label-header {
        text-align: center;
        border-bottom: 3px solid #333;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .label-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: bold;
    }

    .label-section {
        margin-bottom: 20px;
    }

    .label-section h3 {
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
        margin: 10px 0 5px 0;
        color: #333;
    }

    .label-section p {
        margin: 5px 0;
        font-size: 13px;
    }

    .label-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .label-col {
        flex: 1;
    }

    .label-col:nth-child(2) {
        margin-left: 20px;
    }

    .label-footer {
        border-top: 2px solid #333;
        padding-top: 15px;
        text-align: center;
        margin-top: 30px;
    }

    .color-badge {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 1px solid #999;
        margin-right: 5px;
        vertical-align: middle;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="no-print mb-3">
        <button class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Print Label
        </button>
        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">Back to Order</a>
    </div>

    <div class="label-container">
        <div class="label-header">
            <h1>📦 AIRBRUSH ORDER</h1>
            <div style="font-size: 18px; font-weight: bold; margin-top: 5px;">Order #{{ $label['order_number'] }}</div>
            <div style="font-size: 12px; color: #666;">{{ $label['created_at'] }}</div>
        </div>

        <div class="label-section">
            <h3>CUSTOMER INFORMATION</h3>
            <p><strong>Name:</strong> {{ $label['customer_name'] }}</p>
            <p><strong>Phone:</strong> {{ $label['phone_number'] }}</p>
        </div>

        <div style="border: 1px solid #ccc; padding: 15px; margin: 20px 0;">
            <div class="label-row">
                <div class="label-col">
                    <h3>PRODUCT</h3>
                    <p>{{ $label['product_type'] }} - {{ $label['product_size'] }}</p>
                </div>
                <div class="label-col">
                    <h3>DESIGN</h3>
                    <p>{{ $label['design'] }}</p>
                </div>
            </div>
        </div>

        <div class="label-section">
            <h3>COLORS</h3>
            <p>
                <span class="color-badge" style="background-color: {{ strtolower($label['color_1']) }};"></span>
                <strong>Color 1:</strong> {{ $label['color_1'] }}
            </p>
            <p>
                <span class="color-badge" style="background-color: {{ strtolower($label['color_2']) }};"></span>
                <strong>Color 2:</strong> {{ $label['color_2'] }}
            </p>
        </div>

        @if($label['name_on_product'])
        <div class="label-section">
            <h3>NAME ON PRODUCT</h3>
            <p style="font-size: 16px; font-weight: bold;">{{ $label['name_on_product'] }}</p>
        </div>
        @endif

        @if($label['special_instructions'])
        <div class="label-section">
            <h3>SPECIAL INSTRUCTIONS</h3>
            <p>{{ $label['special_instructions'] }}</p>
        </div>
        @endif

        <div class="label-footer">
            <div style="font-size: 11px; color: #666; margin-bottom: 10px;">
                READY FOR PRODUCTION
            </div>
            <div style="font-size: 12px; font-weight: bold;">
                ✓ Verified & Ready
            </div>
        </div>
    </div>

    <div class="no-print mt-3">
        <button class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Print Label
        </button>
    </div>
</div>
@endsection
