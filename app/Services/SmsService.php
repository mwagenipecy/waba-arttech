<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SmsService
{
    public function send(string $to, string $message): void
    {
        $to = $this->normalizePhone($to);

        match (config('sms.driver')) {
            'twilio' => $this->sendViaTwilio($to, $message),
            default => $this->logMessage($to, $message),
        };
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '255')) {
            return '+'.$digits;
        }

        if (str_starts_with($digits, '0')) {
            return '+255'.substr($digits, 1);
        }

        return $phone;
    }

    private function logMessage(string $to, string $message): void
    {
        Log::info('SMS promotion', [
            'to' => $to,
            'message' => $message,
        ]);
    }

    private function sendViaTwilio(string $to, string $message): void
    {
        $sid = config('sms.twilio.sid');
        $token = config('sms.twilio.token');
        $from = config('sms.twilio.from');

        if (! $sid || ! $token || ! $from) {
            throw new RuntimeException('Twilio is not configured. Set TWILIO_SID, TWILIO_AUTH_TOKEN, and TWILIO_FROM.');
        }

        $response = Http::withBasicAuth($sid, $token)
            ->asForm()
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'From' => $from,
                'To' => $to,
                'Body' => $message,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException($response->json('message') ?? 'SMS delivery failed.');
        }
    }
}
