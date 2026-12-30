<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2 align-items-center">
				<div class="col-sm-6">
					<h1 class="m-0 text-dark font-weight-bold">
						<i class="fas fa-shipping-fast mr-2 text-primary"></i> Data Pengiriman
					</h1>
				</div><!-- /.col -->
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
						<li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Home</a></li>
						<li class="breadcrumb-item"><a href="<?= base_url('admin/pesanan') ?>">Pesanan</a></li>
						<li class="breadcrumb-item active">Data Pengiriman</li>
					</ol>
				</div><!-- /.col -->
			</div><!-- /.row -->
		</div><!-- /.container-fluid -->
	</div><!-- /.content-header -->

	<!-- Main content -->
	<div class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12">
					<div class="card">
						<div class="card-body">
							<h3 class="card-title font-weight-bold" style="font-size: 1.5rem;">
								<i class="fas fa-truck mr-2 text-primary"></i>Detail Pesanan & Pengiriman
							</h3>
							<div class="clearfix"></div>
							<br>

							<?php
							$bagian_alamat = array();
							if (!empty($pesanan['alamat'])) {
								$bagian_alamat[] = $pesanan['alamat'];
							}
							if (!empty($pesanan['kota'])) {
								$bagian_alamat[] = $pesanan['kota'];
							}
							$alamat_lengkap = !empty($bagian_alamat) ? implode(', ', $bagian_alamat) : '-';
							?>

							<p><strong>Tanggal Pesanan:</strong> <?= htmlspecialchars(isset($pesanan['tanggal_pesanan']) ? $pesanan['tanggal_pesanan'] : '-', ENT_QUOTES, 'UTF-8') ?></p>
							<p><strong>Pelanggan:</strong> <?= htmlspecialchars(isset($pesanan['nama_pelanggan']) ? $pesanan['nama_pelanggan'] : '-', ENT_QUOTES, 'UTF-8') ?></p>
							<p><strong>Alamat:</strong> <?= htmlspecialchars($alamat_lengkap, ENT_QUOTES, 'UTF-8') ?></p>

							<hr>

							<?php if (!empty($pengiriman)) : ?>
								<p><strong>Tanggal Kirim:</strong> <?= htmlspecialchars(isset($pengiriman['tanggal_kirim']) ? $pengiriman['tanggal_kirim'] : '-', ENT_QUOTES, 'UTF-8') ?></p>
								<p><strong>Ekspedisi:</strong> <?= htmlspecialchars(isset($pengiriman['ekspedisi']) ? $pengiriman['ekspedisi'] : '-', ENT_QUOTES, 'UTF-8') ?></p>
								<p><strong>No Resi:</strong> <?= htmlspecialchars(isset($pengiriman['no_resi']) ? $pengiriman['no_resi'] : '-', ENT_QUOTES, 'UTF-8') ?></p>
							<?php else : ?>
								<div class="alert alert-info">Belum ada data pengiriman.</div>
							<?php endif; ?>

							<div class="mt-3">
								<a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">
									<i class="fas fa-arrow-left mr-1"></i> Kembali
								</a>
								<?php if (!empty($pesanan['id_pesanan'])) : ?>
									<a href="<?= base_url('admin/pesanan/input-kirim/' . $pesanan['id_pesanan']) ?>" class="btn btn-primary">
										<i class="fas fa-edit mr-1"></i> Input Pengiriman
									</a>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
				<!-- /.col-lg-12 -->
			</div>
			<!-- /.row -->
		</div><!-- /.container-fluid -->
	</div>
	<!-- /.content -->
</div>
<!-- /.content-wrapper -->