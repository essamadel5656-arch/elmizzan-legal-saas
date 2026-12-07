<div x-data="{ tab: @entangle('activeTab') }">
    <div class="p-6 md:p-8 max-w-7xl mx-auto">

        {{-- Page Header --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('clients.index') }}" class="btn-secondary !px-3" title="{{ __('العودة للقائمة') }}" aria-label="{{ __('العودة للقائمة') }}" wire:navigate>
                    <i class="fas fa-arrow-left rtl:rotate-180 inline-block"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-[var(--text-primary)] mb-1 flex flex-wrap items-center gap-3">
                        <span class="stat-icon !w-10 !h-10 !text-lg !rounded-full">{{ $client->initial }}</span>
                        <span>{{ $client->name }}</span>
                        @if($client->status === 'active')
                            <span class="badge-item badge-success !text-xs"><i class="fas fa-check-circle"></i> {{ __('نشط') }}</span>
                        @elseif($client->status === 'vip')
                            <span class="badge-item badge-primary !text-xs"><i class="fas fa-star"></i> {{ __('VIP') }}</span>
                        @elseif($client->status === 'inactive')
                            <span class="badge-item badge-secondary !text-xs"><i class="fas fa-archive"></i> {{ __('أرشيف') }}</span>
                        @endif
                    </h1>
                    <div class="text-[var(--text-secondary)] text-sm flex flex-wrap items-center gap-4">
                        <span dir="ltr"><strong>#{{ $client->id }}</strong></span>
                        <span>
                            <i class="fas {{ $client->type === 'company' ? 'fa-building' : 'fa-user' }} text-[var(--color-gold)] me-1"></i>
                            {{ $client->type === 'company' ? __('شركة / مؤسسة') : __('فرد') }}
                        </span>
                        <span>
                            <i class="fas fa-calendar-alt text-[var(--color-gold)] me-1"></i>
                            {{ __('مسجل منذ:') }} {{ $client->created_at ? $client->created_at->translatedFormat('j F Y') : __('غير مسجل') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                @can('update', $client)
                    <a href="{{ route('clients.edit', $client->id) }}" class="btn-primary" wire:navigate>
                        <i class="fas fa-edit"></i> {{ __('تعديل البيانات') }}
                    </a>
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
                    <div class="stat-label">{{ __('إجمالي المدفوع') }}</div>
                    <div class="stat-value text-[var(--color-success)] flex items-baseline gap-1">
                        <span dir="ltr">{{ number_format($this->totalPaid, 2) }}</span>
                        <span class="text-sm font-normal">{{ __('ج.م') }}</span>
                    </div>
                </div>
                <div class="stat-icon stat-icon-warning"><i class="fas fa-wallet"></i></div>
            </div>

            <div class="panel stat-card !p-4">
                <div>
                    <div class="stat-label">{{ __('طلبات المستندات') }}</div>
                    <div class="stat-value">{{ $this->documentRequestsCount }}</div>
                </div>
                <div class="stat-icon"><i class="fas fa-file-invoice"></i></div>
            </div>
        </div>

        {{-- Tab Navigation --}}
        <div class="flex border-b border-[var(--border-color)] mb-6 overflow-x-auto">
            <button type="button"
                    @click="tab = 'profile'"
                    :class="tab === 'profile' ? 'text-[var(--color-gold)] border-b-2 border-[var(--color-gold)]' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                    class="px-6 py-3 font-bold text-sm transition-colors whitespace-nowrap">
                <i class="fas fa-id-card me-2"></i> {{ __('ملف العميل') }}
            </button>
            <button type="button"
                    @click="tab = 'cases'"
                    :class="tab === 'cases' ? 'text-[var(--color-gold)] border-b-2 border-[var(--color-gold)]' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                    class="px-6 py-3 font-bold text-sm transition-colors whitespace-nowrap">
                <i class="fas fa-balance-scale me-2"></i> {{ __('القضايا') }}
            </button>
            <button type="button"
                    @click="tab = 'financials'"
                    :class="tab === 'financials' ? 'text-[var(--color-gold)] border-b-2 border-[var(--color-gold)]' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                    class="px-6 py-3 font-bold text-sm transition-colors whitespace-nowrap">
                <i class="fas fa-money-bill-wave me-2"></i> {{ __('الماليات') }}
            </button>
            <button type="button"
                    @click="tab = 'documents'"
                    :class="tab === 'documents' ? 'text-[var(--color-gold)] border-b-2 border-[var(--color-gold)]' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                    class="px-6 py-3 font-bold text-sm transition-colors whitespace-nowrap">
                <i class="fas fa-folder me-2"></i> {{ __('المستندات') }}
            </button>
        </div>

        {{-- Profile Tab --}}
        <div x-show="tab === 'profile'" x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Contact Info --}}
                <div class="panel">
                    <div class="panel-header !mb-6">
                        <h3 class="panel-title"><i class="fas fa-address-book text-[var(--color-gold)] me-2"></i> {{ __('بيانات الاتصال والهوية') }}</h3>
                    </div>

                    <div class="flex flex-col gap-2">
                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-phone-alt me-1.5"></i> {{ __('رقم الهاتف المحمول') }}</span>
                            <span class="info-row-value">
                                @if($client->phone)
                                    <a href="tel:{{ $client->phone }}" class="text-[var(--text-primary)] hover:text-[var(--color-gold)] transition-colors">
                                        <span dir="ltr">{{ $client->phone }}</span>
                                    </a>
                                @else
                                    <span class="text-muted">{{ __('— غير مسجل —') }}</span>
                                @endif
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-envelope me-1.5"></i> {{ __('البريد الإلكتروني') }}</span>
                            <span class="info-row-value">
                                @if($client->email)
                                    <a href="mailto:{{ $client->email }}" class="text-[var(--text-primary)] hover:text-[var(--color-gold)] transition-colors">
                                        <span dir="ltr">{{ $client->email }}</span>
                                    </a>
                                @else
                                    <span class="text-muted">{{ __('— غير مسجل —') }}</span>
                                @endif
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-id-card me-1.5"></i> {{ __('الرقم القومي / السجل التجاري') }}</span>
                            <span class="info-row-value">
                                @if($client->nid)
                                    <span dir="ltr">{{ $client->nid }}</span>
                                @else
                                    <span class="text-muted">{{ __('— غير مسجل —') }}</span>
                                @endif
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-building me-1.5"></i> {{ __('نوع العميل') }}</span>
                            <span class="info-row-value">
                                {{ $client->type === 'company' ? __('شركة / مؤسسة') : __('فرد') }}
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-row-label"><i class="fas fa-calendar-check me-1.5"></i> {{ __('أول تعامل') }}</span>
                            <span class="info-row-value">
                                {{ $client->first_contact_date ? $client->first_contact_date->translatedFormat('j F Y') : __('— غير مسجل —') }}
                            </span>
                        </div>
                        <div class="info-row !border-none">
                            <span class="info-row-label"><i class="fas fa-map-marker-alt me-1.5"></i> {{ __('العنوان الحالي') }}</span>
                            <span class="info-row-value text-end">
                                {{ $client->address ?: __('— غير مسجل —') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Internal Notes --}}
                <div class="panel flex flex-col">
                    <div class="panel-header !mb-6">
                        <h3 class="panel-title"><i class="fas fa-sticky-note text-[var(--color-gold)] me-2"></i> {{ __('تقرير وملاحظات المكتب الداخلي') }}</h3>
                    </div>

                    <div class="flex-1 panel-subtle whitespace-pre-wrap leading-relaxed {{ !$client->note ? 'flex items-center justify-center text-center text-[var(--text-secondary)] italic' : 'text-[var(--text-primary)]' }}">
                        {{ $client->note ?: __('لا توجد ملاحظات إدارية مضافة لملف هذا العميل حتى الآن.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Cases Tab --}}
        <div x-show="tab === 'cases'" x-cloak>
            <div class="panel">
                <div class="panel-header !mb-6">
                    <h3 class="panel-title"><i class="fas fa-balance-scale text-[var(--color-gold)] me-2"></i> {{ __('سجل القضايا') }}</h3>
                </div>

                @if($this->cases->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>{{ __('رقم القضية') }}</th>
                                    <th>{{ __('المحكمة') }}</th>
                                    <th>{{ __('الخصم') }}</th>
                                    <th>{{ __('الحالة') }}</th>
                                    <th>{{ __('المواعيد') }}</th>
                                    <th>{{ __('إجراءات') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($this->cases as $case)
                                    <tr wire:key="client-case-{{ $case->id }}">
                                        <td>
                                            <div class="font-bold text-[var(--text-primary)]"><span dir="ltr">{{ $case->case_number }}</span></div>
                                            <div class="text-xs text-[var(--text-secondary)]"><span dir="ltr">{{ $case->created_at?->format('Y-m-d') }}</span></div>
                                        </td>
                                        <td>
                                            <div>{{ $case->court ? $case->court->name : __('غير محدد') }}</div>
                                            <div class="text-xs text-[var(--text-secondary)]">{{ $case->courtLevel ? $case->courtLevel->name : '' }}</div>
                                        </td>
                                        <td>{{ $case->rival_name ?: __('غير محدد') }}</td>
                                        <td>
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
                                            <span class="badge-item {{ $badgeClass }}">{{ __($case->status) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge-item badge-info"><i class="far fa-calendar-alt"></i> {{ $case->appointments_count ?? 0 }}</span>
                                        </td>
                                        <td>
                                            <div class="table-actions justify-center">
                                                <a href="{{ route('cases.show', $case->id) }}" class="btn-secondary !py-1 !px-3 !rounded-lg text-xs" title="{{ __('عرض التفاصيل') }}" wire:navigate>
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
                        <i class="fas fa-balance-scale-left text-5xl text-[var(--border-color)] mb-4"></i>
                        <p class="text-[var(--text-secondary)]">{{ __('لا توجد قضايا مسجلة لهذا العميل حتى الآن.') }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Financials Tab --}}
        <div x-show="tab === 'financials'" x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Financial Summary --}}
                <div class="lg:col-span-1 flex flex-col gap-6">
                    @php
                        $totalAgreed = $this->totalAgreedFees;
                        $totalRemaining = $totalAgreed - $this->totalPaid;
                    @endphp

                    <div class="panel !p-6 flex flex-col items-center text-center justify-center h-full">
                        <div class="stat-icon !w-16 !h-16 !rounded-full text-2xl mb-4">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <h4 class="text-[var(--text-secondary)] font-bold mb-1">{{ __('إجمالي الأتعاب المتفق عليها') }}</h4>
                        <div class="text-2xl font-bold text-[var(--text-primary)] mb-6">
                            <span dir="ltr">{{ number_format($totalAgreed, 2) }}</span> {{ __('ج.م') }}
                        </div>

                        <div class="w-full flex justify-between items-center py-3 border-t border-[var(--border-color)]">
                            <span class="text-[var(--text-secondary)]">{{ __('إجمالي المدفوع') }}</span>
                            <span class="font-bold text-[var(--color-success)]">
                                <span dir="ltr">{{ number_format($this->totalPaid, 2) }}</span> {{ __('ج.م') }}
                            </span>
                        </div>

                        <div class="w-full flex justify-between items-center py-3 border-t border-[var(--border-color)]">
                            <span class="text-[var(--text-secondary)]">{{ __('المتبقي') }}</span>
                            <span class="font-bold {{ $totalRemaining < 0 ? 'text-[var(--color-danger)]' : ($totalRemaining == 0 ? 'text-[var(--color-success)]' : 'text-[var(--color-warning)]') }}">
                                <span dir="ltr">{{ number_format($totalRemaining, 2) }}</span> {{ __('ج.م') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Payments List --}}
                <div class="lg:col-span-2 panel">
                    <div class="panel-header !mb-6">
                        <h3 class="panel-title"><i class="fas fa-history text-[var(--color-gold)] me-2"></i> {{ __('سجل المدفوعات الأخير') }}</h3>
                    </div>

                    @if($this->recentPayments->isNotEmpty())
                        <div class="flex flex-col">
                            @foreach($this->recentPayments as $payment)
                                <div class="timeline-item" wire:key="client-payment-{{ $payment->id }}">
                                    <div class="timeline-dot"></div>
                                    <div class="timeline-date">
                                        {{ ($payment->payment_date ?? $payment->created_at)?->translatedFormat('j F Y') ?? __('— غير مسجل —') }}
                                    </div>
                                    <div class="timeline-text flex flex-col md:flex-row md:items-center justify-between gap-2 p-3 bg-[var(--bg-subtle)] rounded-lg border border-[var(--border-color)] mt-2">
                                        <div>
                                            <div class="font-bold flex flex-wrap items-center gap-2">
                                                <span class="text-[var(--color-success)]">
                                                    <span dir="ltr">+{{ number_format((float) $payment->amount, 2) }}</span> {{ __('ج.م') }}
                                                </span>
                                                @if($payment->status === 'confirmed')
                                                    <span class="badge-item badge-success !text-xs !py-0 !px-2"><i class="fas fa-check"></i> {{ __('مؤكد') }}</span>
                                                @elseif($payment->status === 'pending_verification')
                                                    <span class="badge-item badge-info !text-xs !py-0 !px-2"><i class="fas fa-hourglass-half"></i> {{ __('قيد المراجعة') }}</span>
                                                @else
                                                    <span class="badge-item badge-warning !text-xs !py-0 !px-2"><i class="fas fa-clock"></i> {{ __('معلق') }}</span>
                                                @endif
                                            </div>
                                            @if($payment->case)
                                                <div class="text-sm text-[var(--text-secondary)] mt-1">
                                                    {{ __('دفعة عن القضية رقم:') }}
                                                    <a href="{{ route('cases.show', $payment->case_id) }}" class="text-[var(--color-gold)] hover:underline" wire:navigate>
                                                        <span dir="ltr">{{ $payment->case->case_number }}</span>
                                                    </a>
                                                </div>
                                            @endif
                                            @if($payment->notes)
                                                <div class="text-sm text-[var(--text-secondary)] italic mt-1">{{ $payment->notes }}</div>
                                            @endif
                                        </div>
                                        <div class="text-sm text-[var(--text-secondary)] flex items-center gap-1.5">
                                            @if($payment->mode === 'in_person')
                                                <i class="fas fa-hand-holding-usd"></i> {{ __('نقدي') }}
                                            @else
                                                <i class="fas fa-university"></i> {{ __('تحويل') }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-10">
                            <i class="fas fa-receipt text-5xl text-[var(--border-color)] mb-4"></i>
                            <p class="text-[var(--text-secondary)]">{{ __('لا توجد مدفوعات مسجلة لهذا العميل.') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Documents Tab --}}
        <div x-show="tab === 'documents'" x-cloak>
            <div class="panel">
                <div class="panel-header !mb-6">
                    <h3 class="panel-title"><i class="fas fa-file-invoice text-[var(--color-gold)] me-2"></i> {{ __('طلبات المستندات') }}</h3>
                </div>

                @if($this->recentDocumentRequests->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>{{ __('المستند') }}</th>
                                    <th>{{ __('تاريخ الطلب') }}</th>
                                    <th>{{ __('القضية') }}</th>
                                    <th>{{ __('الحالة') }}</th>
                                    <th>{{ __('المرفق') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($this->recentDocumentRequests as $req)
                                    <tr wire:key="client-doc-req-{{ $req->id }}">
                                        <td>
                                            <div class="font-bold text-[var(--text-primary)]">{{ $req->title }}</div>
                                            @if($req->description)
                                                <div class="text-xs text-[var(--text-secondary)] mt-1 truncate max-w-xs">{{ $req->description }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $req->created_at?->translatedFormat('j F Y') ?? __('— غير مسجل —') }}</td>
                                        <td>
                                            @if($req->case)
                                                <a href="{{ route('cases.show', $req->case_id) }}" class="text-[var(--color-gold)] hover:underline" wire:navigate>
                                                    <span dir="ltr">{{ $req->case->case_number }}</span>
                                                </a>
                                            @else
                                                <span class="text-[var(--text-secondary)]">{{ __('عام') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($req->status === 'approved')
                                                <span class="badge-item badge-success"><i class="fas fa-check-circle"></i> {{ __('معتمد') }}</span>
                                            @elseif($req->status === 'uploaded')
                                                <span class="badge-item badge-info"><i class="fas fa-cloud-upload-alt"></i> {{ __('تم الرفع') }}</span>
                                            @else
                                                <span class="badge-item badge-warning"><i class="fas fa-clock"></i> {{ __('مطلوب') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($req->file_path)
                                                <a href="{{ asset('storage/' . $req->file_path) }}" target="_blank" rel="noopener" class="file-chip">
                                                    <i class="fas fa-paperclip text-[var(--color-gold)]"></i>
                                                    <span>{{ __('عرض المرفق') }}</span>
                                                </a>
                                            @else
                                                <span class="text-xs text-[var(--text-secondary)]">{{ __('غير مرفق') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-10">
                        <i class="fas fa-folder-open text-5xl text-[var(--border-color)] mb-4"></i>
                        <p class="text-[var(--text-secondary)]">{{ __('لا توجد طلبات مستندات لهذا العميل.') }}</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
