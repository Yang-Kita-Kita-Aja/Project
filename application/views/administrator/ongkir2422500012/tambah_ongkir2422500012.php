<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="font-weight-bold">Tambah Ongkir</h1>
            <p class="text-muted mb-0">Tambahkan ekspedisi dan tarif pengiriman baru.</p>
        </div>
    </section>
    <section class="content pb-4">
        <div class="container-fluid">
            <div class="card border-0 shadow-sm" style="max-width:760px;border-radius:14px;">
                <div class="card-body p-4">
                    <?php if ($this->session->flashdata('message')) echo $this->session->flashdata('message'); ?>
                    <h5 class="font-weight-bold mb-4">Informasi Layanan Pengiriman</h5>
<?php
$old = isset($ongkir2422500012) && is_array($ongkir2422500012) ? $ongkir2422500012 : array();
$nama = isset($old['nama_ekspedisi012']) ? $old['nama_ekspedisi012'] : '';
$layanan = isset($old['jenis_layanan012']) ? $old['jenis_layanan012'] : '';
$tarif = isset($old['tarif_per_kg012']) ? $old['tarif_per_kg012'] : '';
$status = isset($old['status012']) ? $old['status012'] : 'Aktif';
?>

<form method="post" action="<?= html_escape(current_url()); ?>">
    <div class="form-group">
        <label for="nama_ekspedisi012">Nama Ekspedisi</label>
        <select name="nama_ekspedisi012" id="nama_ekspedisi012" class="form-control" required>
            <option value="">-- Pilih Ekspedisi --</option>
            <?php foreach (array('JNE', 'J&T Express', 'SiCepat', 'Pos Indonesia') as $opsi): ?>
                <option value="<?= html_escape($opsi); ?>" <?= set_select('nama_ekspedisi012', $opsi, $nama === $opsi); ?>><?= html_escape($opsi); ?></option>
            <?php endforeach; ?>
        </select>
        <small class="text-danger"><?= form_error('nama_ekspedisi012'); ?></small>
    </div>
    <div class="form-group">
        <label for="jenis_layanan012">Jenis Layanan</label>
        <select name="jenis_layanan012" id="jenis_layanan012" class="form-control" required>
            <option value="">-- Pilih Jenis Layanan --</option>
            <?php foreach (array('Reguler', 'Express', 'Same Day') as $opsi): ?>
                <option value="<?= html_escape($opsi); ?>" <?= set_select('jenis_layanan012', $opsi, $layanan === $opsi); ?>><?= html_escape($opsi); ?></option>
            <?php endforeach; ?>
        </select>
        <small class="text-danger"><?= form_error('jenis_layanan012'); ?></small>
    </div>
    <div class="form-group">
        <label for="tarif_per_kg012">Tarif per Kg (Rp)</label>
        <input type="number" min="0" step="1" name="tarif_per_kg012" id="tarif_per_kg012"
               class="form-control" value="<?= set_value('tarif_per_kg012', $tarif); ?>" required>
        <small class="text-danger"><?= form_error('tarif_per_kg012'); ?></small>
    </div>
    <div class="form-group">
        <label for="status012">Status</label>
        <select name="status012" id="status012" class="form-control" required>
            <option value="Aktif" <?= set_select('status012', 'Aktif', $status === 'Aktif'); ?>>Aktif</option>
            <option value="Tidak Aktif" <?= set_select('status012', 'Tidak Aktif', $status === 'Tidak Aktif'); ?>>Tidak Aktif</option>
        </select>
        <small class="text-danger"><?= form_error('status012'); ?></small>
    </div>

                    <div class="d-flex flex-wrap mt-4">
                        <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-save mr-1"></i> Simpan Ongkir</button>
                        <a href="<?= base_url('admin/ongkir2422500012'); ?>" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </section>
</div>
