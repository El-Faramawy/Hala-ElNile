@php
    $instructionOptions = [
        'بانتظار الاعتماد',
        'تم استلام وفحص أوراق الملف بنجاح',
        'تم التقديم بنظام فلوتسي (Decreto Flussi) وجاري المراجعة',
        'تم إصدار الموافقة الأمنية (Nulla Osta) بنجاح',
        'تم حجز موعد البصمة واستلام التأشيرة من السفارة الإيطالية',
        'تم تجهيز تذكرة السفر والاستقبال بمطار إيطاليا',
    ];
    $currentNotes = trim((string) ($contractTracker->notes ?: $contractTracker->status_text ?: 'بانتظار الاعتماد'));
    $isCustomNotes = ! in_array($currentNotes, $instructionOptions, true);
@endphp

<form id="form" method="POST" action="{{ route('contract-trackers.update', $contractTracker->id) }}">
    @csrf
    @method('PUT')
    <div class="row mt-0">
        @if($contractTracker->job_application_id)
            <div class="col-12 mb-3">
                <div class="alert alert-info py-2 px-3 small d-flex justify-content-between align-items-center mb-0">
                    <span>
                        <i class="fa fa-info-circle mr-1"></i> هذه المعاملة مرتبطة بطلب توظيف رسمي برقم:
                        <strong class="font-monospace">#{{ $contractTracker->jobApplication?->code ?? $contractTracker->job_application_id }}</strong>
                    </span>
                    <span class="badge badge-primary px-2 py-1">معتمد من الموقع</span>
                </div>
            </div>
        @endif

        <x-form.input class="col-md-6 col-sm-12" title="كود المعاملة" :required="true">
            <input type="text" class="form-control form-control-solid font-monospace dir-ltr" placeholder="HS-78921" name="contract_code" value="{{ $contractTracker->contract_code }}" required/>
        </x-form.input>

        <x-form.input class="col-md-6 col-sm-12" title="رقم جواز السفر" :required="true">
            <input type="text" class="form-control form-control-solid font-monospace dir-ltr" placeholder="A12345678" name="passport_number" value="{{ $contractTracker->passport_number }}" required/>
        </x-form.input>

        <x-form.input class="col-md-6 col-sm-12" title="اسم صاحب المعاملة" :required="true">
            <input type="text" class="form-control form-control-solid" placeholder="اسم العميل كاملاً" name="applicant_name" value="{{ $contractTracker->applicant_name }}" required/>
        </x-form.input>

        <x-form.input class="col-md-6 col-sm-12" title="المسمى الوظيفي" :required="true">
            <input type="text" class="form-control form-control-solid" placeholder="الوظيفة" name="job_title" value="{{ $contractTracker->job_title }}" required/>
        </x-form.input>

        <x-form.input class="col-md-6 col-sm-12" title="المدينة بإيطاليا" :required="false">
            <input type="text" class="form-control form-control-solid" placeholder="المدينة" name="city_name" value="{{ $contractTracker->city_name }}"/>
        </x-form.input>

        <x-form.input class="col-md-6 col-sm-12" title="المرحلة التنفيذية (من 1 إلى 5)" :required="true">
            <select name="step" class="form-control form-control-solid" required>
                <option value="1" {{ $contractTracker->step == 1 ? 'selected' : '' }}>المرحلة 1: استلام وفحص أوراق الملف</option>
                <option value="2" {{ $contractTracker->step == 2 ? 'selected' : '' }}>المرحلة 2: التقديم بنظام فلوتسي (Decreto Flussi)</option>
                <option value="3" {{ $contractTracker->step == 3 ? 'selected' : '' }}>المرحلة 3: صدور الموافقة الأمنية (Nulla Osta)</option>
                <option value="4" {{ $contractTracker->step == 4 ? 'selected' : '' }}>المرحلة 4: استلام التأشيرة من السفارة الإيطالية</option>
                <option value="5" {{ $contractTracker->step == 5 ? 'selected' : '' }}>المرحلة 5: السفر والاستقبال في إيطاليا واستلام العمل</option>
            </select>
        </x-form.input>

        <x-form.input class="col-12" title="تعليمات وإرشادات لصاحب العقد (تظهر للعميل عند الاستعلام)" :required="true">
            <select id="editContractInstructionPreset" class="form-control form-control-solid mb-2">
                @foreach($instructionOptions as $option)
                    <option value="{{ $option }}" {{ ! $isCustomNotes && $currentNotes === $option ? 'selected' : '' }}>{{ $option }}</option>
                @endforeach
                <option value="__other__" {{ $isCustomNotes ? 'selected' : '' }}>أخرى (إدخال يدوي - مثل الإلغاء أو تعليمات خاصة)</option>
            </select>
            <textarea class="form-control form-control-solid {{ $isCustomNotes ? '' : 'd-none' }}" id="editContractNotesInput" name="notes" rows="2" placeholder="اكتب التعليمات أو سبب الإلغاء يدوياً..." required>{{ $currentNotes }}</textarea>
        </x-form.input>

        <x-form.input class="col-md-6 col-sm-12" title="تاريخ صدور المعاملة" :required="false">
            <input type="date" class="form-control form-control-solid" name="issue_date" value="{{ $contractTracker->issue_date?->format('Y-m-d') }}"/>
        </x-form.input>

        <x-form.input class="col-md-6 col-sm-12" title="موعد السفر" :required="false">
            <input type="text" class="form-control form-control-solid" placeholder="مثال: 15 نوفمبر 2026" name="embassy_appointment" value="{{ $contractTracker->embassy_appointment }}"/>
        </x-form.input>

        <x-form.input class="col-md-6 col-sm-12" title="الحالة" :required="true">
            <select name="is_active" class="form-control form-control-solid">
                <option value="1" {{ $contractTracker->is_active ? 'selected' : '' }}>مفعل (يظهر بالاستعلام)</option>
                <option value="0" {{ !$contractTracker->is_active ? 'selected' : '' }}>غير مفعل</option>
            </select>
        </x-form.input>
    </div>
</form>

<script>
    (function() {
        $('#editContractInstructionPreset').on('change', function() {
            var val = $(this).val();
            if (val === '__other__') {
                $('#editContractNotesInput').removeClass('d-none').focus();
            } else {
                $('#editContractNotesInput').addClass('d-none').val(val);
            }
        });
    })();
</script>
