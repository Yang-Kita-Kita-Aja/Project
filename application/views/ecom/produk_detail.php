<style>
.product-detail-shell{background:#fff;border:1px solid #f6d1de;border-radius:20px;box-shadow:0 10px 28px rgba(184,74,112,.08);overflow:hidden}
.product-gallery{background:linear-gradient(145deg,#fff7fa,#fff);padding:22px;border-radius:18px}
.image-produk{width:100%;height:440px;object-fit:contain;border-radius:14px;background:#fff}
.image-nav{width:100%;height:105px;object-fit:contain;padding:8px;border:1px solid #f6d1de;border-radius:10px;background:#fff}
.produk-detail{padding:clamp(20px,4vw,42px)}
.product-category-pill{display:inline-block;background:#fff0f5;color:#a93f68;border-radius:999px;padding:6px 13px;font-size:.8rem;font-weight:700}
.product-price{font-size:1.8rem;color:#b84a70;font-weight:800}
.product-stock{color:#6b5960}
.product-qty{max-width:130px;border-radius:10px}
@media(max-width:767px){.image-produk{height:300px}.produk-detail{padding:22px}}
</style>

<div class="container my-4 my-md-5">
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message') ?>
    <?php endif; ?>

    <div class="mb-3">
        <a href="<?= base_url() ?>">Beranda</a>
        <span class="text-muted mx-2">/</span>
        <a href="<?= base_url('produk') ?>">Produk</a>
        <span class="text-muted mx-2">/</span>
        <span class="text-muted"><?= html_escape($produk['nama'] ?? 'Detail Produk') ?></span>
    </div>

    <div class="product-detail-shell">
        <div class="row no-gutters">
            <div class="col-lg-6 p-3 p-md-4">
                <div class="product-gallery">
                    <?php if (!empty($list_gambar)): ?>
                        <div class="product-slick mb-3">
                            <?php foreach ($list_gambar as $gambar): ?>
                                <div>
                                    <img src="<?= base_url('uploads/produk/' . rawurlencode($gambar['nama_gambar'])) ?>"
                                         alt="<?= html_escape($produk['nama'] ?? 'Foto produk') ?>"
                                         class="image-produk"
                                         onerror="this.onerror=null;this.src='<?= base_url('assets/img/no-image.svg') ?>';">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($list_gambar) > 1): ?>
                            <div class="slider-nav">
                                <?php foreach ($list_gambar as $gambar): ?>
                                    <div><img src="<?= base_url('uploads/produk/' . rawurlencode($gambar['nama_gambar'])) ?>" alt="Thumbnail <?= html_escape($produk['nama'] ?? 'Produk') ?>" class="image-nav"></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="d-flex flex-column align-items-center justify-content-center text-muted" style="min-height:320px">
                            <img src="<?= base_url('assets/img/no-image.svg') ?>" alt="Gambar produk belum tersedia" style="width:120px;opacity:.65">
                            <p class="mt-3 mb-0">Foto produk belum tersedia.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="produk-detail">
                    <span class="product-category-pill"><?= html_escape($kategori['nama'] ?? 'Kategori belum diatur') ?></span>
                    <h1 class="h2 font-weight-bold mt-3 mb-2"><?= html_escape($produk['nama'] ?? '') ?></h1>
                    <div class="product-price mb-3">Rp <?= number_format((float) ($produk['harga'] ?? 0), 0, ',', '.') ?></div>
                    <p class="product-stock mb-4">
                        <i class="fas fa-box-open mr-1"></i>
                        Stok tersedia: <strong><?= (int) ($produk['stok'] ?? 0) ?></strong>
                    </p>

                    <form action="<?= base_url('keranjang/tambah') ?>" method="post" class="mb-4">
                        <input type="hidden" name="id_produk" value="<?= (int) ($produk['id_produk'] ?? 0) ?>">
                        <div class="form-group">
                            <label for="jumlah" class="font-weight-bold">Jumlah pembelian</label>
                            <input id="jumlah" class="form-control product-qty" name="jumlah" type="number"
                                   value="1" min="1" max="<?= max(1, (int) ($produk['stok'] ?? 0)) ?>" required
                                   <?= ((int) ($produk['stok'] ?? 0) < 1) ? 'disabled' : '' ?>>
                        </div>
                        <button type="submit" class="btn btn-pink-solid btn-lg" <?= ((int) ($produk['stok'] ?? 0) < 1) ? 'disabled' : '' ?>>
                            <i class="fas fa-shopping-cart mr-2"></i><?= ((int) ($produk['stok'] ?? 0) < 1) ? 'Stok Habis' : 'Tambah ke Keranjang' ?>
                        </button>
                    </form>

                    <hr style="border-color:#f6d1de">
                    <h5 class="font-weight-bold">Deskripsi Produk</h5>
                    <p class="text-muted mb-0"><?= nl2br(html_escape($produk['deskripsi'] ?? 'Belum ada deskripsi produk.')) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
