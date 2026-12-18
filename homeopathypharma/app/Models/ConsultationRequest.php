<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ConsultationRequest extends Model
{
    protected $fillable = [
        'number', 'doctor_profile_id', 'user_id', 'patient_name', 'patient_phone',
        'patient_email', 'concern', 'preferred_window', 'fee_paise', 'payment_status',
        'paid_at', 'status', 'source', 'meeting_url', 'scheduled_at', 'admin_notes',
    ];

    /** @return list<string> */
    public static function bookingTimeSlots(): array
    {
        return ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00'];
    }

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(DoctorProfile::class, 'doctor_profile_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function formattedFee(): string
    {
        return '₹'.number_format($this->fee_paise / 100, 0);
    }

    public function formattedPaidAmount(): string
    {
        $amount = $this->payment?->amount_paise ?? $this->fee_paise;

        return '₹'.number_format($amount / 100, 0);
    }

    public function scopeForAccountUser($query, User $user)
    {
        return $query->where(function ($inner) use ($user) {
            $inner->where('user_id', $user->id);

            $digits = preg_replace('/\D+/', '', (string) $user->phone);
            if ($digits !== '' && strlen($digits) >= 10) {
                $last10 = substr($digits, -10);
                $inner->orWhere('patient_phone', $user->phone)
                    ->orWhere('patient_phone', 'like', '%'.$last10);
            }
        });
    }
}
