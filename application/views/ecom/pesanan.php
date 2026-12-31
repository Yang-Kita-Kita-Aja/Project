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

    <?php if (empty($pesanan)): ?>
        <div class="alert alert-info">Belum ada pesanan. Silakan pilih produk terlebih dahulu.</div>
        <a href="<?= base_url('produk') ?>" class="btn btn-pink-solid">Mulai Belanja</a>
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
                                            <?php if (!empty($item['gambar'])): ?>
                                                <img src="<?= html_escape($item['gambar']) ?>" alt="<?= html_escape($item['nama_produk']) ?>" class="me-3 product-img rounded">
                                            <?php else: ?>
                                                <span class="me-3 product-img rounded bg-light text-muted d-inline-flex align-items-center justify-content-center"><i class="fas fa-image"></i></span>
                                            <?php endif; ?>
                                            <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                        </div>
                                    </td>
                                    <td>Rp <?= number_format(isset($item['harga']) ? $item['harga'] : 0, 0, ',', '.') ?></td>
                                    <td><?= $item['jumlah'] ?></td>
                                    <td class="pe-3">
                                        Rp <?= number_format((isset($item['harga']) ? $item['harga'] : 0) * $item['jumlah'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer Card: Status Pengiriman dan Status Pembayaran -->
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <?php if (isset($order['status_pembayaran']) && $order['status_pembayaran'] === 'Bayar'): ?>
                        <?php if (!empty($order['pengiriman'])): ?>
                            <small class="text-muted">Pengiriman:</small><br>
                            <span class="badge bg-info">
                                <?= htmlspecialchars(isset($order['pengiriman']['ekspedisi']) ? $order['pengiriman']['ekspedisi'] : '-') ?> - <?= htmlspecialchars(isset($order['pengiriman']['no_resi']) ? $order['pengiriman']['no_resi'] : '-') ?>
                            </span>
                            <small class="text-muted">(<?= htmlspecialchars(isset($order['pengiriman']['tanggal_kirim']) ? $order['pengiriman']['tanggal_kirim'] : '-') ?>)</small>
                        <?php else : ?>
                            <small class="text-muted">Sudah bayar, menunggu pengiriman.</small>
                        <?php endif; ?>
                    <?php else : ?>
                        <small class="text-muted">Status kirim muncul setelah bayar.</small>
                    <?php endif; ?>
                </div>
                <div>
                    <?php if (isset($order['status_pembayaran']) && $order['status_pembayaran'] === 'Bayar'): ?>
                        <button type="button" class="btn btn-secondary btn-sm" disabled>
                            <i class="fas fa-check-circle"></i>
                            Sudah dibayar
                        </button>
                    <?php else : ?>
                        <a href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>" class="btn btn-success btn-sm">
                            <i class="fas fa-money-bill-wave"></i>
                            <?= !empty($order['pembayaran']['bukti_bayar']) ? 'Lihat / Perbarui Bukti' : 'Bayar Pesanan' ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>