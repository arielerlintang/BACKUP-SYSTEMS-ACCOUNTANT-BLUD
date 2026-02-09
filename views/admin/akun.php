<div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6"><h5 class="mb-0">Pengaturan Akun</h5></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">

<div class="card">
  

  <div class="card-body">
    <form method="post">

      

        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama'], ENT_QUOTES) ?>" >
          <?php echo form_error('nama','<div class="alert alert-danger small my-1 p-1">','</div>') ?>
        </div>

        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username'], ENT_QUOTES) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password Baru (opsional)</label>
          <input type="password" name="password" class="form-control" placeholder="Isi jika ingin ubah password">
          <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
        </div>

        <button type="submit" class="btn btn-primary">
          <i class="bi bi-save"></i> Simpan Perubahan
        </button>

      </form>
  </div>
</div>


</div>
</div>
