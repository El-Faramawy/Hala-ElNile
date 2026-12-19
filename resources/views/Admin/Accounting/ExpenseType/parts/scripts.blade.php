<script>
        var columns = [
            {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
            {data: 'main_category_badge', name: 'expenseCategory.name'},
            {data: 'name', name: 'name'},
            {data: 'is_other_badge', name: 'is_other'},
            {data: 'status', name: 'status'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];

        var originalDataFunc = function(d) {
            d.expense_category_id = $('#filter_type_category_id').val();
        };

        var typeReloadTimer = null;
        function reloadExpenseTypesTable() {
            clearTimeout(typeReloadTimer);
            typeReloadTimer = setTimeout(function() {
                if ($.fn.DataTable.isDataTable('#exportexample')) {
                    $('#exportexample').DataTable().ajax.reload();
                }
            }, 80);
        }

        $(document).ready(function() {
            $('#filter_type_category_id').off('change').on('change', function() {
                reloadExpenseTypesTable();
            });

            $('#resetTypeFilterBtn').off('click').on('click', function() {
                $('#filter_type_category_id').val('').trigger('change.select2');
                reloadExpenseTypesTable();
            });
        });
    </script>
