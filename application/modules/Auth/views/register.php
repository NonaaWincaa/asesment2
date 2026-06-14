<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pelaporan Pelanggaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="glass-card p-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Create Account</h2>
                    <p class="text-muted">Daftar untuk mulai melapor</p>
                </div>

                <form action="<?php echo site_url('Auth/register_process'); ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?php echo set_value('nama'); ?>" placeholder="Nama lengkap">
                        <small class="text-danger"><?php echo form_error('nama'); ?></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?php echo set_value('username'); ?>" placeholder="Pilih username unik">
                        <small class="text-danger"><?php echo form_error('username'); ?></small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter">
                            <small class="text-danger"><?php echo form_error('password'); ?></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password">
                            <small class="text-danger"><?php echo form_error('confirm_password'); ?></small>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 mt-3">Daftar</button>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-0">Sudah punya akun? <a href="<?php echo site_url('Auth'); ?>" class="text-decoration-none fw-bold">Login Disini</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
