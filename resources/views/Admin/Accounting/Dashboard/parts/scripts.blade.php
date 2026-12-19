<script>
    $(document).ready(function() {
        $('.period-btn').on('click', function() {
            $('.period-btn').removeClass('active btn-primary').addClass('btn-outline-primary');
            $(this).addClass('active btn-primary').removeClass('btn-outline-primary');
            $('#selectedPeriod').val($(this).data('period'));
            $('#dateFrom').val('');
            $('#dateTo').val('');
            fetchSummary();
        });

        $('#applyFilterBtn').on('click', function() {
            $('.period-btn').removeClass('active btn-primary').addClass('btn-outline-primary');
            if ($('#dateFrom').val() || $('#dateTo').val()) {
                $('#selectedPeriod').val('custom');
            } else {
                $('#selectedPeriod').val('all');
            }
            fetchSummary();
        });

        $('input[name="calculation_mode"]').on('change', function() {
            fetchSummary();
        });

        function fetchSummary() {
            var formData = $('#summaryFilterForm').serialize();
            $.ajax({
                url: "{{ route('accounting.summary') }}",
                type: 'GET',
                data: formData,
                beforeSend: function() {
                    $('#summaryOutputCards').css('opacity', '0.5');
                },
                success: function(res) {
                    $('#summaryOutputCards').css('opacity', '1');
                    $('#sumRevenuesEgp').text(Number(res.revenues_egp).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' ج.م');
                    $('#sumRevenuesEur').text('المحصل باليورو: ' + Number(res.revenues_eur).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €');
                    $('#sumRevenuesEquiv').text('(ما يعادل إجمالي الإيرادات باليورو: ' + Number(res.revenues_eur_equivalent).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €)');
                    
                    $('#sumExpensesEgp').text(Number(res.expenses_egp).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' ج.م');
                    $('#sumExpensesEur').text('المصروف باليورو: ' + Number(res.expenses_eur).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €');

                    $('#sumNetProfitEgp').text(Number(res.net_profit_egp).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' ج.م');
                    $('#sumNetProfitEur').text('صافي اليورو: ' + Number(res.net_profit_eur).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €');
                    $('#sumNetProfitEquiv').text('(إجمالي المعادل باليورو: ' + Number(res.net_profit_eur_equivalent).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €)');
                },
                error: function() {
                    $('#summaryOutputCards').css('opacity', '1');
                }
            });
        }
    });
</script>
