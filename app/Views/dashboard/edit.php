<?= $this->extend('template/index') ?>

<?= $this->section('content') ?>
<!-- Content Header -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Edit <?= $title; ?></h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="<?= base_url(); ?>">Home</a></li>
          <li class="breadcrumb-item">Kelola <?= $title; ?></li>
          <li class="breadcrumb-item active">Edit</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-7">
        <div class="card">
          <div class="card-header">
            Edit Event
          </div>
          <div class="card-body">
            <form action="<?= base_url($link . '/' . $data['id']); ?>" method="post" enctype="multipart/form-data">
              <?= csrf_field(); ?>
              <input type="hidden" name="_method" value="PUT">

              <div class="form-group">
                <label for="name">Nama Event</label>
                <input type="text" class="form-control <?= ($error = validation_show_error('name')) ? 'border-danger' : ''; ?>" name="name" value="<?= old('name', $data['name']); ?>">
                <?= $error ? '<div class="text-danger small mt-1">' . $error . '</div>' : ''; ?>
              </div>

              <div class="form-group">
                <label for="category">Kategori</label>
                <input type="text" class="form-control <?= ($error = validation_show_error('category')) ? 'border-danger' : ''; ?>" name="category" value="<?= old('category', $data['category']); ?>">
                <?= $error ? '<div class="text-danger small mt-1">' . $error . '</div>' : ''; ?>
              </div>

              <div class="form-group">
                <label for="location">Lokasi</label>
                <input type="text" class="form-control <?= ($error = validation_show_error('location')) ? 'border-danger' : ''; ?>" name="location" value="<?= old('location', $data['location']); ?>">
                <?= $error ? '<div class="text-danger small mt-1">' . $error . '</div>' : ''; ?>
              </div>

              <div class="form-group">
                <label for="date">Tanggal</label>
                <input type="date" class="form-control <?= ($error = validation_show_error('date')) ? 'border-danger' : ''; ?>" name="date" value="<?= old('date', $data['date']); ?>">
                <?= $error ? '<div class="text-danger small mt-1">' . $error . '</div>' : ''; ?>
              </div>

              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="start_time">Jam Mulai</label>
                  <input type="time" class="form-control <?= ($error = validation_show_error('start_time')) ? 'border-danger' : ''; ?>" name="start_time" value="<?= old('start_time', $data['start_time']); ?>">
                  <?= $error ? '<div class="text-danger small mt-1">' . $error . '</div>' : ''; ?>
                </div>

                <div class="form-group col-md-6">
                  <label for="end_time">Jam Selesai</label>
                  <input type="time" class="form-control <?= ($error = validation_show_error('end_time')) ? 'border-danger' : ''; ?>" name="end_time" value="<?= old('end_time', $data['end_time']); ?>">
                  <?= $error ? '<div class="text-danger small mt-1">' . $error . '</div>' : ''; ?>
                </div>
              </div>

              <div class="form-group">
                <label for="price">Harga Tiket</label>
                <input type="number" class="form-control <?= ($error = validation_show_error('price')) ? 'border-danger' : ''; ?>" name="price" value="<?= old('price', $data['price']); ?>">
                <?= $error ? '<div class="text-danger small mt-1">' . $error . '</div>' : ''; ?>
              </div>

              <div class="form-group">
                <label for="poster">Poster Event</label>
                <div id="imagePreview" class="mb-2">
                  <img src="<?= base_url(); ?>public/assets/uploads/posters/<?= $data['poster'] ?: 'default.png'; ?>" class="img-thumbnail" width="150" alt="Poster Preview">
                </div>
                <input type="file" class="form-control <?= ($error = validation_show_error('poster')) ? 'border-danger' : ''; ?>" name="poster" onchange="previewImage(this, '#imagePreview')">
                <?= $error ? '<div class="text-danger small mt-1">' . $error . '</div>' : ''; ?>
              </div>

              <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea name="description" rows="4" class="form-control <?= ($error = validation_show_error('description')) ? 'border-danger' : ''; ?>"><?= old('description', $data['description']); ?></textarea>
                <?= $error ? '<div class="text-danger small mt-1">' . $error . '</div>' : ''; ?>
              </div>

              <button type="submit" class="btn btn-primary">Update</button>
              <a href="<?= base_url($link); ?>" class="btn btn-secondary">Batal</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  function previewImage(input, previewContainer) {
    const file = input.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const imageTag = `<img src="${e.target.result}" class="img-thumbnail" width="150" alt="Preview">`;
        document.querySelector(previewContainer).innerHTML = imageTag;
      }
      reader.readAsDataURL(file);
    }
  }
</script>

<?= $this->endSection('content') ?>
