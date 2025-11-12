<?= $this->extend('books/_layout') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('/books/create') ?>" class="btn btn-primary mb-3">Add Book</a>

<table id="booksTable" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Title</th>
      <th>Author</th>
      <th>Published</th>
      <th>Actions</th>
    </tr>
  </thead>
</table>

<!-- DataTables CSS/JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#booksTable').DataTable({
        processing: true,
        serverSide: true,
        order:[],
        ajax: {
            url: "<?= site_url('books/ajax/list') ?>",
            type: "POST"
        },
        columns: [
            { data: 'record_id',orderable:false },
            { data: 'title' },
            { data: 'author' },
            { data: 'published',className:'dt-center' },
            { 
                data: null,
                className:'dt-center',
                sortable:false,
                orderable:false,
                render: function (data, type, row) {
                  return `
                    <a href="<?= site_url('books') ?>/${row.id}" class="btn btn-sm btn-info">View</a>
                    <a href="<?= site_url('books') ?>/${row.id}/edit" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?= site_url('books') ?>/${row.id}/delete" class="btn btn-sm btn-danger" onclick="return confirm('Delete this book?')">Delete</a>
                  `;
                }
            }
        ]
    });
});
</script>

<?= $this->endSection() ?>
