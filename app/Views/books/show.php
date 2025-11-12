<?= $this->extend('books/_layout') ?>
<?= $this->section('content') ?>

<div class="card">
  <div class="card-body">
    <h5 class="card-title"><?= esc($book['title']) ?></h5>
    <h6 class="card-subtitle mb-2 text-muted"><?= esc($book['author']) ?></h6>
    <p>Published: <?= esc($book['published']) ?></p>
    <a href="<?= site_url('/books/'.$book['id'].'/edit') ?>" class="btn btn-warning">Edit</a>
    <a href="<?= site_url('/books') ?>" class="btn btn-secondary">Back</a>
  </div>
</div>

<?= $this->endSection() ?>
