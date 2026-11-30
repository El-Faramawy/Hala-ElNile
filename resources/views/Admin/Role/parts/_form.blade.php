@php
    $selectedPermissions = old('permissions', isset($role) ? ($role->permissions ?? []) : []);
    $isSuperAdmin = (bool) old('is_super_admin', $role->is_super_admin ?? false);
    $canAccessAdmin = (bool) old('can_access_admin', $role->can_access_admin ?? true);
    $canAccessAccounting = (bool) old('can_access_accounting', $role->can_access_accounting ?? false);
    $isActive = (bool) old('is_active', $role->is_active ?? true);
@endphp

<div class="row mt-0">
    <x-form.input class="col-md-8 col-sm-12" title="اسم الدور الوظيفي" :required="true">
        <input type="text" class="form-control form-control-solid" placeholder="مثال: محاسب، موظف عقود، مدير مبيعات" name="name" value="{{ old('name', $role->name ?? '') }}"/>
    </x-form.input>

    <div class="col-md-4 col-sm-12 d-flex align-items-center mt-6">
        <div class="form-check form-switch form-check-custom form-check-solid">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="role_is_active" {{ $isActive ? 'checked' : '' }}>
            <label class="form-check-label fw-bold me-2" for="role_is_active">تفعيل الدور</label>
        </div>
    </div>

    <div class="col-12 my-4">
        <div class="card border border-dashed border-primary bg-light-primary p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="form-check form-switch form-check-custom form-check-solid">
                        <input type="hidden" name="is_super_admin" value="0">
                        <input class="form-check-input" type="checkbox" name="is_super_admin" value="1" id="role_is_super_admin" {{ $isSuperAdmin ? 'checked' : '' }}>
                        <label class="form-check-label fw-bolder text-danger me-2" for="role_is_super_admin">
                            مدير عام (كافة الصلاحيات)
                        </label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check form-switch form-check-custom form-check-solid">
                        <input type="hidden" name="can_access_admin" value="0">
                        <input class="form-check-input panel-access-toggle" type="checkbox" name="can_access_admin" value="1" id="role_can_access_admin" data-panel="admin" {{ $canAccessAdmin ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold text-primary me-2" for="role_can_access_admin">
                            دخول لوحة التحكم الرئيسية
                        </label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check form-switch form-check-custom form-check-solid">
                        <input type="hidden" name="can_access_accounting" value="0">
                        <input class="form-check-input panel-access-toggle" type="checkbox" name="can_access_accounting" value="1" id="role_can_access_accounting" data-panel="accounting" {{ $canAccessAccounting ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold text-success me-2" for="role_can_access_accounting">
                            دخول المنظومة المالية
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12" id="permissions-matrix-wrapper">
        @foreach($panels as $panelKey => $panel)
            <div class="card border mb-5 panel-permissions-card" data-panel="{{ $panelKey }}">
                <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bolder text-dark">{{ $panel['label'] }}</h5>
                    <div class="form-check form-check-custom form-check-solid">
                        <input class="form-check-input select-all-panel" type="checkbox" id="select_all_{{ $panelKey }}" data-panel="{{ $panelKey }}">
                        <label class="form-check-label fw-bold me-2" for="select_all_{{ $panelKey }}">تحديد الكل</label>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-row-bordered table-hover align-middle mb-0">
                            <thead class="bg-light-secondary">
                                <tr class="fw-bold text-muted">
                                    <th class="ps-4" style="min-width: 220px;">الصفحة / القسم</th>
                                    @foreach($actionLabels as $actionKey => $actionLabel)
                                        <th class="text-center">{{ $actionLabel }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($panel['modules'] as $moduleKey => $module)
                                    <tr>
                                        <td class="ps-4 fw-bold text-gray-800">{{ $module['label'] }}</td>
                                        @foreach($actionLabels as $actionKey => $actionLabel)
                                            @php
                                                $permissionKey = "{$moduleKey}.{$actionKey}";
                                            @endphp
                                            <td class="text-center">
                                                @if(in_array($actionKey, $module['actions'], true))
                                                    <div class="form-check form-check-custom form-check-solid d-inline-flex justify-content-center">
                                                        <input
                                                            class="form-check-input permission-checkbox permission-{{ $panelKey }}"
                                                            type="checkbox"
                                                            name="permissions[]"
                                                            value="{{ $permissionKey }}"
                                                            {{ in_array($permissionKey, $selectedPermissions, true) ? 'checked' : '' }}
                                                        >
                                                    </div>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    (function () {
        function syncSuperAdminState() {
            var isSuper = $('#role_is_super_admin').is(':checked');
            $('#permissions-matrix-wrapper').toggleClass('opacity-50', isSuper);
            $('#permissions-matrix-wrapper input[type="checkbox"]').prop('disabled', isSuper);
            $('.panel-access-toggle').prop('disabled', isSuper);
            if (isSuper) {
                $('.panel-access-toggle').prop('checked', true);
            }
        }

        function syncSelectAllState(panelKey) {
            var total = $('.permission-' + panelKey).length;
            var checked = $('.permission-' + panelKey + ':checked').length;
            $('#select_all_' + panelKey).prop('checked', total > 0 && total === checked);
        }

        $('#role_is_super_admin').on('change', syncSuperAdminState);

        $('.select-all-panel').on('change', function () {
            var panelKey = $(this).data('panel');
            $('.permission-' + panelKey).prop('checked', $(this).is(':checked'));
        });

        $('.permission-checkbox').on('change', function () {
            var panelKey = $(this).closest('.panel-permissions-card').data('panel');
            syncSelectAllState(panelKey);
        });

        syncSuperAdminState();
        syncSelectAllState('admin');
        syncSelectAllState('accounting');
    })();
</script>
