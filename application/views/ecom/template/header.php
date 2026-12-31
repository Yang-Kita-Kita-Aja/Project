<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Gemes.in | Toko Aksesoris</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/style.css" rel="stylesheet" /> -->
    <link href="<?= base_url() ?>assets/css/styles.css" rel="stylesheet" />
    <script src="<?= base_url() ?>assets/plugins/fontawesome/js/all.js" crossorigin="anonymous"></script>
    <script src="<?= base_url() ?>assets/plugins/jquery/jquery-1.11.0.min.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/plugins/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/plugins/slick/slick-theme.css" />

    <style>
        :root {
            --pink-primary: #FA9EBC;
            --pink-hover: #f284a9;
            --pink-border: #fad3e1;
            --pink-soft: #fff2f6;
            --pink-bg-tint: #fff8fa;
            --pink-text: #b84a70;
            --pink-dark-text: #3b1c28;
        }

        body {
            background-color: #fffdfd;
        }

        /* ===== Navbar ===== */
        .navbar-pink {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--pink-border);
            box-shadow: 0 4px 16px rgba(250, 158, 188, 0.14);
            padding: 0.7rem 0;
        }

        .navbar-pink .navbar-brand {
            font-weight: 700;
            color: var(--pink-dark-text);
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            letter-spacing: 0.2px;
        }

        .navbar-pink .navbar-brand:hover {
            color: var(--pink-text);
        }

        .brand-icon-pink {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background-color: var(--pink-primary);
            color: var(--pink-dark-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            box-shadow: 0 3px 10px rgba(250, 158, 188, 0.45);
        }

        .navbar-pink .nav-link {
            color: #4a3a40;
            font-weight: 500;
            padding: 0.45rem 0.9rem !important;
            border-radius: 999px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .navbar-pink .nav-link:hover,
        .navbar-pink .nav-link.active {
            color: var(--pink-text);
            background-color: var(--pink-soft);
        }

        .navbar-pink .dropdown-menu {
            border: 1px solid var(--pink-border);
            border-radius: 12px;
            box-shadow: 0 10px 24px rgba(250, 158, 188, 0.22);
            padding: 0.4rem;
        }

        .navbar-pink .dropdown-item {
            border-radius: 8px;
            color: #3d2c32;
            padding: 0.45rem 0.85rem;
        }

        .navbar-pink .dropdown-item:hover {
            background-color: var(--pink-soft);
            color: var(--pink-text);
        }

        .navbar-pink .navbar-toggler {
            border-color: var(--pink-border);
            color: var(--pink-text);
        }

        .navbar-pink .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(250, 158, 188, 0.35);
        }

        .search-pink-wrap {
            position: relative;
            min-width: 220px;
        }

        .search-pink-wrap .search-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: var(--pink-text);
            font-size: 0.85rem;
            pointer-events: none;
        }

        .search-pink-input {
            border: 1px solid var(--pink-border);
            border-radius: 999px;
            padding: 0.45rem 1rem 0.45rem 2.3rem;
            font-size: 0.9rem;
            background-color: var(--pink-bg-tint);
            color: var(--pink-dark-text);
        }

        .search-pink-input:focus {
            border-color: var(--pink-primary);
            background-color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(250, 158, 188, 0.28);
        }

        /* ===== Tombol Tema Soft Pink ===== */
        .btn-pink-solid {
            background-color: var(--pink-primary);
            border: 1.5px solid var(--pink-primary);
            color: var(--pink-dark-text);
            font-weight: 600;
            border-radius: 999px;
            padding: 0.42rem 1.05rem;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }

        .btn-pink-solid:hover,
        .btn-pink-solid:focus {
            background-color: var(--pink-hover);
            border-color: var(--pink-hover);
            color: var(--pink-dark-text);
            box-shadow: 0 4px 12px rgba(250, 158, 188, 0.45);
        }

        .btn-pink-nav {
            border: 1.5px solid var(--pink-border);
            background-color: #ffffff;
            color: var(--pink-text);
            font-weight: 600;
            border-radius: 999px;
            padding: 0.42rem 0.95rem;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }

        .btn-pink-nav:hover,
        .btn-pink-nav:focus {
            background-color: var(--pink-soft);
            border-color: var(--pink-primary);
            color: var(--pink-text);
        }

        .btn-pink-logout {
            background-color: #ffe3eb;
            border: 1.5px solid #f7bccd;
            color: #9e2a4e;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.42rem 0.95rem;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }

        .btn-pink-logout:hover {
            background-color: #d9486b;
            border-color: #d9486b;
            color: #ffffff;
        }

        /* ===== Carousel ===== */
        .carousel-pink-wrap {
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--pink-border);
            box-shadow: 0 10px 28px rgba(250, 158, 188, 0.22);
        }

        .carousel-pink-wrap .carousel-item {
            position: relative;
            height: 400px;
            background-color: var(--pink-soft);
        }

        .carousel-pink-wrap .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .carousel-pink-wrap .carousel-item::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to top,
                rgba(59, 28, 40, 0.68) 0%,
                rgba(59, 28, 40, 0.18) 45%,
                rgba(59, 28, 40, 0) 100%
            );
            pointer-events: none;
        }

        .carousel-pink-wrap .carousel-caption {
            z-index: 2;
            bottom: 2.2rem;
            left: 50%;
            right: auto;
            transform: translateX(-50%);
            width: min(82%, 520px);
            background: rgba(59, 28, 40, 0.42);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(250, 158, 188, 0.35);
            border-radius: 16px;
            padding: 1rem 1.4rem;
        }

        .carousel-pink-badge {
            display: inline-block;
            background-color: var(--pink-primary);
            color: var(--pink-dark-text);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
            margin-bottom: 0.45rem;
        }

        .carousel-pink-wrap .carousel-caption h5 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: #ffffff;
        }

        .carousel-pink-wrap .carousel-caption p {
            margin-bottom: 0;
            font-size: 0.94rem;
            color: #fff2f6;
        }

        .carousel-pink-wrap .carousel-indicators {
            margin-bottom: 0.85rem;
            z-index: 3;
        }

        .carousel-pink-wrap .carousel-indicators [data-slide-to] {
            width: 10px;
            height: 6px;
            border-radius: 999px;
            border: 0;
            background-color: rgba(255, 255, 255, 0.6);
            transition: width 0.25s ease, background-color 0.25s ease;
        }

        .carousel-pink-wrap .carousel-indicators .active {
            width: 28px;
            background-color: var(--pink-primary);
        }

        .carousel-pink-wrap .carousel-control-prev,
        .carousel-pink-wrap .carousel-control-next {
            width: 10%;
            z-index: 3;
            opacity: 1;
        }

        .carousel-pink-ctrl {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(59, 28, 40, 0.42);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.35);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .carousel-pink-wrap .carousel-control-prev:hover .carousel-pink-ctrl,
        .carousel-pink-wrap .carousel-control-next:hover .carousel-pink-ctrl {
            background: rgba(184, 74, 112, 0.88);
            transform: scale(1.06);
        }

        .carousel-pink-ctrl .carousel-control-prev-icon,
        .carousel-pink-ctrl .carousel-control-next-icon {
            width: 1.15rem;
            height: 1.15rem;
        }

        @media (max-width: 767.98px) {
            .carousel-pink-wrap .carousel-item {
                height: 250px;
            }
            .carousel-pink-wrap .carousel-control-prev,
            .carousel-pink-wrap .carousel-control-next {
                width: 14%;
            }
        }

        /* ===== Footer ===== */
        .footer-pink {
            background: linear-gradient(180deg, var(--pink-soft) 0%, #ffe6ef 100%);
            border-top: 2px solid var(--pink-border);
            color: #4a3a40;
            margin-top: 3rem;
        }

        .footer-pink h5 {
            color: var(--pink-dark-text);
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .footer-pink .nav-link {
            color: #6b525c !important;
            font-size: 0.92rem;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .footer-pink .nav-link:hover {
            color: var(--pink-text) !important;
            transform: translateX(3px);
        }

        .footer-newsletter-input {
            border: 1.5px solid var(--pink-border);
            border-radius: 999px;
            padding: 0.5rem 1rem;
            background-color: #ffffff;
            color: var(--pink-dark-text);
        }

        .footer-newsletter-input:focus {
            border-color: var(--pink-primary);
            box-shadow: 0 0 0 0.2rem rgba(250, 158, 188, 0.28);
        }

        .footer-social-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #ffffff;
            border: 1px solid var(--pink-border);
            color: var(--pink-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .footer-social-btn:hover {
            background-color: var(--pink-primary);
            border-color: var(--pink-primary);
            color: var(--pink-dark-text);
            transform: translateY(-2px);
        }

        .footer-divider {
            border-top: 1px solid #f5c6d6;
        }

        /* Carousel interaction & motion refinement (Bootstrap 4.6.1) */
        .carousel-pink-wrap .carousel-item {
            backface-visibility: hidden;
        }
        .carousel-pink-wrap.carousel-fade .carousel-item {
            opacity: 0;
            transition: opacity .85s ease-in-out;
            transform: none !important;
        }
        .carousel-pink-wrap.carousel-fade .carousel-item.active,
        .carousel-pink-wrap.carousel-fade .carousel-item-next.carousel-item-left,
        .carousel-pink-wrap.carousel-fade .carousel-item-prev.carousel-item-right {
            opacity: 1;
        }
        .carousel-pink-wrap.carousel-fade .active.carousel-item-left,
        .carousel-pink-wrap.carousel-fade .active.carousel-item-right {
            opacity: 0;
        }
        .carousel-pink-wrap .carousel-item img {
            transform: scale(1.045);
            transition: transform 5.2s ease;
            will-change: transform;
        }
        .carousel-pink-wrap .carousel-item.active img {
            transform: scale(1);
        }
        .carousel-pink-wrap .carousel-caption {
            opacity: 0;
            transform: translate(-50%, 14px);
            transition: opacity .65s ease .12s, transform .65s ease .12s;
        }
        .carousel-pink-wrap .carousel-item.active .carousel-caption {
            opacity: 1;
            transform: translate(-50%, 0);
        }
        .carousel-pink-wrap .carousel-indicators [data-slide-to] {
            cursor: pointer;
            padding: 0;
            margin-left: 4px;
            margin-right: 4px;
            border: 0;
            outline: none;
        }
        .carousel-pink-wrap .carousel-control-prev,
        .carousel-pink-wrap .carousel-control-next {
            cursor: pointer;
        }
        .carousel-pink-wrap .carousel-control-prev:focus .carousel-pink-ctrl,
        .carousel-pink-wrap .carousel-control-next:focus .carousel-pink-ctrl {
            outline: 3px solid rgba(250, 158, 188, .65);
            outline-offset: 3px;
        }
        @media (prefers-reduced-motion: reduce) {
            .carousel-pink-wrap.carousel-fade .carousel-item,
            .carousel-pink-wrap .carousel-item img,
            .carousel-pink-wrap .carousel-caption,
            .carousel-pink-wrap .carousel-pink-ctrl {
                transition: none !important;
            }
        }

    </style>
</head>

<body class="sb-nav-fixed">

    <nav class="navbar navbar-expand-lg navbar-light navbar-pink sticky-top mb-3" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <span class="brand-icon-pink">
                    <i class="fas fa-store"></i>
                </span>
                <span>Gemes.in</span>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample07" aria-controls="navbarsExample07" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarsExample07">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">Kategori</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= base_url('produk') ?>">Semua Produk</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('produk?kategori=5') ?>">Aksesoris Wanita</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('produk?kategori=6') ?>">Aksesoris Pria</a></li>
                        </ul>
                    </li>
                </ul>

                <form action="<?= base_url('produk') ?>" method="get" role="search" class="me-lg-3 mb-2 mb-lg-0 search-pink-wrap">
                    <i class="fas fa-search search-icon"></i>
                    <input class="form-control search-pink-input" type="search" name="q" value="<?= html_escape(isset($keyword) ? $keyword : '') ?>" placeholder="Cari produk..." aria-label="Cari produk">
                </form>

                <?php if ($this->session->has_userdata('pelanggan_login')) : ?>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= base_url('profil') ?>" class="btn btn-pink-nav">
                            <i class="fas fa-user me-1"></i>Profil
                        </a>
                        <a href="<?= base_url('pesanan') ?>" class="btn btn-pink-nav">
                            <i class="fas fa-receipt me-1"></i>Pesanan
                        </a>
                        <a href="<?= base_url('keranjang') ?>" class="btn btn-pink-solid">
                            <i class="fas fa-shopping-cart me-1"></i>Keranjang
                        </a>
                        <a href="<?= base_url('logout') ?>" class="btn btn-pink-logout">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </div>
                <?php else : ?>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= base_url('login') ?>" class="btn btn-pink-nav">Login</a>
                        <a href="<?= base_url('register') ?>" class="btn btn-pink-solid">Register</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>