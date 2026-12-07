<div>
    <div class="p-6 md:p-8">
        {{-- Page Header --}}
        <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-primary)] mb-2">{{ __('إدارة العملاء') }}</h1>
                <p class="text-[var(--text-secondary)] text-sm">{{ __('عرض وتتبع بيانات ومقرات جميع العملاء والموكلين') }}</p>
            </div>

            @can('create', \App\Models\Client::class)
                <a href="{{ route('clients.create') }}" class="btn-add-new" wire:navigate>
                    <span class="icon-circle">
                        <i class="fas fa-plus"></i>
                    </span>
                    <span>{{ __('إضافة عميل جديد') }}</span>
                </a>
            @endcan
        </div>

        {{-- Filter Bar --}}
        <div class="panel flex flex-col lg:flex-row gap-4 mb-6 items-center">
            <div class="input-icon-wrap flex-1 w-full">
                <i class="fas fa-search input-icon"></i>
                <input type="text" class="app-input" wire:model.live.debounce.400ms="search" placeholder="{{ __('ابحث عن اسم العميل، الهاتف، الرقم القومي أو العنوان...') }}">
            </div>

            <div class="select-wrap w-full lg:w-52">
                <select class="app-select" wire:model.live="statusFilter" aria-label="{{ __('حالة العميل') }}">
                    <option value="">{{ __('جميع الحالات') }}</option>
                    <option value="active">{{ __('نشط') }}</option>
                    <option value="vip">{{ __('عميل مهم (VIP)') }}</option>
                    <option value="inactive">{{ __('متوقف / أرشيف') }}</option>
                </select>
                <i class="fas fa-chevron-down select-arrow"></i>
            </div>

            <div class="select-wrap w-full lg:w-52">
                <select class="app-select" wire:model.live="typeFilter" aria-label="{{ __('نوع العميل') }}">
                    <option value="">{{ __('جميع الأنواع') }}</option>
                    <option value="individual">{{ __('فرد') }}</option>
                    <option value="company">{{ __('شركة / مؤسسة') }}</option>
                </select>
                <i class="fas fa-chevron-down select-arrow"></i>
            </div>

            @if($search || $statusFilter || $typeFilter)
                <button type="button" class="btn-secondary whitespace-nowrap" wire:click="clearFilters">
                    <i class="fas fa-times me-2"></i> {{ __('مسح الفلاتر') }}
                </button>
            @endif

            <div class="text-[var(--text-secondary)] text-sm whitespace-nowrap ms-auto">
                {{ __('إجمالي النتائج:') }} <span class="font-bold text-[var(--color-gold)]">{{ $this->clients->total() }}</span>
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

        {{-- Clients Grid --}}
        @if($this->clients->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">
                @foreach($this->clients as $client)
                    <div wire:key="client-{{ $client->id }}" class="panel flex flex-col hover:border-[var(--color-gold)] transition-colors duration-300 relative overflow-hidden group">
                        <div class="absolute top-0 start-0 w-full h-1 bg-[var(--color-gold)] scale-x-0 group-hover:scale-x-100 transition-transform duration-300 ltr:origin-left rtl:origin-right"></div>

                        <div class="panel-header border-b border-[var(--border-color)] !pb-4 !mb-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="stat-icon">
                                    {{ $client->initial }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="panel-title !mb-1 truncate" title="{{ $client->name }}">{{ $client->name }}</h3>
                                    <div class="text-xs text-[var(--text-secondary)] flex items-center gap-2">
                                        <span dir="ltr">#{{ $client->id }}</span>
                                        <span>·</span>
                                        <span>{{ $client->type === 'company' ? __('شركة / مؤسسة') : __('فرد') }}</span>
                                    </div>
                                </div>
                            </div>

                            @if($client->status === 'active')
                                <span class="badge-item badge-success shrink-0"><i class="fas fa-check-circle"></i> {{ __('نشط') }}</span>
                            @elseif($client->status === 'vip')
                                <span class="badge-item badge-primary shrink-0"><i class="fas fa-star"></i> {{ __('VIP') }}</span>
                            @elseif($client->status === 'inactive')
                                <span class="badge-item badge-secondary shrink-0"><i class="fas fa-archive"></i> {{ __('أرشيف') }}</span>
                            @endif
                        </div>

                        <div class="flex-1 flex flex-col gap-2 panel-subtle mb-4">
                            @if($client->phone)
                                <div class="info-row !border-none !py-1">
                                    <span class="info-row-label"><i class="fas fa-phone-alt text-[var(--color-gold)] me-2"></i> {{ __('رقم الهاتف') }}</span>
                                    <span class="info-row-value">
                                        <a href="tel:{{ $client->phone }}" class="text-[var(--text-primary)] hover:text-[var(--color-gold)] transition-colors">
                                            <span dir="ltr">{{ $client->phone }}</span>
                                        </a>
                                    </span>
                                </div>
                            @endif
                            @if($client->email)
                                <div class="info-row !border-none !py-1">
                                    <span class="info-row-label"><i class="fas fa-envelope text-[var(--color-gold)] me-2"></i> {{ __('البريد الإلكتروني') }}</span>
                                    <span class="info-row-value truncate">
                                        <a href="mailto:{{ $client->email }}" class="text-[var(--text-primary)] hover:text-[var(--color-gold)] transition-colors">
                                            <span dir="ltr">{{ $client->email }}</span>
                                        </a>
                                    </span>
                                </div>
                            @endif
                            @if($client->nid)
                                <div class="info-row !border-none !py-1">
                                    <span class="info-row-label"><i class="fas fa-id-card text-[var(--color-gold)] me-2"></i> {{ __('الرقم القومي') }}</span>
                                    <span class="info-row-value"><span dir="ltr">{{ $client->nid }}</span></span>
                                </div>
                            @endif
                            @if($client->address)
                                <div class="info-row !border-none !py-1">
                                    <span class="info-row-label"><i class="fas fa-map-marker-alt text-[var(--color-gold)] me-2"></i> {{ __('العنوان') }}</span>
                                    <span class="info-row-value text-sm text-end line-clamp-1" title="{{ $client->address }}">{{ $client->address }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-2 mt-auto">
                            <span class="badge-item badge-info">
                                <i class="fas fa-balance-scale"></i> {{ $client->cases_count }} {{ __('قضية') }}
                            </span>

                            <div class="table-actions">
                                <a href="{{ route('clients.show', $client->id) }}" class="btn-secondary !py-1 !px-3 !rounded-lg text-sm" wire:navigate>
                                    <i class="fas fa-folder-open me-1.5"></i> {{ __('عرض الملف') }}
                                </a>
                                @can('update', $client)
                                    <a href="{{ route('clients.edit', $client->id) }}" class="btn-action btn-action-edit" title="{{ __('تعديل') }}" aria-label="{{ __('تعديل') }}" wire:navigate>
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endcan
                                @can('delete', $client)
                                    <button type="button" class="btn-action btn-action-delete" title="{{ __('حذف') }}" aria-label="{{ __('حذف') }}" wire:click="delete({{ $client->id }})" wire:confirm="{{ __('هل أنت متأكد من حذف هذا العميل نهائياً من النظام؟ لا يمكن التراجع عن هذا الإجراء.') }}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($this->clients->hasPages())
                <div class="pagination">
                    <div class="pagination-info">
                        {{ __('عرض النتائج من') }}
                        <span class="font-bold text-[var(--text-primary)]">{{ $this->clients->firstItem() }}</span>
                        {{ __('إلى') }}
                        <span class="font-bold text-[var(--text-primary)]">{{ $this->clients->lastItem() }}</span>
                        {{ __('من أصل') }}
                        <span class="font-bold text-[var(--text-primary)]">{{ $this->clients->total() }}</span>
                    </div>

                    <div class="pagination-controls">
                        <button type="button"
                                class="pagination-btn"
                                wire:click="previousPage"
                                @disabled($this->clients->onFirstPage())
                                aria-label="{{ __('السابق') }}">
                            <i class="fas fa-chevron-left rtl:rotate-180"></i>
                        </button>

                        @foreach(range(1, $this->clients->lastPage()) as $page)
                            @if($page === 1 || $page === $this->clients->lastPage() || abs($page - $this->clients->currentPage()) <= 1)
                                <button type="button"
                                        class="pagination-btn {{ $page === $this->clients->currentPage() ? 'active' : '' }}"
                                        wire:click="gotoPage({{ $page }})">
                                    {{ $page }}
                                </button>
                            @elseif($page === 2 || $page === $this->clients->lastPage() - 1)
                                <span class="px-1 text-[var(--text-secondary)]">…</span>
                            @endif
                        @endforeach

                        <button type="button"
                                class="pagination-btn"
                                wire:click="nextPage"
                                @disabled(!$this->clients->hasMorePages())
                                aria-label="{{ __('التالي') }}">
                            <i class="fas fa-chevron-right rtl:rotate-180"></i>
                        </button>
                    </div>
                </div>
            @endif
        @else
            <div class="panel text-center py-16">
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-[var(--bg-subtle)] border border-[var(--border-color)] mb-6">
                    <i class="fas {{ ($search || $statusFilter || $typeFilter) ? 'fa-search-minus' : 'fa-users-slash' }} text-4xl text-[var(--text-secondary)]"></i>
                </div>
                <h3 class="text-2xl font-bold text-[var(--text-primary)] mb-2">
                    {{ ($search || $statusFilter || $typeFilter) ? __('لا توجد نتائج مطابقة') : __('لا يوجد عملاء مسجلين') }}
                </h3>
                <p class="text-[var(--text-secondary)] mb-8 max-w-lg mx-auto">
                    {{ ($search || $statusFilter || $typeFilter) ? __('لم نجد أي سجلات مطابقة لهذا البحث، يرجى مراجعة الكلمات أو تفريغ الفلتر والمحاولة مرة أخرى.') : __('لوحة البيانات فارغة حالياً. ابدأ بإضافة العميل الأول للنظام لتتمكن من ربطه بالقضايا والمواعيد.') }}
                </p>

                @if($search || $statusFilter || $typeFilter)
                    <button type="button" class="btn-secondary" wire:click="clearFilters">
                        <i class="fas fa-redo me-2"></i> {{ __('تفريغ البحث والعودة') }}
                    </button>
                @else
                    @can('create', \App\Models\Client::class)
                        <a href="{{ route('clients.create') }}" class="btn-add-new" wire:navigate>
                            <span class="icon-circle">
                                <i class="fas fa-plus"></i>
                            </span>
                            <span>{{ __('إضافة العميل الأول') }}</span>
                        </a>
                    @endcan
                @endif
            </div>
        @endif
    </div>
</div>
