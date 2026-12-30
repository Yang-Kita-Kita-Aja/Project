<?php
$nama_pelanggan = isset($pelanggan['nama_pelanggan']) ? trim($pelanggan['nama_pelanggan']) : '';
$email_pelanggan = isset($pelanggan['email']) ? trim($pelanggan['email']) : '';
$telp_pelanggan = !empty($pelanggan['telp_pelanggan']) ? $pelanggan['telp_pelanggan'] : '-';
$alamat_pelanggan = isset($pelanggan['alamat']) && $pelanggan['alamat'] !== '' ? $pelanggan['alamat'] : '-';
$kota_pelanggan = isset($pelanggan['kota']) && $pelanggan['kota'] !== '' ? $pelanggan['kota'] : '-';
$kode_pos_pelanggan = isset($pelanggan['kode_pos']) && $pelanggan['kode_pos'] !== '' ? $pelanggan['kode_pos'] : '-';
$provinsi_pelanggan = !empty($pelanggan['provinsi']) ? $pelanggan['provinsi'] : '-';

$inisial = 'P';
if ($nama_pelanggan !== '') {
    $inisial = strtoupper(function_exists('mb_substr') ? mb_substr($nama_pelanggan, 0, 1, 'UTF-8') : substr($nama_pelanggan, 0, 1));
}
?>

<style>
    .pink-hero {
        background: linear-gradient(135deg, var(--pink-soft, #fff2f6) 0%, #ffe6ef 100%);
        border: 1px solid var(--pink-border, #fad3e1);
        border-radius: 20px;
        padding: 2.25rem 1.5rem;
        margin-bottom: 2rem;
        text-align: center;
    }

    .pink-hero-title {
        color: var(--pink-dark-text, #3b1c28);
        font-weight: 700;
        font-size: 1.75rem;
        margin-bottom: 0.4rem;
    }

    .pink-hero .breadcrumb {
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .pink-hero .breadcrumb-item a {
        color: var(--pink-text, #b84a70);
        text-decoration: none;
        font-weight: 500;
    }

    .pink-hero .breadcrumb-item a:hover {
        text-decoration: underline;
    }

    .pink-hero .breadcrumb-item.active {
        color: #7d5c69;
    }

    .pink-hero .breadcrumb-item + .breadcrumb-item::before {
        color: #d68aa5;
    }

    .pink-profile-card {
        background-color: #ffffff;
        border: 1px solid var(--pink-border, #fad3e1);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(250, 158, 188, 0.2);
        overflow: hidden;
    }

    .pink-profile-header {
        background: linear-gradient(135deg, var(--pink-primary, #FA9EBC) 0%, #f5b4ca 100%);
        padding: 1.75rem 2rem;
        display: flex;
        align-items: center;
        gap: 1.15rem;
        flex-wrap: wrap;
    }

    .pink-avatar {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        background-color: #ffffff;
        color: var(--pink-text, #b84a70);
        font-size: 1.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 3px solid rgba(255, 255, 255, 0.85);
        box-shadow: 0 6px 16px rgba(59, 28, 40, 0.12);
        flex-shrink: 0;
    }

    .pink-profile-name {
        color: var(--pink-dark-text, #3b1c28);
        font-weight: 700;
        font-size: 1.35rem;
        margin-bottom: 0.15rem;
    }

    .pink-profile-email {
        color: #5c2b3d;
        font-size: 0.92rem;
        margin-bottom: 0;
    }

    .pink-info-item {
        background-color: var(--pink-bg-tint, #fff8fa);
        border: 1px solid var(--pink-border, #fad3e1);
        border-radius: 14px;
        padding: 0.95rem 1.1rem;
        display: flex;
        align-items: flex-start;
        gap: 0.85rem;
        height: 100%;
    }

    .pink-info-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background-color: #ffffff;
        border: 1px solid var(--pink-border, #fad3e1);
        color: var(--pink-text, #b84a70);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .pink-info-label {
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #9e7484;
        margin-bottom: 0.2rem;
    }

    .pink-info-value {
        font-size: 0.98rem;
        font-weight: 600;
        color: var(--pink-dark-text, #3b1c28);
        word-break: break-word;
    }

    .pink-profile-footer {
        background-color: var(--pink-soft, #fff2f6);
        border-top: 1px solid var(--pink-border, #fad3e1);
        padding: 1.15rem 2rem;
    }

    .pink-btn-primary {
        background-color: var(--pink-primary, #FA9EBC);
        border: 2px solid var(--pink-primary, #FA9EBC);
        color: var(--pink-dark-text, #3b1c28);
        font-weight: 700;
        border-radius: 999px;
        padding: 0.52rem 1.35rem;
        transition: all 0.2s ease;
    }

    .pink-btn-primary:hover,
    .pink-btn-primary:focus {
        background-color: var(--pink-hover, #f284a9);
        border-color: var(--pink-hover, #f284a9);
        color: var(--pink-dark-text, #3b1c28);
        box-shadow: 0 5px 14px rgba(250, 158, 188, 0.45);
    }

    .pink-btn-outline {
        background-color: #ffffff;
        border: 2px solid var(--pink-primary, #FA9EBC);
        color: var(--pink-text, #b84a70);
        font-weight: 600;
        border-radius: 999px;
        padding: 0.5rem 1.3rem;
        transition: all 0.2s ease;
    }

    .pink-btn-outline:hover,
    .pink-btn-outline:focus {
        background-color: #ffffff;
        border-color: var(--pink-hover, #f284a9);
        color: var(--pink-dark-text, #3b1c28);
        box-shadow: 0 4px 12px rgba(250, 158, 188, 0.25);
    }
</style>

<div class="container mb-5 mt-4">
    <div class="pink-hero">
        <h4 class="pink-hero-title">Profil Pelanggan</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Profil</li>
            </ol>
        </nav>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="pink-profile-card">
                <div class="pink-profile-header">
                    <div class="pink-avatar"><?= htmlspecialchars($inisial, ENT_QUOTES, 'UTF-8') ?></div>
                    <div>
                        <h5 class="pink-profile-name"><?= htmlspecialchars($nama_pelanggan !== '' ? $nama_pelanggan : 'Pelanggan', ENT_QUOTES, 'UTF-8') ?></h5>
                        <p class="pink-profile-email">
                            <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($email_pelanggan !== '' ? $email_pelanggan : '-', ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>

                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="color: #b84a70; letter-spacing: 0.02em;">
                        <i class="fas fa-id-card me-2"></i>Data Pelanggan
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="pink-info-item">
                                <span class="pink-info-icon"><i class="fas fa-user"></i></span>
                                <div>
                                    <div class="pink-info-label">Nama Lengkap</div>
                                    <div class="pink-info-value"><?= htmlspecialchars($nama_pelanggan !== '' ? $nama_pelanggan : '-', ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="pink-info-item">
                                <span class="pink-info-icon"><i class="fas fa-envelope"></i></span>
                                <div>
                                    <div class="pink-info-label">Alamat Email</div>
                                    <div class="pink-info-value"><?= htmlspecialchars($email_pelanggan !== '' ? $email_pelanggan : '-', ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="pink-info-item">
                                <span class="pink-info-icon"><i class="fas fa-phone"></i></span>
                                <div>
                                    <div class="pink-info-label">No. Telepon</div>
                                    <div class="pink-info-value"><?= htmlspecialchars($telp_pelanggan, ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="pink-info-item">
                                <span class="pink-info-icon"><i class="fas fa-mail-bulk"></i></span>
                                <div>
                                    <div class="pink-info-label">Kode Pos</div>
                                    <div class="pink-info-value"><?= htmlspecialchars($kode_pos_pelanggan, ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="pink-info-item">
                                <span class="pink-info-icon"><i class="fas fa-map-marker-alt"></i></span>
                                <div>
                                    <div class="pink-info-label">Alamat</div>
                                    <div class="pink-info-value"><?= htmlspecialchars($alamat_pelanggan, ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="pink-info-item">
                                <span class="pink-info-icon"><i class="fas fa-city"></i></span>
                                <div>
                                    <div class="pink-info-label">Kota</div>
                                    <div class="pink-info-value"><?= htmlspecialchars($kota_pelanggan, ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="pink-info-item">
                                <span class="pink-info-icon"><i class="fas fa-map"></i></span>
                                <div>
                                    <div class="pink-info-label">Provinsi</div>
                                    <div class="pink-info-value"><?= htmlspecialchars($provinsi_pelanggan, ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pink-profile-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a href="<?= base_url() ?>" class="btn pink-btn-outline">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Home
                    </a>
                    <a href="<?= base_url('pesanan') ?>" class="btn pink-btn-primary">
                        <i class="fas fa-receipt me-2"></i>Lihat Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>