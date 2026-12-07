<?php

namespace App\Livewire\Lawyers;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Lawyer;
use App\Models\User;

class LawyerEdit extends Component
{
    use WithFileUploads;

    public Lawyer $lawyer;

    public string $name = '';
    public string $phone = '';
    public string $address = '';
    public string $degree = 'ابتدائي';
    public string $bio = '';

    public string $email = '';
    public string $specialization = '';
    public string $license_number = '';
    public string $password = '';
    public string $password_confirmation = '';

    public $profile_image = null;
    public $national_id_image = null;
    public $bar_card_image = null;

    public function mount(Lawyer $lawyer): void
    {
        $this->authorize('update', $lawyer);

        $this->lawyer = $lawyer->load('user');
        $this->name = (string) $lawyer->name;
        $this->phone = (string) ($lawyer->phone ?? '');
        $this->address = (string) $lawyer->address;
        $this->degree = in_array($lawyer->degree, ['نقض', 'استئناف', 'ابتدائي', 'جدول_عام'], true)
            ? $lawyer->degree
            : 'ابتدائي';
        $this->bio = (string) ($lawyer->bio ?? '');

        $this->email = (string) $lawyer->email;
        $this->specialization = (string) $lawyer->specialization;
        $this->license_number = (string) $lawyer->license_number;
    }

    protected function rules(): array
    {
        $isAdmin = auth()->user()?->role === 'admin';

        $rules = [
            'name'              => ['required', 'string', 'min:3', 'max:255'],
            'phone'             => ['required', 'string', 'max:20'],
            'address'           => ['required', 'string', 'max:255'],
            'degree'            => ['required', 'string', 'in:نقض,استئناف,ابتدائي,جدول_عام'],
            'bio'               => ['required', 'string', 'min:10', 'max:2000'],
            'profile_image'     => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'national_id_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'bar_card_image'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];

        if ($isAdmin) {
            $linkedUserId = $this->lawyer->user?->id;
            $userEmailRule = Rule::unique('users', 'email');
            if ($linkedUserId) {
                $userEmailRule->ignore($linkedUserId);
            }

            $rules['email'] = [
                'required',
                'email',
                'max:255',
                Rule::unique('lawyers', 'email')->ignore($this->lawyer->id),
                $userEmailRule,
            ];
            $rules['specialization'] = ['required', 'string', 'min:3', 'max:255'];
            $rules['license_number'] = [
                'required',
                'string',
                'max:255',
                Rule::unique('lawyers', 'license_number')->ignore($this->lawyer->id),
            ];
            if ($this->password !== '') {
                $rules['password'] = ['string', 'min:8', 'max:20', 'confirmed'];
            }
        }

        return $rules;
    }

    protected function messages(): array
    {
        return [
            'name.required'           => __('اسم المحامي مطلوب.'),
            'name.min'                => __('اسم المحامي يجب أن يتكون من 3 أحرف على الأقل.'),
            'phone.required'          => __('رقم الموبايل مطلوب.'),
            'address.required'        => __('العنوان مطلوب.'),
            'address.max'             => __('العنوان يجب ألا يتجاوز 255 حرفاً.'),
            'degree.required'         => __('درجة القيد مطلوبة.'),
            'degree.in'               => __('درجة القيد المحددة غير صالحة.'),
            'bio.required'            => __('النبذة المهنية عن المحامي مطلوبة.'),
            'bio.min'                 => __('النبذة المهنية يجب أن تكون 10 أحرف على الأقل.'),
            'email.required'          => __('البريد الإلكتروني مطلوب.'),
            'email.email'             => __('البريد الإلكتروني الذي أدخلته غير صالح.'),
            'email.unique'            => __('البريد الإلكتروني مسجل بالفعل.'),
            'specialization.required' => __('التخصص القانوني مطلوب.'),
            'license_number.required' => __('رقم القيد بنقابة المحامين مطلوب.'),
            'license_number.unique'   => __('رقم القيد مسجل بالفعل لمحامٍ آخر.'),
            'password.min'            => __('كلمة المرور يجب أن تكون 8 أحرف على الأقل.'),
            'password.confirmed'      => __('كلمة المرور غير متطابقة مع حقل التأكيد.'),
        ];
    }

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    public function save(): void
    {
        $this->authorize('update', $this->lawyer);

        $isAdmin = auth()->user()?->role === 'admin';
        $this->validate();

        $data = [
            'name'    => $this->name,
            'phone'   => $this->phone,
            'address' => $this->address,
            'degree'  => $this->degree,
            'bio'     => $this->bio,
        ];

        if ($isAdmin) {
            $data['email']          = $this->email;
            $data['specialization'] = $this->specialization;
            $data['license_number'] = $this->license_number;
        }

        if ($this->profile_image) {
            $data['profile_image'] = $this->profile_image->store('profile_images', 'public');
        }
        if ($this->national_id_image) {
            $data['national_id_image'] = $this->national_id_image->store('national_ids', 'public');
        }
        if ($this->bar_card_image) {
            $data['bar_card_image'] = $this->bar_card_image->store('bar_cards', 'public');
        }

        DB::transaction(function () use ($data, $isAdmin) {
            $this->lawyer->update($data);

            $userUpdate = ['name' => $this->name];
            if ($isAdmin && $this->email !== '') {
                $userUpdate['email'] = $this->email;
            }
            if ($isAdmin && $this->password !== '') {
                $userUpdate['password'] = Hash::make($this->password);
            }

            User::where('lawyer_id', $this->lawyer->id)->update($userUpdate);
        });

        session()->flash('success', __('تم تحديث بيانات المحامي بنجاح.'));
        $this->redirect(route('lawyers.show', $this->lawyer->id), navigate: true);
    }

    public function render()
    {
        return view('livewire.lawyers.lawyer-edit')
            ->title(__('تعديل بيانات المحامي:') . ' ' . $this->lawyer->name . ' | ' . firm_name());
    }
}
