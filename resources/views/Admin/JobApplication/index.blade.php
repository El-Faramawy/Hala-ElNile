@extends('layouts.admin.app')
@section('page_title') طلبات التوظيف والعقود المستلمة @endsection

@section('content')
    <x-list.card>
        <x-list.card-header name="طلبات التوظيف والتقديم السريع" :add_button="true" :delete_button="true"></x-list.card-header>

        <!-- Top Filters -->
        <div class="row p-3 bg-light border-bottom mx-0 align-items-center">
            <div class="col-md-5 col-sm-6 mb-2 mb-md-0">
                <label class="small fw-bold text-dark mb-1"><i class="fa fa-filter text-primary mr-1"></i> تصفية حسب مرحلة / حالة الطلب:</label>
                <select id="filter_status" class="form-control form-control-solid">
                    <option value="">جميع الحالات والمراحل</option>
                    <option value="new">طلبات جديدة (واردة من الموقع)</option>
                    <option value="stage_1">المرحلة 1: قيد فحص الأوراق</option>
                    <option value="contracts">العقود المعتمدة (المرحلة 2 فما بعدها)</option>
                    <option value="contacted">تم التواصل هاتفياً / واتساب</option>
                    <option value="cancelled">الطلبات الملغاة فقط</option>
                </select>
            </div>
            <div class="col-md-5 col-sm-6 mb-2 mb-md-0">
                <label class="small fw-bold text-dark mb-1"><i class="fa fa-briefcase text-primary mr-1"></i> تصفية حسب فرصة العمل:</label>
                <select id="filter_job_id" class="form-control form-control-solid">
                    <option value="">جميع فرص العمل المتاحة</option>
                    @foreach($jobs as $job)
                        <option value="{{ $job->id }}">{{ $job->title }} ({{ $job->city ?? 'إيطاليا' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-12 d-flex align-items-end pt-md-4">
                <button type="button" id="reset_filters" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="fa fa-refresh mr-1"></i> إعادة الضبط
                </button>
            </div>
        </div>

        <x-list.card-body :responsive="true">
            <th class="text-white"><input type="checkbox" id="master"></th>
            <th class="text-white">كود الطلب</th>
            <th class="text-white">اسم المتقدم</th>
            <th class="text-white">رقم الهاتف / واتساب</th>
            <th class="text-white">العمر</th>
            <th class="text-white">المحافظة</th>
            <th class="text-white">الوظيفة المطلوبة</th>
            <th class="text-white">موقف الجواز</th>
            <th class="text-white">مرحلة الطلب</th>
            <th class="text-white">حالة العقد</th>
            <th class="text-white">تاريخ التقديم</th>
            <th class="text-white">تحكم</th>
        </x-list.card-body>
    </x-list.card>

    <x-list.modal name="طلب التوظيف" :save_button="true" size="modal-lg"></x-list.modal>
@endsection

@push('admin_js')
    @include('Admin.JobApplication.parts.scripts')
    @include('layouts.admin.inc.ajax', ['url' => 'job-applications'])
@endpush
