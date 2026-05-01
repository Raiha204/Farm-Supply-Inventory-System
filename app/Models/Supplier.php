<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'phone_number',
        'address',
    ];

    public function getFullNameAttribute(): string
    {
        $name = collect([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
        ])->filter()->implode(' ');

        return $name !== '' ? $name : (string) ($this->attributes['name'] ?? '');
    }

    public function getNameAttribute(?string $value): string
    {
        return $this->full_name ?: (string) $value;
    }

    public function getContactAttribute(?string $value): string
    {
        return $this->phone_number ?: (string) $value;
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
