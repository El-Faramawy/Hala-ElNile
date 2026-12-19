<script>
        var columns = [
            {data: 'contract_code', name: 'contractTracker.contract_code'},
            {data: 'applicant_name', name: 'contractTracker.applicant_name'},
            {data: 'phone_action', name: 'id', orderable: false, searchable: false},
            {data: 'title', name: 'title'},
            {data: 'formatted_amount', name: 'amount_eur'},
            {data: 'formatted_due_date', name: 'due_date'},
            {data: 'overdue_badge', name: 'due_date'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];

        $(document).on('click', '.collect-installment-btn', function() {
            var installmentId = $(this).data('id');
            var contractId = $(this).data('contract-id');
            var amountEur = $(this).data('amount-eur');

            $('#collectInstallmentId').val(installmentId);
            $('#collectContractId').val(contractId);
            $('#collectEurEquivInput').val(amountEur);
            $('#collectModal').modal('show');
        });

        $('#collectCurrencySelect').on('change', function() {
            if ($(this).val() === 'EUR') {
                $('#collectEurEquivWrap').addClass('d-none');
                $('#collectAmountInput').val($('#collectEurEquivInput').val());
            } else {
                $('#collectEurEquivWrap').removeClass('d-none');
            }
        });

        $('#collectForm').on('submit', function(e) {
            e.preventDefault();
            var $btn = $('#saveCollectBtn');
            var installmentId = $('#collectInstallmentId').val();
            $btn.prop('disabled', true);

            $.ajax({
                url: "{{ route('revenues.store') }}",
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    // Also mark installment as paid
                    if (installmentId) {
                        $.ajax({
                            url: "{{ url('accounting/overdue') }}/" + installmentId + "/mark-paid",
                            type: 'POST',
                            data: { _token: "{{ csrf_token() }}" }
                        });
                    }

                    $('#collectModal').modal('hide');
                    $btn.prop('disabled', false);
                    Swal.fire({
                        icon: 'success',
                        title: 'تم التحصيل بنجاح',
                        text: 'تم إنشاء سند القبض واعتبار الدفعة مسددة.'
                    });
                    window.table.draw();
                },
                error: function(xhr) {
                    $btn.prop('disabled', false);
                    var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'حدث خطأ أثناء حفظ الإيراد.';
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: msg
                    });
                }
            });
        });
    </script>
