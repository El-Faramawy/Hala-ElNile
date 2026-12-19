<script>
    $(document).ready(function() {
        $('#reportPeriodSelect').on('change', function() {
            var val = $(this).val();
            if (val !== 'custom') {
                $('#reportDateFrom').val('');
                $('#reportDateTo').val('');
                $('#reportFilterForm').submit();
            }
        });

        $('#reportDateFrom, #reportDateTo').on('change', function() {
            $('#reportPeriodSelect').val('custom');
        });

        $('#reportCalculationMode').on('change', function() {
            $('#reportFilterForm').submit();
        });
    });
</script>
