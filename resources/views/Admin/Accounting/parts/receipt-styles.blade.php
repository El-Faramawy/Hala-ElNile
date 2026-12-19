@php
    $accent = $accent ?? '#008c45';
    $amountBg = $amountBg ?? '#ecfdf5';
    $amountBorder = $amountBorder ?? '#a7f3d0';
    $amountColor = $amountColor ?? '#065f46';
@endphp

<style>
    body {
        font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif;
        background: #f8fafc;
        color: #0b223d;
        margin: 0;
        padding: 30px;
    }

    .receipt-card {
        max-width: 800px;
        margin: 0 auto;
        background: #fff;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border: 2px solid {{ $accent }};
    }

    .receipt-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 20px;
        margin-bottom: 25px;
    }

    .receipt-title {
        text-align: center;
    }

    .receipt-title h2 {
        margin: 0;
        color: {{ $accent }};
        font-size: 24px;
    }

    .receipt-title p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .receipt-body {
        margin-bottom: 30px;
    }

    .receipt-row {
        display: flex;
        margin-bottom: 15px;
        font-size: 15px;
        border-bottom: 1px dashed #e2e8f0;
        padding-bottom: 8px;
    }

    .receipt-label {
        width: 180px;
        font-weight: bold;
        color: #475569;
    }

    .receipt-val {
        flex-grow: 1;
        font-weight: 700;
        color: #0f172a;
    }

    .amount-box {
        background: {{ $amountBg }};
        border: 1px solid {{ $amountBorder }};
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        margin: 20px 0;
    }

    .amount-val {
        font-size: 26px;
        font-weight: 900;
        color: {{ $amountColor }};
    }

    .receipt-footer {
        display: flex;
        justify-content: space-between;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .sign-box {
        text-align: center;
        width: 200px;
    }

    .sign-line {
        margin-top: 50px;
        border-bottom: 1px solid #94a3b8;
    }

    @media print {
        body {
            background: #fff;
            padding: 0;
        }

        .receipt-card {
            box-shadow: none;
            border: 1px solid #000;
        }

        .no-print {
            display: none;
        }
    }
</style>
