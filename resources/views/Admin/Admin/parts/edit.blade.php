<form id="form" enctype="multipart/form-data" method="POST" action="{{route('admins.update',$admin->id)}}">
    @csrf
    @method('PUT')
    <div class="row mt-0">
        <x-form.input class="col-sm-12" title="الإسم" :required="true">
            <input type="text" class="form-control form-control-solid" placeholder="الإسم" name="name" value="{{$admin->name}}"/>
        </x-form.input>

        <x-form.input class="col-sm-12" title="البريد الالكترونى" :required="true">
            <input type="email" class="form-control form-control-solid" placeholder="البريد الالكترونى" name="email" value="{{$admin->email}}"/>
        </x-form.input>

        <x-form.input class="col-sm-12" title="رقم الهاتف" :required="true">
            <input type="text" class="form-control form-control-solid numbersOnly" placeholder="رقم الهاتف" name="phone" value="{{$admin->phone}}"/>
        </x-form.input>

        <x-form.input class="col-md-7 col-sm-12" title="الراتب الشهري (اختياري - يُضاف تلقائياً للدفعات المجدولة)" :required="false">
            <input type="number" step="0.01" min="0" class="form-control form-control-solid" placeholder="0.00" name="monthly_salary" value="{{$admin->monthly_salary}}"/>
        </x-form.input>

        <x-form.input class="col-md-5 col-sm-12" title="عملة الراتب" :required="false">
            <select name="salary_currency" class="form-control form-control-solid">
                <option value="EGP" {{ ($admin->salary_currency ?? 'EGP') === 'EGP' ? 'selected' : '' }}>جنيه مصري (EGP)</option>
                <option value="EUR" {{ $admin->salary_currency === 'EUR' ? 'selected' : '' }}>يورو (€ EUR)</option>
            </select>
        </x-form.input>

        <x-form.input class="col-md-7 col-sm-12" title="الدور الوظيفي (الصلاحيات)" :required="false">
            <select name="role_id" class="form-control form-control-solid">
                <option value="" {{ $admin->role_id === null ? 'selected' : '' }}>مدير عام (كافة الصلاحيات)</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ (int) $admin->role_id === (int) $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                @endforeach
            </select>
        </x-form.input>

        <div class="col-md-5 col-sm-12 d-flex align-items-center mt-6">
            <div class="form-check form-switch form-check-custom form-check-solid">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="admin_is_active_edit" {{ $admin->is_active ? 'checked' : '' }}>
                <label class="form-check-label fw-bold me-2" for="admin_is_active_edit">حساب مفعل (يسمح بالدخول)</label>
            </div>
        </div>

        <x-form.input class="col-sm-12" title="كلمة المرور" :required="false">
            <input type="password" class="form-control form-control-solid" placeholder="كلمة المرور" name="password" value=""/>
        </x-form.input>
    </div>

</form>
