<?php

namespace App\Jobs;

use App\Mail\PromotionMail;
use App\Models\Promotion;
use App\Models\PromotionDelivery;
use App\Services\SmsService;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendPromotionDelivery
{
    use Dispatchable;

    public function __construct(
        public PromotionDelivery $delivery,
    ) {}

    public function handle(SmsService $sms): void
    {
        $delivery = $this->delivery->loadMissing(['promotion', 'registration']);
        $promotion = $delivery->promotion;
        $registration = $delivery->registration;

        try {
            if ($delivery->channel === PromotionDelivery::CHANNEL_EMAIL) {
                Mail::to($delivery->recipient)->send(
                    new PromotionMail($promotion, $registration->name),
                );
            } else {
                $smsBody = $promotion->title."\n\n".$promotion->message;
                $sms->send($delivery->recipient, $smsBody);
            }

            $delivery->update([
                'status' => PromotionDelivery::STATUS_SENT,
                'sent_at' => now(),
                'error_message' => null,
            ]);

            $this->incrementCounter($promotion, $delivery->channel, failed: false);
        } catch (Throwable $e) {
            $delivery->update([
                'status' => PromotionDelivery::STATUS_FAILED,
                'error_message' => $e->getMessage(),
            ]);

            $this->incrementCounter($promotion, $delivery->channel, failed: true);
        }

        $promotion->refreshCompletionStatus();
    }

    private function incrementCounter(Promotion $promotion, string $channel, bool $failed): void
    {
        if ($channel === PromotionDelivery::CHANNEL_EMAIL) {
            $promotion->increment($failed ? 'emails_failed' : 'emails_sent');
        } else {
            $promotion->increment($failed ? 'sms_failed' : 'sms_sent');
        }
    }
}
