<script>
        var columns = [
            {data: 'code_badge', name: 'contract_code'},
            {data: 'applicant_name', name: 'applicant_name'},
            {data: 'job_city', name: 'job_title'},
            {data: 'total_price_formatted', name: 'total_price_eur'},
            {data: 'total_collected_formatted', name: 'id', orderable: false, searchable: false},
            {data: 'remaining_formatted', name: 'id', orderable: false, searchable: false},
            {data: 'progress_bar', name: 'id', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];

        // Navigate to Ledger
        $(document).on('click', '.show-contract-ledger-btn', function() {
            var contractId = $(this).data('id');
            window.location.href = "{{ url('accounting/contracts') }}/" + contractId + "/ledger";
        });

        // Open Update Contract Price Modal
        $(document).on('click', '.edit-contract-price-btn', function() {
            var contractId = $(this).data('id');
            var name = $(this).data('name');
            var total = $(this).data('total');
            var supplierId = $(this).data('supplier-id');
            var supplierCost = $(this).data('supplier-cost');
            $('#priceContractId').val(contractId);
            $('#priceApplicantName').text('المسافر: ' + name);
            $('#modalTotalPriceEur').val(total);
            $('#modalSupplierId').val(supplierId || '');
            $('#modalSupplierCostEur').val(supplierCost > 0 ? supplierCost : '');
            $('#updatePriceModal').modal('show');
        });

        $('#updatePriceForm').off('submit').on('submit', function(e) {
            e.preventDefault();
            var $form = $(this);
            if ($form.data('is_submitting')) return false;
            $form.data('is_submitting', true);

            var contractId = $('#priceContractId').val();
            var $btn = $('#savePriceBtn');
            $btn.prop('disabled', true);

            $.ajax({
                url: "{{ url('accounting/contracts') }}/" + contractId + "/price",
                type: 'POST',
                headers: { 'Accept': 'application/json' },
                data: $form.serialize(),
                success: function(res) {
                    $('#updatePriceModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح',
                        text: res.message
                    });
                    if ($.fn.DataTable.isDataTable('#exportexample')) {
                        $('#exportexample').DataTable().ajax.reload(null, false);
                    }
                },
                error: function(xhr) {
                    var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'حدث خطأ أثناء تحديث السعر.';
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: msg
                    });
                },
                complete: function() {
                    $form.data('is_submitting', false);
                    $btn.prop('disabled', false);
                }
            });
        });

        // Quick Revenue Modal
        $(document).on('click', '.quick-add-revenue-btn', function() {
            var contractId = $(this).data('contract-id');
            var name = $(this).data('name');
            $('#quickContractId').val(contractId);
            $('#quickApplicantName').text(name);
            $('#quickRevenueForm')[0].reset();
            $('#quickContractId').val(contractId);
            $('#quickRevenueModal').modal('show');
        });

        $('#quickCurrencySelect').on('change', function() {
            if ($(this).val() === 'EUR') {
                $('#quickEurEquivWrap').addClass('d-none');
                $('#quickEurEquivInput').val('');
            } else {
                $('#quickEurEquivWrap').removeClass('d-none');
            }
        });

        $('#quickRevenueForm').on('submit', function(e) {
            e.preventDefault();
            var $btn = $('#saveQuickRevenueBtn');
            $btn.prop('disabled', true);

            $.ajax({
                url: "{{ route('revenues.store') }}",
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    $('#quickRevenueModal').modal('hide');
                    $btn.prop('disabled', false);
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح',
                        text: res.message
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
