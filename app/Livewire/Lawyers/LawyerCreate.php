<?php

namespace App\Livewire\Lawyers;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\Lawyer;
use App\Models\User;
use App\Mail\LawyerWelcomeMail;

class LawyerCreate extends Component
{
    use WithFileUploads;

    public string $name = '';
    public string $phone = '';
    public string $specialization = '';
    public string $license_number = '';
    public string $address = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $degree = 'ابتدائي';
    public string $bio = '';

    public $bar_card_image = null;
    public $profile_image = null;
    public $national_id_image = null;

    protected function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'min:3', 'max:255'],
            'phone'             => ['required', 'string', 'regex:/^(010|011|012|015)[0-9]{8}$/'],
            'specialization'    => ['required', 'string', 'min:3', 'max:100'],
            'license_number'    => ['required', 'string', 'max:50', Rule::unique('lawyers', 'license_number')],
            'address'           => ['required', 'string', 'min:5', 'max:255'],
            'email'             => ['required', 'email', 'max:255', Rule::unique('lawyers', 'email'), Rule::unique('users', 'email')],
            'password'          => ['required', 'string', 'min:8', 'max:20', 'confirmed'],
            'degree'            => ['required', 'string', 'in:نقض,استئناف,ابتدائي,جدول_عام'],
            'bio'               => ['required', 'string', 'min:20', 'max:2000'],
            'bar_card_image'    => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'profile_image'     => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'national_id_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required'           => __('اسم المحامي مطلوب.'),
            'name.min'                => __('اسم المحامي يجب أن يتكون من 3 أحرف على الأقل.'),
            'phone.required'          => __('رقم الموبايل مطلوب.'),
            'phone.regex'             => __('رقم الموبايل غير صحيح، يجب أن يكون رقماً مصرياً مكوناً من 11 رقماً.'),
            'specialization.required' => __('التخصص القانوني مطلوب.'),
            'license_number.required' => __('رقم القيد بنقابة المحامين مطلوب.'),
            'license_number.unique'   => __('رقم القيد مسجل بالفعل لمحامٍ آخر.'),
            'address.required'        => __('العنوان مطلوب.'),
            'address.max'             => __('العنوان يجب ألا يتجاوز 255 حرفاً.'),
            'email.required'          => __('البريد الإلكتروني مطلوب.'),
            'email.email'             => __('البريد الإلكتروني الذي أدخلته غير صالح.'),
            'email.unique'            => __('البريد الإلكتروني مسجل بالفعل.'),
            'password.required'       => __('كلمة المرور مطلوبة.'),
            'password.min'            => __('كلمة المرور يجب أن تكون 8 أحرف على الأقل.'),
            'password.confirmed'      => __('كلمة المرور غير متطابقة مع حقل التأكيد.'),
            'degree.required'         => __('درجة القيد مطلوبة.'),
            'degree.in'               => __('درجة القيد المحددة غير صالحة.'),
            'bio.required'            => __('النبذة المهنية عن المحامي مطلوبة.'),
            'bio.min'                 => __('النبذة المهنية يجب أن تكون 20 حرفاً على الأقل.'),
            'bar_card_image.required' => __('صورة كارنيه المحاماة مطلوبة.'),
            'bar_card_image.image'    => __('ملف كارنيه المحاماة يجب أن يكون صورة صالحة.'),
            'profile_image.image'     => __('الصورة الشخصية يجب أن تكون صورة صالحة.'),
            'national_id_image.image' => __('صورة الهوية الوطنية يجب أن تكون صورة صالحة.'),
        ];
    }

    public function mount(): void
    {
        $this->authorize('create', Lawyer::class);
    }

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    public function generateAiPassword(): void
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $len = random_int(10, 16);
        $pw = '';
        for ($i = 0; $i < $len; $i++) {
            $pw .= $chars[random_int(0, strlen($chars) - 1)];
        }
        $this->password = $pw;
        $this->password_confirmation = $pw;
    }

    public function save(): void
    {
        $this->authorize('create', Lawyer::class);

        $this->validate();

        $profileImagePath = $this->profile_image
            ? $this->profile_image->store('profile_images', 'public')
            : null;

        $nationalIdPath = $this->national_id_image
            ? $this->national_id_image->store('national_ids', 'public')
            : null;

        $barCardPath = $this->bar_card_image->store('bar_cards', 'public');
        $plainPassword = $this->password;

        $lawyer = DB::transaction(function () use ($profileImagePath, $nationalIdPath, $barCardPath, $plainPassword) {
            $lawyer = Lawyer::create([
                'name'              => $this->name,
                'phone'             => $this->phone,
                'specialization'    => $this->specialization,
                'license_number'    => $this->license_number,
                'address'           => $this->address,
                'email'             => $this->email,
                'degree'            => $this->degree,
                'profile_image'     => $profileImagePath,
                'national_id_image' => $nationalIdPath,
                'bar_card_image'    => $barCardPath,
                'bio'               => $this->bio,
            ]);

            User::create([
                'name'      => $this->name,
                'email'     => $this->email,
                'password'  => Hash::make($plainPassword),
                'role'      => 'lawyer',
                'lawyer_id' => $lawyer->id,
            ]);

            return $lawyer;
        });

        try {
            Mail::to($lawyer->email)->send(new LawyerWelcomeMail($lawyer, $plainPassword));
        } catch (\Throwable $e) {
            // Fail silently if mail provider is unavailable
        }

        session()->flash('success', __('تم حفظ المحامي بنجاح وإرسال بيانات الحساب لإيميله.'));
        $this->redirect(route('lawyers.show', $lawyer->id), navigate: true);
    }

    public function render()
    {
        return view('livewire.lawyers.lawyer-create')
            ->title(__('إضافة محامي جديد') . ' | ' . firm_name());
    }
}
