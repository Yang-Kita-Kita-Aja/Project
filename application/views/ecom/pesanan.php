<style>
.product-img {
    width: 60px;
    height: auto;
}
</style>

<div class="container mb-4 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php foreach ($pesanan as $order): ?>
        <div class="card mb-4 shadow-sm">
            <!-- Header Card: ID Pesanan, Tanggal, dan Jumlah Jenis Produk -->
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold">Pesanan #<?= $order['id_pesanan'] ?></h5>
                    <small class="text-muted">
                        Tanggal: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                    </small>
                </div>
                <span class="badge bg-primary"><?= count($order['produk']) ?> jenis produk</span>
            </div>

            <!-- Body Card: Tabel Daftar Produk per Pesanan -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="ps-3">Produk</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Jumlah</th>
                                <th scope="col" class="pe-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['produk'] as $item): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center">
                                            <img src="<?= $item['gambar'] ?>"
                                                alt="<?= htmlspecialchars($item['nama_produk']) ?>"
                                                class="me-3 product-img rounded">
                                            <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                        </div>
                                    </td>
                                    <td>Rp <?= number_format($item['harga'] ?? 0, 0, ',', '.')  ?></td>
                                    <td><?= $item['jumlah'] ?></td>
                                    <td class="pe-3">
                                        Rp <?= number_format(($item['harga'] ?? 0) * $item['jumlah'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer Card: Total per Pesanan dan Status Pembayaran -->
            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted d-block">Total Pesanan</small>
                    <span class="h5 text-primary fw-bold mb-0">
                        Rp <?= number_format($order['total_pesanan'], 0, ',', '.') ?>
                    </span>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" disabled>
                    <i class="fas fa-check-circle me-1"></i> Sudah Bayar
                </button>
            </div>
        </div>
    <?php endforeach; ?>
</div>