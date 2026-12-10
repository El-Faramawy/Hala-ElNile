@extends('layouts.accounting.app')

@section('page_title')
    كشف حساب الموردين والموظفين
@endsection

@push('admin_css')
    <style>
        @media print {
            .app-sidebar, .app-header, .no-print {
                display: none !important;
            }
            .app-content {
                margin: 0 !important;
                padding: 0 !important;
            }
            .card {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
            }
        }
        .running-balance-cell {
            line-height: 1.5;
            white-space: nowrap;
        }
    </style>
@endpush

@section('content')
    <!-- Filter & Party Selection Card -->
    <div class="card mb-3 border-0 shadow-sm no-print" style="border-radius: 12px;">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
            <div class="d-flex align-items-center" style="gap: 8px;">
                <span class="badge badge-light border text-primary p-2" style="border-radius: 8px;">
                    <i class="fe fe-file-text fs-16"></i>
                </span>
                <div>
                    <h5 class="mb-0 font-weight-bold text-dark">كشف حساب تفصيلي (مورد / موظف)</h5>
                    <small class="text-muted">عرض كافة المستحقات والمدفوعات والإيرادات مع الرصيد التراكمي</small>
                </div>
            </div>
            @if($selectedParty)
                <button type="button" onclick="window.print()" class="btn btn-outline-success btn-sm font-weight-bold">
                    <i class="fa fa-print ml-1"></i> طباعة كشف الحساب
                </button>
            @endif
        </div>

        <div class="card-body p-4 border-top">
            <form method="GET" action="{{ route('accounting.statements.index') }}" id="statementFilterForm">
                <div class="row">
                    <div class="col-md-2 col-sm-6 mb-3">
                        <label class="form-label font-weight-bold fs-12 text-muted mb-1">نوع الحساب:</label>
                        <select name="party_type" id="party_type" class="form-control form-control-solid">
                            <option value="supplier" {{ $partyType === 'supplier' ? 'selected' : '' }}>مورد / وكيل</option>
                            <option value="admin" {{ $partyType === 'admin' ? 'selected' : '' }}>موظف / مشرف</option>
                        </select>
                    </div>

                    <div class="col-md-3 col-sm-6 mb-3" id="supplier_select_wrap" style="{{ $partyType === 'supplier' ? '' : 'display:none;' }}">
                        <label class="form-label font-weight-bold fs-12 text-muted mb-1">اختر المورد:</label>
                        <select name="supplier_id" id="supplier_id" class="form-control form-control-solid select2-statement w-100">
                            <option value="">-- اختر المورد --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ $supplierId === $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 col-sm-6 mb-3" id="admin_select_wrap" style="{{ $partyType === 'admin' ? '' : 'display:none;' }}">
                        <label class="form-label font-weight-bold fs-12 text-muted mb-1">اختر الموظف:</label>
                        <select name="admin_id" id="admin_id" class="form-control form-control-solid select2-statement w-100">
                            <option value="">-- اختر الموظف --</option>
                            @foreach($admins as $adminUser)
                                <option value="{{ $adminUser->id }}" {{ $adminId === $adminUser->id ? 'selected' : '' }}>
                                    {{ $adminUser->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6 mb-3">
                        <label class="form-label font-weight-bold fs-12 text-muted mb-1">العملة:</label>
                        <select name="currency" id="currency" class="form-control form-control-solid">
                            <option value="both" {{ $currencyFilter === 'both' ? 'selected' : '' }}>الاثنين معاً (ج.م + €)</option>
                            <option value="EGP" {{ $currencyFilter === 'EGP' ? 'selected' : '' }}>جنيه مصري (EGP)</option>
                            <option value="EUR" {{ $currencyFilter === 'EUR' ? 'selected' : '' }}>يورو (€ EUR)</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6 mb-3">
                        <label class="form-label font-weight-bold fs-12 text-muted mb-1">الحالة:</label>
                        <select name="status" id="status" class="form-control form-control-solid">
                            <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>الكل</option>
                            <option value="due" {{ $statusFilter === 'due' ? 'selected' : '' }}>مستحق</option>
                            <option value="paid" {{ $statusFilter === 'paid' ? 'selected' : '' }}>مسدد</option>
                            <option value="revenue" {{ $statusFilter === 'revenue' ? 'selected' : '' }}>محصّل (إيراد)</option>
                        </select>
                    </div>

                    <div class="col-md-3 col-sm-12 mb-3">
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label font-weight-bold fs-12 text-muted mb-1">من تاريخ:</label>
                                <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-solid">
                            </div>
                            <div class="col-6">
                                <label class="form-label font-weight-bold fs-12 text-muted mb-1">إلى تاريخ:</label>
                                <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-solid">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end" style="gap: 8px;">
                    <a href="{{ route('accounting.statements.index') }}" class="btn btn-outline-secondary font-weight-bold">
                        <i class="fe fe-rotate-ccw ml-1"></i> إعادة ضبط
                    </a>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4">
                        <i class="fe fe-search ml-1"></i> عرض كشف الحساب
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($selectedParty)
        <!-- Party Header & Summary Cards -->
        <div class="card mb-3 border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <div>
                        <span class="badge badge-primary px-2 py-1 mb-1">
                            {{ $partyType === 'supplier' ? 'كشف حساب مورد' : 'كشف حساب موظف' }}
                        </span>
                        <h4 class="font-weight-bold text-dark mb-0">{{ $selectedParty->name }}</h4>
                        @if(!empty($selectedParty->phone))
                            <small class="text-muted dir-ltr d-inline-block"><i class="fe fe-phone ml-1"></i>{{ $selectedParty->phone }}</small>
                        @endif
                    </div>
                    <div class="text-left">
                        <small class="text-muted d-block">تاريخ الاستخراج</small>
                        <span class="font-weight-bold text-dark">{{ now()->format('Y-m-d H:i') }}</span>
                    </div>
                </div>

                <div class="row">
                    @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                        <div class="col-md-4 mb-2">
                            <div class="p-3 rounded bg-light border">
                                <small class="text-muted font-weight-bold d-block">إجمالي المستحق له (دائن) — ج.م</small>
                                <h5 class="font-weight-bold text-dark mb-0 mt-1">{{ number_format($summary['credit_egp'], 2) }} ج.م</h5>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="p-3 rounded bg-light border">
                                <small class="text-muted font-weight-bold d-block">إجمالي المدفوع له (مدين) — ج.م</small>
                                <h5 class="font-weight-bold text-primary mb-0 mt-1">{{ number_format($summary['debit_egp'], 2) }} ج.م</h5>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="p-3 rounded bg-light border">
                                <small class="text-muted font-weight-bold d-block">صافي الرصيد — ج.م</small>
                                @php $netEgp = $summary['net_egp']; @endphp
                                <h5 class="font-weight-bold mb-0 mt-1 dir-ltr d-inline-block {{ $netEgp < 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($netEgp, 2) }} ج.م
                                </h5>
                                <small class="d-block text-muted">
                                    {{ $netEgp < 0 ? 'متبقي علينا للمستفيد' : ($netEgp > 0 ? 'رصيد مدفوع بالزيادة' : 'خالص') }}
                                </small>
                            </div>
                        </div>
                    @endif

                    @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                        <div class="col-md-4 mb-2">
                            <div class="p-3 rounded bg-light border">
                                <small class="text-muted font-weight-bold d-block">إجمالي المستحق له (دائن) — يورو</small>
                                <h5 class="font-weight-bold text-dark mb-0 mt-1">{{ number_format($summary['credit_eur'], 2) }} €</h5>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="p-3 rounded bg-light border">
                                <small class="text-muted font-weight-bold d-block">إجمالي المدفوع له (مدين) — يورو</small>
                                <h5 class="font-weight-bold text-primary mb-0 mt-1">{{ number_format($summary['debit_eur'], 2) }} €</h5>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="p-3 rounded bg-light border">
                                <small class="text-muted font-weight-bold d-block">صافي الرصيد — يورو</small>
                                @php $netEur = $summary['net_eur']; @endphp
                                <h5 class="font-weight-bold mb-0 mt-1 dir-ltr d-inline-block {{ $netEur < 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($netEur, 2) }} €
                                </h5>
                                <small class="d-block text-muted">
                                    {{ $netEur < 0 ? 'متبقي علينا للمستفيد' : ($netEur > 0 ? 'رصيد مدفوع بالزيادة' : 'خالص') }}
                                </small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statement Ledger Table -->
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="admin-table-header text-white">
                            <tr>
                                <th class="text-white">#</th>
                                <th class="text-white">التاريخ</th>
                                <th class="text-white">نوع الحركة</th>
                                <th class="text-white">البيان والمرجع</th>
                                <th class="text-white">الحالة</th>
                                <th class="text-white">السعر / العملة</th>
                                <th class="text-white">مدين (دفعناه)</th>
                                <th class="text-white">دائن (علينا له)</th>
                                <th class="text-white">الإجمالي (الرصيد التراكمي)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($statementRows as $rowIndex => $row)
                                @php
                                    $currencySymbol = $row['currency'] === 'EUR' ? '€' : 'ج.م';
                                @endphp
                                <tr>
                                    <td>{{ $rowIndex + 1 }}</td>
                                    <td class="text-nowrap">{{ $row['date'] }}</td>
                                    <td>
                                        <span class="badge badge-light border text-dark font-weight-bold px-2 py-1">{{ $row['category'] }}</span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $row['description'] }}</div>
                                        <small class="text-muted">{{ $row['reference'] }} @if($row['treasury'] !== '—') | الخزينة: {{ $row['treasury'] }} @endif</small>
                                    </td>
                                    <td>
                                        @if($row['status_key'] === 'due')
                                            <span class="badge badge-warning text-dark px-2 py-1">مستحق</span>
                                        @elseif($row['status_key'] === 'paid')
                                            <span class="badge badge-success px-2 py-1">مسدد</span>
                                        @else
                                            <span class="badge badge-info px-2 py-1">محصّل</span>
                                        @endif
                                    </td>
                                    <td class="font-weight-bold text-nowrap">
                                        {{ number_format($row['amount'], 2) }} {{ $currencySymbol }}
                                    </td>
                                    <td class="font-weight-bold text-primary text-nowrap">
                                        {{ $row['debit'] > 0 ? number_format($row['debit'], 2) . ' ' . $currencySymbol : '—' }}
                                    </td>
                                    <td class="font-weight-bold text-danger text-nowrap">
                                        {{ $row['credit'] > 0 ? number_format($row['credit'], 2) . ' ' . $currencySymbol : '—' }}
                                    </td>
                                    <td class="running-balance-cell">
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                                            <div class="font-weight-bold dir-ltr {{ $row['running_egp'] < 0 ? 'text-danger' : 'text-success' }}">
                                                {{ number_format($row['running_egp'], 2) }} ج.م
                                            </div>
                                        @endif
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                                            <div class="font-weight-bold dir-ltr {{ $row['running_eur'] < 0 ? 'text-danger' : 'text-success' }}">
                                                {{ number_format($row['running_eur'], 2) }} €
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-5">لا توجد حركات مالية مسجلة لهذا الحساب حسب الفلاتر المحددة.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($statementRows) > 0)
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="6" class="text-left">الإجمالي النهائي:</td>
                                    <td class="text-primary running-balance-cell">
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                                            <div class="dir-ltr">{{ number_format($summary['debit_egp'], 2) }} ج.م</div>
                                        @endif
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                                            <div class="dir-ltr">{{ number_format($summary['debit_eur'], 2) }} €</div>
                                        @endif
                                    </td>
                                    <td class="text-danger running-balance-cell">
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                                            <div class="dir-ltr">{{ number_format($summary['credit_egp'], 2) }} ج.م</div>
                                        @endif
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                                            <div class="dir-ltr">{{ number_format($summary['credit_eur'], 2) }} €</div>
                                        @endif
                                    </td>
                                    <td class="running-balance-cell">
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                                            <div class="dir-ltr {{ $summary['net_egp'] < 0 ? 'text-danger' : 'text-success' }}">
                                                {{ number_format($summary['net_egp'], 2) }} ج.م
                                            </div>
                                        @endif
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                                            <div class="dir-ltr {{ $summary['net_eur'] < 0 ? 'text-danger' : 'text-success' }}">
                                                {{ number_format($summary['net_eur'], 2) }} €
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body text-center py-5 text-muted">
                <i class="fe fe-user-check fs-40 text-primary mb-3 d-block"></i>
                <h5 class="font-weight-bold text-dark">اختر المورد أو الموظف لعرض كشف الحساب</h5>
                <p class="mb-0">يمكنك تحديد نوع الحساب والطرف من الفلتر بالأعلى ثم الضغط على "عرض كشف الحساب".</p>
            </div>
        </div>
    @endif
@endsection

@push('admin_js')
    <script>
        $(function () {
            if ($.fn.select2) {
                $('.select2-statement').select2({
                    width: '100%',
                    dir: 'rtl'
                });
            }

            $('#party_type').on('change', function () {
                var selectedType = $(this).val();
                if (selectedType === 'supplier') {
                    $('#supplier_select_wrap').show();
                    $('#admin_select_wrap').hide();
                    $('#admin_id').val('').trigger('change');
                } else {
                    $('#supplier_select_wrap').hide();
                    $('#admin_select_wrap').show();
                    $('#supplier_id').val('').trigger('change');
                }
            });
        });
    </script>
@endpush
