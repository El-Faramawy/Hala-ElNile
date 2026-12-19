<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سند صرف رسمي #{{ $expense->id }} - {{ setting()->name }}</title>
    @include('Admin.Accounting.Expense.parts.voucher-styles')
</head>
<body>
    <div class="no-print" style="max-width: 800px; margin: 0 auto 20px; text-align: left;">
        <button onclick="window.print()" style="background: #dc2626; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px;">
            🖨️ طباعة السند
        </button>
        <button onclick="window.close()" style="background: #64748b; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px; margin-right: 5px;">
            إغلاق
        </button>
    </div>

    <div class="receipt-card">
        <div class="receipt-header">
            <div>
                <h3 style="margin: 0; color: #0b223d;">{{ setting()->name }}</h3>
                <p style="margin: 4px 0 0; color: #d4af37; font-weight: bold; font-size: 12px;">ترخيص وزارة العمل رقم 912 شركات</p>
                <small style="color: #64748b;">هاتف: {{ setting()->phone ?? '01000000000' }}</small>
            </div>
            <div class="receipt-title">
                <h2>سند صرف نقدية</h2>
                <p>PAYMENT VOUCHER</p>
            </div>
            <div style="text-align: left;">
                <div style="font-weight: bold; font-size: 16px; color: #dc2626;">رقم: #{{ $expense->id }}</div>
                <div style="font-size: 13px; color: #64748b; margin-top: 4px;">التاريخ: {{ $expense->transaction_date?->format('Y-m-d') }}</div>
            </div>
        </div>

        <div class="receipt-body">
            <div class="receipt-row">
                <span class="receipt-label">بند المصروف:</span>
                <span class="receipt-val">
                    @if($expense->expenseType?->expenseCategory)
                        {{ $expense->expenseType->expenseCategory->name }} — {{ $expense->expenseType->name }}
                    @else
                        {{ $expense->expenseType?->name ?? 'مصروف عام' }}
                    @endif
                </span>
            </div>

            <div class="receipt-row">
                <span class="receipt-label">صُرف إلى السيد/ة:</span>
                <span class="receipt-val">
                    @if($expense->admin)
                        {{ $expense->admin->name }} (موظف)
                    @elseif($expense->supplier && $expense->contractTracker)
                        {{ $expense->supplier->name }} (مورد) — عقد: {{ $expense->contractTracker->applicant_name }} ({{ $expense->contractTracker->contract_code }})
                    @elseif($expense->supplier)
                        {{ $expense->supplier->name }} (مورد)
                    @elseif($expense->contractTracker)
                        {{ $expense->contractTracker->applicant_name }} (عقد عمل: {{ $expense->contractTracker->contract_code }})
                    @else
                        {{ $expense->other_details ?? 'مصروفات عامة' }}
                    @endif
                </span>
            </div>

            <div class="amount-box">
                <span style="display: block; font-size: 13px; color: #991b1b; font-weight: bold; margin-bottom: 5px;">المبلغ المصروف:</span>
                <span class="amount-val">
                    {{ number_format((float)$expense->amount, 2) }} {{ $expense->currency === 'EUR' ? 'يورو (€)' : 'جنيه مصري' }}
                </span>
            </div>

            <div class="receipt-row">
                <span class="receipt-label">صُرف من خزينة:</span>
                <span class="receipt-val">{{ $expense->treasury?->name ?? 'الخزينة الرئيسية' }}</span>
            </div>

            @if($expense->other_details)
            <div class="receipt-row">
                <span class="receipt-label">تفاصيل البيان:</span>
                <span class="receipt-val">{{ $expense->other_details }}</span>
            </div>
            @endif

            @if($expense->notes)
            <div class="receipt-row">
                <span class="receipt-label">ملاحظات:</span>
                <span class="receipt-val">{{ $expense->notes }}</span>
            </div>
            @endif
        </div>

        <div class="receipt-footer">
            <div class="sign-box">
                <span style="font-weight: bold; color: #475569;">توقيع المستلم</span>
                <div class="sign-line"></div>
            </div>
            <div class="sign-box">
                <span style="font-weight: bold; color: #475569;">توقيع المحاسب</span>
                <div class="sign-line"></div>
            </div>
            <div class="sign-box">
                <span style="font-weight: bold; color: #475569;">اعتماد المدير المالي</span>
                <div class="sign-line"></div>
            </div>
        </div>
    </div>
</body>
</html>
