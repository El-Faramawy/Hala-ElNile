@extends('layouts.accounting.app')

@section('page_title')
    توزيع الأرباح السنوية للمشرفين
@endsection

@section('content')
    <!-- Filter Bar by Year -->
    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
            <div class="d-flex align-items-center" style="gap: 10px;">
                <span class="badge badge-light border text-success p-2" style="border-radius: 8px;">
                    <i class="fe fe-award fs-18"></i>
                </span>
                <div>
                    <h5 class="mb-0 font-weight-bold text-dark">توزيع الأرباح للموظفين (المشرفين)</h5>
                    <small class="text-muted">تسجيل توزيعات الأرباح السنوية وخصمها تلقائياً من الخزينة كسندات صرف موثقة</small>
                </div>
            </div>

            <form method="GET" action="{{ route('accounting.profit-distributions.index') }}" class="d-flex align-items-center" style="gap: 8px;">
                <label class="mb-0 font-weight-bold fs-13 text-muted">عرض أرباح سنة:</label>
                <select name="year" class="form-control form-control-sm" style="width: 140px;" onchange="this.form.submit()">
                    <option value="">كل السنوات ({{ $activeYear }} للملخص)</option>
                    @foreach($availableYears as $yearOption)
                        <option value="{{ $yearOption }}" {{ $selectedYear === $yearOption ? 'selected' : '' }}>
                            {{ $yearOption }}
                        </option>
                    @endforeach
                </select>
                @if(adminCan('profit_distributions.create'))
                    <button type="button" class="btn btn-success btn-sm font-weight-bold" data-toggle="collapse" data-target="#newDistributionCard" aria-expanded="false">
                        <i class="fe fe-plus-circle ml-1"></i> توزيع أرباح جديد
                    </button>
                @endif
            </form>
        </div>
    </div>

    <!-- Annual Financial & Profit Summary Cards -->
    <div class="row mb-3">
        <div class="col-md-4 mb-2">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body">
                    <small class="text-muted font-weight-bold d-block">صافي أرباح سنة {{ $activeYear }}</small>
                    <h4 class="font-weight-bold text-dark mb-1 mt-1">{{ number_format($annualSummary['net_profit_egp'], 2) }} ج.م</h4>
                    <div class="font-weight-bold text-primary">{{ number_format($annualSummary['net_profit_eur'], 2) }} €</div>
                    <small class="text-muted">الإيرادات مطروحاً منها المصروفات خلال {{ $activeYear }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body">
                    <small class="text-muted font-weight-bold d-block">الأرباح الموزعة للمشرفين في {{ $activeYear }}</small>
                    <h4 class="font-weight-bold text-danger mb-1 mt-1">{{ number_format($annualSummary['distributed_egp'], 2) }} ج.م</h4>
                    <div class="font-weight-bold text-danger">{{ number_format($annualSummary['distributed_eur'], 2) }} €</div>
                    <small class="text-muted">إجمالي ما تم توزيعه وصرفه من الخزائن</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body">
                    <small class="text-muted font-weight-bold d-block">الرصيد الحالي بالخزائن</small>
                    <div class="mt-2">
                        @foreach($treasuries as $treasury)
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="text-dark font-weight-semibold">{{ $treasury->name }}</span>
                                <span class="font-weight-bold {{ (float) $treasury->balance >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format((float) $treasury->balance, 2) }} {{ $treasury->currency === 'EUR' ? '€' : 'ج.م' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Profit Distribution Form -->
    @if(adminCan('profit_distributions.create'))
        <div class="card mb-4 border-0 shadow-sm collapse" id="newDistributionCard" style="border-radius: 12px;">
            <div class="card-header bg-success text-white py-3" style="border-radius: 12px 12px 0 0;">
                <h5 class="mb-0 font-weight-bold"><i class="fe fe-award ml-1"></i> تسجيل توزيع أرباح جديد للمشرفين</h5>
            </div>
            <form id="profitDistributionForm">
                @csrf
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold">السنة المالية <span class="text-danger">*</span></label>
                            <select name="year" class="form-control" required>
                                @foreach($availableYears as $yearOption)
                                    <option value="{{ $yearOption }}" {{ $activeYear === $yearOption ? 'selected' : '' }}>{{ $yearOption }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold">تاريخ الصرف <span class="text-danger">*</span></label>
                            <input type="date" name="distribution_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold">الخزينة المصروف منها <span class="text-danger">*</span></label>
                            <select name="treasury_id" id="distTreasurySelect" class="form-control" required>
                                <option value="">-- اختر الخزينة --</option>
                                @foreach($treasuries as $treasury)
                                    <option value="{{ $treasury->id }}" data-currency="{{ $treasury->currency === 'EUR' ? '€' : 'ج.م' }}">
                                        {{ $treasury->name }} ({{ number_format((float) $treasury->balance, 2) }} {{ $treasury->currency === 'EUR' ? '€' : 'ج.م' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold">وعاء الربح (اختياري لحساب النسب)</label>
                            <input type="number" step="0.01" min="0" id="profitPoolInput" class="form-control" placeholder="مثال: 10000">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label font-weight-bold">ملاحظات عامة</label>
                            <input type="text" name="notes" class="form-control" placeholder="مثال: توزيع أرباح نهاية السنة المالية">
                        </div>
                    </div>

                    <div class="table-responsive mt-2">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>المشرف / الموظف</th>
                                    <th style="width: 140px;">النسبة % (اختياري)</th>
                                    <th style="width: 200px;">المبلغ المستحق <span class="text-danger">*</span></th>
                                    <th>ملاحظة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($admins as $index => $adminUser)
                                    <tr>
                                        <td class="font-weight-bold text-dark">
                                            {{ $adminUser->name }}
                                            <input type="hidden" name="items[{{ $index }}][admin_id]" value="{{ $adminUser->id }}">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0" max="100"
                                                name="items[{{ $index }}][percentage]"
                                                class="form-control form-control-sm dist-pct-input"
                                                placeholder="0">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0"
                                                name="items[{{ $index }}][amount]"
                                                class="form-control form-control-sm dist-amount-input font-weight-bold"
                                                value="0" required>
                                        </td>
                                        <td>
                                            <input type="text" name="items[{{ $index }}][notes]"
                                                class="form-control form-control-sm"
                                                placeholder="ملاحظة خاصة (اختياري)">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="2" class="text-left">إجمالي المبلغ الذي سيتم خصمه من الخزينة:</td>
                                    <td colspan="2" class="text-success fs-16">
                                        <span id="distGrandTotal">0.00</span> <span id="distCurrencyLabel"></span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end" style="gap: 8px;">
                    <button type="button" class="btn btn-secondary" data-toggle="collapse" data-target="#newDistributionCard">إلغاء</button>
                    <button type="submit" id="saveDistributionBtn" class="btn btn-success font-weight-bold px-4">
                        <i class="fe fe-check-circle ml-1"></i> اعتماد التوزيع والخصم من الخزينة
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Distributions History Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fe fe-list ml-1 text-primary"></i> سجل توزيعات الأرباح {{ $selectedYear ? "لسنة {$selectedYear}" : '(جميع السنوات)' }}
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="admin-table-header text-white">
                        <tr>
                            <th class="text-white">#</th>
                            <th class="text-white">السنة</th>
                            <th class="text-white">التاريخ</th>
                            <th class="text-white">الخزينة</th>
                            <th class="text-white">إجمالي الموزع</th>
                            <th class="text-white">تفاصيل المشرفين والأنصبة</th>
                            <th class="text-white">ملاحظات</th>
                            <th class="text-white">تحكم</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($distributions as $distribution)
                            @php
                                $symbol = $distribution->currency === 'EUR' ? '€' : 'ج.م';
                            @endphp
                            <tr>
                                <td><span class="badge badge-default">#{{ $distribution->id }}</span></td>
                                <td><span class="badge badge-primary px-2 py-1">{{ $distribution->year }}</span></td>
                                <td class="text-nowrap">{{ $distribution->distribution_date?->format('Y-m-d') }}</td>
                                <td><span class="badge badge-info px-2 py-1">{{ $distribution->treasury?->name ?? '—' }}</span></td>
                                <td class="font-weight-bold text-danger text-nowrap">
                                    {{ number_format((float) $distribution->total_amount, 2) }} {{ $symbol }}
                                </td>
                                <td>
                                    @foreach($distribution->items as $item)
                                        <div class="d-flex align-items-center justify-content-between border-bottom py-1" style="gap: 8px;">
                                            <span class="font-weight-semibold text-dark">
                                                {{ $item->admin?->name ?? '—' }}
                                                @if($item->percentage)
                                                    <small class="text-muted">({{ number_format((float) $item->percentage, 2) }}%)</small>
                                                @endif
                                            </span>
                                            <div class="d-flex align-items-center" style="gap: 6px;">
                                                <span class="badge badge-light border text-danger font-weight-bold">
                                                    {{ number_format((float) $item->amount, 2) }} {{ $symbol }}
                                                </span>
                                                @if($item->expense_id)
                                                    <a href="{{ route('expenses.voucher', $item->expense_id) }}" target="_blank" class="btn btn-xs btn-outline-warning" title="طباعة سند الصرف">
                                                        <i class="fa fa-print"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </td>
                                <td>{{ $distribution->notes ?: '—' }}</td>
                                <td>
                                    @if(adminCan('profit_distributions.delete'))
                                        <button type="button" class="btn btn-sm btn-danger delete-distribution-btn" data-id="{{ $distribution->id }}" title="حذف وإرجاع المبلغ للخزينة">
                                            <i class="fe fe-trash-2"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">لا توجد توزيعات أرباح مسجلة حتى الآن.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('admin_js')
    <script>
        $(function () {
            function recalculateTotal() {
                var total = 0;
                $('.dist-amount-input').each(function () {
                    total += parseFloat($(this).val()) || 0;
                });
                $('#distGrandTotal').text(total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            }

            $('#distTreasurySelect').on('change', function () {
                var currency = $(this).find('option:selected').data('currency') || '';
                $('#distCurrencyLabel').text(currency);
            });

            function applyPoolPercentages() {
                var pool = parseFloat($('#profitPoolInput').val()) || 0;
                if (pool <= 0) return;
                $('.dist-pct-input').each(function () {
                    var pct = parseFloat($(this).val()) || 0;
                    if (pct > 0) {
                        var calculated = (pool * pct / 100).toFixed(2);
                        $(this).closest('tr').find('.dist-amount-input').val(calculated);
                    }
                });
                recalculateTotal();
            }

            $('#profitPoolInput').on('input', applyPoolPercentages);
            $('.dist-pct-input').on('input', function () {
                var pool = parseFloat($('#profitPoolInput').val()) || 0;
                var pct = parseFloat($(this).val()) || 0;
                if (pool > 0) {
                    $(this).closest('tr').find('.dist-amount-input').val((pool * pct / 100).toFixed(2));
                    recalculateTotal();
                }
            });
            $('.dist-amount-input').on('input', recalculateTotal);

            $('#profitDistributionForm').on('submit', function (event) {
                event.preventDefault();
                var $btn = $('#saveDistributionBtn');
                $btn.prop('disabled', true);

                $.ajax({
                    url: "{{ route('accounting.profit-distributions.store') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: { 'Accept': 'application/json' },
                    success: function (res) {
                        Swal.fire({ icon: 'success', title: 'تم بنجاح', text: res.message }).then(function () {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        var errorMsg = 'حدث خطأ أثناء حفظ توزيع الأرباح.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({ icon: 'error', title: 'تنبيه', text: errorMsg });
                    },
                    complete: function () {
                        $btn.prop('disabled', false);
                    }
                });
            });

            $('.delete-distribution-btn').on('click', function () {
                var distributionId = $(this).data('id');
                Swal.fire({
                    icon: 'warning',
                    title: 'تأكيد الحذف',
                    text: 'سيتم حذف توزيع الأرباح وإرجاع المبلغ إلى رصيد الخزينة وحذف سندات الصرف المرتبطة. هل أنت متأكد؟',
                    showCancelButton: true,
                    confirmButtonText: 'نعم، احذف',
                    cancelButtonText: 'إلغاء'
                }).then(function (result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ url('accounting/profit-distributions') }}/" + distributionId,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        success: function (res) {
                            Swal.fire({ icon: 'success', title: 'تم الحذف', text: res.message }).then(function () {
                                window.location.reload();
                            });
                        },
                        error: function () {
                            Swal.fire({ icon: 'error', title: 'خطأ', text: 'تعذر حذف التوزيع.' });
                        }
                    });
                });
            });
        });
    </script>
@endpush
