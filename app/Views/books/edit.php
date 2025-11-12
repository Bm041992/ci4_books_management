<?= $this->extend('books/_layout') ?>
<?= $this->section('content') ?>

<form action="<?= site_url('/books/'.$book['id'].'/update') ?>" method="post">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" value="<?= old('title', $book['title']) ?>" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Author</label>
    <input name="author" value="<?= old('author', $book['author']) ?>" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Published (year)</label>
    <input name="published" value="<?= old('published', $book['published']) ?>" class="form-control">
  </div>
  <button class="btn btn-primary">Update</button>
  <a href="<?= site_url('/books') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
