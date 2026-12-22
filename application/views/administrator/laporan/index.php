<div class="content-wrapper">
  <section class="content-header d-print-none">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><i class="fas fa-file-alt text-primary mr-2"></i>Laporan</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
            <li class="breadcrumb-item active">Laporan</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title font-weight-bold">Laporan Penjualan</h3>
        </div>
        <div class="card-body">
          <form method="post" class="mb-3 d-print-none">
            <div class="form-row align-items-end">
              <div class="col-md-4 mb-2">
                <label for="tgl_mulai">Tanggal Mulai</label>
                <input type="date" class="form-control" name="tgl_mulai" id="tgl_mulai" value="<?= htmlspecialchars(isset($tgl_mulai) ? $tgl_mulai : '') ?>">
              </div>
              <div class="col-md-4 mb-2">
                <label for="tgl_akhir">Tanggal Akhir</label>
                <input type="date" class="form-control" name="tgl_akhir" id="tgl_akhir" value="<?= htmlspecialchars(isset($tgl_akhir) ? $tgl_akhir : '') ?>">
              </div>
              <div class="col-md-4 mb-2">
                <button type="submit" class="btn btn-primary mr-1">Tampil</button>
                <button onclick="window.print()" type="button" class="btn btn-success">Cetak</button>
              </div>
            </div>
          </form>

          <div class="d-none d-print-block mb-3">
            <p class="mb-0">
              Periode:
              <?= htmlspecialchars((isset($tgl_mulai) && $tgl_mulai !== '') ? $tgl_mulai : '-') ?>
              s/d
              <?= htmlspecialchars((isset($tgl_akhir) && $tgl_akhir !== '') ? $tgl_akhir : '-') ?>
            </p>
          </div>

          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Tanggal</th>
                  <th>Nama</th>
                  <th>Total Pesanan</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($list_laporan)) : ?>
                  <tr>
                    <td colspan="4" class="text-center">Belum ada data. Silakan pilih tanggal mulai dan tanggal akhir.</td>
                  </tr>
                <?php else : ?>
                  <?php $no = 1; $total = 0;
                  foreach ($list_laporan as $laporan) :
                    $total += (int) (isset($laporan['total_pesanan']) ? $laporan['total_pesanan'] : 0); ?>
                    <tr>
                      <td><?= $no ?></td>
                      <td><?= htmlspecialchars($laporan['tanggal_pesanan']) ?></td>
                      <td><?= htmlspecialchars(isset($laporan['nama_pelanggan']) ? $laporan['nama_pelanggan'] : '-') ?></td>
                      <td>Rp. <?= number_format(isset($laporan['total_pesanan']) ? $laporan['total_pesanan'] : 0) ?></td>
                    </tr>
                  <?php $no++; endforeach; ?>
                  <tr>
                    <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                    <td><strong>Rp. <?= number_format($total) ?></strong></td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>