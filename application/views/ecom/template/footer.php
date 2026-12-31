<footer class="footer-pink pt-5 pb-3">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="d-inline-flex align-items-center mb-3">
                    <span class="brand-icon-pink mr-2"><i class="fas fa-store"></i></span>
                    <span style="font-size:1.2rem;font-weight:700;color:#3b1c28">Gemes.in</span>
                </div>
                <p class="mb-3" style="font-size:.92rem;color:#6b525c">
                    Temukan aksesori pilihan untuk melengkapi gaya harianmu. Belanja lebih mudah dan nyaman bersama Gemes.in.
                </p>
                <div class="d-flex align-items-center" style="gap:9px;color:#b84a70" aria-label="Tema dan identitas Gemes.in">
                    <span class="footer-social-btn"><i class="fab fa-instagram"></i></span>
                    <span class="footer-social-btn"><i class="fab fa-facebook-f"></i></span>
                    <span class="footer-social-btn"><i class="fab fa-twitter"></i></span>
                </div>
                <small class="text-muted d-block mt-2">Ikon media sosial ditampilkan sebagai identitas visual; tautan akun belum dikonfigurasi.</small>
            </div>

            <div class="col-6 col-md-3 col-lg-2 mb-4">
                <h5>Navigasi</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="<?= base_url() ?>" class="nav-link p-0">Beranda</a></li>
                    <li class="nav-item mb-2"><a href="<?= base_url('produk') ?>" class="nav-link p-0">Semua Produk</a></li>
                    <li class="nav-item mb-2"><a href="<?= base_url('pesanan') ?>" class="nav-link p-0">Histori Pesanan</a></li>
                    <li class="nav-item mb-2"><a href="<?= base_url('profil') ?>" class="nav-link p-0">Profil</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3 col-lg-2 mb-4">
                <h5>Informasi</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="#cara-belanja" class="nav-link p-0">Cara Belanja</a></li>
                    <li class="nav-item mb-2"><a href="#cara-pembayaran" class="nav-link p-0">Pembayaran</a></li>
                    <li class="nav-item mb-2"><a href="#cara-pengiriman" class="nav-link p-0">Pengiriman</a></li>
                </ul>
            </div>

            <div class="col-md-6 col-lg-4 mb-4">
                <h5 class="font-weight-bold">Bantuan Belanja</h5>
                <p style="font-size:.9rem;color:#6b525c">Pilih produk, masukkan ke keranjang, lalu checkout. Unggah bukti pembayaran dari halaman pesanan dan pantau status verifikasinya di akunmu.</p>
                <a href="<?= base_url('produk') ?>" class="btn btn-pink-solid">Mulai Belanja</a>
            </div>
        </div>

        <div id="informasi-belanja" class="row pt-3 mt-2 footer-divider">
            <div class="col-md-4 mb-3" id="cara-belanja">
                <h6 class="font-weight-bold">Cara Belanja</h6>
                <p class="small mb-0" style="color:#6b525c">Pilih produk, tentukan jumlah, tambahkan ke keranjang, kemudian lanjutkan checkout.</p>
            </div>
            <div class="col-md-4 mb-3" id="cara-pembayaran">
                <h6 class="font-weight-bold">Pembayaran</h6>
                <p class="small mb-0" style="color:#6b525c">Unggah bukti pembayaran pada pesanan yang dibuat. Pembayaran menunggu konfirmasi administrator.</p>
            </div>
            <div class="col-md-4 mb-3" id="cara-pengiriman">
                <h6 class="font-weight-bold">Pengiriman</h6>
                <p class="small mb-0" style="color:#6b525c">Informasi ekspedisi dan nomor resi dapat dilihat di halaman Histori Pesanan setelah admin menginput pengiriman.</p>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 mt-2 footer-divider">
            <p class="mb-2 mb-sm-0" style="font-size:.88rem;color:#6b525c">&copy; <?= date('Y') ?> Gemes.in. Hak cipta dilindungi.</p>
            <p class="mb-0" style="font-size:.85rem;color:#b84a70">Crafted with <i class="fas fa-heart mx-1"></i> Soft Pink Theme</p>
        </div>
    </div>
</footer>

<script src="<?= base_url() ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
(function ($) {
    'use strict';
    $(function () {
        var $carousel = $('#gemesHeroCarousel');
        if (!$carousel.length) return;

        if (typeof $.fn.carousel === 'function') {
            $carousel.carousel({ interval: 5000, pause: 'hover', wrap: true, keyboard: true });
            $carousel.on('slid.bs.carousel', function () {
                var $items = $carousel.find('.carousel-item');
                var activeIndex = $items.index($items.filter('.active'));
                $carousel.find('.carousel-indicators [data-slide-to]')
                    .removeClass('active').removeAttr('aria-current')
                    .eq(activeIndex).addClass('active').attr('aria-current', 'true');
            });
        } else {
            console.error('Gemes.in carousel: Bootstrap 4 carousel plugin tidak ditemukan.');
        }
    });
})(window.jQuery);
</script>
<script src="<?= base_url() ?>assets/js/scripts.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/plugins/slick/slick.min.js"></script>
<script>
(function ($) {
    'use strict';
    $(function () {
        var $main = $('.product-slick');
        var $nav = $('.slider-nav');
        if (!$main.length || typeof $.fn.slick !== 'function' || $main.hasClass('slick-initialized')) return;

        var count = $main.children().length;
        if (count < 1) return;

        if ($nav.length && count > 1) {
            $main.slick({
                slidesToShow: 1, slidesToScroll: 1, arrows: true, fade: true,
                adaptiveHeight: true, asNavFor: '.slider-nav',
                prevArrow: '<button type="button" class="slick-prev" aria-label="Foto sebelumnya">‹</button>',
                nextArrow: '<button type="button" class="slick-next" aria-label="Foto berikutnya">›</button>'
            });
            $nav.slick({
                slidesToShow: Math.min(3, count), slidesToScroll: 1,
                asNavFor: '.product-slick', dots: false, centerMode: count > 2,
                focusOnSelect: true, arrows: false
            });
        } else {
            $main.slick({ slidesToShow: 1, slidesToScroll: 1, arrows: false, dots: false, adaptiveHeight: true });
        }
    });
})(window.jQuery);
</script>
</body>
</html>
