<div>
    <div class="p-6 md:p-8 max-w-7xl mx-auto">

        {{-- Page Header --}}
        <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-primary)] mb-2 flex items-center gap-3">
                    <i class="fas fa-calendar-check text-[var(--color-gold)]"></i>
                    <span>{{ __('إدارة المواعيد والجلسات') }}</span>
                </h1>
                <p class="text-[var(--text-secondary)] text-sm">
                    {{ __('عرض وتتبع جميع الجلسات القضائية والمواعيد المجدولة في النظام') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('appointments.notifications') }}" class="btn-secondary" wire:navigate>
                    <i class="fas fa-bell text-[var(--color-gold)] me-2"></i>
                    <span>{{ __('مواعيد الأسبوع القادم') }}</span>
                </a>

                <a href="{{ route('appointments.create') }}" class="btn-add-new" wire:navigate>
                    <span class="icon-circle">
                        <i class="fas fa-plus"></i>
                    </span>
                    <span>{{ __('إضافة موعد جديد') }}</span>
                </a>
            </div>
        </div>

        {{-- KPI Strip --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <button type="button"
                    wire:click="setFilter('today')"
                    class="panel stat-card !p-4 text-start transition-colors {{ $statusFilter === 'today' ? '!border-[var(--color-gold)]' : '' }}">
                <div>
                    <div class="stat-label">{{ __('جلسات اليوم') }}</div>
                    <div class="stat-value">{{ $this->todayCount }}</div>
                </div>
                <div class="stat-icon stat-icon-warning"><i class="fas fa-calendar-day"></i></div>
            </button>

            <button type="button"
                    wire:click="setFilter('upcoming')"
                    class="panel stat-card !p-4 text-start transition-colors {{ $statusFilter === 'upcoming' ? '!border-[var(--color-gold)]' : '' }}">
                <div>
                    <div class="stat-label">{{ __('مواعيد قادمة') }}</div>
                    <div class="stat-value">{{ $this->upcomingCount }}</div>
                </div>
                <div class="stat-icon stat-icon-info"><i class="fas fa-clock"></i></div>
            </button>

            <button type="button"
                    wire:click="setFilter('completed')"
                    class="panel stat-card !p-4 text-start transition-colors {{ $statusFilter === 'completed' ? '!border-[var(--color-gold)]' : '' }}">
                <div>
                    <div class="stat-label">{{ __('منقضية / مكتملة') }}</div>
                    <div class="stat-value">{{ $this->completedCount }}</div>
                </div>
                <div class="stat-icon stat-icon-success"><i class="fas fa-check-double"></i></div>
            </button>

            <button type="button"
                    wire:click="setFilter('postponed')"
                    class="panel stat-card !p-4 text-start transition-colors {{ $statusFilter === 'postponed' ? '!border-[var(--color-gold)]' : '' }}">
                <div>
                    <div class="stat-label">{{ __('قضايا مؤجلة') }}</div>
                    <div class="stat-value">{{ $this->postponedCount }}</div>
                </div>
                <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
            </button>
        </div>

        {{-- Filter Bar --}}
        <div class="panel flex flex-col lg:flex-row gap-4 mb-6 items-center">
            <div class="input-icon-wrap flex-1 w-full">
                <i class="fas fa-search input-icon"></i>
                <input type="text"
                       class="app-input"
                       wire:model.live.debounce.400ms="search"
                       placeholder="{{ __('ابحث برقم القضية، اسم الموكل، الخصم، أو ملاحظات الجلسة...') }}">
            </div>

            <div class="select-wrap w-full lg:w-60">
                <select class="app-select" wire:model.live="statusFilter" aria-label="{{ __('الحالة') }}">
                    <option value="">{{ __('جميع المواعيد') }}</option>
                    <option value="today">{{ __('جلسات اليوم') }}</option>
                    <option value="upcoming">{{ __('مواعيد قادمة') }}</option>
                    <option value="completed">{{ __('منقضية / مكتملة') }}</option>
                    <option value="postponed">{{ __('مؤجلة') }}</option>
                </select>
                <i class="fas fa-chevron-down select-arrow"></i>
            </div>

            @if($search || $statusFilter)
                <button type="button" class="btn-secondary whitespace-nowrap" wire:click="clearFilters">
                    <i class="fas fa-times me-2"></i> {{ __('مسح الفلاتر') }}
                </button>
            @endif

            <div class="text-[var(--text-secondary)] text-sm whitespace-nowrap ms-auto">
                {{ __('إجمالي النتائج:') }} <span class="font-bold text-[var(--color-gold)]">{{ $this->appointments->total() }}</span>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session()->has('success'))
            <div class="panel-subtle !bg-[rgba(46,204,113,0.1)] !border-[var(--color-success)] text-[var(--color-success)] mb-6 flex items-center gap-3">
                <i class="fas fa-check-circle"></i> <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="panel-subtle !bg-[rgba(231,76,60,0.1)] !border-[var(--color-danger)] text-[var(--color-danger)] mb-6 flex items-center gap-3">
                <i class="fas fa-exclamation-circle"></i> <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Appointments Table --}}
        @if($this->appointments->isNotEmpty())
            <div class="panel !p-0 overflow-hidden mb-8">
                <div class="overflow-x-auto">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('رقم القضية') }}</th>
                                <th>{{ __('الموكل / المحكمة') }}</th>
                                <th>{{ __('التاريخ والوقت') }}</th>
                                <th>{{ __('الحالة') }}</th>
                                <th>{{ __('تفاصيل الجلسة أو الموعد') }}</th>
                                <th>{{ __('إجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($this->appointments as $appointment)
                                @php
                                    $sessionStatus = $appointment->session_status;
                                    [$statusBadgeClass, $statusIcon, $statusLabel] = match ($sessionStatus) {
                                        'today'     => ['badge-warning', 'fa-calendar-day', __('اليوم')],
                                        'postponed' => ['badge-appeal', 'fa-hourglass-half', __('مؤجلة')],
                                        'upcoming'  => ['badge-info', 'fa-clock', __('قادمة')],
                                        default     => ['badge-success', 'fa-check-circle', __('مكتملة')],
                                    };

                                    $displayClient = $appointment->client
                                        ?? $appointment->case?->clients?->first();
                                @endphp
                                <tr wire:key="appt-{{ $appointment->id }}">
                                    <td>
                                        <span class="font-bold text-[var(--text-secondary)]"><span dir="ltr">#{{ $appointment->id }}</span></span>
                                    </td>

                                    <td>
                                        @if($appointment->case)
                                            <a href="{{ route('cases.show', $appointment->case->id) }}" class="badge-item badge-primary hover:border-[var(--color-gold)]" wire:navigate>
                                                <i class="fas fa-folder-open"></i>
                                                <span dir="ltr">{{ $appointment->case->case_number }}</span>
                                            </a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="flex flex-col gap-0.5">
                                            @if($displayClient)
                                                <a href="{{ route('clients.show', $displayClient->id) }}" class="font-bold text-[var(--text-primary)] hover:text-[var(--color-gold)] transition-colors" wire:navigate>
                                                    {{ $displayClient->name }}
                                                </a>
                                            @else
                                                <span class="text-[var(--text-secondary)]">{{ __('غير محدد') }}</span>
                                            @endif

                                            @if($appointment->case?->court)
                                                <span class="text-xs text-[var(--text-secondary)]">
                                                    <i class="fas fa-landmark text-[var(--color-gold)] me-1"></i>
                                                    {{ $appointment->case->court->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <div class="flex flex-col gap-1">
                                            <span class="font-bold text-[var(--text-primary)]">
                                                <i class="fas fa-calendar-alt text-[var(--color-gold)] me-1.5"></i>
                                                {{ $appointment->date ? $appointment->date->translatedFormat('j F Y') : __('غير محدد') }}
                                            </span>
                                            <span class="text-xs text-[var(--text-secondary)]">
                                                <i class="fas fa-clock me-1.5"></i>
                                                @if($appointment->formatted_time)
                                                    <span dir="ltr">{{ $appointment->formatted_time }}</span>
                                                @else
                                                    {{ __('غير محدد') }}
                                                @endif
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge-item {{ $statusBadgeClass }}">
                                            <i class="fas {{ $statusIcon }}"></i> {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="max-w-xs truncate text-[var(--text-secondary)]" title="{{ $appointment->notes }}">
                                            {{ $appointment->notes ?: __('لا توجد ملاحظات') }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-actions justify-center">
                                            <a href="{{ route('appointments.show', $appointment->id) }}" class="btn-secondary !py-1 !px-3 !rounded-lg text-xs" title="{{ __('عرض التفاصيل') }}" wire:navigate>
                                                <i class="fas fa-eye me-1"></i> {{ __('عرض') }}
                                            </a>

                                            <a href="{{ route('appointments.edit', $appointment->id) }}" class="btn-action btn-action-edit" title="{{ __('تعديل') }}" aria-label="{{ __('تعديل') }}" wire:navigate>
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button type="button"
                                                    class="btn-action btn-action-delete"
                                                    title="{{ __('حذف الموعد') }}"
                                                    aria-label="{{ __('حذف الموعد') }}"
                                                    wire:click="delete({{ $appointment->id }})"
                                                    wire:confirm="{{ __('هل أنت متأكد من حذف هذا الموعد نهائياً؟ لا يمكن التراجع عن هذا الإجراء.') }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($this->appointments->hasPages())
                <div class="pagination">
                    <div class="pagination-info">
                        {{ __('عرض النتائج من') }}
                        <span class="font-bold text-[var(--text-primary)]">{{ $this->appointments->firstItem() }}</span>
                        {{ __('إلى') }}
                        <span class="font-bold text-[var(--text-primary)]">{{ $this->appointments->lastItem() }}</span>
                        {{ __('من أصل') }}
                        <span class="font-bold text-[var(--text-primary)]">{{ $this->appointments->total() }}</span>
                    </div>

                    <div class="pagination-controls">
                        <button type="button"
                                class="pagination-btn"
                                wire:click="previousPage"
                                @disabled($this->appointments->onFirstPage())
                                aria-label="{{ __('السابق') }}">
                            <i class="fas fa-chevron-left rtl:rotate-180"></i>
                        </button>

                        @foreach(range(1, $this->appointments->lastPage()) as $page)
                            @if($page === 1 || $page === $this->appointments->lastPage() || abs($page - $this->appointments->currentPage()) <= 1)
                                <button type="button"
                                        class="pagination-btn {{ $page === $this->appointments->currentPage() ? 'active' : '' }}"
                                        wire:click="gotoPage({{ $page }})">
                                    {{ $page }}
                                </button>
                            @elseif($page === 2 || $page === $this->appointments->lastPage() - 1)
                                <span class="px-1 text-[var(--text-secondary)]">…</span>
                            @endif
                        @endforeach

                        <button type="button"
                                class="pagination-btn"
                                wire:click="nextPage"
                                @disabled(!$this->appointments->hasMorePages())
                                aria-label="{{ __('التالي') }}">
                            <i class="fas fa-chevron-right rtl:rotate-180"></i>
                        </button>
                    </div>
                </div>
            @endif
        @else
            <div class="panel text-center py-16">
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-[var(--bg-subtle)] border border-[var(--border-color)] mb-6">
                    <i class="fas {{ ($search || $statusFilter) ? 'fa-search-minus' : 'fa-calendar-times' }} text-4xl text-[var(--text-secondary)]"></i>
                </div>
                <h3 class="text-2xl font-bold text-[var(--text-primary)] mb-2">
                    {{ ($search || $statusFilter) ? __('لا توجد نتائج مطابقة') : __('لا توجد مواعيد مسجلة') }}
                </h3>
                <p class="text-[var(--text-secondary)] mb-8 max-w-lg mx-auto">
                    {{ ($search || $statusFilter) ? __('لم نجد أي جلسات أو مواعيد مطابقة لمعايير البحث الحالية.') : __('ابدأ بجدولة أول جلسة قضائية أو موعد موكل لمتابعته من هنا.') }}
                </p>

                @if($search || $statusFilter)
                    <button type="button" class="btn-secondary" wire:click="clearFilters">
                        <i class="fas fa-redo me-2"></i> {{ __('تفريغ البحث والعودة') }}
                    </button>
                @else
                    <a href="{{ route('appointments.create') }}" class="btn-add-new" wire:navigate>
                        <span class="icon-circle">
                            <i class="fas fa-plus"></i>
                        </span>
                        <span>{{ __('إضافة موعد جديد') }}</span>
                    </a>
                @endif
            </div>
        @endif

    </div>
</div>
