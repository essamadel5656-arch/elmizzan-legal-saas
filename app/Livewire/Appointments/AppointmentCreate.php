<?php

namespace App\Livewire\Appointments;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\LegalCase;
use App\Models\User;
use App\Notifications\CaseSessionUpdatedNotification;

class AppointmentCreate extends Component
{
    public ?LegalCase $lockedCase = null;
    public string $case_id = '';
    public string $client_id = '';
    public string $date = '';
    public string $time = '';
    public string $notes = '';

    protected function rules(): array
    {
        return [
            'case_id'   => ['required', 'exists:cases,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'date'      => ['required', 'date'],
            'time'      => ['required', 'date_format:H:i'],
            'notes'     => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'case_id.required'  => __('يرجى اختيار القضية المرتبطة بالموعد.'),
            'case_id.exists'    => __('القضية المختارة غير موجودة.'),
            'client_id.exists'  => __('العميل المختار غير موجود.'),
            'date.required'     => __('تاريخ الموعد مطلوب.'),
            'date.date'         => __('صيغة التاريخ غير صحيحة.'),
            'time.required'     => __('وقت الموعد مطلوب.'),
            'time.date_format'  => __('صيغة الوقت غير صحيحة.'),
            'notes.max'         => __('الملاحظات يجب ألا تتجاوز 2000 حرف.'),
        ];
    }

    public function mount(?LegalCase $case = null): void
    {
        $user = auth()->user();
        abort_if(! $user || $user->isClient(), 403);

        $this->date = now()->addDay()->format('Y-m-d');
        $this->time = '10:00';

        if ($case && $case->exists) {
            $case->load(['clients:id,name', 'lawyers:id']);

            if ($user->role === 'lawyer' && ! $this->lawyerOwnsCase($user->lawyer_id, $case)) {
                abort(403);
            }

            $this->lockedCase = $case;
            $this->case_id = (string) $case->id;

            if ($case->clients->count() === 1) {
                $this->client_id = (string) $case->clients->first()->id;
            }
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

    public function updatedCaseId(): void
    {
        $this->client_id = '';

        $clients = $this->availableClients;
        if ($clients->count() === 1) {
            $this->client_id = (string) $clients->first()->id;
        }
    }

    public function updated($field): void
    {
        if ($field === 'time' && strlen($this->time) > 5) {
            $this->time = substr($this->time, 0, 5);
        }

        $this->validateOnly($field);
    }

    #[Computed]
    public function availableCases(): Collection
    {
        $user = auth()->user();

        return LegalCase::query()
            ->with(['court:id,name', 'clients:id,name'])
            ->when($user?->role === 'lawyer', function ($q) use ($user) {
                $q->where(function ($sub) use ($user) {
                    $sub->where('cases.lawyer_id', $user->lawyer_id)
                        ->orWhereHas('lawyers', fn($lq) => $lq->where('lawyerscases.lawyer_id', $user->lawyer_id));
                });
            })
            ->orderByDesc('cases.created_at')
            ->get();
    }

    #[Computed]
    public function availableClients(): Collection
    {
        if ($this->case_id === '') {
            return new Collection();
        }

        return Client::query()
            ->select('clients.id', 'clients.name')
            ->whereHas('cases', fn($q) => $q->where('cases.id', (int) $this->case_id))
            ->orderBy('clients.name')
            ->get();
    }

    public function save(): void
    {
        $user = auth()->user();
        abort_if(! $user || $user->isClient(), 403);

        if (strlen($this->time) > 5) {
            $this->time = substr($this->time, 0, 5);
        }

        $this->validate();

        $targetCase = LegalCase::with('lawyers:id')->findOrFail((int) $this->case_id);
        if ($user->role === 'lawyer' && ! $this->lawyerOwnsCase($user->lawyer_id, $targetCase)) {
            abort(403);
        }

        $appointment = Appointment::create([
            'case_id'   => $targetCase->id,
            'client_id' => $this->client_id !== '' ? (int) $this->client_id : null,
            'date'      => $this->date,
            'time'      => $this->time,
            'notes'     => $this->notes !== '' ? $this->notes : '',
        ]);

        $appointment->setRelation('case', $targetCase);

        // Batch notify all assigned lawyers in a single query (zero N+1)
        $lawyerIds = $targetCase->lawyers->pluck('id')->all();
        if ($targetCase->lawyer_id) {
            $lawyerIds[] = $targetCase->lawyer_id;
        }
        $lawyerIds = array_values(array_unique(array_filter($lawyerIds)));

        if (! empty($lawyerIds)) {
            $recipientUsers = User::whereIn('lawyer_id', $lawyerIds)->get();
            foreach ($recipientUsers as $recipient) {
                $recipient->notify(new CaseSessionUpdatedNotification($appointment, 'created'));
            }
        }

        session()->flash('success', __('تم حفظ الموعد بنجاح.'));

        $destination = $this->lockedCase
            ? route('cases.show', $targetCase->id)
            : route('appointments.show', $appointment->id);

        $this->redirect($destination, navigate: true);
    }

    public function render()
    {
        return view('livewire.appointments.appointment-create')
            ->title(__('إضافة موعد جديد') . ' | ' . firm_name());
    }
}
