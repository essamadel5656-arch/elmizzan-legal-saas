<div x-data="{ tab: @entangle('activeTab') }">
    <div class="p-6 md:p-8 max-w-7xl mx-auto">

        {{-- Page Header --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div class="flex items-center gap-4">
                @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('lawyers.index') }}" class="btn-secondary !px-3" title="{{ __('العودة للقائمة') }}" aria-label="{{ __('العودة للقائمة') }}" wire:navigate>
                        <i class="fas fa-arrow-left rtl:rotate-180 inline-block"></i>
                    </a>
                @else
                    <a href="{{ route('home') }}" class="btn-secondary !px-3" title="{{ __('العودة للرئيسية') }}" aria-label="{{ __('العودة للرئيسية') }}" wire:navigate>
                        <i class="fas fa-arrow-left rtl:rotate-180 inline-block"></i>
                    </a>
                @endif

                <div class="flex items-center gap-4">
                    @if($lawyer->profile_image)
                        <img src="{{ asset('storage/' . str_replace('public/', '', $lawyer->profile_image)) }}"
                             alt="{{ $lawyer->name }}"
                             class="w-16 h-16 rounded-full object-cover border-2 border-[var(--color-gold)] shrink-0">
                    @else
                        <span class="stat-icon !w-14 !h-14 !text-2xl !rounded-full">
                            {{ $lawyer->initial }}
                        </span>
                    @endif

                    <div>
                        <h1 class="text-2xl font-bold text-[var(--text-primary)] mb-1 flex flex-wrap items-center gap-3">
                            <span>{{ $lawyer->name }}</span>
                            <span class="badge-item badge-primary !text-xs">
                                <i class="fas fa-award"></i> {{ __($lawyer->degree_label) }}
                            </span>
                        </h1>
                        <div class="text-[var(--text-secondary)] text-sm flex flex-wrap items-center gap-4">
                            <span dir="ltr"><strong>#{{ $lawyer->id }}</strong></span>
                            <span>
                                <i class="fas fa-briefcase text-[var(--color-gold)] me-1"></i>
                                {{ $lawyer->specialization ?: __('غير محدد') }}
                            </span>
                            <span>
                                <i class="fas fa-id-badge text-[var(--color-gold)] me-1"></i>
                                {{ __('رقم القيد:') }} <span dir="ltr">{{ $lawyer->license_number }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                @can('update', $lawyer)
                    <a href="{{ route('lawyers.edit', $lawyer->id) }}" class="btn-primary" wire:navigate>
                        <i class="fas fa-edit"></i> {{ __('تعديل البيانات') }}
                    </a>
                @endcan

                @can('delete', $lawyer)
                    <button type="button"
                            class="btn-secondary !border-[var(--color-danger)] !text-[var(--color-danger)]"
                            wire:click="delete"
                            wire:confirm="{{ __('هل أنت متأكد من حذف هذا المحامي نهائياً من النظام؟ لا يمكن التراجع عن هذا الإجراء.') }}">
                        <i class="fas fa-trash-alt me-1.5"></i> {{ __('حذف المحامي') }}
                    </button>
                @endcan
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session()->has('success'))
            <div class="panel-subtle !bg-[rgba(46,204,113,0.1)] !border-[var(--color-success)] text-[var(--color-success)] mb-6 flex items-center gap-3">
                <i class="fas fa-check-circle"></i> <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- KPI Strip --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="panel stat-card !p-4">
                <div>
                    <div class="stat-label">{{ __('إجمالي القضايا المسندة') }}</div>
                    <div class="stat-value">{{ $this->assignedCases->count() }}</div>
                </div>
                <div class="stat-icon"><i class="fas fa-folder-open"></i></div>
            </div>

            <div class="panel stat-card !p-4">
                <div>
                    <div class="stat-label">{{ __('القضايا النشطة') }}</div>
                    <div class="stat-value">{{ $this->activeCasesCount }}</div>
                </div>
                <div class="stat-icon stat-icon-info"><i class="fas fa-balance-scale-right"></i></div>
            </div>

            <div class="panel stat-card !p-4">
                <div>
                    <div class="stat-label">{{ __('القضايا المنتهية') }}</div>
                    <div class="stat-value">{{ $this->closedCasesCount }}</div>
                </div>
                <div class="stat-icon stat-icon-success"><i class="fas fa-gavel"></i></div>
            </div>

            <div class="panel stat-card !p-4">
                <div>
                    <div class="stat-label">{{ __('الجلسات القادمة') }}</div>
                    <div class="stat-value">{{ $this->upcomingSessionsCount }}</div>
                </div>
                <div class="stat-icon stat-icon-warning"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>

        {{-- Tab Navigation --}}
        <div class="flex border-b border-[var(--border-color)] mb-6 overflow-x-auto">
            <button type="button"
                    @click="tab = 'profile'"
                    :class="tab === 'profile' ? 'text-[var(--color-gold)] border-b-2 border-[var(--color-gold)]' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                    class="px-6 py-3 font-bold text-sm transition-colors whitespace-nowrap">
                <i class="fas fa-id-card me-2"></i> {{ __('المعلومات الشخصية والمهنية') }}
            </button>
            <button type="button"
                    @click="tab = 'cases'"
                    :class="tab === 'cases' ? 'text-[var(--color-gold)] border-b-2 border-[var(--color-gold)]' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                    class="px-6 py-3 font-bold text-sm transition-colors whitespace-nowrap">
                <i class="fas fa-balance-scale me-2"></i> {{ __('القضايا المسندة') }}
            </button>
            <button type="button"
                    @click="tab = 'documents'"
                    :class="tab === 'documents' ? 'text-[var(--color-gold)] border-b-2 border-[var(--color-gold)]' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                    class="px-6 py-3 font-bold text-sm transition-colors whitespace-nowrap">
                <i class="fas fa-images me-2"></i> {{ __('المستندات المرفوعة') }}
            </button>
        </div>

        {{-- Profile Tab --}}
        <div x-show="tab === 'profile'" x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="panel">
                    <div class="panel-header !mb-6">
                        <h3 class="panel-title">
                            <i class="fas fa-address-card text-[var(--color-gold)] me-2"></i> {{ __('معلومات الاتصال والترخيص') }}
                        </h3>
                    </div>

                    <div class="flex flex-col gap-2">
                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-phone-alt me-1.5"></i> {{ __('رقم الموبايل') }}</span>
                            <span class="info-row-value">
                                @if($lawyer->phone)
                                    <a href="tel:{{ $lawyer->phone }}" class="text-[var(--text-primary)] hover:text-[var(--color-gold)] transition-colors">
                                        <span dir="ltr">{{ $lawyer->phone }}</span>
                                    </a>
                                @else
                                    <span class="text-muted">{{ __('— غير مسجل —') }}</span>
                                @endif
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-envelope me-1.5"></i> {{ __('البريد الإلكتروني') }}</span>
                            <span class="info-row-value">
                                @if($lawyer->email)
                                    <a href="mailto:{{ $lawyer->email }}" class="text-[var(--text-primary)] hover:text-[var(--color-gold)] transition-colors">
                                        <span dir="ltr">{{ $lawyer->email }}</span>
                                    </a>
                                @else
                                    <span class="text-muted">{{ __('— غير مسجل —') }}</span>
                                @endif
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-award me-1.5"></i> {{ __('درجة القيد') }}</span>
                            <span class="info-row-value">{{ __($lawyer->degree_label) }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-id-badge me-1.5"></i> {{ __('رقم القيد / الترخيص') }}</span>
                            <span class="info-row-value"><span dir="ltr">{{ $lawyer->license_number }}</span></span>
                        </div>

                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-briefcase me-1.5"></i> {{ __('التخصص') }}</span>
                            <span class="info-row-value">{{ $lawyer->specialization ?: __('غير محدد') }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-calendar-alt me-1.5"></i> {{ __('مسجل منذ:') }}</span>
                            <span class="info-row-value">
                                {{ $lawyer->created_at ? $lawyer->created_at->translatedFormat('j F Y') : __('غير مسجل') }}
                            </span>
                        </div>

                        <div class="info-row !border-none">
                            <span class="info-row-label"><i class="fas fa-map-marker-alt me-1.5"></i> {{ __('العنوان') }}</span>
                            <span class="info-row-value text-end">{{ $lawyer->address ?: __('— غير مسجل —') }}</span>
                        </div>
                    </div>
                </div>

                <div class="panel flex flex-col">
                    <div class="panel-header !mb-6">
                        <h3 class="panel-title">
                            <i class="fas fa-user-edit text-[var(--color-gold)] me-2"></i> {{ __('النبذة الشخصية') }}
                        </h3>
                    </div>

                    <div class="flex-1 panel-subtle whitespace-pre-wrap leading-relaxed {{ !$lawyer->bio ? 'flex items-center justify-center text-center text-[var(--text-secondary)] italic' : 'text-[var(--text-primary)]' }}">
                        {{ $lawyer->bio ?: __('لا توجد نبذة شخصية مسجلة لهذا المحامي.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Cases Tab --}}
        <div x-show="tab === 'cases'" x-cloak>
            <div class="panel">
                <div class="panel-header !mb-6">
                    <h3 class="panel-title">
                        <i class="fas fa-balance-scale text-[var(--color-gold)] me-2"></i> {{ __('سجل القضايا المسندة') }}
                    </h3>
                </div>

                @if($this->assignedCases->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>{{ __('رقم القضية') }}</th>
                                    <th>{{ __('الموكل') }}</th>
                                    <th>{{ __('المحكمة') }}</th>
                                    <th>{{ __('الحالة') }}</th>
                                    <th>{{ __('الجلسات') }}</th>
                                    <th>{{ __('إجراءات') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($this->assignedCases as $case)
                                    @php
                                        $badgeClass = 'badge-secondary';
                                        if (in_array($case->status, ['مفتوحة', 'متداولة'], true)) {
                                            $badgeClass = 'badge-success';
                                        } elseif (in_array($case->status, ['محجوزة للحكم', 'مؤجلة', 'معلقة'], true)) {
                                            $badgeClass = 'badge-warning';
                                        } elseif ($case->status === 'مستأنفة') {
                                            $badgeClass = 'badge-appeal';
                                        }
                                    @endphp
                                    <tr wire:key="lawyer-case-{{ $case->id }}">
                                        <td>
                                            <div class="font-bold text-[var(--text-primary)]"><span dir="ltr">{{ $case->case_number }}</span></div>
                                            <div class="text-xs text-[var(--text-secondary)]">
                                                {{ $case->created_at ? $case->created_at->translatedFormat('j F Y') : '' }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($case->clients->isNotEmpty())
                                                <span>{{ $case->clients->pluck('name')->join('، ') }}</span>
                                            @else
                                                <span class="text-muted">{{ __('غير محدد') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>{{ $case->court?->name ?? __('غير محدد') }}</div>
                                            <div class="text-xs text-[var(--text-secondary)]">{{ $case->courtLevel?->name ?? '' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge-item {{ $badgeClass }}">{{ __($case->status) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge-item badge-info"><i class="far fa-calendar-alt"></i> {{ $case->appointments_count ?? 0 }}</span>
                                        </td>
                                        <td>
                                            <div class="table-actions justify-center">
                                                <a href="{{ route('cases.show', $case->id) }}" class="btn-secondary !py-1 !px-3 !rounded-lg text-xs" wire:navigate>
                                                    <i class="fas fa-eye me-1"></i> {{ __('عرض التفاصيل') }}
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-10">
                        <i class="fas fa-folder-open text-5xl text-[var(--border-color)] mb-4"></i>
                        <p class="text-[var(--text-secondary)]">{{ __('لا توجد قضايا مسندة لهذا المحامي حتى الآن.') }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Documents Tab --}}
        <div x-show="tab === 'documents'" x-cloak>
            <div class="panel">
                <div class="panel-header !mb-6">
                    <h3 class="panel-title">
                        <i class="fas fa-images text-[var(--color-gold)] me-2"></i> {{ __('المستندات المرفوعة') }}
                    </h3>
                </div>

                @if($lawyer->national_id_image || $lawyer->bar_card_image)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($lawyer->bar_card_image)
                            <div class="panel-subtle flex flex-col gap-3">
                                <div class="font-bold text-sm text-[var(--text-primary)] flex items-center justify-between">
                                    <span><i class="fas fa-id-badge text-[var(--color-gold)] me-2"></i> {{ __('بطاقة الترخيص / كارنيه النقابة') }}</span>
                                    <a href="{{ asset('storage/' . str_replace('public/', '', $lawyer->bar_card_image)) }}" target="_blank" rel="noopener" class="file-chip">
                                        <i class="fas fa-external-link-alt"></i>
                                        <span>{{ __('عرض بالحجم الكامل') }}</span>
                                    </a>
                                </div>
                                <a href="{{ asset('storage/' . str_replace('public/', '', $lawyer->bar_card_image)) }}" target="_blank" rel="noopener" class="block w-full h-56 rounded-lg overflow-hidden border border-[var(--border-color)] bg-[var(--bg-panel)]">
                                    <img src="{{ asset('storage/' . str_replace('public/', '', $lawyer->bar_card_image)) }}" alt="{{ __('كارنيه النقابة') }}" class="w-full h-full object-contain p-2">
                                </a>
                            </div>
                        @endif

                        @if($lawyer->national_id_image)
                            <div class="panel-subtle flex flex-col gap-3">
                                <div class="font-bold text-sm text-[var(--text-primary)] flex items-center justify-between">
                                    <span><i class="fas fa-id-card text-[var(--color-gold)] me-2"></i> {{ __('صورة الهوية الوطنية') }}</span>
                                    <a href="{{ asset('storage/' . str_replace('public/', '', $lawyer->national_id_image)) }}" target="_blank" rel="noopener" class="file-chip">
                                        <i class="fas fa-external-link-alt"></i>
                                        <span>{{ __('عرض بالحجم الكامل') }}</span>
                                    </a>
                                </div>
                                <a href="{{ asset('storage/' . str_replace('public/', '', $lawyer->national_id_image)) }}" target="_blank" rel="noopener" class="block w-full h-56 rounded-lg overflow-hidden border border-[var(--border-color)] bg-[var(--bg-panel)]">
                                    <img src="{{ asset('storage/' . str_replace('public/', '', $lawyer->national_id_image)) }}" alt="{{ __('الهوية الوطنية') }}" class="w-full h-full object-contain p-2">
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center py-10">
                        <i class="fas fa-id-card text-5xl text-[var(--border-color)] mb-4"></i>
                        <p class="text-[var(--text-secondary)]">{{ __('لا توجد مستندات هوية أو كارنيه مرفوعة لهذا المحامي.') }}</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
