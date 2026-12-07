<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lawyer extends Model
{
    protected $table = 'lawyers';

    protected $fillable = [
        'name',
        'phone',
        'specialization',
        'license_number',
        'address',
        'email',
        'degree',
        'profile_image',
        'national_id_image',
        'bar_card_image',
        'bio',
    ];

    public function cases(): BelongsToMany
    {
        return $this->belongsToMany(LegalCase::class, 'lawyerscases', 'lawyer_id', 'case_id')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function leadCases(): HasMany
    {
        return $this->hasMany(LegalCase::class, 'lawyer_id');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'lawyer_id');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('email', 'like', "%{$term}%")
              ->orWhere('phone', 'like', "%{$term}%")
              ->orWhere('specialization', 'like', "%{$term}%")
              ->orWhere('license_number', 'like', "%{$term}%");

            if (ctype_digit($term)) {
                $q->orWhere('id', (int) $term);
            }
        });
    }

    public function scopeByDegree($query, string $degree)
    {
        return $query->where('degree', $degree);
    }

    public function getInitialAttribute(): string
    {
        return mb_substr((string) $this->name, 0, 1) ?: '؟';
    }

    public function getDegreeLabelAttribute(): string
    {
        return str_replace('_', ' ', (string) $this->degree);
    }
}
