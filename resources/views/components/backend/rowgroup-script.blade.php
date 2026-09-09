{{-- DataTables row-grouping. Requires: $tableId, $groupCol (0-based index of the
     hidden group column), $colspan (number of visible columns). --}}
<script>
  $(document).ready(function () {
    var groupCol = {{ $groupCol }};
    var colspan  = {{ $colspan }};

    if (!$.fn.DataTable) { return; }

    $('#{{ $tableId }}').DataTable({
      order: [[groupCol, 'asc']],
      columnDefs: [{ targets: groupCol, visible: false }],
      pageLength: 25,
      drawCallback: function () {
        var api  = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;

        api.column(groupCol, { page: 'current' }).data().each(function (group, i) {
          if (last !== group) {
            $(rows).eq(i).before(
              '<tr class="group"><td colspan="' + colspan + '" class="fw-bold bg-body-secondary">'
                + $('<div>').text(group).html()
                + '</td></tr>'
            );
            last = group;
          }
        });
      }
    });
  });
</script>
