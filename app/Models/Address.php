<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'name',
        'phone',
        'street',
        'street_line_2',
        'city',
        'state',
        'zip_code',
        'country',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFullAddress(): string
    {
        $parts = [$this->street];
        if ($this->street_line_2) {
            $parts[] = $this->street_line_2;
        }
        $parts[] = $this->city . ', ' . $this->state . ' ' . $this->zip_code;
        $parts[] = $this->country;

        return implode(', ', $parts);
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone,
            'street' => $this->street,
            'street_line_2' => $this->street_line_2,
            'city' => $this->city,
            'state' => $this->state,
            'zip_code' => $this->zip_code,
            'country' => $this->country,
        ];
    }
}
