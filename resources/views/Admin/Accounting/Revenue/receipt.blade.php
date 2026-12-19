<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سند قبض رسمي #{{ $revenue->id }} - {{ setting()->name }}</title>
    @include('Admin.Accounting.Revenue.parts.receipt-styles')
</head>
<body>
    <div class="no-print" style="max-width: 800px; margin: 0 auto 20px; text-align: left;">
        <button onclick="window.print()" style="background: #008c45; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px;">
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
                <h2>سند قبض نقدية</h2>
                <p>RECEIPT VOUCHER</p>
            </div>
            <div style="text-align: left;">
                <div style="font-weight: bold; font-size: 16px; color: #dc2626;">رقم: #{{ $revenue->id }}</div>
                <div style="font-size: 13px; color: #64748b; margin-top: 4px;">التاريخ: {{ $revenue->transaction_date?->format('Y-m-d') }}</div>
            </div>
        </div>

        <div class="receipt-body">
            <div class="receipt-row">
                <span class="receipt-label">استلمنا من السيد/ة:</span>
                <span class="receipt-val">{{ $revenue->contractTracker?->applicant_name ?? ($revenue->supplier?->name ?? 'عميل الشركة') }}</span>
            </div>

            @if($revenue->contractTracker)
            <div class="receipt-row">
                <span class="receipt-label">كود العقد / المعاملة:</span>
                <span class="receipt-val">{{ $revenue->contractTracker->contract_code }} ({{ $revenue->contractTracker->job_title }})</span>
            </div>
            @endif

            <div class="amount-box">
                <span style="display: block; font-size: 13px; color: #047857; font-weight: bold; margin-bottom: 5px;">المبلغ المسدد:</span>
                <span class="amount-val">
                    {{ number_format((float)$revenue->amount, 2) }} {{ $revenue->received_currency === 'EUR' ? 'يورو (€)' : 'جنيه مصري' }}
                </span>
                @if($revenue->received_currency === 'EGP' && $revenue->eur_equivalent)
                <div style="font-size: 14px; color: #0f172a; font-weight: bold; margin-top: 5px;">
                    (ما يعادل: {{ number_format((float)$revenue->eur_equivalent, 2) }} يورو تُخصم من أصل العقد)
                </div>
                @endif
            </div>

            <div class="receipt-row">
                <span class="receipt-label">الخزينة المودع بها:</span>
                <span class="receipt-val">{{ $revenue->treasury?->name ?? 'الخزينة الرئيسية' }}</span>
            </div>

            @if($revenue->notes)
            <div class="receipt-row">
                <span class="receipt-label">وذلك عن (البيان):</span>
                <span class="receipt-val">{{ $revenue->notes }}</span>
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
                <span style="font-weight: bold; color: #475569;">ختم الشركة الرسمي</span>
                <div class="sign-line"></div>
            </div>
        </div>
    </div>
</body>
</html>
