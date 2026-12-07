<?php

namespace App\Livewire\Lawyers;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\Appointment;
use App\Models\Lawyer;
use App\Models\LegalCase;
use App\Models\User;

class LawyerShow extends Component
{
    public Lawyer $lawyer;
    public string $activeTab = 'profile';

    public function mount(Lawyer $lawyer): void
    {
        $this->authorize('view', $lawyer);

        $this->lawyer = $lawyer->load('user:id,lawyer_id,email,last_seen_at,created_at');
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['profile', 'cases', 'documents'], true)) {
            $this->activeTab = $tab;
        }
    }

    #[Computed]
    public function assignedCases(): Collection
    {
        return LegalCase::query()
            ->with(['court', 'courtLevel', 'clients:id,name'])
            ->withCount('appointments')
            ->where(function ($q) {
                $q->where('cases.lawyer_id', $this->lawyer->id)
                  ->orWhereHas('lawyers', fn($lq) => $lq->where('lawyerscases.lawyer_id', $this->lawyer->id));
            })
            ->orderByDesc('cases.created_at')
            ->get();
    }

    #[Computed]
    public function activeCasesCount(): int
    {
        return $this->assignedCases
            ->whereNotIn('status', ['منتهية', 'محفوظة'])
            ->count();
    }

    #[Computed]
    public function closedCasesCount(): int
    {
        return $this->assignedCases
            ->whereIn('status', ['منتهية', 'محفوظة'])
            ->count();
    }

    #[Computed]
    public function upcomingSessionsCount(): int
    {
        return Appointment::query()
            ->forLawyer($this->lawyer->id)
            ->whereDate('date', '>=', today())
            ->count();
    }

    public function delete(): void
    {
        $this->authorize('delete', $this->lawyer);

        DB::transaction(function () {
            User::where('lawyer_id', $this->lawyer->id)->delete();
            $this->lawyer->delete();
        });

        session()->flash('success', __('تم حذف المحامي بنجاح.'));
        $this->redirect(route('lawyers.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.lawyers.lawyer-show')
            ->title(__('ملف المحامي:') . ' ' . $this->lawyer->name . ' | ' . firm_name());
    }
}
