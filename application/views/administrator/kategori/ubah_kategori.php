<div class="content-wrapper">
    <section class="content-header pb-2">
        <div class="container-fluid">
            <h1 class="mb-1"><?= isset($title) ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') : 'Ubah Kategori' ?></h1>
            <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/kategori') ?>">Kategori</a></li>
                <li class="breadcrumb-item active">Ubah</li>
            </ol>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card card-outline card-primary shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h3 class="card-title font-weight-bold mb-0">
                                <i class="fas fa-edit text-primary mr-2"></i>Form Ubah Kategori
                            </h3>
                        </div>

                        <form action="<?= base_url(uri_string()) ?>" method="post">
                            <div class="card-body p-4">
                                <div class="form-group mb-4">
                                    <label for="nama_kategori">
                                        Nama Kategori <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-tag text-muted"></i>
                                            </span>
                                        </div>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="nama_kategori"
                                            name="nama_kategori"
                                            value="<?= htmlspecialchars(isset($kategori['nama']) ? $kategori['nama'] : '', ENT_QUOTES, 'UTF-8') ?>"
                                            placeholder="Masukkan nama kategori"
                                            required
                                        >
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <label for="deskripsi_kategori">Deskripsi Kategori</label>
                                    <textarea
                                        class="form-control"
                                        id="deskripsi_kategori"
                                        name="deskripsi_kategori"
                                        rows="6"
                                        placeholder="Masukkan deskripsi kategori"
                                    ><?= htmlspecialchars(isset($kategori['deskripsi']) ? $kategori['deskripsi'] : '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                </div>
                            </div>

                            <div class="card-footer bg-light py-3">
                                <button type="submit" class="btn btn-primary px-4 mr-2">
                                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
                                </button>
                                <a href="<?= base_url('admin/kategori') ?>" class="btn btn-outline-secondary px-4">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>