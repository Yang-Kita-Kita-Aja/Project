<style>
.katalog-wrap{background:#fff8fa;border:1px solid #fad3e1;border-radius:18px;padding:1.25rem}
.katalog-card{height:100%;border:1px solid #fad3e1;border-radius:15px;overflow:hidden;box-shadow:0 5px 16px rgba(250,158,188,.13);transition:.25s;background:#fff}
.katalog-card:hover{transform:translateY(-5px);box-shadow:0 12px 24px rgba(250,158,188,.25)}
.katalog-img{height:220px;background:#fff2f6;display:flex;align-items:center;justify-content:center;overflow:hidden}
.katalog-img img{width:100%;height:100%;object-fit:contain}
.katalog-img .placeholder{color:#b84a70}
.katalog-card .card-body{display:flex;flex-direction:column}
</style>
<div class="container my-4">
  <div class="katalog-wrap mb-4">
    <h2 class="mb-1">Katalog Produk</h2>
    <p class="text-muted mb-3">Temukan aksesori favoritmu di Gemes.in.</p>
    <form action="<?= base_url('produk') ?>" method="get" class="row align-items-end">
      <div class="col-md-5 mb-2">
        <label for="q">Cari produk</label>
        <input id="q" name="q" class="form-control" value="<?= html_escape($keyword) ?>" placeholder="Nama atau deskripsi produk">
      </div>
      <div class="col-md-4 mb-2">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" class="form-control">
          <option value="0">Semua kategori</option>
          <?php foreach ($kategori_list as $kategori): ?>
            <option value="<?= (int) $kategori['id_kategori'] ?>" <?= $kategori_terpilih === (int) $kategori['id_kategori'] ? 'selected' : '' ?>><?= html_escape($kategori['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 mb-2 d-flex">
        <button class="btn btn-pink-solid mr-2" type="submit"><i class="fas fa-search mr-1"></i> Cari</button>
        <a class="btn btn-outline-secondary" href="<?= base_url('produk') ?>">Reset</a>
      </div>
    </form>
  </div>
  <div class="row">
    <?php if (empty($list_produk)): ?>
      <div class="col-12"><div class="alert alert-info">Produk tidak ditemukan. Coba kata kunci atau kategori lain.</div></div>
    <?php else: foreach ($list_produk as $produk): ?>
      <?php
        $gambar = $gambar_model->get_by_produk_id($produk['id_produk']);
        $nama_gambar = !empty($gambar[0]['nama_gambar']) ? $gambar[0]['nama_gambar'] : '';
        $path_gambar = FCPATH . 'uploads/produk/' . $nama_gambar;
        $gambar_tersedia = $nama_gambar !== '' && is_file($path_gambar);
      ?>
      <div class="col-6 col-md-4 col-lg-3 mb-4">
        <div class="katalog-card">
          <a class="katalog-img" href="<?= base_url('produk/' . (int) $produk['id_produk']) ?>">
            <?php if ($gambar_tersedia): ?>
              <img loading="lazy" src="<?= base_url('uploads/produk/' . rawurlencode($nama_gambar)) ?>" alt="<?= html_escape($produk['pd_nama']) ?>">
            <?php else: ?><span class="placeholder"><i class="fas fa-image fa-2x"></i></span><?php endif; ?>
          </a>
          <div class="card-body">
            <small class="text-muted"><?= html_escape(isset($produk['kt_nama']) ? $produk['kt_nama'] : 'Produk') ?></small>
            <a class="text-dark font-weight-bold mb-2" href="<?= base_url('produk/' . (int) $produk['id_produk']) ?>"><?= html_escape($produk['pd_nama']) ?></a>
            <div class="mt-auto text-danger font-weight-bold">Rp <?= number_format((float) $produk['harga'], 0, ',', '.') ?></div>
            <small class="text-muted">Stok: <?= (int) $produk['stok'] ?></small>
          </div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>
