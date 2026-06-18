<?php

namespace App\Services;

use App\Models\Order;

class LabelPrintService
{
    public function generateLabel(Order $order): array
    {
        return [
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'phone_number' => $order->phone_number,
            'product_type' => $order->product_type,
            'product_size' => $order->product_size,
            'design' => $order->design?->title ?? 'N/A',
            'price' => $order->price,
            'currency' => $order->currency,
            'color_1' => $order->color_1,
            'color_2' => $order->color_2,
            'name_on_product' => $order->name_on_product ?? '',
            'special_instructions' => $order->special_instructions ?? '',
            'created_at' => $order->created_at->format('Y-m-d H:i'),
        ];
    }

    // Placeholder for Zebra printer integration
    public function printToZebraPrinter(Order $order, string $printerName): bool
    {
        // This would integrate with Zebra printer API
        // For now, just return true as placeholder
        return true;
    }

    // Get thermal printer friendly format
    public function getThermalFormat(Order $order): string
    {
        $label = $this->generateLabel($order);

        return <<<LABEL
╔════════════════════════════╗
║      AIRBRUSH ORDER        ║
║          LABEL             ║
╚════════════════════════════╝

Order #: {$label['order_number']}
Date: {$label['created_at']}

Customer: {$label['customer_name']}
Phone: {$label['phone_number']}

━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Product: {$label['product_type']}
Size: {$label['product_size']}
Design: {$label['design']}

Colors:
  ■ {$label['color_1']}
  ■ {$label['color_2']}

Name: {$label['name_on_product']}

Special Instructions:
{$label['special_instructions']}

━━━━━━━━━━━━━━━━━━━━━━━━━━━━
        READY TO PRINT
LABEL;
    }
}
