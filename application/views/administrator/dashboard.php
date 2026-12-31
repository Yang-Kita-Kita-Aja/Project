<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <p class="text-uppercase small font-weight-bold mb-1" style="letter-spacing:.12em;color:#b84a70">Gemes.in Admin</p>
                    <h1 class="m-0 font-weight-bold">Dashboard</h1>
                    <p class="text-muted mb-0">Selamat datang, <?= html_escape($this->session->userdata('full_name') ?: 'Administrator') ?>.</p>
                </div>
                <a href="<?= base_url() ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary mt-3 mt-md-0">
                    <i class="fas fa-external-link-alt mr-1"></i> Lihat Toko
                </a>
            </div>
        </div>
    </section>
    <section class="content pb-4">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('message')): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <?= html_escape(strip_tags($this->session->flashdata('message'))) ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                </div>
            <?php endif; ?>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-3">
                    <a href="<?= base_url('admin/produk') ?>" class="small-box d-block text-dark" style="background:#fff0f5;border:1px solid #f6d1de;border-radius:16px">
                        <div class="inner"><h3><i class="fas fa-box-open" style="color:#c65b82"></i></h3><p class="font-weight-bold mb-1">Kelola Produk</p><small class="text-muted">Tambah, perbarui, stok, dan foto produk.</small></div>
                        <div class="icon"><i class="fas fa-box-open" style="color:rgba(198,91,130,.2)"></i></div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <a href="<?= base_url('admin/pesanan') ?>" class="small-box d-block text-dark" style="background:#fff;border:1px solid #f6d1de;border-radius:16px">
                        <div class="inner"><h3><i class="fas fa-shopping-bag" style="color:#c65b82"></i></h3><p class="font-weight-bold mb-1">Kelola Pesanan</p><small class="text-muted">Periksa pembayaran, struk, dan pengiriman.</small></div>
                        <div class="icon"><i class="fas fa-shopping-bag" style="color:rgba(198,91,130,.16)"></i></div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <a href="<?= base_url('admin/ongkir2422500012') ?>" class="small-box d-block text-dark" style="background:#fff;border:1px solid #f6d1de;border-radius:16px">
                        <div class="inner"><h3><i class="fas fa-truck" style="color:#c65b82"></i></h3><p class="font-weight-bold mb-1">Tarif Pengiriman</p><small class="text-muted">Atur ekspedisi dan layanan pengiriman.</small></div>
                        <div class="icon"><i class="fas fa-truck" style="color:rgba(198,91,130,.16)"></i></div>
                    </a>
                </div>
            </div>
            <div class="card border-0 shadow-sm" style="border:1px solid #f6d1de!important;border-radius:16px">
                <div class="card-body p-4">
                    <h5 class="font-weight-bold mb-2">Alur pengelolaan toko</h5>
                    <p class="text-muted mb-3">Gunakan panel menu di sebelah kiri untuk mengelola katalog dan transaksi. Histori pesanan pelanggan disimpan per nomor pesanan agar transaksi yang berbeda tidak tercampur.</p>
                    <div class="d-flex flex-wrap" style="gap:10px">
                        <a href="<?= base_url('admin/kategori') ?>" class="btn btn-outline-secondary"><i class="fas fa-tags mr-1"></i> Kategori</a>
                        <a href="<?= base_url('admin/produk') ?>" class="btn btn-outline-secondary"><i class="fas fa-box mr-1"></i> Produk</a>
                        <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-pink-admin"><i class="fas fa-receipt mr-1"></i> Daftar Pesanan</a>
                        <a href="<?= base_url('admin/laporan') ?>" class="btn btn-outline-secondary"><i class="fas fa-chart-line mr-1"></i> Laporan</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
