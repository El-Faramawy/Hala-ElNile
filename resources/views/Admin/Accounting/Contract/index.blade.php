@extends('layouts.accounting.app')

@section('page_title')
    الحسابات المالية لعقود السفر
@endsection

@section('content')
    <div class="row mb-3">
        <div class="col-12">
            <div class="card p-3 bg-light border-0">
                <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
                    <div>
                        <h5 class="font-weight-bold text-dark mb-1"><i class="fe fe-briefcase ml-1 text-primary"></i> متابعة سداد عقود العمل بإيطاليا</h5>
                        <p class="text-muted mb-0 small">تسعير العقود باليورو، وتتبع ما تم تحصيله بالجنيه (وما يعادله باليورو)، وجدولة دفعات كل عقد على حدة.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-list.card>
        <x-list.card-header name="العقود المالية" :add_button="false" :delete_button="false"></x-list.card-header>
        <x-list.card-body :responsive="true">
            <th class="text-white">كود العقد</th>
            <th class="text-white">اسم المسافر</th>
            <th class="text-white">الوظيفة والمدينة</th>
            <th class="text-white">قيمة العقد باليورو</th>
            <th class="text-white">المحصل باليورو</th>
            <th class="text-white">المتبقي باليورو</th>
            <th class="text-white">نسبة السداد</th>
            <th class="text-white">إجراءات الحساب</th>
        </x-list.card-body>
    </x-list.card>

    <!-- Update Contract Price Modal -->
    <div class="modal fade" id="updatePriceModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 12px; border: none;">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold">تعديل قيمة العقد باليورو (€)</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="updatePriceForm">
                    @csrf
                    <input type="hidden" id="priceContractId">
                    <div class="modal-body p-4">
                        <p class="font-weight-bold text-dark mb-2" id="priceApplicantName"></p>
                        <div class="form-group mb-3">
                            <label class="form-label font-weight-bold">إجمالي قيمة العقد باليورو (€) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" name="total_price_eur" id="modalTotalPriceEur" class="form-control font-weight-bold fs-16 text-primary" required>
                                <div class="input-group-append">
                                    <span class="input-group-text font-weight-bold">€</span>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">
                        <div class="form-group mb-3">
                            <label class="form-label font-weight-bold">المورد المرتبط بالعقد <small class="text-muted">(اختياري - مثال: د/ فايز)</small></label>
                            <select name="supplier_id" id="modalSupplierId" class="form-control">
                                <option value="">-- بدون تحديد مورد --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-0">
                            <label class="form-label font-weight-bold">تكلفة / مستحقات المورد من العقد (€) <small class="text-muted">(اختياري)</small></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" name="supplier_cost_eur" id="modalSupplierCostEur" class="form-control font-weight-bold text-danger" placeholder="0.00">
                                <div class="input-group-append">
                                    <span class="input-group-text font-weight-bold">€</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary font-weight-bold" id="savePriceBtn">حفظ التعديل</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Quick Add Revenue Modal -->
    <div class="modal fade" id="quickRevenueModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 12px; border: none;">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fe fe-plus-circle ml-1"></i> تسجيل دفعة / سند قبض جديد للعقد</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="quickRevenueForm">
                    @csrf
                    <input type="hidden" name="contract_tracker_id" id="quickContractId">
                    <div class="modal-body p-4">
                        <div class="alert alert-light border mb-3">
                            <strong>المسافر:</strong> <span id="quickApplicantName" class="text-dark font-weight-bold"></span>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label font-weight-bold">الخزينة المستلمة <span class="text-danger">*</span></label>
                                <select name="treasury_id" class="form-control" required>
                                    @foreach($treasuries as $treasury)
                                        <option value="{{ $treasury->id }}" data-currency="{{ $treasury->currency }}">
                                            {{ $treasury->name }} ({{ $treasury->currency }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label font-weight-bold">العملة المستلمة <span class="text-danger">*</span></label>
                                <select name="received_currency" id="quickCurrencySelect" class="form-control" required>
                                    <option value="EGP" selected>جنيه مصري (EGP)</option>
                                    <option value="EUR">يورو (€ EUR)</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label font-weight-bold">المبلغ المستلم <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0.01" name="amount" id="quickAmountInput" class="form-control font-weight-bold fs-16" required placeholder="0.00">
                            </div>

                            <div class="col-md-6 mb-3" id="quickEurEquivWrap">
                                <label class="form-label font-weight-bold">المقابل باليورو (€) <small class="text-muted">(يُخصم من دينه)</small></label>
                                <input type="number" step="0.01" min="0" name="eur_equivalent" id="quickEurEquivInput" class="form-control font-weight-bold text-success fs-16" placeholder="0.00">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label font-weight-bold">تاريخ المعاملة <span class="text-danger">*</span></label>
                                <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label font-weight-bold">البيان / ملاحظات</label>
                                <input type="text" name="notes" class="form-control" placeholder="مثال: دفعة تأشيرة...">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success font-weight-bold" id="saveQuickRevenueBtn">
                            <i class="fe fe-check ml-1"></i> حفظ سند القبض
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('admin_js')
    @include('Admin.Accounting.Contract.parts.scripts')
    @include('layouts.admin.inc.ajax', ['url' => 'contracts'])
@endpush
