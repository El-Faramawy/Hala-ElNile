<?php

declare(strict_types=1);

return [
    'action_labels' => [
        'view' => 'عرض',
        'create' => 'إضافة',
        'edit' => 'تعديل',
        'delete' => 'حذف',
    ],

    'panels' => [
        'admin' => [
            'label' => 'صلاحيات لوحة التحكم الرئيسية',
            'modules' => [
                'dashboard' => ['label' => 'الرئيسية والإحصائيات', 'actions' => ['view']],
                'admins' => ['label' => 'المشرفين والموظفين', 'actions' => ['view', 'create', 'edit', 'delete']],
                'roles' => ['label' => 'الأدوار والصلاحيات', 'actions' => ['view', 'create', 'edit', 'delete']],
                'job_categories' => ['label' => 'أصناف الوظائف', 'actions' => ['view', 'create', 'edit', 'delete']],
                'jobs' => ['label' => 'فرص العمل المتاحة', 'actions' => ['view', 'create', 'edit', 'delete']],
                'job_applications' => ['label' => 'طلبات التوظيف', 'actions' => ['view', 'create', 'edit', 'delete']],
                'contract_trackers' => ['label' => 'العقود السارية', 'actions' => ['view', 'create', 'edit', 'delete']],
                'travelers' => ['label' => 'مسافرونا في إيطاليا', 'actions' => ['view', 'create', 'edit', 'delete']],
                'cities' => ['label' => 'محافظات مصر', 'actions' => ['view', 'create', 'edit', 'delete']],
                'italy_cities' => ['label' => 'مدن إيطاليا', 'actions' => ['view', 'create', 'edit', 'delete']],
                'italy_landmarks' => ['label' => 'مناطق ومعالم إيطاليا', 'actions' => ['view', 'create', 'edit', 'delete']],
                'contact_messages' => ['label' => 'رسائل واستفسارات العملاء', 'actions' => ['view', 'edit', 'delete']],
                'faqs' => ['label' => 'الأسئلة الشائعة', 'actions' => ['view', 'create', 'edit', 'delete']],
                'settings' => ['label' => 'إعدادات المنظومة', 'actions' => ['view', 'edit']],
            ],
        ],
        'accounting' => [
            'label' => 'صلاحيات المنظومة المالية',
            'modules' => [
                'accounting_dashboard' => ['label' => 'الرئيسية المالية', 'actions' => ['view']],
                'revenues' => ['label' => 'المقبوضات وسندات القبض', 'actions' => ['view', 'create', 'edit', 'delete']],
                'conversions' => ['label' => 'تحويل وتصريف العملة', 'actions' => ['view', 'create']],
                'expenses' => ['label' => 'المصروفات وسندات الصرف', 'actions' => ['view', 'create', 'edit', 'delete']],
                'scheduled_items' => ['label' => 'الدفعات والإيرادات المجدولة', 'actions' => ['view', 'create', 'edit', 'delete']],
                'accounting_contracts' => ['label' => 'الحسابات المالية للعقود', 'actions' => ['view', 'create', 'edit', 'delete']],
                'overdue' => ['label' => 'الدفعات المتأخرة', 'actions' => ['view', 'edit']],
                'suppliers' => ['label' => 'الموردين والوكلاء', 'actions' => ['view', 'create', 'edit', 'delete']],
                'account_statements' => ['label' => 'كشف حساب الموردين والموظفين', 'actions' => ['view']],
                'treasuries' => ['label' => 'الخزائن وحركة النقدية', 'actions' => ['view', 'create', 'edit', 'delete']],
                'expense_categories' => ['label' => 'تصنيفات المصروفات الرئيسية', 'actions' => ['view', 'create', 'edit', 'delete']],
                'expense_types' => ['label' => 'أنواع وبنود المصروفات', 'actions' => ['view', 'create', 'edit', 'delete']],
                'accounting_reports' => ['label' => 'التقارير المالية والأرباح', 'actions' => ['view']],
                'profit_distributions' => ['label' => 'توزيع الأرباح للمشرفين', 'actions' => ['view', 'create', 'delete']],
            ],
        ],
    ],

    /*
     * Maps route-name prefixes to RBAC module keys.
     */
    'route_map' => [
        'admin.home' => 'dashboard.view',
        '/' => 'dashboard.view',
        'admins' => 'admins',
        'roles' => 'roles',
        'job-categories' => 'job_categories',
        'jobs' => 'jobs',
        'job-applications' => 'job_applications',
        'contract-trackers' => 'contract_trackers',
        'travelers' => 'travelers',
        'cities' => 'cities',
        'italy-cities' => 'italy_cities',
        'italy-landmarks' => 'italy_landmarks',
        'contact-messages' => 'contact_messages',
        'faqs' => 'faqs',
        'settings' => 'settings',

        'accounting.dashboard' => 'accounting_dashboard.view',
        'accounting.summary' => 'accounting_dashboard.view',
        'revenues' => 'revenues',
        'conversions' => 'conversions',
        'expenses' => 'expenses',
        'scheduled-items' => 'scheduled_items',
        'accounting.contracts' => 'accounting_contracts',
        'accounting.installments' => 'accounting_contracts',
        'accounting.overdue' => 'overdue',
        'suppliers' => 'suppliers',
        'accounting.statements' => 'account_statements',
        'treasuries' => 'treasuries',
        'expense-categories' => 'expense_categories',
        'expense-types' => 'expense_types',
        'accounting.reports' => 'accounting_reports.view',
        'accounting.profit-distributions' => 'profit_distributions',
    ],

    /*
     * Maps route action suffixes to CRUD permission actions.
     */
    'action_map' => [
        'index' => 'view',
        'show' => 'view',
        'active' => 'view',
        'ledger' => 'view',
        'receipt' => 'view',
        'voucher' => 'view',
        'searchApplicants' => 'view',
        'byCity' => 'view',
        'create' => 'create',
        'store' => 'create',
        'edit' => 'edit',
        'update' => 'edit',
        'updatePrice' => 'edit',
        'toggleRead' => 'edit',
        'convertToContract' => 'edit',
        'markPaid' => 'edit',
        'process' => 'edit',
        'destroy' => 'delete',
        'multiDelete' => 'delete',
    ],
];
