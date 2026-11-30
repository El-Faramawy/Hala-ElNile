@extends('layouts.admin.app')
@section('title', 'الأدوار والصلاحيات')

@section('content')
    <x-list.card-header title="الأدوار والصلاحيات" create_button="إضافة دور جديد" delete_button="حذف المحدد"/>

    <x-list.card-body :responsive="true">
        <th class="text-white"><input type="checkbox" id="master"></th>
        <th class="text-white">اسم الدور</th>
        <th class="text-white">نطاق الوصول</th>
        <th class="text-white">عدد الصلاحيات</th>
        <th class="text-white">المشرفين</th>
        <th class="text-white">الحالة</th>
        <th class="text-white">تحكم</th>
    </x-list.card-body>
@endsection

@push('admin_js')
    <script>
        var columns = [
            {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
            {data: 'name', name: 'name'},
            {data: 'panels_badge', name: 'panels_badge', orderable: false, searchable: false},
            {data: 'permissions_count', name: 'permissions_count', orderable: false, searchable: false},
            {data: 'admins_count_badge', name: 'admins_count_badge', orderable: false, searchable: false},
            {data: 'status_badge', name: 'is_active'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];

        $(document).ready(function () {
            $('#modal_content').closest('.modal-dialog').addClass('modal-xl');
        });
    </script>
    @include('layouts.admin.inc.ajax', ['url' => 'roles'])
@endpush
