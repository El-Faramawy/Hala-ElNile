<script>
        var columns = [
            {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
            {data: 'voucher_no', name: 'id'},
            {data: 'formatted_date', name: 'transaction_date'},
            {data: 'type_badge', name: 'expenseType.name'},
            {data: 'amount_formatted', name: 'amount'},
            {data: 'beneficiary', name: 'admin.name'},
            {data: 'treasury_name', name: 'treasury.name'},
            {data: 'image', name: 'image', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];

        // Send filter parameters via originalDataFunc
        var originalDataFunc = function(d) {
            d.expense_category_id = $('#filter_expense_category_id').val();
            d.expense_type_id = $('#filter_expense_type_id').val();
            d.treasury_id = $('#filter_treasury_id').val();
            d.admin_id = $('#filter_admin_id').val();
            d.supplier_id = $('#filter_supplier_id').val();
            d.currency = $('#filter_currency').val();
            d.date_from = $('#filter_date_from').val();
            d.date_to = $('#filter_date_to').val();
            d.search_text = $('#filter_search_text').val();
        };

        function updateActiveFilterBadge() {
            var activeCount = 0;
            if ($('#filter_expense_category_id').val()) activeCount++;
            if ($('#filter_expense_type_id').val()) activeCount++;
            if ($('#filter_treasury_id').val()) activeCount++;
            if ($('#filter_admin_id').val()) activeCount++;
            if ($('#filter_supplier_id').val()) activeCount++;
            if ($('#filter_currency').val()) activeCount++;
            if ($('#filter_date_from').val()) activeCount++;
            if ($('#filter_date_to').val()) activeCount++;
            if ($('#filter_search_text').val()) activeCount++;

            if (activeCount > 0) {
                $('#activeFilterBadge').text(activeCount + ' فلاتر نشطة').removeClass('d-none');
            } else {
                $('#activeFilterBadge').addClass('d-none');
            }
        }

        var expenseReloadTimer = null;
        function reloadExpensesTable() {
            updateActiveFilterBadge();
            clearTimeout(expenseReloadTimer);
            expenseReloadTimer = setTimeout(function() {
                if ($.fn.DataTable.isDataTable('#exportexample')) {
                    $('#exportexample').DataTable().ajax.reload();
                } else if (window.table && typeof window.table.draw === 'function') {
                    window.table.draw();
                }
            }, 80);
        }

        $(document).ready(function() {
            // Filter button click
            $('#filterBtn').off('click').on('click', function(e) {
                e.preventDefault();
                reloadExpensesTable();
            });

            // Reset button click
            $('#resetFilterBtn').off('click').on('click', function(e) {
                e.preventDefault();
                $('#expenseFilterForm')[0].reset();
                if ($.fn.select2) {
                    $('#expenseFilterForm select').val('').trigger('change.select2');
                }
                reloadExpensesTable();
            });

            // Enter key on inputs triggers filter
            $('#expenseFilterForm input').off('keypress').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    reloadExpensesTable();
                }
            });

            var allFilterTypeOptions = $('#filter_expense_type_id option').clone();
            $('#filter_expense_category_id').off('change').on('change', function() {
                var catId = $(this).val();
                var $typeFilter = $('#filter_expense_type_id');
                $typeFilter.empty().append('<option value="">جميع بنود المصروفات</option>');
                allFilterTypeOptions.each(function() {
                    var val = $(this).val();
                    if (!val) return;
                    var optCatId = String($(this).data('category-id'));
                    if (!catId || optCatId === String(catId)) {
                        $typeFilter.append($(this).clone());
                    }
                });
                $typeFilter.val('').trigger('change.select2');
                reloadExpensesTable();
            });

            // Auto-reload when dropdown filter changes (single debounced request)
            $('#expenseFilterForm select').not('#filter_expense_category_id').off('change').on('change', function() {
                reloadExpensesTable();
            });

            // Update footer totals on every DataTables AJAX response
            $('#exportexample').on('xhr.dt', function (event, settings, json) {
                if (!json || !json.totals) return;
                var totalEgp = Number(json.totals.total_egp || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                var totalEur = Number(json.totals.total_eur || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                $('#expenseTotalEgp').text(totalEgp + ' ج.م');
                $('#expenseTotalEur').text(totalEur + ' €');
            });
        });
    </script>
