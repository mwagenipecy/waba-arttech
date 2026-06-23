<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $created_by
 * @property string $title
 * @property string $message
 * @property bool $send_email
 * @property bool $send_sms
 * @property string $status
 */
class Promotion extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_SENDING = 'sending';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'created_by',
        'title',
        'message',
        'send_email',
        'send_sms',
        'status',
        'total_recipients',
        'emails_sent',
        'sms_sent',
        'emails_failed',
        'sms_failed',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'send_email' => 'boolean',
            'send_sms' => 'boolean',
            'sent_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(PromotionDelivery::class);
    }

    public function channelsLabel(): string
    {
        $channels = array_filter([
            $this->send_email ? 'Email' : null,
            $this->send_sms ? 'SMS' : null,
        ]);

        return $channels ? implode(' + ', $channels) : '—';
    }

    public function refreshCompletionStatus(): void
    {
        $pending = $this->deliveries()->where('status', PromotionDelivery::STATUS_PENDING)->count();

        if ($pending === 0) {
            $failed = $this->deliveries()->where('status', PromotionDelivery::STATUS_FAILED)->count();
            $sent = $this->deliveries()->where('status', PromotionDelivery::STATUS_SENT)->count();

            $this->update([
                'status' => $sent === 0 && $failed > 0
                    ? self::STATUS_FAILED
                    : self::STATUS_COMPLETED,
                'sent_at' => now(),
            ]);
        }
    }
}
