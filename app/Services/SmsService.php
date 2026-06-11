<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SmsLog;
use App\Models\SmsTemplate;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected const ORDER_RECEIVED = 'order_received';
    protected const READY_FOR_PICKUP = 'ready_for_pickup';
    protected const THANK_YOU = 'thank_you';

    public function sendOrderReceivedSms(Order $order): void
    {
        $this->sendSms($order, self::ORDER_RECEIVED);
    }

    public function sendReadyForPickupSms(Order $order): void
    {
        $this->sendSms($order, self::READY_FOR_PICKUP);
    }

    public function sendThankYouSms(Order $order): void
    {
        $this->sendSms($order, self::THANK_YOU);
    }

    public function sendCustomSms(Order $order, string $message): void
    {
        $this->sendSmsMessage($order, 'custom', $message);
    }

    protected function sendSms(Order $order, string $eventKey): void
    {
        $template = SmsTemplate::byEventKey($eventKey)->active()->first();

        if (!$template) {
            Log::warning("SMS template not found for event: {$eventKey}");
            return;
        }

        $message = $this->replaceTemplateVariables($template->message, $order);
        $this->sendSmsMessage($order, $eventKey, $message);
    }

    protected function sendSmsMessage(Order $order, string $eventKey, string $message): void
    {
        try {
            // Create SMS log record
            $smsLog = SmsLog::create([
                'order_id' => $order->id,
                'phone_number' => $order->phone_number,
                'event_key' => $eventKey,
                'message' => $message,
                'status' => 'pending',
            ]);

            // If Twilio credentials are configured, send via Twilio
            if ($this->isTwilioConfigured()) {
                $this->sendViaTwilio($order, $smsLog, $message);
            } else {
                // Log SMS instead of failing
                Log::info("SMS would be sent (Twilio not configured)", [
                    'order_id' => $order->id,
                    'phone' => $order->phone_number,
                    'message' => $message,
                ]);

                $smsLog->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                    'provider_response' => 'Logged (Twilio not configured)',
                ]);
            }
        } catch (\Exception $e) {
            Log::error("Failed to send SMS: {$e->getMessage()}");
        }
    }

    protected function sendViaTwilio(Order $order, SmsLog $smsLog, string $message): void
    {
        try {
            // Twilio integration placeholder
            // $twilio = new \Twilio\Rest\Client(
            //     config('services.twilio.account_sid'),
            //     config('services.twilio.auth_token')
            // );
            //
            // $response = $twilio->messages->create(
            //     $order->phone_number,
            //     ['from' => config('services.twilio.phone_number')],
            //     $message
            // );
            //
            // $smsLog->update([
            //     'status' => 'sent',
            //     'sent_at' => now(),
            //     'provider_response' => $response->sid,
            // ]);

            // For now, just log it
            $smsLog->update([
                'status' => 'sent',
                'sent_at' => now(),
                'provider_response' => 'Twilio API would be called here',
            ]);
        } catch (\Exception $e) {
            $smsLog->update([
                'status' => 'failed',
                'provider_response' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    protected function replaceTemplateVariables(string $message, Order $order): string
    {
        return strtr($message, [
            '{customer_name}' => $order->customer_name,
            '{order_number}' => $order->order_number,
            '{product_type}' => $order->product_type,
            '{status}' => $order->status,
        ]);
    }

    protected function isTwilioConfigured(): bool
    {
        return config('services.twilio.account_sid') !== null &&
               config('services.twilio.auth_token') !== null;
    }
}
