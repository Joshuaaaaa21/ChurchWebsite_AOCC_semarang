<?php

namespace App\Models;

use App\Enums\EmailDeliveryStatus;
use App\Enums\RegistrationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberRegistration extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'church_origin',
        'member_status',
        'birth_info',
        'email',
        'phone',
        'status',
        'read_at',
        'read_by',
        'email_delivery_status',
        'email_sent_at',
        'email_retry_count',
        'email_error',
        'ip_address',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => RegistrationStatus::class,
            'email_delivery_status' => EmailDeliveryStatus::class,
            'read_at' => 'datetime',
            'email_sent_at' => 'datetime',
            'email_retry_count' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function readByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'read_by');
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
