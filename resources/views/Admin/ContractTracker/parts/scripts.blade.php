<script>
        var columns = [
            {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
            {data: 'contract_code_badge', name: 'contract_code'},
            {data: 'passport_badge', name: 'passport_number'},
            {data: 'applicant_name', name: 'applicant_name'},
            {data: 'job_title', name: 'job_title'},
            {data: 'city_name', name: 'city_name'},
            {data: 'step_badge', name: 'step'},
            {data: 'status_text', name: 'status_text'},
            {data: 'status', name: 'status'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];

        $(document).ready(function () {
            var urlParams = new URLSearchParams(window.location.search);
            var searchParam = urlParams.get('search');
            if (searchParam) {
                setTimeout(function () {
                    var dt = $('#exportexample').DataTable();
                    if (dt) {
                        dt.search(searchParam).draw();
                    }
                }, 500);
            }
        });
    </script>
