<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';

    protected $fillable = [
        'name',
        'type',
        'status',
        'first_contact_date',
        'address',
        'email',
        'phone',
        'nid',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'first_contact_date' => 'date',
        ];
    }

    public function cases()
    {
        return $this->belongsToMany(LegalCase::class, 'client_case', 'client_id', 'case_id')
            ->withTimestamps();
    }

    public function user()
    {
        return $this->hasOne(User::class, 'client_id');
    }

    public function payments()
    {
        return $this->hasMany(ClientPayment::class, 'client_id');
    }

    public function documentRequests()
    {
        return $this->hasMany(DocumentRequest::class, 'client_id');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('phone', 'like', "%{$term}%")
              ->orWhere('email', 'like', "%{$term}%")
              ->orWhere('nid', 'like', "%{$term}%")
              ->orWhere('address', 'like', "%{$term}%");
        });
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function getInitialAttribute(): string
    {
        return mb_substr((string) $this->name, 0, 1) ?: '؟';
    }
}