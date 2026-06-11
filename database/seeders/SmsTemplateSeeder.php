<?php

namespace Database\Seeders;

use App\Models\SmsTemplate;
use Illuminate\Database\Seeder;

class SmsTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'event_key' => 'order_received',
                'title' => 'Order Received',
                'message' => 'Hi {customer_name}, your custom airbrush order #{order_number} has been received. We will notify you when it is ready.',
                'is_active' => true,
            ],
            [
                'event_key' => 'ready_for_pickup',
                'title' => 'Ready for Pickup',
                'message' => 'Hi {customer_name}, your custom airbrush order #{order_number} is ready for pickup.',
                'is_active' => true,
            ],
            [
                'event_key' => 'thank_you',
                'title' => 'Thank You',
                'message' => 'Thank you {customer_name} for your order #{order_number}. We appreciate your business!',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            SmsTemplate::create($template);
        }
    }
}
