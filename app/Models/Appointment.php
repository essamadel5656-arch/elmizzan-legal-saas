<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $table = 'appointments';

    protected $fillable = [
        'date',
        'time',
        'notes',
        'case_id',
        'client_id',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function scopeForLawyer($query, ?int $lawyerId)
    {
        return $query->whereHas('case', function ($cq) use ($lawyerId) {
            $cq->where('cases.lawyer_id', $lawyerId)
               ->orWhereHas('lawyers', fn($lq) => $lq->where('lawyerscases.lawyer_id', $lawyerId));
        });
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('notes', 'like', "%{$term}%")
              ->orWhereHas('case', function ($cq) use ($term) {
                  $cq->where('case_number', 'like', "%{$term}%")
                     ->orWhere('rival_name', 'like', "%{$term}%")
                     ->orWhereHas('clients', fn($clq) => $clq->where('name', 'like', "%{$term}%"));
              })
              ->orWhereHas('client', fn($clq) => $clq->where('name', 'like', "%{$term}%"));
        });
    }

    public function scopeByStatusFilter($query, string $filter)
    {
        $today = Carbon::today()->toDateString();

        return match ($filter) {
            'today'     => $query->whereDate('appointments.date', $today),
            'upcoming'  => $query->whereDate('appointments.date', '>=', $today),
            'completed' => $query->whereDate('appointments.date', '<', $today),
            'postponed' => $query->whereHas('case', fn($cq) => $cq->where('status', 'مؤجلة')),
            default     => $query,
        };
    }

    public function getSessionStatusAttribute(): string
    {
        if (! $this->date) {
            return 'upcoming';
        }

        if ($this->relationLoaded('case') && $this->case?->status === 'مؤجلة' && ! $this->date->isPast()) {
            return 'postponed';
        }

        if ($this->date->isToday()) {
            return 'today';
        }

        if ($this->date->isFuture()) {
            return 'upcoming';
        }

        return 'completed';
    }

    public function getFormattedTimeAttribute(): ?string
    {
        if (! $this->time) {
            return null;
        }

        return Carbon::parse($this->time)->translatedFormat('h:i A');
    }
}
