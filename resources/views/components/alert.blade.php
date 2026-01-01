<script>
    // Simple Datatable
    document.addEventListener('DOMContentLoaded', function() {
        let table1 = document.querySelector('#table1');
        let dataTable = new simpleDatatables.DataTable(table1);

        document.querySelector('.dataTable-input').classList.add('form-control');
    });
</script>