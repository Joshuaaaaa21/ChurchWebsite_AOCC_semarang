<?php

namespace App\Models;

use App\Enums\ContactCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContactPerson extends Model
{
    use HasFactory;

    protected $table = 'contact_persons';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'role_label',
        'whatsapp_number',
        'whatsapp_url',
        'category',
        'display_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => ContactCategory::class,
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<ContactPerson>  $query
     * @return Builder<ContactPerson>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('display_order')->orderBy('id');
    }

    /**
     * @return HasMany<Event, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'contact_person_id');
    }

    public function resolvedWhatsappUrl(): string
    {
        if (! empty($this->whatsapp_url)) {
            return $this->whatsapp_url;
        }

        $digits = preg_replace('/\D+/', '', $this->whatsapp_number) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }
}
