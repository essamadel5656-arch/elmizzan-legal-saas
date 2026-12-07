<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;
use Illuminate\Auth\Access\AuthorizationException;
use App\Models\Client;

class ClientIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $statusFilter = '';

    #[Url(except: '')]
    public string $typeFilter = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Client::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->statusFilter = '';
        $this->typeFilter = '';
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function delete(int $id): void
    {
        try {
            $client = Client::findOrFail($id);
            $this->authorize('delete', $client);

            $client->delete();
            $this->dispatch('client-deleted');
            session()->flash('success', __('تم حذف العميل بنجاح.'));
        } catch (AuthorizationException $e) {
            session()->flash('error', __('غير مصرح لك بحذف العملاء.'));
        } catch (\Throwable $e) {
            session()->flash('error', __('حدث خطأ أثناء الحذف.'));
        }
    }

    #[Computed]
    public function clients(): \Illuminate\Pagination\LengthAwarePaginator
    {
        $user = auth()->user();

        return Client::query()
            ->withCount('cases')
            ->when($user?->role === 'lawyer', fn($q) =>
                $q->whereHas('cases', fn($sq) =>
                    $sq->where(function ($caseQ) use ($user) {
                        $caseQ->where('cases.lawyer_id', $user->lawyer_id)
                              ->orWhereHas('lawyers', fn($lq) => $lq->where('lawyerscases.lawyer_id', $user->lawyer_id));
                    })
                )
            )
            ->when(trim($this->search) !== '', fn($q) => $q->search(trim($this->search)))
            ->when($this->statusFilter !== '', fn($q) => $q->byStatus($this->statusFilter))
            ->when($this->typeFilter !== '', fn($q) => $q->byType($this->typeFilter))
            ->orderByDesc('created_at')
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.clients.client-index')
            ->title(__('قائمة العملاء') . ' | ' . firm_name());
    }
}
