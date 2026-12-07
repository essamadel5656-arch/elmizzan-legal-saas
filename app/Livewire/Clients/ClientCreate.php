<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\Client;
use App\Models\User;
use App\Mail\ClientWelcomeMail;

class ClientCreate extends Component
{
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
                Rule::unique('clients', 'email'),
                Rule::unique('users', 'email'),
            ],
            'nid'                => [
                'required',
                'string',
                'max:14',
                Rule::unique('clients', 'nid'),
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

    public function mount(): void
    {
        $this->authorize('create', Client::class);
        $this->first_contact_date = now()->format('Y-m-d');
    }

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    public function save(): void
    {
        $this->authorize('create', Client::class);

        $validated = $this->validate();
        $validated['first_contact_date'] = $validated['first_contact_date'] ?: null;
        $validated['note'] = $validated['note'] !== '' ? $validated['note'] : null;

        $token = Str::random(60);

        [$client, $user] = DB::transaction(function () use ($validated, $token) {
            $client = Client::create($validated);

            $user = User::create([
                'name'                        => $client->name,
                'email'                       => $client->email,
                'password'                    => Hash::make(Str::random(16)),
                'role'                        => 'client',
                'client_id'                   => $client->id,
                'activation_token'            => $token,
                'activation_token_expires_at' => now()->addHours(48),
            ]);

            return [$client, $user];
        });

        try {
            Mail::to($client->email)->send(new ClientWelcomeMail($user, $client, $token));
        } catch (\Throwable $e) {
            // Fail silently if mail service is unavailable
        }

        session()->flash('success', __('تم إضافة العميل بنجاح وإرسال رابط التفعيل لبريده الإلكتروني.'));
        $this->redirect(route('clients.show', $client->id), navigate: true);
    }

    public function render()
    {
        return view('livewire.clients.client-create')
            ->title(__('إضافة عميل جديد') . ' | ' . firm_name());
    }
}
