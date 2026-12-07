<?php

namespace App\Livewire\Appointments;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Appointment;
use App\Models\LegalCase;

class AppointmentIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $statusFilter = '';

    public function mount(): void
    {
        abort_if(auth()->user()?->isClient(), 403);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        $this->statusFilter = $this->statusFilter === $filter ? '' : $filter;
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->statusFilter = '';
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function delete(int $id): void
    {
        $user = auth()->user();
        abort_if(! $user || $user->isClient(), 403);

        $appointment = Appointment::with('case.lawyers:id')->findOrFail($id);

        if ($user->role === 'lawyer' && ! $this->lawyerOwnsCase($user->lawyer_id, $appointment->case)) {
            session()->flash('error', __('غير مصرح لك بحذف هذا الموعد.'));
            return;
        }

        $appointment->delete();
        session()->flash('success', __('تم حذف الموعد بنجاح.'));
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

    private function baseScopedQuery(): Builder
    {
        $user = auth()->user();

        return Appointment::query()
            ->when($user?->role === 'lawyer', fn($q) => $q->forLawyer($user->lawyer_id));
    }

    #[Computed]
    public function todayCount(): int
    {
        return $this->baseScopedQuery()->byStatusFilter('today')->count();
    }

    #[Computed]
    public function upcomingCount(): int
    {
        return $this->baseScopedQuery()->byStatusFilter('upcoming')->count();
    }

    #[Computed]
    public function completedCount(): int
    {
        return $this->baseScopedQuery()->byStatusFilter('completed')->count();
    }

    #[Computed]
    public function postponedCount(): int
    {
        return $this->baseScopedQuery()->byStatusFilter('postponed')->count();
    }

    #[Computed]
    public function appointments(): LengthAwarePaginator
    {
        return $this->baseScopedQuery()
            ->with([
                'case.court',
                'case.clients:id,name',
                'case.lawyers:id,name',
                'client:id,name',
            ])
            ->when(trim($this->search) !== '', fn($q) => $q->search(trim($this->search)))
            ->when($this->statusFilter !== '', fn($q) => $q->byStatusFilter($this->statusFilter))
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.appointments.appointment-index')
            ->title(__('إدارة المواعيد والجلسات') . ' | ' . firm_name());
    }
}
