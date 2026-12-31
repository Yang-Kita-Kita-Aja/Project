<style>
    :root {
        --pink-primary: #FA9EBC;
        --pink-border: #fad3e1;
        --pink-soft: #fff2f6;
        --pink-text: #b84a70;
        --pink-dark-text: #3b1c28;
    }

    .diskon {
        position: absolute;
        top: 10px;
        right: 12px;
        z-index: 2;
        background-color: var(--pink-primary);
        color: var(--pink-dark-text);
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        box-shadow: 0 3px 10px rgba(250, 158, 188, 0.45);
    }

    .produk-card {
        border: 1px solid var(--pink-border);
        border-radius: 16px;
        overflow: hidden;
        background-color: #ffffff;
        box-shadow: 0 4px 14px rgba(250, 158, 188, 0.14);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .produk-card:hover {
        transform: translateY(-6px);
        border-color: var(--pink-primary);
        box-shadow: 0 12px 24px rgba(250, 158, 188, 0.32);
    }

    .produk-img-wrap {
        position: relative;
        width: 100%;
        height: 260px;
        background-color: #ffffff;
        border-bottom: 1px solid var(--pink-soft);
        overflow: hidden;
        display: block;
    }

    .produk-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* ganti ke 'contain' jika ada bagian foto yang terpotong */
        object-position: center;
        display: block;
        transition: transform 0.35s ease;
    }

    .produk-card:hover .produk-img-wrap img {
        transform: scale(1.06);
    }

    .produk-img-placeholder {
        width: 100%;
        height: 100%;
        background-color: var(--pink-soft);
        color: var(--pink-text);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }

    .produk-body {
        padding: 1rem 1.1rem 1.1rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .produk-title-link {
        text-decoration: none;
        color: #2f2428;
        transition: color 0.2s ease;
    }

    .produk-title-link:hover {
        color: var(--pink-text);
    }

    .produk-title {
        font-size: 1rem;
        font-weight: 600;
        line-height: 1.35;
        margin-bottom: 0.85rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .produk-meta {
        margin-top: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
        padding-top: 0.65rem;
        border-top: 1px dashed var(--pink-border);
    }

    .produk-harga {
        display: flex;
        align-items: baseline;
        color: var(--pink-text);
        font-weight: 700;
        line-height: 1;
    }

    .produk-harga small {
        font-size: 0.78rem;
        font-weight: 600;
        margin-right: 2px;
    }

    .produk-harga span {
        font-size: 1.15rem;
    }

    .produk-terjual {
        background-color: var(--pink-soft);
        color: var(--pink-text);
        font-size: 0.73rem;
        font-weight: 600;
        padding: 0.22rem 0.6rem;
        border-radius: 999px;
        white-space: nowrap;
    }

    .btn-pink-outline {
        border: 2px solid var(--pink-primary);
        color: var(--pink-text);
        background-color: #ffffff;
        font-weight: 600;
        padding: 0.55rem 1.75rem;
        border-radius: 999px;
        transition: all 0.25s ease;
    }

    .btn-pink-outline:hover,
    .btn-pink-outline:focus {
        background-color: var(--pink-primary);
        border-color: var(--pink-primary);
        color: var(--pink-dark-text);
        box-shadow: 0 6px 18px rgba(250, 158, 188, 0.45);
        transform: translateY(-2px);
    }
</style>

<div class="container my-4">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4 justify-content-center">

        <?php foreach ($list_produk as $key => $value) : ?>
            <?php
            $gambar       = $gambar_model->get_by_produk_id($value['id_produk']);
            $nama_gambar  = (isset($gambar[0]['nama_gambar']) && $gambar[0]['nama_gambar'] !== '') ? $gambar[0]['nama_gambar'] : '';
            // Pastikan file gambar benar-benar ada agar browser tidak menampilkan ikon gambar rusak.
            $path_gambar  = FCPATH . 'uploads/produk/' . $nama_gambar;
            $gambar_tersedia = ($nama_gambar !== '' && is_file($path_gambar));
            $nama_produk  = isset($value['pd_nama']) ? $value['pd_nama'] : '';
            $harga_produk = isset($value['harga']) ? $value['harga'] : 0;
            $url_produk   = base_url('produk/' . $value['id_produk']);
            ?>
            <div class="col">
                <div class="card produk-card">
                    <a href="<?= $url_produk ?>" class="produk-img-wrap">
                        <?php if ($gambar_tersedia) : ?>
                            <img loading="lazy" src="<?= base_url('uploads/produk/' . rawurlencode($nama_gambar)) ?>" alt="<?= htmlspecialchars($nama_produk, ENT_QUOTES, 'UTF-8') ?>">
                        <?php else : ?>
                            <div class="produk-img-placeholder"><i class="fas fa-image mr-2"></i>Gambar belum tersedia</div>
                        <?php endif; ?>
                    </a>

                    <div class="produk-body">
                        <a href="<?= $url_produk ?>" class="produk-title-link">
                            <h5 class="produk-title"><?= htmlspecialchars($nama_produk, ENT_QUOTES, 'UTF-8') ?></h5>
                        </a>

                        <div class="produk-meta">
                            <div class="produk-harga">
                                <small>Rp</small>
                                <span><?= number_format($harga_produk, 0, ',', '.') ?></span>
                            </div>
                            <span class="produk-terjual">Stok <?= (int) $value['stok'] ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<div class="container mt-4 mb-5 text-center">
    <a href="<?= base_url('produk') ?>" class="btn btn-pink-outline">Lihat Semua Produk</a>
</div>