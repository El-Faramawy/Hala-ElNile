<script>
        var columns = [
            {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
            {data: 'title', name: 'title'},
            {data: 'type_badge', name: 'type'},
            {data: 'frequency_badge', name: 'frequency'},
            {data: 'amount_formatted', name: 'amount'},
            {data: 'due_date_badge', name: 'next_due_date'},
            {data: 'party_details', name: 'party_details', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];

        var originalDataFunc = function(d) {
            d.type = $('#filter_sched_type').val();
            d.frequency = $('#filter_sched_frequency').val();
            d.due_status = $('#filter_sched_due_status').val();
        };

        var schedReloadTimer = null;
        function reloadScheduledTable() {
            clearTimeout(schedReloadTimer);
            schedReloadTimer = setTimeout(function() {
                if ($.fn.DataTable.isDataTable('#exportexample')) {
                    $('#exportexample').DataTable().ajax.reload();
                }
            }, 80);
        }

        $(document).ready(function() {
            $('#scheduledFilterForm select').off('change').on('change', function() {
                reloadScheduledTable();
            });

            $('#schedResetBtn').off('click').on('click', function() {
                $('#scheduledFilterForm')[0].reset();
                reloadScheduledTable();
            });

            $('#filterDueSoonBtn').on('click', function() {
                $('#filter_sched_due_status').val('due_soon').trigger('change');
            });

            $(document).on('click', '#addBtn', function() {
                window.reloadAfterModalSave = true;
                $('#Modal .modal-header h2').text('إضافة بند مجدول');
            });

            $(document).on('click', '.editBtn', function() {
                window.reloadAfterModalSave = true;
                $('#Modal .modal-header h2').text('تعديل بند مجدول');
            });

            // Open full Expense or Revenue create modal pre-filled with the scheduled item's details
            $(document).on('click', '.process-scheduled-btn', function() {
                var id = $(this).data('id');
                var type = $(this).data('type');
                var url = type === 'revenue'
                    ? "{{ route('revenues.create') }}?scheduled_item_id=" + id
                    : "{{ route('expenses.create') }}?scheduled_item_id=" + id;

                window.reloadAfterModalSave = true;
                $('#Modal .modal-header h2').text(type === 'revenue' ? 'تسجيل تحصيل إيراد مجدول' : 'تسجيل سداد مصروف مجدول');
                $('#Modal').modal('show');
                $('#form-load').html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i></div>');
                $('#form-load').load(url, function() {
                    if (typeof initModalPlugins === 'function') {
                        initModalPlugins();
                    }
                });
            });
        });
    </script>
