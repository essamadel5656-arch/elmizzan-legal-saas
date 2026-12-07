<?php

namespace App\Livewire\Appointments;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Appointment;

class AppointmentNotifications extends Component
{
    public function mount(): void
    {
        abort_if(auth()->user()?->isClient(), 403);
    }

    #[Computed]
    public function appointments(): Collection
    {
        $user = auth()->user();

        return Appointment::query()
            ->with([
                'case.court',
                'case.clients:id,name',
                'client:id,name',
            ])
            ->when($user?->role === 'lawyer', fn($q) => $q->forLawyer($user->lawyer_id))
            ->whereDate('date', '>=', today())
            ->whereDate('date', '<=', today()->addDays(7))
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->get();
    }

    public function render()
    {
        return view('livewire.appointments.appointment-notifications')
            ->title(__('الإشعارات والمواعيد') . ' | ' . firm_name());
    }
}
