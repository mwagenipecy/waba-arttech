<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string|null $gender
 * @property Carbon $dob
 * @property string $phone
 * @property string $email
 * @property string|null $address
 * @property string|null $nationality
 * @property bool $has_id
 * @property string|null $id_number
 * @property string|null $experience
 * @property string|null $camera
 * @property string|null $professional_status
 * @property array|null $specialties
 * @property string|null $social_links
 * @property bool $prior_exhibition
 * @property string|null $prior_details
 * @property string $motivation
 * @property bool $consent
 */
class PhotographerRegistration extends Model
{
    public const DEADLINE = '2026-07-12';

    public const SPECIALTY_LABELS = [
        'landscape' => 'Landscape',
        'wildlife' => 'Wildlife',
        'culture' => 'Culture',
        'underwater' => 'Underwater',
        'street' => 'Street',
    ];

    protected $fillable = [
        'name',
        'gender',
        'dob',
        'phone',
        'email',
        'address',
        'nationality',
        'has_id',
        'id_number',
        'experience',
        'camera',
        'professional_status',
        'specialties',
        'social_links',
        'prior_exhibition',
        'prior_details',
        'motivation',
        'consent',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'has_id' => 'boolean',
            'prior_exhibition' => 'boolean',
            'consent' => 'boolean',
            'specialties' => 'array',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(PhotographerPhoto::class)->orderBy('sort_order');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->professional_status) {
            'professional' => 'Professional',
            'part-time' => 'Part-time',
            'amateur' => 'Amateur',
            default => '—',
        };
    }

    public function getGenderLabelAttribute(): string
    {
        return $this->gender ? ucfirst($this->gender) : '—';
    }

    public static function topSpecialty(): string
    {
        $counts = static::query()
            ->whereNotNull('specialties')
            ->pluck('specialties')
            ->flatten()
            ->countBy()
            ->sortDesc();

        $top = $counts->keys()->first();

        return $top ? (self::SPECIALTY_LABELS[$top] ?? ucfirst($top)) : '—';
    }
}
