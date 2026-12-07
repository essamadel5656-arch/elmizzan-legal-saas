<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\Client;

class ClientEdit extends Component
{
    public Client $client;
    public string $name = '';
    public string $type = 'individual';
    public string $status = 'active';
    public ?string $first_contact_date = null;
    public string $address = '';
    public string $phone = '';
    public string $email = '';
    public string $nid = '';
    public string $note = '';

    protected function rules(): array
    {
        $linkedUserId = $this->client->user?->id;
        $userEmailRule = Rule::unique('users', 'email');
        if ($linkedUserId) {
            $userEmailRule->ignore($linkedUserId);
        }

        return [
            'name'               => ['required', 'string', 'max:100'],
            'type'               => ['required', 'string', 'in:individual,company'],
            'status'             => ['required', 'string', 'in:active,vip,inactive'],
            'first_contact_date' => ['nullable', 'date'],
            'address'            => ['required', 'string', 'max:100'],
            'phone'              => ['required', 'string', 'max:11'],
            'email'              => [
                'required',
                'string',
                'email',
                'max:100',
                Rule::unique('clients', 'email')->ignore($this->client->id),
                $userEmailRule,
            ],
            'nid'                => [
                'required',
                'string',
                'max:14',
                Rule::unique('clients', 'nid')->ignore($this->client->id),
            ],
            'note'               => ['nullable', 'string', 'max:100'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required'           => __('اسم العميل مطلوب.'),
            'name.max'                => __('اسم العميل يجب ألا يتجاوز 100 حرف.'),
            'type.required'           => __('نوع العميل مطلوب.'),
            'type.in'                 => __('نوع العميل المحدد غير صالح.'),
            'status.required'         => __('حالة العميل مطلوبة.'),
            'status.in'               => __('حالة العميل المحددة غير صالحة.'),
            'first_contact_date.date' => __('تاريخ أول تعامل غير صالح.'),
            'address.required'        => __('العنوان مطلوب.'),
            'address.max'             => __('العنوان يجب ألا يتجاوز 100 حرف.'),
            'phone.required'          => __('رقم الهاتف مطلوب.'),
            'phone.max'               => __('رقم الهاتف يجب ألا يتجاوز 11 رقماً.'),
            'email.required'          => __('البريد الإلكتروني مطلوب.'),
            'email.email'             => __('صيغة البريد الإلكتروني غير صحيحة.'),
            'email.max'               => __('البريد الإلكتروني يجب ألا يتجاوز 100 حرف.'),
            'email.unique'            => __('البريد الإلكتروني مسجل بالفعل لعميل أو مستخدم آخر.'),
            'nid.required'            => __('الرقم القومي / السجل التجاري مطلوب.'),
            'nid.max'                 => __('الرقم القومي / السجل التجاري يجب ألا يتجاوز 14 رقماً.'),
            'nid.unique'              => __('الرقم القومي / السجل التجاري مسجل بالفعل لعميل آخر.'),
            'note.max'                => __('الملاحظات يجب ألا تتجاوز 100 حرف.'),
        ];
    }

    public function mount(Client $client): void
    {
        $this->authorize('update', $client);

        $this->client = $client->load('user');
        $this->name = $client->name;
        $this->type = $client->type ?? 'individual';
        $this->status = $client->status ?? 'active';
        $this->first_contact_date = $client->first_contact_date?->format('Y-m-d');
        $this->address = $client->address;
        $this->phone = $client->phone;
        $this->email = $client->email ?? '';
        $this->nid = $client->nid ?? '';
        $this->note = $client->note ?? '';
    }

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    public function save(): void
    {
        $this->authorize('update', $this->client);

        $validated = $this->validate();
        $validated['first_contact_date'] = $validated['first_contact_date'] ?: null;
        $validated['note'] = $validated['note'] !== '' ? $validated['note'] : null;

        DB::transaction(function () use ($validated) {
            $this->client->update($validated);

            if ($this->client->user) {
                $this->client->user->update([
                    'name'  => $validated['name'],
                    'email' => $validated['email'],
                ]);
            }
        });

        session()->flash('success', __('تم تعديل بيانات العميل بنجاح.'));
        $this->redirect(route('clients.show', $this->client->id), navigate: true);
    }

    public function render()
    {
        return view('livewire.clients.client-edit')
            ->title(__('تعديل بيانات العميل') . ' | ' . firm_name());
    }
}
