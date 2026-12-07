<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Client;

class ClientShow extends Component
{
    public Client $client;
    public string $activeTab = 'profile';

    public function mount(Client $client): void
    {
        $this->authorize('view', $client);

        $this->client = $client->load([
            'user:id,client_id,email,created_at',
        ]);
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['profile', 'cases', 'financials', 'documents'], true)) {
            $this->activeTab = $tab;
        }
    }

    #[Computed]
    public function cases(): Collection
    {
        return $this->client->cases()
            ->with(['court', 'courtLevel', 'jurisdiction', 'lawyers:id,name'])
            ->withCount('appointments')
            ->orderByDesc('cases.created_at')
            ->get();
    }

    #[Computed]
    public function recentPayments(): Collection
    {
        return $this->client->payments()
            ->with('case:id,case_number')
            ->orderByRaw('COALESCE(payment_date, DATE(created_at)) DESC')
            ->orderByDesc('id')
            ->limit(10)
            ->get();
    }

    #[Computed]
    public function recentDocumentRequests(): Collection
    {
        return $this->client->documentRequests()
            ->with('case:id,case_number')
            ->latest()
            ->limit(10)
            ->get();
    }

    #[Computed]
    public function documentRequestsCount(): int
    {
        return $this->client->documentRequests()->count();
    }

    #[Computed]
    public function totalAgreedFees(): float
    {
        return (float) $this->cases->sum(fn($case) => (float) ($case->agreed_legal_fee ?? 0));
    }

    #[Computed]
    public function totalPaid(): float
    {
        return (float) $this->client->payments()
            ->where('status', 'confirmed')
            ->sum('amount');
    }

    #[Computed]
    public function activeCasesCount(): int
    {
        return $this->cases
            ->whereNotIn('status', ['منتهية', 'محفوظة'])
            ->count();
    }

    #[Computed]
    public function closedCasesCount(): int
    {
        return $this->cases
            ->whereIn('status', ['منتهية', 'محفوظة'])
            ->count();
    }

    public function render()
    {
        return view('livewire.clients.client-show')
            ->title(__('ملف العميل:') . ' ' . $this->client->name . ' | ' . firm_name());
    }
}
