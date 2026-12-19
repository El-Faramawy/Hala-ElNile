<script>
        var columns = [
            {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
            {data: 'code_badge', name: 'code'},
            {data: 'name', name: 'name'},
            {data: 'phone_formatted', name: 'phone'},
            {data: 'age_formatted', name: 'age'},
            {data: 'city_name', name: 'city_name', orderable: false},
            {data: 'job_name', name: 'job_name', orderable: false},
            {data: 'passport_badge', name: 'passport_situation'},
            {data: 'status_badge', name: 'status_badge', orderable: false, searchable: false},
            {data: 'contract_badge', name: 'contract_badge', orderable: false, searchable: false},
            {data: 'created_at_formatted', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];

        $(document).ready(function () {
            // Attach filters to DataTable request via preXhr
            $('#exportexample').on('preXhr.dt', function (e, settings, data) {
                data.status = $('#filter_status').val();
                data.job_id = $('#filter_job_id').val();
            });

            // Trigger table reload when filters change
            $('#filter_status, #filter_job_id').on('change', function () {
                if ($.fn.DataTable.isDataTable('#exportexample')) {
                    $('#exportexample').DataTable().ajax.reload();
                }
            });

            // Reset filters
            $('#reset_filters').on('click', function () {
                $('#filter_status').val('');
                $('#filter_job_id').val('');
                if ($.fn.DataTable.isDataTable('#exportexample')) {
                    $('#exportexample').DataTable().ajax.reload();
                }
            });

            // Convert to contract handler
            $(document).on('click', '.convertContractBtn', function (e) {
                e.preventDefault();
                e.stopPropagation();

                var applicationId = $(this).data('id');
                var applicantName = $(this).data('name');
                var passportNumber = $(this).data('passport') || '';

                var swalInstance = window.Swal || window.swal;
                var convertUrl = '{{ route("job-applications.convertToContract", ":id") }}'.replace(':id', applicationId);

                if (swalInstance && typeof swalInstance.fire === 'function') {
                    swalInstance.fire({
                        title: "تحويل الطلب إلى عقد عمل موثق",
                        html: `
                            <p class="text-muted small">سيتم اعتماد الطلب ونقله إلى المرحلة الثانية (التسجيل بنظام فلوتسي) وإنشاء معاملة عقد رسمية للمتقدم: <strong>${applicantName}</strong>.</p>
                            <div class="form-group text-right" style="text-align: right; direction: rtl;">
                                <label class="small fw-bold">رقم جواز السفر (إجباري أو اختياري):</label>
                                <input type="text" id="swal_passport" class="form-control font-monospace dir-ltr" value="${passportNumber}" placeholder="مثال: A12345678">
                            </div>
                        `,
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonColor: "#008c45",
                        cancelButtonColor: "#94a3b8",
                        confirmButtonText: "نعم، اعتماد وتحويل لعقد",
                        cancelButtonText: "إلغاء",
                        reverseButtons: true,
                        preConfirm: () => {
                            var passVal = document.getElementById('swal_passport') ? document.getElementById('swal_passport').value : '';
                            return { passport_number: passVal };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#global-loader').addClass('active');
                            $.ajax({
                                url: convertUrl,
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    passport_number: result.value.passport_number
                                },
                                success: function (data) {
                                    $('#global-loader').removeClass('active');
                                    my_toaster(data.message || 'تم تحويل الطلب إلى عقد بنجاح');
                                    if ($.fn.DataTable.isDataTable('#exportexample')) {
                                        $('#exportexample').DataTable().ajax.reload(null, false);
                                    }
                                },
                                error: function (data) {
                                    $('#global-loader').removeClass('active');
                                    handleAjaxError(data);
                                }
                            });
                        }
                    });
                }
            });
        });
    </script>
