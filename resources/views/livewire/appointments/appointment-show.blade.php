<div>
    <div class="p-6 md:p-8 max-w-5xl mx-auto">

        @php
            $sessionStatus = $appointment->session_status;
            [$statusBadgeClass, $statusIcon, $statusLabel] = match ($sessionStatus) {
                'today'     => ['badge-warning', 'fa-calendar-day', __('اليوم')],
                'postponed' => ['badge-appeal', 'fa-hourglass-half', __('مؤجلة')],
                'upcoming'  => ['badge-info', 'fa-clock', __('قادمة')],
                default     => ['badge-success', 'fa-check-circle', __('مكتملة')],
            };
        @endphp

        {{-- Page Header --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('appointments.index') }}" class="btn-secondary !px-3" title="{{ __('العودة للقائمة') }}" aria-label="{{ __('العودة للقائمة') }}" wire:navigate>
                    <i class="fas fa-arrow-left rtl:rotate-180 inline-block"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-[var(--text-primary)] mb-1 flex flex-wrap items-center gap-3">
                        <i class="fas fa-calendar-check text-[var(--color-gold)]"></i>
                        <span>{{ __('تفاصيل الموعد') }}</span>
                        <span class="text-[var(--color-gold)]" dir="ltr">#{{ $appointment->id }}</span>
                        <span class="badge-item {{ $statusBadgeClass }} !text-xs">
                            <i class="fas {{ $statusIcon }}"></i> {{ $statusLabel }}
                        </span>
                    </h1>
                    <div class="text-[var(--text-secondary)] text-sm flex flex-wrap items-center gap-4">
                        <span>
                            <i class="fas fa-calendar-alt text-[var(--color-gold)] me-1"></i>
                            {{ $appointment->date ? $appointment->date->translatedFormat('l، j F Y') : __('غير محدد') }}
                        </span>
                        @if($appointment->formatted_time)
                            <span>
                                <i class="fas fa-clock text-[var(--color-gold)] me-1"></i>
                                <span dir="ltr">{{ $appointment->formatted_time }}</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('appointments.edit', $appointment->id) }}" class="btn-primary" wire:navigate>
                    <i class="fas fa-edit"></i> {{ __('تعديل الموعد') }}
                </a>

                <button type="button"
                        class="btn-secondary !border-[var(--color-danger)] !text-[var(--color-danger)]"
                        wire:click="delete"
                        wire:confirm="{{ __('هل أنت متأكد من حذف هذا الموعد نهائياً؟ لا يمكن التراجع عن هذا الإجراء.') }}">
                    <i class="fas fa-trash-alt me-1.5"></i> {{ __('حذف الموعد') }}
                </button>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session()->has('success'))
            <div class="panel-subtle !bg-[rgba(46,204,113,0.1)] !border-[var(--color-success)] text-[var(--color-success)] mb-6 flex items-center gap-3">
                <i class="fas fa-check-circle"></i> <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Session Info & Notes --}}
            <div class="panel flex flex-col">
                <div class="panel-header !mb-6">
                    <h3 class="panel-title">
                        <i class="fas fa-clock text-[var(--color-gold)] me-2"></i> {{ __('بيانات الجلسة والملاحظات') }}
                    </h3>
                </div>

                <div class="flex flex-col gap-2 mb-6">
                    <div class="info-row">
                        <span class="info-row-label"><i class="fas fa-calendar-day me-1.5"></i> {{ __('تاريخ الجلسة') }}</span>
                        <span class="info-row-value">
                            {{ $appointment->date ? $appointment->date->translatedFormat('l، j F Y') : __('غير محدد') }}
                        </span>
                    </div>

                    <div class="info-row">
                        <span class="info-row-label"><i class="fas fa-clock me-1.5"></i> {{ __('وقت الجلسة') }}</span>
                        <span class="info-row-value">
                            @if($appointment->formatted_time)
                                <span dir="ltr">{{ $appointment->formatted_time }}</span>
                            @else
                                <span class="text-muted">{{ __('غير محدد') }}</span>
                            @endif
                        </span>
                    </div>

                    <div class="info-row !border-none">
                        <span class="info-row-label"><i class="fas fa-info-circle me-1.5"></i> {{ __('حالة الموعد') }}</span>
                        <span class="info-row-value">
                            <span class="badge-item {{ $statusBadgeClass }}">
                                <i class="fas {{ $statusIcon }}"></i> {{ $statusLabel }}
                            </span>
                        </span>
                    </div>
                </div>

                <div class="font-bold text-sm text-[var(--text-primary)] mb-2 flex items-center gap-2">
                    <i class="fas fa-sticky-note text-[var(--color-gold)]"></i> {{ __('ملاحظات الجلسة') }}
                </div>
                <div class="flex-1 panel-subtle whitespace-pre-wrap leading-relaxed {{ !$appointment->notes ? 'flex items-center justify-center text-center text-[var(--text-secondary)] italic' : 'text-[var(--text-primary)]' }}">
                    {{ $appointment->notes ?: __('لا توجد ملاحظات مسجلة لهذا الموعد.') }}
                </div>
            </div>

            {{-- Linked Case, Clients & Legal Team --}}
            <div class="panel">
                <div class="panel-header !mb-6">
                    <h3 class="panel-title">
                        <i class="fas fa-gavel text-[var(--color-gold)] me-2"></i> {{ __('القضية والأطراف المرتبطة') }}
                    </h3>
                    @if($appointment->case)
                        <a href="{{ route('cases.show', $appointment->case->id) }}" class="btn-secondary !py-1 !px-3 !rounded-lg text-xs" wire:navigate>
                            <i class="fas fa-external-link-alt me-1"></i> {{ __('ملف القضية') }}
                        </a>
                    @endif
                </div>

                @if($appointment->case)
                    <div class="flex flex-col gap-2">
                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-hashtag me-1.5"></i> {{ __('رقم القضية') }}</span>
                            <span class="info-row-value">
                                <a href="{{ route('cases.show', $appointment->case->id) }}" class="text-[var(--color-gold)] hover:underline" wire:navigate>
                                    <span dir="ltr">{{ $appointment->case->case_number }}</span>
                                </a>
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-flag me-1.5"></i> {{ __('حالة القضية') }}</span>
                            <span class="info-row-value">{{ __($appointment->case->status) }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-landmark me-1.5"></i> {{ __('المحكمة') }}</span>
                            <span class="info-row-value">{{ $appointment->case->court?->name ?? __('غير محدد') }}</span>
                        </div>

                        @if($appointment->case->courtLevel)
                            <div class="info-row">
                                <span class="info-row-label"><i class="fas fa-layer-group me-1.5"></i> {{ __('درجة التقاضي') }}</span>
                                <span class="info-row-value">{{ $appointment->case->courtLevel->name }}</span>
                            </div>
                        @endif

                        @if($appointment->case->circuit)
                            <div class="info-row">
                                <span class="info-row-label"><i class="fas fa-sitemap me-1.5"></i> {{ __('الدائرة') }}</span>
                                <span class="info-row-value">{{ $appointment->case->circuit }}</span>
                            </div>
                        @endif

                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-user-shield me-1.5"></i> {{ __('الخصم') }}</span>
                            <span class="info-row-value">{{ $appointment->case->rival_name ?: __('غير محدد') }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-users me-1.5"></i> {{ __('الموكل') }}</span>
                            <span class="info-row-value flex flex-wrap justify-end gap-1.5">
                                @if($appointment->client)
                                    <a href="{{ route('clients.show', $appointment->client->id) }}" class="badge-item badge-primary" wire:navigate>
                                        <i class="fas fa-user"></i> {{ $appointment->client->name }}
                                    </a>
                                @elseif($appointment->case->clients->isNotEmpty())
                                    @foreach($appointment->case->clients as $client)
                                        <a href="{{ route('clients.show', $client->id) }}" class="badge-item badge-primary" wire:navigate>
                                            <i class="fas fa-user"></i> {{ $client->name }}
                                        </a>
                                    @endforeach
                                @else
                                    <span class="text-muted">{{ __('غير محدد') }}</span>
                                @endif
                            </span>
                        </div>

                        <div class="info-row !border-none">
                            <span class="info-row-label"><i class="fas fa-user-tie me-1.5"></i> {{ __('الفريق القانوني') }}</span>
                            <span class="info-row-value flex flex-wrap justify-end gap-1.5">
                                @if($appointment->case->lawyers->isNotEmpty())
                                    @foreach($appointment->case->lawyers as $caseLawyer)
                                        <span class="badge-item badge-secondary">
                                            <i class="fas fa-gavel"></i> {{ $caseLawyer->name }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-muted">{{ __('لم يتم تعيين محامين') }}</span>
                                @endif
                            </span>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8 text-[var(--text-secondary)]">
                        {{ __('لا توجد قضية مرتبطة بهذا الموعد.') }}
                    </div>
                @endif
            </div>

        </div>

    </div>
</div>
