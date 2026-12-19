<script>
        var columns = [
            {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
            {data: 'voucher_no', name: 'id'},
            {data: 'formatted_date', name: 'transaction_date'},
            {data: 'client_or_contract', name: 'contractTracker.applicant_name'},
            {data: 'amount_formatted', name: 'amount'},
            {data: 'eur_equivalent_formatted', name: 'eur_equivalent'},
            {data: 'treasury_name', name: 'treasury.name'},
            {data: 'image', name: 'image', orderable: false, searchable: false},
            {data: 'conversion_status_badge', name: 'conversion_id', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];

        // Pass filter parameters to DataTable
        var originalDataFunc = function(d) {
            d.treasury_id = $('#rev_filter_treasury_id').val();
            d.conversion_status = $('#rev_filter_conversion_status').val();
            d.supplier_id = $('#rev_filter_supplier_id').val();
            d.received_currency = $('#rev_filter_received_currency').val();
            d.date_from = $('#rev_filter_date_from').val();
            d.date_to = $('#rev_filter_date_to').val();
            d.search_text = $('#rev_filter_search_text').val();
        };

        function updateActiveRevFilterBadge() {
            var activeCount = 0;
            if ($('#rev_filter_treasury_id').val()) activeCount++;
            if ($('#rev_filter_conversion_status').val()) activeCount++;
            if ($('#rev_filter_supplier_id').val()) activeCount++;
            if ($('#rev_filter_received_currency').val()) activeCount++;
            if ($('#rev_filter_date_from').val()) activeCount++;
            if ($('#rev_filter_date_to').val()) activeCount++;
            if ($('#rev_filter_search_text').val()) activeCount++;

            if (activeCount > 0) {
                $('#activeRevFilterBadge').text(activeCount + ' فلاتر نشطة').removeClass('d-none');
            } else {
                $('#activeRevFilterBadge').addClass('d-none');
            }
        }

        var revenueReloadTimer = null;
        function reloadRevenuesTable() {
            updateActiveRevFilterBadge();
            clearTimeout(revenueReloadTimer);
            revenueReloadTimer = setTimeout(function() {
                if ($.fn.DataTable.isDataTable('#exportexample')) {
                    $('#exportexample').DataTable().ajax.reload();
                } else if (window.table && typeof window.table.draw === 'function') {
                    window.table.draw();
                }
            }, 80);
        }

        $(document).ready(function() {
            // Filter triggers
            $('#filterBtn').off('click').on('click', function(e) {
                e.preventDefault();
                reloadRevenuesTable();
            });

            $('#resetFilterBtn').off('click').on('click', function(e) {
                e.preventDefault();
                $('#revenueFilterForm')[0].reset();
                if ($.fn.select2) {
                    $('#revenueFilterForm select').val('').trigger('change.select2');
                }
                reloadRevenuesTable();
            });

            $('#revenueFilterForm input').off('keypress').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    reloadRevenuesTable();
                }
            });

            $('#revenueFilterForm select').off('change').on('change', function() {
                reloadRevenuesTable();
            });
        });

        // Track selected checkboxes for conversion
        function updateConversionSelection() {
            var selectedEgpCheckboxes = $('.convert-eligible-chk:checked');
            var count = selectedEgpCheckboxes.length;
            $('#selectedCountBadge').text('المحدد للتحويل: ' + count);

            if (count > 0) {
                $('#triggerConversionBtn').prop('disabled', false);
            } else {
                $('#triggerConversionBtn').prop('disabled', true);
            }
        }

        $(document).on('change', '.sub_chk', function() {
            updateConversionSelection();
        });

        $('#master').on('change', function() {
            setTimeout(updateConversionSelection, 50);
        });

        // Open Conversion Modal
        $('#triggerConversionBtn').on('click', function() {
            var selected = $('.convert-eligible-chk:checked');
            if (selected.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'تنبيه',
                    text: 'يرجى تحديد إيرادات بالجنيه المصري وغير محولة مسبقاً.'
                });
                return;
            }

            var totalEgp = 0;
            var expectedEur = 0;
            var hiddenHtml = '';

            selected.each(function() {
                var $chk = $(this);
                var id = $chk.data('id');
                var egp = parseFloat($chk.data('egp')) || 0;
                var eur = parseFloat($chk.data('eur')) || 0;

                totalEgp += egp;
                expectedEur += eur;
                hiddenHtml += '<input type="hidden" name="revenue_ids[]" value="' + id + '">';
            });

            $('#modalTotalEgp').text(totalEgp.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' ج.م');
            $('#modalExpectedEur').text(expectedEur.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €');
            $('#modalActualEur').val(expectedEur.toFixed(2));
            $('#hiddenRevenueIdsContainer').html(hiddenHtml);

            calculateDifference(expectedEur, expectedEur);
            $('#conversionModal').modal('show');
        });

        $('#modalActualEur').on('input', function() {
            var expectedText = $('#modalExpectedEur').text().replace(/[^0-9.]/g, '');
            var expected = parseFloat(expectedText) || 0;
            var actual = parseFloat($(this).val()) || 0;
            calculateDifference(expected, actual);
        });

        function calculateDifference(expected, actual) {
            var diff = actual - expected;
            var $box = $('#diffPreviewBox');
            $box.removeClass('d-none');

            if (Math.abs(diff) < 0.01) {
                $('#diffTitle').text('حالة المطابقة:');
                $('#diffBadge').removeClass('badge-danger badge-success').addClass('badge-light text-muted').text('مطابق تماماً (0.00 €)');
                $('#diffExplanation').text('المبلغ المستلم يطابق القيمة المطلوبة تماماً، لا توجد فروقات.');
            } else if (diff < 0) {
                $('#diffTitle').text('يوجد نقص في المستلم (فارق تحويل):');
                $('#diffBadge').removeClass('badge-light badge-success').addClass('badge-danger').text(diff.toFixed(2) + ' €');
                $('#diffExplanation').html('<i class="fe fe-alert-circle text-danger mr-1"></i> سيتم إنشاء <strong>سند مصروفات إدارية تلقائي</strong> بقيمة <strong>' + Math.abs(diff).toFixed(2) + ' €</strong> لتسوية العجز.');
            } else {
                $('#diffTitle').text('يوجد زيادة في المستلم (باقي تحويل):');
                $('#diffBadge').removeClass('badge-light badge-danger').addClass('badge-success').text('+' + diff.toFixed(2) + ' €');
                $('#diffExplanation').html('<i class="fe fe-check-circle text-success mr-1"></i> سيتم إنشاء <strong>سند إيراد تلقائي</strong> بقيمة <strong>' + diff.toFixed(2) + ' €</strong> مع كومنت "باقي تحويل".');
            }
        }

        // Submit Conversion
        $('#conversionForm').off('submit').on('submit', function(e) {
            e.preventDefault();
            var $form = $(this);
            if ($form.data('is_submitting')) {
                return false;
            }
            $form.data('is_submitting', true);

            var $btn = $('#confirmConversionBtn');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin ml-1"></i> جاري التنفيذ...');

            $.ajax({
                url: "{{ route('conversions.store') }}",
                type: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                data: $form.serialize(),
                success: function(res) {
                    $('#conversionModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح',
                        text: res.message
                    });
                    if ($.fn.DataTable.isDataTable('#exportexample')) {
                        $('#exportexample').DataTable().ajax.reload(null, false);
                    } else if (window.table && typeof window.table.draw === 'function') {
                        window.table.draw();
                    }
                    $('#selectedCountBadge').text('المحدد للتحويل: 0');
                    $('#triggerConversionBtn').prop('disabled', true);
                },
                error: function(xhr) {
                    var errorMsg = 'حدث خطأ أثناء تنفيذ التحويل.';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                        } else if (xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: errorMsg
                    });
                },
                complete: function() {
                    $form.data('is_submitting', false);
                    $btn.prop('disabled', false).html('<i class="fe fe-check-circle ml-1"></i> تأكيد وتنفيذ التحويل');
                }
            });
        });

        // Update footer totals on every DataTables AJAX response
        $('#exportexample').on('xhr.dt', function (event, settings, json) {
            if (!json || !json.totals) return;
            var totalEgp = Number(json.totals.total_egp || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            var totalEur = Number(json.totals.total_eur || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            var totalEurEq = Number(json.totals.total_eur_equivalent || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            $('#revenueTotalEgp').text(totalEgp + ' ج.م');
            $('#revenueTotalEur').text(totalEur + ' €');
            $('#revenueTotalEurEquivalent').text(totalEurEq + ' €');
        });
    </script>
