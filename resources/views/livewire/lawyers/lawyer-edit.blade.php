<div>
    <div class="p-6 md:p-8 max-w-4xl mx-auto">

        {{-- Page Header --}}
        <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-primary)] mb-1 flex flex-wrap items-center gap-3">
                    <i class="fas fa-user-edit text-[var(--color-gold)]"></i>
                    <span>{{ __('تعديل بيانات المحامي:') }}</span>
                    <span class="text-[var(--color-gold)]">{{ $lawyer->name }}</span>
                </h1>
                <p class="text-[var(--text-secondary)] text-sm">
                    {{ __('تحديث المعلومات الشخصية والمهنية للمحامي') }}
                </p>
            </div>

            <a href="{{ route('lawyers.show', $lawyer->id) }}" class="btn-secondary" wire:navigate>
                <i class="fas fa-arrow-left rtl:rotate-180 inline-block me-2"></i> {{ __('العودة للملف') }}
            </a>
        </div>

        {{-- Validation Errors Summary --}}
        @if ($errors->any())
            <div class="panel-subtle !bg-[rgba(231,76,60,0.08)] !border-[var(--color-danger)] mb-6">
                <div class="font-bold text-[var(--color-danger)] mb-2 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle"></i> {{ __('يرجى مراجعة الأخطاء التالية:') }}
                </div>
                <ul class="list-disc ps-5 text-sm text-[var(--color-danger)] space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php $isAdmin = auth()->user()?->role === 'admin'; @endphp

        <form wire:submit="save" novalidate>

            {{-- Section 1: Basic & Contact Data --}}
            <div class="panel mb-6">
                <div class="panel-header !mb-6 !pb-4 border-b border-[var(--border-color)]">
                    <h3 class="panel-title">
                        <i class="fas fa-id-card text-[var(--color-gold)] me-2"></i> {{ __('البيانات الأساسية والاتصال') }}
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="field md:col-span-2">
                        <label for="name">{{ __('اسم المحامي') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <input type="text" id="name" class="app-input" wire:model.blur="name" maxlength="255" placeholder="{{ __('أدخل اسم المحامي بالكامل') }}">
                        @error('name') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="phone">{{ __('رقم الموبايل') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <input type="tel" id="phone" class="app-input" wire:model.blur="phone" dir="ltr" maxlength="20" placeholder="01012345678">
                        @error('phone') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="email">{{ __('البريد الإلكتروني') }} <span class="text-[var(--color-danger)]">*</span></label>
                        @if($isAdmin)
                            <input type="email" id="email" class="app-input" wire:model.blur="email" dir="ltr" maxlength="255">
                        @else
                            <input type="email" id="email" value="{{ $email }}" class="app-input opacity-70 cursor-not-allowed" dir="ltr" readonly>
                            <div class="mt-1.5 text-xs text-[var(--text-secondary)] flex items-center gap-1.5">
                                <i class="fas fa-lock text-[var(--color-gold)]"></i> {{ __('تعديل البريد متاح للمسؤول فقط') }}
                            </div>
                        @endif
                        @error('email') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field md:col-span-2 !mb-0">
                        <label for="address">{{ __('العنوان') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <textarea id="address" class="app-input" wire:model.blur="address" rows="2" maxlength="255" placeholder="{{ __('أدخل العنوان بالتفصيل') }}"></textarea>
                        @error('address') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Section 2: Professional Data --}}
            <div class="panel mb-6">
                <div class="panel-header !mb-6 !pb-4 border-b border-[var(--border-color)]">
                    <h3 class="panel-title">
                        <i class="fas fa-briefcase text-[var(--color-gold)] me-2"></i> {{ __('البيانات المهنية') }}
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="field">
                        <label for="specialization">{{ __('التخصص') }} <span class="text-[var(--color-danger)]">*</span></label>
                        @if($isAdmin)
                            <input type="text" id="specialization" class="app-input" wire:model.blur="specialization" maxlength="255">
                        @else
                            <input type="text" id="specialization" value="{{ $specialization }}" class="app-input opacity-70 cursor-not-allowed" readonly>
                            <div class="mt-1.5 text-xs text-[var(--text-secondary)] flex items-center gap-1.5">
                                <i class="fas fa-lock text-[var(--color-gold)]"></i> {{ __('تعديل التخصص متاح للمسؤول فقط') }}
                            </div>
                        @endif
                        @error('specialization') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="license_number">{{ __('رقم القيد') }} <span class="text-[var(--color-danger)]">*</span></label>
                        @if($isAdmin)
                            <input type="text" id="license_number" class="app-input" wire:model.blur="license_number" dir="ltr" maxlength="255">
                        @else
                            <input type="text" id="license_number" value="{{ $license_number }}" class="app-input opacity-70 cursor-not-allowed" dir="ltr" readonly>
                            <div class="mt-1.5 text-xs text-[var(--text-secondary)] flex items-center gap-1.5">
                                <i class="fas fa-lock text-[var(--color-gold)]"></i> {{ __('تعديل رقم القيد متاح للمسؤول فقط') }}
                            </div>
                        @endif
                        @error('license_number') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field md:col-span-2">
                        <label for="degree">{{ __('الدرجة') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <div class="select-wrap">
                            <select id="degree" class="app-select" wire:model.blur="degree">
                                <option value="نقض">{{ __('نقض') }}</option>
                                <option value="استئناف">{{ __('استئناف') }}</option>
                                <option value="ابتدائي">{{ __('ابتدائي') }}</option>
                                <option value="جدول_عام">{{ __('جدول عام') }}</option>
                            </select>
                            <i class="fas fa-chevron-down select-arrow"></i>
                        </div>
                        @error('degree') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field md:col-span-2 !mb-0">
                        <label for="bio">{{ __('نبذة مختصرة') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <textarea id="bio" class="app-input" wire:model.blur="bio" rows="3" maxlength="2000"></textarea>
                        @error('bio') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Section 3: Admin Password Update --}}
            @if($isAdmin)
                <div class="panel mb-6">
                    <div class="panel-header !mb-6 !pb-4 border-b border-[var(--border-color)]">
                        <h3 class="panel-title">
                            <i class="fas fa-key text-[var(--color-gold)] me-2"></i> {{ __('تعيين كلمة مرور جديدة (اختياري)') }}
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="field !mb-0">
                            <label for="password">{{ __('كلمة المرور الجديدة') }}</label>
                            <input type="password" id="password" class="app-input" wire:model.blur="password" dir="ltr" placeholder="{{ __('اتركها فارغة إن لم ترغب بتغييرها') }}">
                            @error('password') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="field !mb-0">
                            <label for="password_confirmation">{{ __('تأكيد كلمة المرور') }}</label>
                            <input type="password" id="password_confirmation" class="app-input" wire:model.blur="password_confirmation" dir="ltr" placeholder="{{ __('أعد كتابة كلمة المرور') }}">
                            @error('password_confirmation') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            @endif

            {{-- Section 4: Attachments & Images --}}
            <div class="panel mb-6">
                <div class="panel-header !mb-6 !pb-4 border-b border-[var(--border-color)]">
                    <h3 class="panel-title">
                        <i class="fas fa-images text-[var(--color-gold)] me-2"></i> {{ __('المرفقات والصور') }}
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="field">
                        <label for="bar_card_image">{{ __('صورة الكارنيه (اختياري)') }}</label>
                        <input type="file" id="bar_card_image" class="app-input cursor-pointer file:me-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[var(--color-gold)] file:text-[#1e1608]" wire:model="bar_card_image" accept="image/*">
                        @if($lawyer->bar_card_image)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . str_replace('public/', '', $lawyer->bar_card_image)) }}" target="_blank" rel="noopener" class="file-chip">
                                    <i class="fas fa-check-circle text-[var(--color-success)]"></i>
                                    <span>{{ __('مرفوع حالياً:') }} {{ __('معاينة') }}</span>
                                </a>
                            </div>
                        @endif
                        @error('bar_card_image') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="profile_image">{{ __('الصورة الشخصية (اختياري)') }}</label>
                        <input type="file" id="profile_image" class="app-input cursor-pointer file:me-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[var(--color-gold)] file:text-[#1e1608]" wire:model="profile_image" accept="image/*">
                        @if($lawyer->profile_image)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . str_replace('public/', '', $lawyer->profile_image)) }}" target="_blank" rel="noopener" class="file-chip">
                                    <i class="fas fa-check-circle text-[var(--color-success)]"></i>
                                    <span>{{ __('مرفوع حالياً:') }} {{ __('معاينة') }}</span>
                                </a>
                            </div>
                        @endif
                        @error('profile_image') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field md:col-span-2 !mb-0">
                        <label for="national_id_image">{{ __('صورة البطاقة الشخصية (اختياري)') }}</label>
                        <input type="file" id="national_id_image" class="app-input cursor-pointer file:me-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[var(--color-gold)] file:text-[#1e1608]" wire:model="national_id_image" accept="image/*">
                        @if($lawyer->national_id_image)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . str_replace('public/', '', $lawyer->national_id_image)) }}" target="_blank" rel="noopener" class="file-chip">
                                    <i class="fas fa-check-circle text-[var(--color-success)]"></i>
                                    <span>{{ __('مرفوع حالياً:') }} {{ __('معاينة') }}</span>
                                </a>
                            </div>
                        @endif
                        @error('national_id_image') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Action Bar --}}
            <div class="flex justify-end gap-4 pt-6 border-t border-[var(--border-color)]">
                <a href="{{ route('lawyers.show', $lawyer->id) }}" class="btn-secondary" wire:navigate>
                    <i class="fas fa-times me-2"></i> {{ __('إلغاء') }}
                </a>
                <button type="submit" class="btn-primary" wire:loading.attr="disabled">
                    <span wire:loading wire:target="save">
                        <i class="fas fa-spinner fa-spin"></i>
                    </span>
                    <span wire:loading.remove wire:target="save">
                        <i class="fas fa-save"></i>
                    </span>
                    <span wire:loading.remove wire:target="save">{{ __('حفظ التعديلات') }}</span>
                    <span wire:loading wire:target="save">{{ __('جاري الحفظ...') }}</span>
                </button>
            </div>

        </form>
    </div>
</div>
