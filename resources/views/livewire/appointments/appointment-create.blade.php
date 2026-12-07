<div>
    <div class="p-6 md:p-8 max-w-3xl mx-auto">

        @php
            $backUrl = $lockedCase ? route('cases.show', $lockedCase->id) : route('appointments.index');
            $backLabel = $lockedCase ? __('رجوع للقضية') : __('العودة للقائمة');
        @endphp

        {{-- Page Header --}}
        <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-primary)] mb-1 flex items-center gap-3">
                    <i class="fas fa-calendar-plus text-[var(--color-gold)]"></i>
                    <span>{{ __('إضافة موعد جديد') }}</span>
                </h1>
                <p class="text-[var(--text-secondary)] text-sm">
                    {{ __('سجل موعداً جديداً لجلسة قضائية أو اجتماع مع موكل') }}
                </p>
            </div>

            <a href="{{ $backUrl }}" class="btn-secondary" wire:navigate>
                <i class="fas fa-arrow-left rtl:rotate-180 inline-block me-2"></i> {{ $backLabel }}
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
            <div class="panel mb-6">
                <div class="panel-header !mb-6 !pb-4 border-b border-[var(--border-color)]">
                    <h3 class="panel-title">
                        <i class="fas fa-calendar-alt text-[var(--color-gold)] me-2"></i> {{ __('تفاصيل الجلسة أو الموعد') }}
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Case Selection --}}
                    <div class="field md:col-span-2">
                        <label for="case_id">{{ __('القضية') }} <span class="text-[var(--color-danger)]">*</span></label>
                        @if($lockedCase)
                            <div class="panel-subtle flex items-center justify-between">
                                <span class="font-bold text-[var(--text-primary)] flex items-center gap-2">
                                    <i class="fas fa-folder-open text-[var(--color-gold)]"></i>
                                    <span dir="ltr">#{{ $lockedCase->case_number }}</span>
                                </span>
                                <span class="badge-item badge-info">{{ __($lockedCase->status) }}</span>
                            </div>
                        @else
                            <div class="select-wrap">
                                <select id="case_id" class="app-select" wire:model.live="case_id">
                                    <option value="">{{ __('-- اختر القضية المرتبطة --') }}</option>
                                    @foreach($this->availableCases as $caseOption)
                                        <option value="{{ $caseOption->id }}">
                                            {{ $caseOption->case_number }}
                                            @if($caseOption->clients->isNotEmpty())
                                                — {{ $caseOption->clients->pluck('name')->join('، ') }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down select-arrow"></i>
                            </div>
                        @endif
                        @error('case_id') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    {{-- Optional Client Selection --}}
                    @if($this->availableClients->isNotEmpty())
                        <div class="field md:col-span-2">
                            <label for="client_id">{{ __('الموكل المعني (اختياري)') }}</label>
                            <div class="select-wrap">
                                <select id="client_id" class="app-select" wire:model.blur="client_id">
                                    <option value="">{{ __('-- جميع موكلي القضية --') }}</option>
                                    @foreach($this->availableClients as $clientOption)
                                        <option value="{{ $clientOption->id }}">{{ $clientOption->name }}</option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down select-arrow"></i>
                            </div>
                            @error('client_id') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    <div class="field">
                        <label for="date">{{ __('التاريخ') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <input type="date" id="date" class="app-input" wire:model.blur="date" dir="ltr">
                        @error('date') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="time">{{ __('الوقت') }} <span class="text-[var(--color-danger)]">*</span></label>
                        <input type="time" id="time" class="app-input" wire:model.blur="time" dir="ltr">
                        @error('time') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="field md:col-span-2 !mb-0">
                        <label for="notes">{{ __('ملاحظات أو تفاصيل الجلسة') }}</label>
                        <textarea id="notes"
                                  class="app-input"
                                  wire:model.blur="notes"
                                  rows="4"
                                  maxlength="2000"
                                  placeholder="{{ __('اكتب أي ملاحظات خاصة بالجلسة أو المطلوب تجهيزه...') }}"></textarea>
                        @error('notes') <p class="text-[var(--color-danger)] text-sm mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Action Bar --}}
            <div class="flex justify-end gap-4 pt-6 border-t border-[var(--border-color)]">
                <a href="{{ $backUrl }}" class="btn-secondary" wire:navigate>
                    <i class="fas fa-times me-2"></i> {{ __('إلغاء') }}
                </a>
                <button type="submit" class="btn-primary" wire:loading.attr="disabled">
                    <span wire:loading wire:target="save">
                        <i class="fas fa-spinner fa-spin"></i>
                    </span>
                    <span wire:loading.remove wire:target="save">
                        <i class="fas fa-save"></i>
                    </span>
                    <span wire:loading.remove wire:target="save">{{ __('حفظ الموعد') }}</span>
                    <span wire:loading wire:target="save">{{ __('جاري الحفظ...') }}</span>
                </button>
            </div>
        </form>

    </div>
</div>
