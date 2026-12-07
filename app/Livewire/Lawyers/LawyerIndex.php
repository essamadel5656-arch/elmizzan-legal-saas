<?php

namespace App\Livewire\Lawyers;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use App\Models\Lawyer;
use App\Models\LegalCase;
use App\Models\User;

class LawyerIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $degree = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Lawyer::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingDegree(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->degree = '';
        $this->resetPage();
    }

    public function delete(int $id): void
    {
        try {
            $lawyer = Lawyer::findOrFail($id);
            $this->authorize('delete', $lawyer);

            DB::transaction(function () use ($lawyer) {
                User::where('lawyer_id', $lawyer->id)->delete();
                $lawyer->delete();
            });

            session()->flash('success', __('تم حذف المحامي بنجاح.'));
        } catch (AuthorizationException $e) {
            session()->flash('error', __('غير مصرح لك بحذف المحامين.'));
        } catch (\Throwable $e) {
            session()->flash('error', __('حدث خطأ أثناء حذف المحامي.'));
        }
    }

    #[Computed]
    public function lawyers(): LengthAwarePaginator
    {
        $user = auth()->user();

        $casesCountSubquery = LegalCase::query()
            ->selectRaw('COUNT(DISTINCT cases.id)')
            ->leftJoin('lawyerscases', 'cases.id', '=', 'lawyerscases.case_id')
            ->where(function ($q) {
                $q->whereColumn('cases.lawyer_id', 'lawyers.id')
                  ->orWhereColumn('lawyerscases.lawyer_id', 'lawyers.id');
            });

        return Lawyer::query()
            ->select('lawyers.*')
            ->selectSub($casesCountSubquery, 'total_cases_count')
            ->with('user:id,lawyer_id,email,last_seen_at')
            ->when($user?->role === 'lawyer', fn($q) => $q->where('lawyers.id', $user->lawyer_id))
            ->when(trim($this->search) !== '', fn($q) => $q->search(trim($this->search)))
            ->when($this->degree !== '', fn($q) => $q->byDegree($this->degree))
            ->orderByDesc('lawyers.id')
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.lawyers.lawyer-index')
            ->title(__('قائمة المحامين') . ' | ' . firm_name());
    }
}
