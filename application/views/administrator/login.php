<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Administrator | Gemes.in</title>
    <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.min.css') ?>">
    <style>
        body.login-page{background:linear-gradient(135deg,#fff5f8,#fde1eb);min-height:100vh}
        .login-box{width:min(420px,calc(100% - 28px))}
        .login-card{border:1px solid #f3ccda;border-radius:20px;overflow:hidden;box-shadow:0 16px 45px rgba(167,76,108,.12)}
        .brand-mark{width:54px;height:54px;border-radius:17px;background:#FA9EBC;color:#522d3b;display:inline-flex;align-items:center;justify-content:center;font-size:23px;margin-bottom:12px}
        .login-title{color:#492b38;font-weight:800}
        .form-control{border-radius:10px;height:44px}
        .btn-gemes{background:#FA9EBC;border-color:#FA9EBC;color:#4c2938;font-weight:700;border-radius:10px}
        .btn-gemes:hover{background:#f58caf;border-color:#f58caf;color:#321b25}
    </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="text-center mb-3">
        <span class="brand-mark"><i class="fas fa-store"></i></span>
        <h2 class="login-title mb-1">Gemes.in</h2>
        <p class="text-muted mb-0">Panel Administrator</p>
    </div>
    <div class="card login-card">
        <div class="card-body p-4">
            <?php if ($this->session->flashdata('message')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('message') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                </div>
            <?php endif; ?>
            <p class="text-muted text-center mb-4">Masuk untuk mengelola toko dan transaksi.</p>
            <form action="<?= base_url('admin/login') ?>" method="post">
                <div class="form-group">
                    <label for="inputUsername">Username</label>
                    <div class="input-group">
                        <input class="form-control" id="inputUsername" name="inputUsername" type="text"
                               value="<?= html_escape(set_value('inputUsername')) ?>" placeholder="Masukkan username" autocomplete="username" required>
                        <div class="input-group-append"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                    </div>
                    <?= form_error('inputUsername', '<small class="text-danger">', '</small>') ?>
                </div>
                <div class="form-group">
                    <label for="inputPassword">Password</label>
                    <div class="input-group">
                        <input class="form-control" id="inputPassword" name="inputPassword" type="password"
                               placeholder="Masukkan password" autocomplete="current-password" required>
                        <div class="input-group-append"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                    </div>
                    <?= form_error('inputPassword', '<small class="text-danger">', '</small>') ?>
                </div>
                <button type="submit" class="btn btn-gemes btn-block py-2 mt-3">Login Administrator</button>
            </form>
            <div class="text-center mt-3"><a href="<?= base_url() ?>" class="text-muted small"><i class="fas fa-arrow-left mr-1"></i>Kembali ke toko</a></div>
        </div>
    </div>
</div>
<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
