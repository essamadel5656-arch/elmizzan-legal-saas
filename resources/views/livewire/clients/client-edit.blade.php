<div>
    <div class="p-6 md:p-8 max-w-3xl mx-auto">

        {{-- Page Header --}}
        <div class="flex flex-wrap items-start justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-primary)] mb-1 flex flex-wrap items-center gap-3">
                    <i class="fas fa-user-edit text-[var(--color-gold)]"></i>
                    <span>{{ __('تعديل بيانات العميل:') }}</span>
                    <span class="text-[var(--color-gold)]">{{ $client->name }}</span>
                </h1>
                <p class="text-[var(--text-secondary)] text-sm">
                    {{ __('تحديث البيانات الشخصية ومعلومات التواصل والتصنيف للعميل') }}
                </p>
            </div>

            <a href="{{ route('clients.show', $client->id) }}" class="btn-secondary" wire:navigate>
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

        <form wire:submit="save" novalidate>

            {{-- Section 1: Core Identity --}}
            <div class="panel mb-6">
                <div class="panel-header !mb-6 !pb-4 border-b border-[var(--border-color)]">
                    <h3 class="panel-title">
                        <i class="fas fa-id-card text-[var(--color-gold)] me-2"></i> {{ __('البيانات الأساسية') }}
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="field">
                        <label for="name">{{ __('اسم العميل') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <input type="text" id="name" class="app-input" wire:model.blur="name" maxlength="100" placeholder="{{ __('الاسم الكامل للعميل') }}">
                        @error('name') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="type">{{ __('نوع العميل') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <div class="select-wrap">
                            <select id="type" class="app-select" wire:model.blur="type">
                                <option value="individual">{{ __('فرد') }}</option>
                                <option value="company">{{ __('شركة / مؤسسة') }}</option>
                            </select>
                            <i class="fas fa-chevron-down select-arrow"></i>
                        </div>
                        @error('type') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="status">{{ __('حالة العميل') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <div class="select-wrap">
                            <select id="status" class="app-select" wire:model.blur="status">
                                <option value="active">{{ __('نشط') }}</option>
                                <option value="vip">{{ __('عميل مهم (VIP)') }}</option>
                                <option value="inactive">{{ __('متوقف / أرشيف') }}</option>
                            </select>
                            <i class="fas fa-chevron-down select-arrow"></i>
                        </div>
                        @error('status') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="first_contact_date">{{ __('أول تعامل') }}</label>
                        <input type="date" id="first_contact_date" class="app-input" wire:model.blur="first_contact_date" dir="ltr">
                        @error('first_contact_date') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="phone">{{ __('رقم الهاتف') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <input type="tel" id="phone" class="app-input" wire:model.blur="phone" dir="ltr" maxlength="11" placeholder="010xxxxxxxx">
                        @error('phone') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="email">{{ __('البريد الإلكتروني') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <input type="email" id="email" class="app-input" wire:model.blur="email" dir="ltr" maxlength="100" placeholder="example@email.com">
                        @error('email') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field md:col-span-2">
                        <label for="nid">{{ __('الرقم القومي / السجل التجاري') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <input type="text" id="nid" class="app-input" wire:model.blur="nid" dir="ltr" inputmode="numeric" maxlength="14" placeholder="{{ __('مكون من 14 رقم للأفراد') }}">
                        @error('nid') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field md:col-span-2 !mb-0">
                        <label for="address">{{ __('العنوان بالكامل') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <input type="text" id="address" class="app-input" wire:model.blur="address" maxlength="100" placeholder="{{ __('المحافظة، الحي، الشارع، رقم العقار...') }}">
                        @error('address') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Section 2: Internal Notes --}}
            <div class="panel mb-6">
                <div class="panel-header !mb-6 !pb-4 border-b border-[var(--border-color)]">
                    <h3 class="panel-title">
                        <i class="fas fa-sticky-note text-[var(--color-gold)] me-2"></i> {{ __('تقرير وملاحظات المكتب الداخلي') }}
                    </h3>
                </div>

                <div class="field !mb-0">
                    <label for="note">{{ __('ملاحظات') }}</label>
                    <textarea id="note" class="app-input" wire:model.blur="note" rows="4" maxlength="100" placeholder="{{ __('اكتب هنا أي ملاحظات إدارية أو تفاصيل خاصة بملف العميل...') }}"></textarea>
                    @error('note') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Action Bar --}}
            <div class="flex justify-end gap-4 pt-6 border-t border-[var(--border-color)]">
                <a href="{{ route('clients.show', $client->id) }}" class="btn-secondary" wire:navigate>
                    <i class="fas fa-times me-2"></i> {{ __('إلغاء') }}
                </a>
                <button type="submit" class="btn-primary" wire:loading.attr="disabled">
                    <span wire:loading wire:target="save">
                        <i class="fas fa-spinner fa-spin"></i>
                    </span>
                    <span wire:loading.remove wire:target="save">
                        <i class="fas fa-save"></i>
                    </span>
                    <span wire:loading.remove wire:target="save">{{ __('حفظ جميع التعديلات') }}</span>
                    <span wire:loading wire:target="save">{{ __('جاري الحفظ...') }}</span>
                </button>
            </div>

        </form>
    </div>
</div>
