<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $photographer_registration_id
 * @property string $path
 * @property int $sort_order
 */
class PhotographerPhoto extends Model
{
    protected $fillable = [
        'photographer_registration_id',
        'path',
        'sort_order',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(PhotographerRegistration::class, 'photographer_registration_id');
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
