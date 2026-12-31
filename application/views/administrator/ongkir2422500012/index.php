<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1 class="font-weight-bold mb-1">Manajemen Ongkir</h1>
                    <p class="text-muted mb-0">Atur ekspedisi, jenis layanan, dan tarif pengiriman produk.</p>
                </div>
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ongkir</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="content pb-4">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('message')): ?>
                <?= $this->session->flashdata('message'); ?>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border-radius:14px;">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h3 class="card-title font-weight-bold">Daftar Tarif Pengiriman</h3>
                        <div class="text-muted small mt-1">Kelola pilihan ongkir yang tersedia untuk pelanggan.</div>
                    </div>
                    <a href="<?= base_url('admin/ongkir2422500012/tambah') ?>" class="btn btn-primary mt-2 mt-md-0">
                        <i class="fas fa-plus mr-1"></i> Tambah Ongkir
                    </a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width:60px;">No.</th>
                                    <th>Ekspedisi</th>
                                    <th>Jenis Layanan</th>
                                    <th class="text-right">Tarif / Kg</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center" style="width:150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($list_ongkir2422500012)): ?>
                                <?php $no = 1; foreach ($list_ongkir2422500012 as $ongkir): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="font-weight-bold"><?= html_escape($ongkir['nama_ekspedisi012']); ?></td>
                                    <td><?= html_escape($ongkir['jenis_layanan012']); ?></td>
                                    <td class="text-right">Rp <?= number_format((float)$ongkir['tarif_per_kg012'], 0, ',', '.'); ?></td>
                                    <td class="text-center">
                                        <?php if ($ongkir['status012'] === 'Aktif'): ?>
                                            <span class="badge badge-success px-3 py-2">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary px-3 py-2">Tidak Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <a class="btn btn-sm btn-outline-primary" title="Ubah"
                                           href="<?= base_url('admin/ongkir2422500012/ubah/' . (int)$ongkir['id_ongkir012']); ?>">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form class="d-inline" method="post"
                                              action="<?= base_url('admin/ongkir2422500012/hapus/' . (int) $ongkir['id_ongkir012']); ?>"
                                              onsubmit="return confirm('Hapus tarif ongkir ini?');">
                                            <button class="btn btn-sm btn-outline-danger" type="submit" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-truck fa-2x mb-2 d-block"></i>
                                    Belum ada tarif pengiriman. Klik "Tambah Ongkir" untuk menambahkan data.
                                </td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
