<div>
    <div class="p-6 md:p-8 max-w-6xl mx-auto">

        {{-- Page Header --}}
        <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-primary)] mb-1 flex items-center gap-3">
                    <i class="fas fa-bell text-[var(--color-gold)]"></i>
                    <span>{{ __('الإشعارات والمواعيد') }}</span>
                </h1>
                <p class="text-[var(--text-secondary)] text-sm">
                    {{ __('مواعيد الأيام السبعة القادمة') }} —
                    <span class="font-semibold text-[var(--text-primary)]">{{ now()->translatedFormat('l، j F Y') }}</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('appointments.create') }}" class="btn-add-new" wire:navigate>
                    <span class="icon-circle">
                        <i class="fas fa-plus"></i>
                    </span>
                    <span>{{ __('إضافة موعد جديد') }}</span>
                </a>

                <a href="{{ route('appointments.index') }}" class="btn-secondary" wire:navigate>
                    <i class="fas fa-calendar-alt me-2"></i> {{ __('كل المواعيد') }}
                </a>
            </div>
        </div>

        @if($this->appointments->isEmpty())
            <div class="panel text-center py-16">
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-[var(--bg-subtle)] border border-[var(--border-color)] mb-6">
                    <i class="fas fa-calendar-check text-4xl text-[var(--text-secondary)]"></i>
                </div>
                <h3 class="text-2xl font-bold text-[var(--text-primary)] mb-2">
                    {{ __('لا توجد مواعيد قريبة') }}
                </h3>
                <p class="text-[var(--text-secondary)] max-w-lg mx-auto">
                    {{ __('لا توجد جلسات أو مواعيد مجدولة في الأيام السبعة القادمة.') }}
                </p>
            </div>
        @else
            @php
                $appointmentsByDate = $this->appointments->groupBy(fn($appt) => $appt->date?->format('Y-m-d'))->sortKeys();
                $todayKey = today()->format('Y-m-d');
                $tomorrowKey = today()->addDay()->format('Y-m-d');
            @endphp

            {{-- Summary Badges --}}
            <div class="flex flex-wrap gap-3 mb-8">
                <span class="badge-item badge-primary !py-2 !px-4 !text-sm">
                    <i class="fas fa-calendar-week"></i>
                    <span>{{ __('إجمالي المواعيد:') }}</span>
                    <strong>{{ $this->appointments->count() }}</strong>
                </span>

                @if(isset($appointmentsByDate[$todayKey]))
                    <span class="badge-item badge-warning !py-2 !px-4 !text-sm">
                        <i class="fas fa-calendar-day"></i>
                        <span>{{ __('جلسات اليوم:') }}</span>
                        <strong>{{ $appointmentsByDate[$todayKey]->count() }}</strong>
                    </span>
                @endif

                @if(isset($appointmentsByDate[$tomorrowKey]))
                    <span class="badge-item badge-danger !py-2 !px-4 !text-sm">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ __('مواعيد الغد:') }}</span>
                        <strong>{{ $appointmentsByDate[$tomorrowKey]->count() }}</strong>
                    </span>
                @endif
            </div>

            {{-- Grouped Agenda --}}
            <div class="space-y-8">
                @foreach($appointmentsByDate as $dateKey => $dateAppointments)
                    @php
                        $isToday = $dateKey === $todayKey;
                        $isTomorrow = $dateKey === $tomorrowKey;
                        $parsedDate = \Carbon\Carbon::parse($dateKey);
                    @endphp

                    <div wire:key="agenda-group-{{ $dateKey }}">
                        <div class="panel-subtle flex items-center justify-between gap-3 mb-4 border-s-4 {{ $isTomorrow ? '!border-s-[var(--color-danger)]' : ($isToday ? '!border-s-[var(--color-warning)]' : '!border-s-[var(--color-gold)]') }}">
                            <div class="font-bold text-[var(--text-primary)] flex items-center gap-2.5">
                                <i class="fas {{ $isTomorrow ? 'fa-exclamation-circle text-[var(--color-danger)]' : 'fa-calendar-day text-[var(--color-gold)]' }}"></i>
                                @if($isToday)
                                    <span>{{ __('اليوم') }} — {{ $parsedDate->translatedFormat('l، j F') }}</span>
                                @elseif($isTomorrow)
                                    <span>{{ __('غداً') }} — {{ $parsedDate->translatedFormat('l، j F') }}</span>
                                @else
                                    <span>{{ $parsedDate->translatedFormat('l، j F Y') }}</span>
                                @endif
                            </div>

                            <span class="badge-item {{ $isTomorrow ? 'badge-danger' : 'badge-info' }}">
                                {{ $dateAppointments->count() }} {{ __('موعد') }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            @foreach($dateAppointments as $appointment)
                                @php
                                    $displayClient = $appointment->client ?? $appointment->case?->clients?->first();
                                @endphp
                                <div wire:key="agenda-appt-{{ $appointment->id }}"
                                     class="panel flex flex-col border-s-4 {{ $isTomorrow ? '!border-s-[var(--color-danger)]' : '!border-s-[var(--color-gold)]' }}">
                                    <div class="panel-header border-b border-[var(--border-color)] !pb-3 !mb-3">
                                        <div class="font-bold text-[var(--text-primary)] flex items-center gap-2">
                                            <i class="fas fa-gavel text-[var(--color-gold)]"></i>
                                            @if($appointment->case)
                                                <a href="{{ route('cases.show', $appointment->case->id) }}" class="hover:text-[var(--color-gold)] transition-colors" wire:navigate>
                                                    {{ __('القضية رقم') }} <span dir="ltr">{{ $appointment->case->case_number }}</span>
                                                </a>
                                            @else
                                                <span>{{ __('موعد عام') }}</span>
                                            @endif
                                        </div>

                                        <div class="flex items-center gap-2">
                                            @if($appointment->formatted_time)
                                                <span class="badge-item {{ $isTomorrow ? 'badge-danger' : 'badge-warning' }}">
                                                    <i class="fas fa-clock"></i>
                                                    <span dir="ltr">{{ $appointment->formatted_time }}</span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex flex-col gap-1.5 mb-4">
                                        @if($displayClient)
                                            <div class="info-row !py-1.5">
                                                <span class="info-row-label"><i class="fas fa-user me-1"></i> {{ __('الموكل') }}</span>
                                                <span class="info-row-value">{{ $displayClient->name }}</span>
                                            </div>
                                        @endif

                                        @if($appointment->case?->court)
                                            <div class="info-row !py-1.5">
                                                <span class="info-row-label"><i class="fas fa-landmark me-1"></i> {{ __('المحكمة') }}</span>
                                                <span class="info-row-value">{{ $appointment->case->court->name }}</span>
                                            </div>
                                        @endif

                                        @if($appointment->case?->status)
                                            <div class="info-row !py-1.5 !border-none">
                                                <span class="info-row-label"><i class="fas fa-info-circle me-1"></i> {{ __('حالة القضية') }}</span>
                                                <span class="info-row-value">{{ __($appointment->case->status) }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    @if($appointment->notes)
                                        <div class="panel-subtle text-sm mb-4 border-s-2 !border-s-[var(--color-gold)]">
                                            <div class="text-xs font-bold text-[var(--color-gold)] mb-1">
                                                <i class="fas fa-thumbtack me-1"></i> {{ __('ملاحظات الجلسة') }}
                                            </div>
                                            <p class="text-[var(--text-primary)] whitespace-pre-wrap">{{ $appointment->notes }}</p>
                                        </div>
                                    @endif

                                    <div class="mt-auto flex justify-end gap-2 pt-2">
                                        <a href="{{ route('appointments.show', $appointment->id) }}" class="btn-secondary !py-1 !px-3 !rounded-lg text-xs" wire:navigate>
                                            <i class="fas fa-eye me-1"></i> {{ __('التفاصيل') }}
                                        </a>
                                        <a href="{{ route('appointments.edit', $appointment->id) }}" class="btn-action btn-action-edit" title="{{ __('تعديل') }}" wire:navigate>
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>
