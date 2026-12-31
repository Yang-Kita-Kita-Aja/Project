<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><i class="fas fa-shopping-cart text-primary mr-2"></i>Pesanan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
            <li class="breadcrumb-item active">Pesanan</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <?php if ($this->session->flashdata('message')) : ?>
        <?= $this->session->flashdata('message') ?>
      <?php endif ?>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title font-weight-bold">Data Pesanan</h3>
        </div>
        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Item</th>
                <th>Total Pesanan</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($list_pesanan)) : ?>
                <tr>
                  <td colspan="7" class="text-center">Belum ada data pesanan.</td>
                </tr>
              <?php else : ?>
                <?php $no = 1;
                foreach ($list_pesanan as $pesanan) : ?>
                  <tr data-widget="expandable-table" aria-expanded="false">
                    <td><?= $no ?></td>
                    <td><?= htmlspecialchars($pesanan['tanggal_pesanan']) ?></td>
                    <td><?= htmlspecialchars(isset($pesanan['nama_pelanggan']) ? $pesanan['nama_pelanggan'] : '-') ?></td>
                    <td>
                      <?php if (!empty($pesanan['items'])) : ?>
                        <ul class="mb-0 pl-3">
                          <?php foreach ($pesanan['items'] as $item) : ?>
                            <li><?= htmlspecialchars(isset($item['nama_produk']) ? $item['nama_produk'] : '-') ?> - Rp. <?= number_format(isset($item['harga']) ? $item['harga'] : 0) ?> - Jumlah <?= (int) (isset($item['jumlah']) ? $item['jumlah'] : 0) ?></li>
                          <?php endforeach; ?>
                        </ul>
                      <?php else : ?>
                        <span class="text-muted">Tidak ada item.</span>
                      <?php endif; ?>
                    </td>
                    <td>Rp. <?= number_format(isset($pesanan['total_pesanan']) ? $pesanan['total_pesanan'] : 0) ?></td>
                    <td>
                      <?php if ((isset($pesanan['status_pembayaran']) ? $pesanan['status_pembayaran'] : '') === 'Bayar') : ?>
                        <span class="badge badge-success">Pembayaran dikonfirmasi</span><br>
                      <?php elseif (!empty($pesanan['pembayaran']['bukti_bayar'])) : ?>
                        <span class="badge badge-warning">Menunggu verifikasi</span><br>
                        <a target="_blank" rel="noopener" href="<?= base_url('uploads/pembayaran/' . rawurlencode($pesanan['pembayaran']['bukti_bayar'])) ?>">Lihat bukti pembayaran</a><br>
                        <form class="mt-1" method="post" action="<?= base_url('admin/pesanan/verifikasi/' . (int) $pesanan['id_pesanan']) ?>" onsubmit="return confirm('Konfirmasi pembayaran untuk pesanan ini?')">
                          <button type="submit" class="btn btn-success btn-xs">Konfirmasi pembayaran</button>
                        </form>
                      <?php else : ?>
                        <span class="badge badge-secondary">Belum ada pembayaran</span><br>
                      <?php endif; ?>
                      <?php if (!empty($pesanan['pengiriman'])) : ?>
                        <span class="badge badge-info">Sudah Dikirim</span><br>
                        <small class="text-muted"><?= htmlspecialchars(isset($pesanan['pengiriman']['ekspedisi']) ? $pesanan['pengiriman']['ekspedisi'] : '-') ?> - <?= htmlspecialchars(isset($pesanan['pengiriman']['no_resi']) ? $pesanan['pengiriman']['no_resi'] : '-') ?> (<?= htmlspecialchars(isset($pesanan['pengiriman']['tanggal_kirim']) ? $pesanan['pengiriman']['tanggal_kirim'] : '-') ?>)</small>
                      <?php else : ?>
                        <span class="badge badge-secondary">Belum Dikirim</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <a href="<?= base_url('admin/pesanan/cetak/' . $pesanan['id_pesanan']) ?>"><span class="badge badge-success">Cetak Struk</span></a>
                      <?php if ((isset($pesanan['status_pembayaran']) ? $pesanan['status_pembayaran'] : '') === 'Bayar') : ?>
                        <?php if (!empty($pesanan['pengiriman'])) : ?>
                          <a href="<?= base_url('admin/pesanan/data-kirim/' . $pesanan['id_pesanan']) ?>"><span class="badge badge-secondary">Data Kirim</span></a><br>
                          <a href="<?= base_url('admin/pesanan/cetak-kirim/' . $pesanan['id_pesanan']) ?>"><span class="badge badge-warning">Cetak Kirim</span></a>
                          <a href="<?= base_url('admin/pesanan/input-kirim/' . $pesanan['id_pesanan']) ?>"><span class="badge badge-primary">Ubah Pengiriman</span></a>
                        <?php else : ?>
                          <a href="<?= base_url('admin/pesanan/input-kirim/' . $pesanan['id_pesanan']) ?>"><span class="badge badge-primary">Input Pengiriman</span></a>
                        <?php endif; ?>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php $no++; endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>