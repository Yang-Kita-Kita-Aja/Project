<style>
.cart-panel{border:1px solid #f6d1de;border-radius:18px;background:#fff;box-shadow:0 8px 24px rgba(184,74,112,.07);overflow:hidden}
.cart-title{color:#4b2635;font-weight:750}
.cart-product-image{width:76px;height:76px;object-fit:contain;background:#fff4f7;border:1px solid #f8e2e9;border-radius:12px}
.cart-qty{display:flex;align-items:center;gap:8px}
.cart-qty .btn{width:32px;height:32px;padding:0;border-radius:9px}
.cart-summary{background:#fff5f8;border:1px solid #f6d1de;border-radius:14px;padding:18px}
@media(max-width:767px){.cart-product-image{width:58px;height:58px}.cart-table td,.cart-table th{white-space:nowrap}}
</style>

<div class="container my-4 my-md-5">
    <div class="d-flex align-items-center justify-content-between flex-wrap mb-4">
        <div>
            <span class="text-uppercase small font-weight-bold" style="letter-spacing:.12em;color:#b84a70">Gemes.in</span>
            <h2 class="cart-title mb-1">Keranjang Belanja</h2>
            <p class="text-muted mb-0">Periksa kembali produk sebelum checkout.</p>
        </div>
        <a href="<?= base_url('produk') ?>" class="btn btn-outline-secondary mt-2 mt-md-0">Lanjut Belanja</a>
    </div>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message') ?>
    <?php endif; ?>

    <?php if (empty($produk)): ?>
        <div class="cart-panel text-center p-5">
            <div class="mb-3" style="font-size:3rem;color:#e88fac"><i class="fas fa-shopping-basket"></i></div>
            <h4 class="font-weight-bold">Keranjang kamu masih kosong</h4>
            <p class="text-muted mb-4">Yuk, temukan aksesori favoritmu di katalog Gemes.in.</p>
            <a href="<?= base_url('produk') ?>" class="btn btn-pink-solid">Jelajahi Produk</a>
        </div>
    <?php else: ?>
        <div class="cart-panel">
            <div class="table-responsive">
                <table class="table cart-table mb-0">
                    <thead style="background:#fff2f6;color:#744153">
                        <tr>
                            <th class="border-0 p-3">Produk</th>
                            <th class="border-0 p-3">Harga</th>
                            <th class="border-0 p-3">Jumlah</th>
                            <th class="border-0 p-3">Subtotal</th>
                            <th class="border-0 p-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($produk as $item): ?>
                        <?php
                            $gambar_utama = '';
                            if (!empty($item['gambar']) && is_array($item['gambar'])) {
                                foreach ($item['gambar'] as $g) {
                                    if (!empty($g['nama_gambar']) && is_file(FCPATH . 'uploads/produk/' . $g['nama_gambar'])) {
                                        $gambar_utama = $g['nama_gambar'];
                                        break;
                                    }
                                }
                            }
                        ?>
                        <tr>
                            <td class="p-3">
                                <div class="d-flex align-items-center">
                                    <?php if ($gambar_utama !== ''): ?>
                                        <img src="<?= base_url('uploads/produk/' . rawurlencode($gambar_utama)) ?>" alt="<?= html_escape($item['nama']) ?>" class="cart-product-image mr-3">
                                    <?php else: ?>
                                        <div class="cart-product-image mr-3 d-flex align-items-center justify-content-center text-muted"><i class="fas fa-image"></i></div>
                                    <?php endif; ?>
                                    <div>
                                        <a href="<?= base_url('produk/' . (int) $item['id_produk']) ?>" class="font-weight-bold text-dark"><?= html_escape($item['nama']) ?></a>
                                        <div class="small text-muted">Stok tersedia: <?= (int) $item['stok'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3 align-middle">Rp <?= number_format((float) $item['harga'], 0, ',', '.') ?></td>
                            <td class="p-3 align-middle">
                                <div class="cart-qty">
                                    <form action="<?= base_url('keranjang/ubah') ?>" method="post">
                                        <input type="hidden" name="id_keranjang_produk" value="<?= (int) $item['id_keranjang_produk'] ?>">
                                        <input type="hidden" name="id_produk" value="<?= (int) $item['id_produk'] ?>">
                                        <input type="hidden" name="jumlah" value="<?= max(1, (int) $item['jumlah'] - 1) ?>">
                                        <button type="submit" class="btn btn-outline-secondary" aria-label="Kurangi jumlah" <?= ((int) $item['jumlah'] <= 1) ? 'disabled' : '' ?>>−</button>
                                    </form>
                                    <strong><?= (int) $item['jumlah'] ?></strong>
                                    <form action="<?= base_url('keranjang/ubah') ?>" method="post">
                                        <input type="hidden" name="id_keranjang_produk" value="<?= (int) $item['id_keranjang_produk'] ?>">
                                        <input type="hidden" name="id_produk" value="<?= (int) $item['id_produk'] ?>">
                                        <input type="hidden" name="jumlah" value="<?= (int) $item['jumlah'] + 1 ?>">
                                        <button type="submit" class="btn btn-outline-secondary" aria-label="Tambah jumlah" <?= ((int) $item['jumlah'] >= (int) $item['stok']) ? 'disabled' : '' ?>>+</button>
                                    </form>
                                </div>
                            </td>
                            <td class="p-3 align-middle font-weight-bold" style="color:#b84a70">Rp <?= number_format((float) $item['harga'] * (int) $item['jumlah'], 0, ',', '.') ?></td>
                            <td class="p-3 align-middle text-center">
                                <form action="<?= base_url('keranjang/hapus') ?>" method="post" onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                    <input type="hidden" name="id_keranjang_produk" value="<?= (int) $item['id_keranjang_produk'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Hapus produk"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3 p-md-4">
                <div class="cart-summary ml-auto" style="max-width:420px">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Total Belanja</span>
                        <strong class="h4 mb-0" style="color:#b84a70">Rp <?= number_format((float) $total, 0, ',', '.') ?></strong>
                    </div>
                    <form action="<?= base_url('pesanan/tambah') ?>" method="post" onsubmit="return confirm('Lanjutkan checkout dengan produk di keranjang?')">
                        <input type="hidden" name="keranjang_id" value="<?= (int) $keranjang_id ?>">
                        <button type="submit" class="btn btn-pink-solid btn-block btn-lg">Lanjut Checkout <i class="fas fa-arrow-right ml-1"></i></button>
                    </form>
                    <small class="text-muted d-block mt-2">Stok akan diperiksa kembali saat checkout.</small>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
