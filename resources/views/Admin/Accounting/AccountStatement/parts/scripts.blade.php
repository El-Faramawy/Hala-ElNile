<script>
        function printStatement() {
            var previousTitle = document.title;
            document.title = @json($printTitle);
            window.print();
            setTimeout(function () {
                document.title = previousTitle;
            }, 500);
        }

        $(function () {
            if ($.fn.select2) {
                $('.select2-statement').select2({
                    width: '100%',
                    dir: 'rtl'
                });
            }

            $('#party_type').on('change', function () {
                var selectedType = $(this).val();
                if (selectedType === 'supplier') {
                    $('#supplier_select_wrap').show();
                    $('#admin_select_wrap').hide();
                } else {
                    $('#supplier_select_wrap').hide();
                    $('#admin_select_wrap').show();
                }
            });
        });
    </script>
