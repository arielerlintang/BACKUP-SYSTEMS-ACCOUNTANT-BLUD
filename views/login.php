<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>KASBIMA | Login</title>

  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <link rel="preload" href="<?php echo base_url('dist/css/adminlte.css') ?>" as="style" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="<?php echo base_url('dist/css/adminlte.css') ?>" />
</head>

<body class="login-page bg-body-secondary">

  <div class="login-box">
    <div class="login-logo">
      <a href="#"><b>KAS</b>BIMA</a>
      <p class="mt-1" style="font-size:14px">Aplikasi Akuntansi Barang & Jasa</p>
    </div>

    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Silakan login untuk melanjutkan</p>


        <!-- Error dari proses login (username/password salah) -->
        <?php if (isset($error)) : ?>
          <?php echo $error; ?>
        <?php endif; ?>

        <?php if ($this->session->flashdata('pesan_gagal')): ?>
          <div class="alert alert-danger"><?php echo $this->session->flashdata('pesan_gagal'); ?></div>
        <?php endif ?>

        <form method="post">
          <div class="input-group mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username"
              value="<?php echo set_value('username'); ?>" autofocus>
            <div class="input-group-text"><span class="bi bi-person-fill"></span></div>
          </div>

          <div class="input-group mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password">
            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
          </div>

          <div class="row">
            <div class="col-8">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat Saya</label>
              </div>
            </div>
            <div class="col-4">
              <button type="submit" class="btn btn-primary w-100">Login</button>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url('js/adminlte.js'); ?>"></script>

</body>
</html>
