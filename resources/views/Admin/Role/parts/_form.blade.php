<div class="row mt-0">
    <x-form.input class="col-md-8 col-sm-12" title="اسم الدور الوظيفي" :required="true">
        <input type="text" class="form-control form-control-solid" placeholder="مثال: محاسب، موظف عقود، مدير مبيعات" name="name" value="{{ old('name', $role->name ?? '') }}"/>
    </x-form.input>

    <div class="col-md-4 col-sm-12 d-flex align-items-center mt-3">
        <input type="hidden" name="is_active" value="0">
        <label class="custom-control custom-switch mb-0">
            <input class="custom-control-input" type="checkbox" name="is_active" value="1" id="role_is_active" {{ $isActive ? 'checked' : '' }}>
            <span class="custom-control-label font-weight-bold">تفعيل الدور</span>
        </label>
    </div>

    <div class="col-12 my-3">
        <div class="card border border-primary bg-light p-3 mb-0">
            <div class="row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <input type="hidden" name="is_super_admin" value="0">
                    <label class="custom-control custom-switch mb-0">
                        <input class="custom-control-input" type="checkbox" name="is_super_admin" value="1" id="role_is_super_admin" {{ $isSuperAdmin ? 'checked' : '' }}>
                        <span class="custom-control-label font-weight-bold text-danger">مدير عام (كافة الصلاحيات)</span>
                    </label>
                </div>
                <div class="col-md-4 mb-2 mb-md-0">
                    <input type="hidden" name="can_access_admin" value="0">
                    <label class="custom-control custom-switch mb-0">
                        <input class="custom-control-input panel-access-toggle" type="checkbox" name="can_access_admin" value="1" id="role_can_access_admin" data-panel="admin" {{ $canAccessAdmin ? 'checked' : '' }}>
                        <span class="custom-control-label font-weight-bold text-primary">دخول لوحة التحكم الرئيسية</span>
                    </label>
                </div>
                <div class="col-md-4">
                    <input type="hidden" name="can_access_accounting" value="0">
                    <label class="custom-control custom-switch mb-0">
                        <input class="custom-control-input panel-access-toggle" type="checkbox" name="can_access_accounting" value="1" id="role_can_access_accounting" data-panel="accounting" {{ $canAccessAccounting ? 'checked' : '' }}>
                        <span class="custom-control-label font-weight-bold text-success">دخول المنظومة المالية</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12" id="permissions-matrix-wrapper">
        @foreach($panels as $panelKey => $panel)
            <div class="card border mb-3 panel-permissions-card" data-panel="{{ $panelKey }}">
                <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold text-dark">{{ $panel['label'] }}</h5>
                    <label class="custom-control custom-checkbox mb-0">
                        <input class="custom-control-input select-all-panel" type="checkbox" id="select_all_{{ $panelKey }}" data-panel="{{ $panelKey }}">
                        <span class="custom-control-label font-weight-bold">تحديد الكل</span>
                    </label>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="font-weight-bold text-muted">
                                    <th style="min-width: 220px;">الصفحة / القسم</th>
                                    @foreach($actionLabels as $actionKey => $actionLabel)
                                        <th class="text-center">{{ $actionLabel }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($panel['modules'] as $moduleKey => $module)
                                    <tr>
                                        <td class="font-weight-bold text-dark">{{ $module['label'] }}</td>
                                        @foreach($actionLabels as $actionKey => $actionLabel)
                                            <td class="text-center">
                                                @if(in_array($actionKey, $module['actions'], true))
                                                    <label class="custom-control custom-checkbox d-inline-block mb-0">
                                                        <input
                                                            class="custom-control-input permission-checkbox permission-{{ $panelKey }}"
                                                            type="checkbox"
                                                            name="permissions[]"
                                                            value="{{ $moduleKey }}.{{ $actionKey }}"
                                                            {{ in_array("{$moduleKey}.{$actionKey}", $selectedPermissions, true) ? 'checked' : '' }}
                                                        >
                                                        <span class="custom-control-label"></span>
                                                    </label>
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
