<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script type="text/javascript">
    $(function () {
        var table = $('#{{ $tableId ?? "dataTable" }}').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ $ajaxUrl }}",
            columns: {!! json_encode($columns) !!}
        });
    });
</script>
