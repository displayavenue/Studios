<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerReview extends Model
{
    public const CATEGORY_PRODUCT = 'product';

    public const CATEGORY_CONSULTATION = 'consultation';

    public const CATEGORY_OVERALL = 'overall';

    public const STATUS_PENDING = 'pending';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'author_name', 'author_email', 'order_id', 'category', 'rating', 'body',
        'photo_media_id', 'doctor_profile_id', 'consultation_rating',
        'understanding_satisfaction', 'explanation_clarity', 'behaviour_communication',
        'consult_again', 'doctor_experience', 'recommend_doctor', 'display_preference',
        'is_anonymous', 'is_verified', 'status', 'published_at', 'reviewed_at',
        'reviewed_by', 'admin_note', 'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'consultation_rating' => 'integer',
            'is_anonymous' => 'boolean',
            'is_verified' => 'boolean',
            'published_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'photo_media_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(DoctorProfile::class, 'doctor_profile_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function displayName(): string
    {
        if ($this->is_anonymous || $this->display_preference === 'anonymous') {
            return 'Anonymous patient';
        }

        return (string) $this->author_name;
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            self::CATEGORY_PRODUCT => 'Product',
            self::CATEGORY_CONSULTATION => 'Consultation',
            self::CATEGORY_OVERALL => 'Service',
            default => 'Experience',
        };
    }

    public function filterKey(): string
    {
        return match ($this->category) {
            self::CATEGORY_PRODUCT => 'products',
            self::CATEGORY_CONSULTATION => 'consultations',
            self::CATEGORY_OVERALL => 'service',
            default => 'all',
        };
    }

    public static function categoryFromFilter(?string $filter): ?string
    {
        return match ($filter) {
            'products' => self::CATEGORY_PRODUCT,
            'consultations' => self::CATEGORY_CONSULTATION,
            'service' => self::CATEGORY_OVERALL,
            default => null,
        };
    }

    /** @return list<string> */
    public static function categoryOptions(): array
    {
        return [
            self::CATEGORY_PRODUCT => 'Product',
            self::CATEGORY_CONSULTATION => 'Consultation',
            self::CATEGORY_OVERALL => 'Overall experience',
        ];
    }
}
