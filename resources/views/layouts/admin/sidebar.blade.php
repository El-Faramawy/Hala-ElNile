@php
    $setting = App\Models\Setting::first();
    $unreadMessagesCount = App\Models\ContactMessage::where('is_read', false)->count();
    $unreadApplicationsCount = App\Models\JobApplication::where('status', 'pending')->count();
    $activeContractsCount = App\Models\ContractTracker::where('is_active', true)->count();
@endphp

<!--APP-SIDEBAR-->
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
    <div class="side-header">
        <a class="header-brand1" href="{{ route('admin.home') }}">
            <img src="{{ get_file($setting?->logo) }}" class="header-brand-img desktop-logo" alt="logo">
            <img src="{{ get_file($setting?->logo) }}" class="header-brand-img toggle-logo" alt="logo">
            <img src="{{ get_file($setting?->logo) }}" class="header-brand-img light-logo" alt="logo">
            <img src="{{ get_file($setting?->logo) }}" class="header-brand-img light-logo1" alt="logo">
        </a><!-- LOGO -->
    </div>
    <ul class="side-menu">
        <li class="side-item side-item-category">
            <div class="side-category-badge">
                <i class="fe fe-activity side-category-icon"></i>
                <span class="side-category-text">لوحة التحكم</span>
            </div>
        </li>
        @if(adminCan('dashboard.view'))
            <x-sidebar-link href="{{ route('admin.home') }}">
                <i class="fe fe-home side-menu__icon"></i>
                <span class="side-menu__label">الرئيسية</span>
            </x-sidebar-link>
        @endif

        @if(admin()->user()?->canAccessAccountingPanel())
            <x-sidebar-link href="{{ route('accounting.dashboard') }}">
                <i class="fe fe-dollar-sign side-menu__icon text-success"></i>
                <span class="side-menu__label text-success font-weight-bold">المنظومة المالية</span>
            </x-sidebar-link>
        @endif

        @if(adminCan('admins.view'))
            <x-sidebar-link href="{{ route('admins.index') }}">
                <i class="fe fe-users side-menu__icon"></i>
                <span class="side-menu__label">المشرفين</span>
            </x-sidebar-link>
        @endif

        @if(adminCan('roles.view'))
            <x-sidebar-link href="{{ route('roles.index') }}">
                <i class="fe fe-shield side-menu__icon"></i>
                <span class="side-menu__label">الأدوار والصلاحيات</span>
            </x-sidebar-link>
        @endif

        @if(adminCan('job_categories.view') || adminCan('jobs.view') || adminCan('job_applications.view'))
            <li class="side-item side-item-category">
                <div class="side-category-badge">
                    <i class="fe fe-briefcase side-category-icon"></i>
                    <span class="side-category-text">التوظيف والفرص</span>
                </div>
            </li>
            @if(adminCan('job_categories.view'))
                <x-sidebar-link href="{{ route('job-categories.index') }}">
                    <i class="fe fe-grid side-menu__icon"></i>
                    <span class="side-menu__label">أصناف الوظائف</span>
                </x-sidebar-link>
            @endif

            @if(adminCan('jobs.view'))
                <x-sidebar-link href="{{ route('jobs.index') }}">
                    <i class="fe fe-briefcase side-menu__icon"></i>
                    <span class="side-menu__label">فرص العمل المتاحة</span>
                </x-sidebar-link>
            @endif

            @if(adminCan('job_applications.view'))
                <x-sidebar-link href="{{ route('job-applications.index') }}">
                    <i class="fe fe-file-text side-menu__icon"></i>
                    <span class="side-menu__label">طلبات التوظيف</span>
                    @if($unreadApplicationsCount > 0)
                        <span class="badge badge-warning text-dark rounded-pill mr-auto px-2 py-1" style="font-size: 11px;">{{ $unreadApplicationsCount }}</span>
                    @endif
                </x-sidebar-link>
            @endif
        @endif

        @if(adminCan('contract_trackers.view') || adminCan('travelers.view'))
            <li class="side-item side-item-category">
                <div class="side-category-badge">
                    <i class="fe fe-compass side-category-icon"></i>
                    <span class="side-category-text">المتابعة والتجارب</span>
                </div>
            </li>
            @if(adminCan('contract_trackers.view'))
                <x-sidebar-link href="{{ route('contract-trackers.index') }}">
                    <i class="fe fe-check-circle side-menu__icon"></i>
                    <span class="side-menu__label">العقود السارية</span>
                    @if($activeContractsCount > 0)
                        <span class="badge badge-success rounded-pill mr-auto px-2 py-1" style="font-size: 11px;">{{ $activeContractsCount }}</span>
                    @endif
                </x-sidebar-link>
            @endif

            @if(adminCan('travelers.view'))
                <x-sidebar-link href="{{ route('travelers.index') }}">
                    <i class="fe fe-award side-menu__icon"></i>
                    <span class="side-menu__label">مسافرونا في إيطاليا</span>
                </x-sidebar-link>
            @endif
        @endif

        @if(adminCan('cities.view') || adminCan('italy_cities.view') || adminCan('italy_landmarks.view'))
            <li class="side-item side-item-category">
                <div class="side-category-badge">
                    <i class="fe fe-map-pin side-category-icon"></i>
                    <span class="side-category-text">المحافظات والوجهات</span>
                </div>
            </li>
            @if(adminCan('cities.view'))
                <x-sidebar-link href="{{ route('cities.index') }}">
                    <i class="fe fe-map-pin side-menu__icon"></i>
                    <span class="side-menu__label">محافظات مصر</span>
                </x-sidebar-link>
            @endif

            @if(adminCan('italy_cities.view'))
                <x-sidebar-link href="{{ route('italy-cities.index') }}">
                    <i class="fe fe-globe side-menu__icon"></i>
                    <span class="side-menu__label">مدن إيطاليا</span>
                </x-sidebar-link>
            @endif

            @if(adminCan('italy_landmarks.view'))
                <x-sidebar-link href="{{ route('italy-landmarks.index') }}">
                    <i class="fe fe-image side-menu__icon"></i>
                    <span class="side-menu__label">مناطق ومعالم إيطاليا</span>
                </x-sidebar-link>
            @endif
        @endif

        @if(adminCan('contact_messages.view') || adminCan('faqs.view'))
            <li class="side-item side-item-category">
                <div class="side-category-badge">
                    <i class="fe fe-message-square side-category-icon"></i>
                    <span class="side-category-text">بيانات الموقع والتواصل</span>
                </div>
            </li>
            @if(adminCan('contact_messages.view'))
                <x-sidebar-link href="{{ route('contact-messages.index') }}">
                    <i class="fe fe-mail side-menu__icon"></i>
                    <span class="side-menu__label">رسائل واستفسارات العملاء</span>
                    @if($unreadMessagesCount > 0)
                        <span class="badge badge-danger rounded-pill mr-auto px-2 py-1" style="font-size: 11px;">{{ $unreadMessagesCount }}</span>
                    @endif
                </x-sidebar-link>
            @endif

            @if(adminCan('faqs.view'))
                <x-sidebar-link href="{{ route('faqs.index') }}">
                    <i class="fe fe-help-circle side-menu__icon"></i>
                    <span class="side-menu__label">الأسئلة الشائعة</span>
                </x-sidebar-link>
            @endif
        @endif

        @if(adminCan('settings.view'))
            <li class="side-item side-item-category">
                <div class="side-category-badge">
                    <i class="fe fe-settings side-category-icon"></i>
                    <span class="side-category-text">الإعدادات العامة</span>
                </div>
            </li>
            <x-sidebar-link href="{{ route('settings.index') }}">
                <i class="fe fe-settings side-menu__icon"></i>
                <span class="side-menu__label">إعدادات المنظومة</span>
            </x-sidebar-link>
        @endif
    </ul>
</aside>
<!--/APP-SIDEBAR-->
