<script>
        $(function () {
            function recalculateTotal() {
                var total = 0;
                $('.dist-amount-input').each(function () {
                    total += parseFloat($(this).val()) || 0;
                });
                $('#distGrandTotal').text(total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            }

            $('#distTreasurySelect').on('change', function () {
                var currency = $(this).find('option:selected').data('currency') || '';
                $('#distCurrencyLabel').text(currency);
            });

            function applyPoolPercentages() {
                var pool = parseFloat($('#profitPoolInput').val()) || 0;
                if (pool <= 0) return;
                $('.dist-pct-input').each(function () {
                    var pct = parseFloat($(this).val()) || 0;
                    if (pct > 0) {
                        var calculated = (pool * pct / 100).toFixed(2);
                        $(this).closest('tr').find('.dist-amount-input').val(calculated);
                    }
                });
                recalculateTotal();
            }

            $('#profitPoolInput').on('input', applyPoolPercentages);
            $('.dist-pct-input').on('input', function () {
                var pool = parseFloat($('#profitPoolInput').val()) || 0;
                var pct = parseFloat($(this).val()) || 0;
                if (pool > 0) {
                    $(this).closest('tr').find('.dist-amount-input').val((pool * pct / 100).toFixed(2));
                    recalculateTotal();
                }
            });
            $('.dist-amount-input').on('input', recalculateTotal);

            $('#profitDistributionForm').on('submit', function (event) {
                event.preventDefault();
                var $btn = $('#saveDistributionBtn');
                $btn.prop('disabled', true);

                $.ajax({
                    url: "{{ route('accounting.profit-distributions.store') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: { 'Accept': 'application/json' },
                    success: function (res) {
                        Swal.fire({ icon: 'success', title: 'تم بنجاح', text: res.message }).then(function () {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        var errorMsg = 'حدث خطأ أثناء حفظ توزيع الأرباح.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({ icon: 'error', title: 'تنبيه', text: errorMsg });
                    },
                    complete: function () {
                        $btn.prop('disabled', false);
                    }
                });
            });

            $('.delete-distribution-btn').on('click', function () {
                var distributionId = $(this).data('id');
                Swal.fire({
                    icon: 'warning',
                    title: 'تأكيد الحذف',
                    text: 'سيتم حذف توزيع الأرباح وإرجاع المبلغ إلى رصيد الخزينة وحذف سندات الصرف المرتبطة. هل أنت متأكد؟',
                    showCancelButton: true,
                    confirmButtonText: 'نعم، احذف',
                    cancelButtonText: 'إلغاء'
                }).then(function (result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ url('accounting/profit-distributions') }}/" + distributionId,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        success: function (res) {
                            Swal.fire({ icon: 'success', title: 'تم الحذف', text: res.message }).then(function () {
                                window.location.reload();
                            });
                        },
                        error: function () {
                            Swal.fire({ icon: 'error', title: 'خطأ', text: 'تعذر حذف التوزيع.' });
                        }
                    });
                });
            });
        });
    </script>
