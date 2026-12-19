@extends('layouts.admin.app')
@section('page_title') العقود السارية @endsection

@section('content')
    <x-list.card>
        <x-list.card-header name="العقود السارية" :add_button="true" :delete_button="true"></x-list.card-header>
        <x-list.card-body :responsive="true">
            <th class="text-white"><input type="checkbox" id="master"></th>
            <th class="text-white">كود المعاملة</th>
            <th class="text-white">رقم الجواز</th>
            <th class="text-white">اسم المتقدم</th>
            <th class="text-white">الوظيفة</th>
            <th class="text-white">المدينة</th>
            <th class="text-white">المرحلة الحالية</th>
            <th class="text-white">حالة المعاملة</th>
            <th class="text-white">الحالة</th>
            <th class="text-white">تحكم</th>
        </x-list.card-body>
    </x-list.card>

    <x-list.modal name="العقد الساري" :save_button="true" size="modal-lg"></x-list.modal>
@endsection

@push('admin_js')
    @include('Admin.ContractTracker.parts.scripts')
    @include('layouts.admin.inc.ajax', ['url' => 'contract-trackers'])
@endpush
