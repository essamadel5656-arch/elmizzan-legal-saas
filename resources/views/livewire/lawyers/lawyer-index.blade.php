<div>
    <div class="p-6 md:p-8 max-w-7xl mx-auto">

        {{-- Page Header --}}
        <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-primary)] mb-2 flex items-center gap-3">
                    <i class="fas fa-user-tie text-[var(--color-gold)]"></i>
                    <span>{{ __('قائمة المحامين') }}</span>
                </h1>
                <p class="text-[var(--text-secondary)] text-sm">
                    {{ __('عرض وتتبع وإدارة بيانات جميع المحامين العاملين بالمكتب') }}
                </p>
            </div>

            @can('create', \App\Models\Lawyer::class)
                <a href="{{ route('lawyers.create') }}" class="btn-add-new" wire:navigate>
                    <span class="icon-circle">
                        <i class="fas fa-plus"></i>
                    </span>
                    <span>{{ __('إضافة محامي جديد') }}</span>
                </a>
            @endcan
        </div>

        {{-- Filter Bar --}}
        <div class="panel flex flex-col lg:flex-row gap-4 mb-6 items-center">
            <div class="input-icon-wrap flex-1 w-full">
                <i class="fas fa-search input-icon"></i>
                <input type="text"
                       class="app-input"
                       wire:model.live.debounce.400ms="search"
                       placeholder="{{ __('ابحث باسم المحامي، رقم القيد، التخصص، الهاتف أو البريد...') }}">
            </div>

            <div class="select-wrap w-full lg:w-56">
                <select class="app-select" wire:model.live="degree" aria-label="{{ __('درجة المحامي') }}">
                    <option value="">{{ __('جميع الدرجات') }}</option>
                    <option value="نقض">{{ __('نقض') }}</option>
                    <option value="استئناف">{{ __('استئناف') }}</option>
                    <option value="ابتدائي">{{ __('ابتدائي') }}</option>
                    <option value="جدول_عام">{{ __('جدول عام') }}</option>
                </select>
                <i class="fas fa-chevron-down select-arrow"></i>
            </div>

            @if($search || $degree)
                <button type="button" class="btn-secondary whitespace-nowrap" wire:click="clearFilters">
                    <i class="fas fa-times me-2"></i> {{ __('مسح الفلاتر') }}
                </button>
            @endif

            <div class="text-[var(--text-secondary)] text-sm whitespace-nowrap ms-auto">
                {{ __('إجمالي النتائج:') }} <span class="font-bold text-[var(--color-gold)]">{{ $this->lawyers->total() }}</span>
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

        {{-- Lawyers Table / Cards --}}
        @if($this->lawyers->isNotEmpty())
            <div class="panel !p-0 overflow-hidden mb-8">
                <div class="overflow-x-auto">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>{{ __('المعرف') }}</th>
                                <th>{{ __('اسم المحامي') }}</th>
                                <th>{{ __('درجة القيد') }}</th>
                                <th>{{ __('التخصص') }}</th>
                                <th>{{ __('رقم القيد') }}</th>
                                <th>{{ __('رقم الموبايل') }}</th>
                                <th>{{ __('القضايا') }}</th>
                                <th>{{ __('إجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($this->lawyers as $lawyer)
                                @php
                                    $degreeBadge = match ($lawyer->degree) {
                                        'نقض'      => 'badge-primary',
                                        'استئناف'  => 'badge-info',
                                        'ابتدائي'  => 'badge-success',
                                        default    => 'badge-secondary',
                                    };
                                @endphp
                                <tr wire:key="lawyer-{{ $lawyer->id }}">
                                    <td>
                                        <span class="font-bold text-[var(--text-secondary)]"><span dir="ltr">#{{ $lawyer->id }}</span></span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            @if($lawyer->profile_image)
                                                <img src="{{ asset('storage/' . str_replace('public/', '', $lawyer->profile_image)) }}"
                                                     alt="{{ $lawyer->name }}"
                                                     class="w-10 h-10 rounded-full object-cover border border-[var(--border-color)] shrink-0">
                                            @else
                                                <span class="stat-icon !w-10 !h-10 !rounded-full !text-sm">
                                                    {{ $lawyer->initial }}
                                                </span>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="font-bold text-[var(--text-primary)] truncate">{{ $lawyer->name }}</div>
                                                @if($lawyer->email)
                                                    <div class="text-xs text-[var(--text-secondary)] truncate">
                                                        <span dir="ltr">{{ $lawyer->email }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-item {{ $degreeBadge }}">
                                            <i class="fas fa-award"></i> {{ __($lawyer->degree_label) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-[var(--text-primary)] font-medium">{{ $lawyer->specialization ?: __('غير محدد') }}</span>
                                    </td>
                                    <td>
                                        <span class="font-semibold text-[var(--text-primary)]"><span dir="ltr">{{ $lawyer->license_number }}</span></span>
                                    </td>
                                    <td>
                                        @if($lawyer->phone)
                                            <a href="tel:{{ $lawyer->phone }}" class="text-[var(--text-primary)] hover:text-[var(--color-gold)] transition-colors">
                                                <span dir="ltr">{{ $lawyer->phone }}</span>
                                            </a>
                                        @else
                                            <span class="text-muted">{{ __('— غير مسجل —') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge-item badge-info">
                                            <i class="fas fa-balance-scale"></i> {{ $lawyer->total_cases_count ?? 0 }} {{ __('قضية') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions justify-center">
                                            @can('view', $lawyer)
                                                <a href="{{ route('lawyers.show', $lawyer->id) }}" class="btn-secondary !py-1 !px-3 !rounded-lg text-xs" title="{{ __('عرض الملف') }}" wire:navigate>
                                                    <i class="fas fa-eye me-1"></i> {{ __('عرض الملف') }}
                                                </a>
                                            @endcan

                                            @can('update', $lawyer)
                                                <a href="{{ route('lawyers.edit', $lawyer->id) }}" class="btn-action btn-action-edit" title="{{ __('تعديل') }}" aria-label="{{ __('تعديل') }}" wire:navigate>
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endcan

                                            @can('delete', $lawyer)
                                                <button type="button"
                                                        class="btn-action btn-action-delete"
                                                        title="{{ __('حذف المحامي') }}"
                                                        aria-label="{{ __('حذف المحامي') }}"
                                                        wire:click="delete({{ $lawyer->id }})"
                                                        wire:confirm="{{ __('هل أنت متأكد من حذف هذا المحامي نهائياً من النظام؟ لا يمكن التراجع عن هذا الإجراء.') }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($this->lawyers->hasPages())
                <div class="pagination">
                    <div class="pagination-info">
                        {{ __('عرض النتائج من') }}
                        <span class="font-bold text-[var(--text-primary)]">{{ $this->lawyers->firstItem() }}</span>
                        {{ __('إلى') }}
                        <span class="font-bold text-[var(--text-primary)]">{{ $this->lawyers->lastItem() }}</span>
                        {{ __('من أصل') }}
                        <span class="font-bold text-[var(--text-primary)]">{{ $this->lawyers->total() }}</span>
                    </div>

                    <div class="pagination-controls">
                        <button type="button"
                                class="pagination-btn"
                                wire:click="previousPage"
                                @disabled($this->lawyers->onFirstPage())
                                aria-label="{{ __('السابق') }}">
                            <i class="fas fa-chevron-left rtl:rotate-180"></i>
                        </button>

                        @foreach(range(1, $this->lawyers->lastPage()) as $page)
                            @if($page === 1 || $page === $this->lawyers->lastPage() || abs($page - $this->lawyers->currentPage()) <= 1)
                                <button type="button"
                                        class="pagination-btn {{ $page === $this->lawyers->currentPage() ? 'active' : '' }}"
                                        wire:click="gotoPage({{ $page }})">
                                    {{ $page }}
                                </button>
                            @elseif($page === 2 || $page === $this->lawyers->lastPage() - 1)
                                <span class="px-1 text-[var(--text-secondary)]">…</span>
                            @endif
                        @endforeach

                        <button type="button"
                                class="pagination-btn"
                                wire:click="nextPage"
                                @disabled(!$this->lawyers->hasMorePages())
                                aria-label="{{ __('التالي') }}">
                            <i class="fas fa-chevron-right rtl:rotate-180"></i>
                        </button>
                    </div>
                </div>
            @endif
        @else
            <div class="panel text-center py-16">
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-[var(--bg-subtle)] border border-[var(--border-color)] mb-6">
                    <i class="fas {{ ($search || $degree) ? 'fa-search-minus' : 'fa-user-tie' }} text-4xl text-[var(--text-secondary)]"></i>
                </div>
                <h3 class="text-2xl font-bold text-[var(--text-primary)] mb-2">
                    {{ ($search || $degree) ? __('لا توجد نتائج مطابقة') : __('لا يوجد محامون مسجلون') }}
                </h3>
                <p class="text-[var(--text-secondary)] mb-8 max-w-lg mx-auto">
                    {{ ($search || $degree) ? __('لا يوجد محامون يطابقون الفلاتر المحددة، يرجى تعديل البحث أو تفريغ الفلاتر.') : __('لم يتم إضافة أي محامين للنظام حتى الآن. ابدأ بإضافة المحامي الأول لربطه بالقضايا والجلسات.') }}
                </p>

                @if($search || $degree)
                    <button type="button" class="btn-secondary" wire:click="clearFilters">
                        <i class="fas fa-redo me-2"></i> {{ __('تفريغ البحث والعودة') }}
                    </button>
                @else
                    @can('create', \App\Models\Lawyer::class)
                        <a href="{{ route('lawyers.create') }}" class="btn-add-new" wire:navigate>
                            <span class="icon-circle">
                                <i class="fas fa-plus"></i>
                            </span>
                            <span>{{ __('إضافة المحامي الأول') }}</span>
                        </a>
                    @endcan
                @endif
            </div>
        @endif

    </div>
</div>
