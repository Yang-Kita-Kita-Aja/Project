<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= base_url('admin') ?>" class="brand-link">
        <span class="brand-mark"><i class="fas fa-store"></i></span>
        <span class="brand-text font-weight-bold">Gemes.in</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image"><span class="admin-avatar"><i class="fas fa-user"></i></span></div>
            <div class="info">
                <span class="d-block text-white"><?= html_escape($this->session->userdata('full_name') ?: 'Administrator') ?></span>
                <small class="text-muted">Administrator</small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?= base_url('admin') ?>" class="nav-link <?= ($this->uri->segment(1) === 'admin' && !$this->uri->segment(2)) ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-chart-pie"></i><p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">MANAJEMEN TOKO</li>
                <li class="nav-item <?= in_array($this->uri->segment(2), array('kategori', 'produk', 'ongkir2422500012'), TRUE) ? 'menu-open' : '' ?>">
                    <a href="#" class="nav-link <?= in_array($this->uri->segment(2), array('kategori', 'produk', 'ongkir2422500012'), TRUE) ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-layer-group"></i>
                        <p>Master <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="<?= base_url('admin/kategori') ?>" class="nav-link <?= $this->uri->segment(2) === 'kategori' ? 'active' : '' ?>"><i class="far fa-circle nav-icon"></i><p>Kategori</p></a></li>
                        <li class="nav-item"><a href="<?= base_url('admin/produk') ?>" class="nav-link <?= $this->uri->segment(2) === 'produk' ? 'active' : '' ?>"><i class="far fa-circle nav-icon"></i><p>Produk</p></a></li>
                        <li class="nav-item"><a href="<?= base_url('admin/ongkir2422500012') ?>" class="nav-link <?= $this->uri->segment(2) === 'ongkir2422500012' ? 'active' : '' ?>"><i class="far fa-circle nav-icon"></i><p>Ongkir</p></a></li>
                    </ul>
                </li>

                <li class="nav-header">TRANSAKSI</li>
                <li class="nav-item"><a href="<?= base_url('admin/pesanan') ?>" class="nav-link <?= $this->uri->segment(2) === 'pesanan' ? 'active' : '' ?>"><i class="nav-icon fas fa-shopping-bag"></i><p>Pesanan</p></a></li>
                <li class="nav-item"><a href="<?= base_url('admin/laporan') ?>" class="nav-link <?= $this->uri->segment(2) === 'laporan' ? 'active' : '' ?>"><i class="nav-icon fas fa-chart-line"></i><p>Laporan</p></a></li>

                <li class="nav-header">AKUN</li>
                <li class="nav-item"><a href="<?= base_url('admin/logout') ?>" class="nav-link"><i class="nav-icon fas fa-sign-out-alt"></i><p>Logout</p></a></li>
            </ul>
        </nav>
    </div>
</aside>
