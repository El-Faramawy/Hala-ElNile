<style>
    .statement-col-payments {
        min-width: 300px;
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

    @media print {
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        html,
        body {
            background: #fff !important;
            width: 100% !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .app-sidebar,
        .app-header,
        .page-header,
        .breadcrumb,
        .no-print {
            display: none !important;
        }

        .app-content,
        .side-app,
        .container-fluid,
        .main-container {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
            border-radius: 6px !important;
            margin-bottom: 10px !important;
        }

        .statement-summary-card .card-body {
            padding: 12px 14px !important;
        }

        .statement-summary-row {
            display: flex !important;
            flex-wrap: nowrap !important;
            margin-left: -4px !important;
            margin-right: -4px !important;
        }

        .statement-summary-row > [class*="col-"] {
            flex: 1 1 0 !important;
            width: auto !important;
            max-width: none !important;
            padding-left: 4px !important;
            padding-right: 4px !important;
            margin-bottom: 0 !important;
        }

        .statement-summary-row h4 {
            font-size: 14px !important;
        }

        .statement-summary-row small {
            font-size: 10px !important;
        }

        .statement-table-wrap {
            overflow: visible !important;
        }

        .statement-table {
            width: 100% !important;
            table-layout: fixed !important;
            font-size: 11px !important;
            margin-bottom: 0 !important;
        }

        .statement-table th,
        .statement-table td {
            padding: 6px 6px !important;
            white-space: normal !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
            vertical-align: top !important;
        }

        .statement-table .text-nowrap {
            white-space: normal !important;
        }

        .statement-table .statement-col-index {
            width: 4% !important;
        }

        .statement-table .statement-col-title {
            width: 22% !important;
        }

        .statement-table .statement-col-amount {
            width: 10% !important;
        }

        .statement-table .statement-col-payments {
            min-width: 0 !important;
            width: 24% !important;
        }

        .statement-table .statement-col-status {
            width: 10% !important;
        }

        .statement-table thead {
            display: table-header-group !important;
        }

        .statement-table tfoot {
            display: table-row-group !important;
        }

        .statement-table tr {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .payment-item-row {
            padding: 4px 6px !important;
            font-size: 10px !important;
            margin-bottom: 4px !important;
        }

        .statement-table a {
            text-decoration: none !important;
        }
    }
</style>
