<?php

namespace App\Livewire\Appointments;

use Livewire\Component;
use App\Models\Appointment;
use App\Models\LegalCase;

class AppointmentShow extends Component
{
    public Appointment $appointment;

    public function mount(Appointment $appointment): void
    {
        $user = auth()->user();
        abort_if(! $user || $user->isClient(), 403);

        $this->appointment = $appointment->load([
            'case.court',
            'case.courtLevel',
            'case.jurisdiction',
            'case.clients',
            'case.lawyers:id,name,specialization,phone',
            'client',
        ]);

        if ($user->role === 'lawyer' && ! $this->lawyerOwnsCase($user->lawyer_id, $this->appointment->case)) {
            abort(403);
        }
    }

    private function lawyerOwnsCase(?int $lawyerId, ?LegalCase $case): bool
    {
        if (! $lawyerId || ! $case) {
            return false;
        }

        if ((int) $case->lawyer_id === (int) $lawyerId) {
            return true;
        }

        return $case->lawyers->contains('id', $lawyerId);
    }

    public function delete(): void
    {
        $user = auth()->user();
        abort_if(! $user || $user->isClient(), 403);

        if ($user->role === 'lawyer' && ! $this->lawyerOwnsCase($user->lawyer_id, $this->appointment->case)) {
            abort(403);
        }

        $this->appointment->delete();

        session()->flash('success', __('تم حذف الموعد بنجاح.'));
        $this->redirect(route('appointments.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.appointments.appointment-show')
            ->title(__('تفاصيل الموعد') . ' #' . $this->appointment->id . ' | ' . firm_name());
    }
}
