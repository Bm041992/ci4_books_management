<?= $this->extend('books/_layout') ?>
<?= $this->section('content') ?>

<form action="<?= site_url('/books/store') ?>" method="post">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" value="<?= old('title') ?>" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Author</label>
    <input name="author" value="<?= old('author') ?>" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Published (year)</label>
    <input name="published" value="<?= old('published') ?>" class="form-control" placeholder="e.g. 2021">
  </div>
  <button class="btn btn-success">Save</button>
  <a href="<?= site_url('/books') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
