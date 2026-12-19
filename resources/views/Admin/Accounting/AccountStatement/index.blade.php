@extends('layouts.accounting.app')

@section('page_title')
    {{ $printTitle }}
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
        .payment-item-row {
            padding: 6px 10px;
            border-radius: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 6px;
            font-size: 13px;
        }
        .payment-item-row:last-child {
            margin-bottom: 0;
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
                    <h5 class="mb-0 font-weight-bold text-dark">كشف الحساب المبسط (حسب العقد)</h5>
                    <small class="text-muted">يعرض كل عقد في صف واحد مع تفاصيل الدفعات والمبلغ المتبقي بشكل واضح ومباشر</small>
                </div>
            </div>
            @if($isTotalMode || $selectedParty)
                <button type="button" onclick="printStatement()" class="btn btn-outline-success btn-sm font-weight-bold">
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
                            <option value="all" {{ $isTotalMode ? 'selected' : '' }}>الإجمالي (إجمالي العقود)</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ (! $isTotalMode && $supplierId === $supplier->id) ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 col-sm-6 mb-3" id="admin_select_wrap" style="{{ $partyType === 'admin' ? '' : 'display:none;' }}">
                        <label class="form-label font-weight-bold fs-12 text-muted mb-1">اختر الموظف:</label>
                        <select name="admin_id" id="admin_id" class="form-control form-control-solid select2-statement w-100">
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
                            <option value="EUR" {{ $currencyFilter === 'EUR' ? 'selected' : '' }}>يورو (€ EUR)</option>
                            <option value="EGP" {{ $currencyFilter === 'EGP' ? 'selected' : '' }}>جنيه مصري (EGP)</option>
                            <option value="both" {{ $currencyFilter === 'both' ? 'selected' : '' }}>الاثنين معاً (ج.م + €)</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6 mb-3">
                        <label class="form-label font-weight-bold fs-12 text-muted mb-1">الحالة:</label>
                        <select name="status" id="status" class="form-control form-control-solid">
                            <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>الكل</option>
                            <option value="due" {{ $statusFilter === 'due' ? 'selected' : '' }}>مستحق</option>
                            <option value="partial" {{ $statusFilter === 'partial' ? 'selected' : '' }}>مسدد جزئياً</option>
                            <option value="paid" {{ $statusFilter === 'paid' ? 'selected' : '' }}>خالص</option>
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

    @if($isTotalMode || $selectedParty)
        <!-- Party Header & Summary Cards -->
        <div class="card mb-3 border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <div>
                        <span class="badge badge-primary px-2 py-1 mb-1">
                            @if($isTotalMode)
                                كشف حساب الإجمالي (جميع العقود)
                            @else
                                {{ $partyType === 'supplier' ? 'كشف حساب مورد' : 'كشف حساب موظف' }}
                            @endif
                        </span>
                        <h4 class="font-weight-bold text-dark mb-0">{{ $printTitle }}</h4>
                        @if(! $isTotalMode && !empty($selectedParty?->phone))
                            <small class="text-muted dir-ltr d-inline-block"><i class="fe fe-phone ml-1"></i>{{ $selectedParty->phone }}</small>
                        @endif
                    </div>
                    <div class="text-left">
                        <small class="text-muted d-block">تاريخ الاستخراج</small>
                        <span class="font-weight-bold text-dark">{{ $reportDate }}</span>
                    </div>
                </div>

                <div class="row">
                    @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                        <div class="col-md-{{ $isTotalMode ? '3' : '4' }} mb-2">
                            <div class="p-3 rounded bg-light border h-100">
                                <small class="text-muted font-weight-bold d-block">
                                    {{ $isTotalMode ? 'إجمالي قيمة العقود (يورو)' : 'إجمالي المستحق له (يورو)' }}
                                </small>
                                <h4 class="font-weight-bold text-dark mb-0 mt-1">{{ number_format($summary['due_eur'], 2) }} €</h4>
                            </div>
                        </div>
                        <div class="col-md-{{ $isTotalMode ? '3' : '4' }} mb-2">
                            <div class="p-3 rounded bg-light border h-100">
                                <small class="text-muted font-weight-bold d-block">
                                    {{ $isTotalMode ? 'إجمالي المحصّل من العملاء (يورو)' : 'إجمالي ما تم دفعه (يورو)' }}
                                </small>
                                <h4 class="font-weight-bold text-primary mb-0 mt-1">{{ number_format($summary['paid_eur'], 2) }} €</h4>
                            </div>
                        </div>
                        <div class="col-md-{{ $isTotalMode ? '2' : '4' }} mb-2">
                            <div class="p-3 rounded bg-light border h-100">
                                <small class="text-muted font-weight-bold d-block">
                                    {{ $isTotalMode ? 'المتبقي على العملاء (يورو)' : 'المتبقي له (يورو)' }}
                                </small>
                                @php $remainingEur = $summary['remaining_eur']; @endphp
                                <h4 class="font-weight-bold mb-0 mt-1 {{ $remainingEur > 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($remainingEur, 2) }} €
                                </h4>
                                <small class="d-block text-muted">
                                    @if($isTotalMode)
                                        {{ $remainingEur > 0 ? 'متبقي تحصيله' : 'محصّل بالكامل' }}
                                    @else
                                        {{ $remainingEur > 0 ? 'مبلغ متبقي على الشركة' : ($remainingEur < 0 ? 'مدفوع بالزيادة' : 'خالص بالكامل') }}
                                    @endif
                                </small>
                            </div>
                        </div>
                        @if($isTotalMode)
                            <div class="col-md-2 mb-2">
                                <div class="p-3 rounded bg-light border h-100">
                                    <small class="text-muted font-weight-bold d-block">إجمالي نصيب الموردين</small>
                                    <h4 class="font-weight-bold text-warning mb-0 mt-1">{{ number_format($summary['supplier_cost_eur'], 2) }} €</h4>
                                </div>
                            </div>
                            <div class="col-md-2 mb-2">
                                <div class="p-3 rounded bg-light border h-100">
                                    <small class="text-muted font-weight-bold d-block">صافي الربح الإجمالي</small>
                                    @php $totalNetProfit = $summary['net_profit_eur']; @endphp
                                    <h4 class="font-weight-bold mb-0 mt-1 {{ $totalNetProfit >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ number_format($totalNetProfit, 2) }} €
                                    </h4>
                                </div>
                            </div>
                        @endif
                    @endif

                    @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                        <div class="col-md-4 mb-2">
                            <div class="p-3 rounded bg-light border">
                                <small class="text-muted font-weight-bold d-block">إجمالي المستحق له (جنيه مصري)</small>
                                <h4 class="font-weight-bold text-dark mb-0 mt-1">{{ number_format($summary['due_egp'], 2) }} ج.م</h4>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="p-3 rounded bg-light border">
                                <small class="text-muted font-weight-bold d-block">إجمالي ما تم دفعه (جنيه مصري)</small>
                                <h4 class="font-weight-bold text-primary mb-0 mt-1">{{ number_format($summary['paid_egp'], 2) }} ج.م</h4>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="p-3 rounded bg-light border">
                                <small class="text-muted font-weight-bold d-block">المتبقي له (جنيه مصري)</small>
                                @php $remainingEgp = $summary['remaining_egp']; @endphp
                                <h4 class="font-weight-bold mb-0 mt-1 {{ $remainingEgp > 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($remainingEgp, 2) }} ج.م
                                </h4>
                                <small class="d-block text-muted">
                                    {{ $remainingEgp > 0 ? 'مبلغ متبقي على الشركة' : ($remainingEgp < 0 ? 'مدفوع بالزيادة' : 'خالص بالكامل') }}
                                </small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Grouped Statement Table -->
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="admin-table-header text-white">
                            <tr>
                                <th class="text-white" style="width: 50px;">#</th>
                                <th class="text-white">العقد / البند</th>
                                <th class="text-white">{{ $isTotalMode ? 'إجمالي العقد' : 'إجمالي المستحق' }}</th>
                                @if($isTotalMode)
                                    <th class="text-white">نصيب المورد</th>
                                    <th class="text-white">صافي الربح</th>
                                @endif
                                <th class="text-white" style="min-width: 300px;">{{ $isTotalMode ? 'تفاصيل الدفعات المحصّلة' : 'تفاصيل الدفعات المسددة' }}</th>
                                <th class="text-white">المتبقي</th>
                                <th class="text-white">الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($statementRows as $rowIndex => $row)
                                <tr>
                                    <td>{{ $rowIndex + 1 }}</td>
                                    <td>
                                        <div class="font-weight-bold text-dark fs-14">
                                            @if(!empty($row['contract_id']))
                                                <a href="{{ route('accounting.contracts.ledger', $row['contract_id']) }}" class="text-dark" style="text-decoration: underline;">
                                                    {{ $row['title'] }}
                                                </a>
                                            @else
                                                {{ $row['title'] }}
                                            @endif
                                        </div>
                                        @if(!empty($row['subtitle']))
                                            <small class="text-muted">{{ $row['subtitle'] }}</small>
                                        @endif
                                    </td>
                                    <td class="font-weight-bold text-dark text-nowrap">
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                                            @if($row['due_eur'] > 0 || $currencyFilter === 'EUR')
                                                <div>{{ number_format($row['due_eur'], 2) }} €</div>
                                            @endif
                                        @endif
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                                            @if($row['due_egp'] > 0 || $currencyFilter === 'EGP')
                                                <div>{{ number_format($row['due_egp'], 2) }} ج.م</div>
                                            @endif
                                        @endif
                                    </td>
                                    @if($isTotalMode)
                                        <td class="font-weight-bold text-warning text-nowrap">
                                            {{ number_format((float) ($row['supplier_cost_eur'] ?? 0), 2) }} €
                                        </td>
                                        <td class="font-weight-bold text-nowrap {{ ($row['net_profit_eur'] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ number_format((float) ($row['net_profit_eur'] ?? 0), 2) }} €
                                        </td>
                                    @endif
                                    <td>
                                        @php
                                            $visiblePayments = collect($row['payments'])->filter(function ($payment) use ($currencyFilter) {
                                                return $currencyFilter === 'both' || $payment['currency'] === $currencyFilter;
                                            });
                                        @endphp
                                        @if($visiblePayments->isNotEmpty())
                                            @foreach($visiblePayments as $payment)
                                                @php $paySymbol = currencySymbol($payment['currency']); @endphp
                                                <div class="payment-item-row d-flex flex-wrap justify-content-between align-items-center" style="gap: 6px;">
                                                    <div>
                                                        <span class="font-weight-bold text-primary">{{ number_format($payment['amount'], 2) }} {{ $paySymbol }}</span>
                                                        <span class="text-dark mx-1">—</span>
                                                        <span class="text-dark font-weight-semibold">{{ $payment['description'] }}</span>
                                                    </div>
                                                    <small class="text-muted text-nowrap">
                                                        <i class="fe fe-calendar ml-1"></i>{{ $payment['date'] }}
                                                    </small>
                                                </div>
                                            @endforeach
                                            <div class="mt-2 pt-1 border-top d-flex justify-content-between small font-weight-bold text-primary">
                                                <span>إجمالي المدفوع:</span>
                                                <span>
                                                    @if(($currencyFilter === 'both' || $currencyFilter === 'EUR') && $row['paid_eur'] > 0)
                                                        {{ number_format($row['paid_eur'], 2) }} €
                                                    @endif
                                                    @if($currencyFilter === 'both' && $row['paid_eur'] > 0 && $row['paid_egp'] > 0)
                                                        |
                                                    @endif
                                                    @if(($currencyFilter === 'both' || $currencyFilter === 'EGP') && $row['paid_egp'] > 0)
                                                        {{ number_format($row['paid_egp'], 2) }} ج.م
                                                    @endif
                                                </span>
                                            </div>
                                        @else
                                            <span class="text-muted small">لم يتم دفع أي مبالغ بعد</span>
                                        @endif
                                    </td>
                                    <td class="font-weight-bold text-nowrap">
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                                            @if($row['due_eur'] > 0 || $row['paid_eur'] > 0 || $currencyFilter === 'EUR')
                                                <div class="{{ $row['remaining_eur'] > 0 ? 'text-danger' : 'text-success' }}">
                                                    {{ number_format($row['remaining_eur'], 2) }} €
                                                </div>
                                            @endif
                                        @endif
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                                            @if($row['due_egp'] > 0 || $row['paid_egp'] > 0 || $currencyFilter === 'EGP')
                                                <div class="{{ $row['remaining_egp'] > 0 ? 'text-danger' : 'text-success' }}">
                                                    {{ number_format($row['remaining_egp'], 2) }} ج.م
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if($row['status_key'] === 'paid')
                                            <span class="badge badge-success px-2 py-1">
                                                {{ (! $isTotalMode && $partyType === 'supplier' && !empty($row['is_supplier_settled'])) ? 'تم السداد للمورد' : 'خالص' }}
                                            </span>
                                        @elseif($row['status_key'] === 'partial')
                                            <span class="badge badge-info px-2 py-1">مسدد جزئياً</span>
                                        @else
                                            <span class="badge badge-warning text-dark px-2 py-1">مستحق</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isTotalMode ? 8 : 6 }}" class="text-center text-muted py-5">لا توجد عقود أو حركات مالية مسجلة لهذا الحساب حسب الفلاتر المحددة.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($statementRows) > 0)
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="2" class="text-left fs-14">الإجمالي النهائي:</td>
                                    <td class="text-dark text-nowrap">
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                                            <div>{{ number_format($summary['due_eur'], 2) }} €</div>
                                        @endif
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                                            <div>{{ number_format($summary['due_egp'], 2) }} ج.م</div>
                                        @endif
                                    </td>
                                    @if($isTotalMode)
                                        <td class="text-warning text-nowrap">
                                            إجمالي الموردين: {{ number_format($summary['supplier_cost_eur'], 2) }} €
                                        </td>
                                        <td class="text-nowrap {{ $summary['net_profit_eur'] >= 0 ? 'text-success' : 'text-danger' }}">
                                            صافي الربح: {{ number_format($summary['net_profit_eur'], 2) }} €
                                        </td>
                                    @endif
                                    <td class="text-primary text-nowrap">
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                                            <div>إجمالي المدفوع: {{ number_format($summary['paid_eur'], 2) }} €</div>
                                        @endif
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                                            <div>إجمالي المدفوع: {{ number_format($summary['paid_egp'], 2) }} ج.م</div>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EUR')
                                            <div class="{{ $summary['remaining_eur'] > 0 ? 'text-danger' : 'text-success' }}">
                                                إجمالي المتبقي: {{ number_format($summary['remaining_eur'], 2) }} €
                                            </div>
                                        @endif
                                        @if($currencyFilter === 'both' || $currencyFilter === 'EGP')
                                            <div class="{{ $summary['remaining_egp'] > 0 ? 'text-danger' : 'text-success' }}">
                                                إجمالي المتبقي: {{ number_format($summary['remaining_egp'], 2) }} ج.م
                                            </div>
                                        @endif
                                    </td>
                                    <td></td>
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
                <h5 class="font-weight-bold text-dark">لا يوجد موردون أو موظفون مسجلون حالياً</h5>
            </div>
        </div>
    @endif
@endsection

@push('admin_js')
    <script>
        function printStatement() {
            var previousTitle = document.title;
            document.title = @json($printTitle);
            window.print();
            setTimeout(function () {
                document.title = previousTitle;
            }, 500);
        }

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
                } else {
                    $('#supplier_select_wrap').hide();
                    $('#admin_select_wrap').show();
                }
            });
        });
    </script>
@endpush
