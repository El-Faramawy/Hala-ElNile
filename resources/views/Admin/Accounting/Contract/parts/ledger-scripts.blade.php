<script>
    $('#toggleSupplierPrint').on('change', function() {
        if ($(this).is(':checked')) {
            $('#supplierAllocationCard').removeClass('d-print-none');
        } else {
            $('#supplierAllocationCard').addClass('d-print-none');
        }
    });

    $('#addInstallmentForm').on('submit', function(e) {
        e.preventDefault();
        var $btn = $('#saveInstallmentBtn');
        $btn.prop('disabled', true);

        $.ajax({
            url: "{{ route('accounting.installments.store') }}",
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#addInstallmentModal').modal('hide');
                Swal.fire({ icon: 'success', title: 'تم بنجاح', text: res.message }).then(() => {
                    location.reload();
                });
            },
            error: function() {
                $btn.prop('disabled', false);
                Swal.fire({ icon: 'error', title: 'خطأ', text: 'تأكد من البيانات المدخلة.' });
            }
        });
    });

    $(document).on('click', '.mark-paid-btn', function() {
        $('#paidInstallmentId').val($(this).data('id'));
        $('#markPaidModal').modal('show');
    });

    $('#markPaidForm').on('submit', function(e) {
        e.preventDefault();
        var id = $('#paidInstallmentId').val();
        var $btn = $('#confirmPaidBtn');
        $btn.prop('disabled', true);

        $.ajax({
            url: "{{ url('accounting/overdue') }}/" + id + "/mark-paid",
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#markPaidModal').modal('hide');
                Swal.fire({ icon: 'success', title: 'تم السداد', text: res.message }).then(() => {
                    location.reload();
                });
            },
            error: function() {
                $btn.prop('disabled', false);
                Swal.fire({ icon: 'error', title: 'خطأ', text: 'حدث خطأ أثناء تأكيد السداد.' });
            }
        });
    });

    $(document).on('click', '.delete-installment-btn', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'حذف الدفعة المجدولة؟',
            text: 'لن تتمكن من استرجاعها بعد الحذف.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'نعم، حذف',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('accounting/contracts/installments') }}/" + id,
                    type: 'DELETE',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function() {
                        location.reload();
                    }
                });
            }
        });
    });

    $('#editLedgerPriceForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        var $btn = $('#saveLedgerPriceBtn');
        $btn.prop('disabled', true);

        $.ajax({
            url: "{{ route('accounting.contracts.updatePrice', $contractTracker->id) }}",
            type: 'POST',
            headers: { 'Accept': 'application/json' },
            data: $(this).serialize(),
            success: function(res) {
                $('#editLedgerPriceModal').modal('hide');
                Swal.fire({ icon: 'success', title: 'تم التحديث', text: res.message }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                $btn.prop('disabled', false);
                var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'حدث خطأ أثناء التحديث.';
                Swal.fire({ icon: 'error', title: 'خطأ', text: msg });
            }
        });
    });
</script>
