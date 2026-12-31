<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark font-weight-bold"><i class="fas fa-tags mr-2 text-primary"></i>Ubah Kategori</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/kategori') ?>">Kategori</a></li>
                        <li class="breadcrumb-item active">Ubah</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('message')): ?>
                <?= $this->session->flashdata('message') ?>
            <?php endif; ?>
            <div class="card card-outline card-pink">
                <div class="card-header"><h3 class="card-title font-weight-bold">Informasi Kategori</h3></div>
                <div class="card-body">
                    <form action="<?= current_url() ?>" method="post">
                        <div class="form-group">
                            <label for="nama_kategori">Nama Kategori</label>
                            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori"
                                   value="<?= html_escape(set_value('nama_kategori', $kategori['nama'] ?? '')) ?>" required maxlength="100">
                            <?php if ($this->form_validation->error('nama_kategori')): ?><small class="text-danger"><?= $this->form_validation->error('nama_kategori') ?></small><?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="deskripsi_kategori">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi_kategori" name="deskripsi_kategori" rows="4" maxlength="255"><?= html_escape(set_value('deskripsi_kategori', $kategori['deskripsi'] ?? '')) ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
                        <a href="<?= base_url('admin/kategori') ?>" class="btn btn-outline-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
