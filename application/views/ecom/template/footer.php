<footer class="footer-pink pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 mb-2">
                <div class="d-inline-flex align-items-center gap-2 mb-3">
                    <span class="brand-icon-pink">
                        <i class="fas fa-store"></i>
                    </span>
                    <span style="font-size: 1.2rem; font-weight: 700; color: #3b1c28;">Title</span>
                </div>
                <p class="mb-3" style="font-size: 0.92rem; color: #6b525c;">
                    Temukan berbagai pilihan produk terbaik dan aksesoris favorit untuk melengkapi gayamu setiap hari.
                </p>
                <div class="d-flex gap-2">
                    <a class="footer-social-btn" href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a class="footer-social-btn" href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a class="footer-social-btn" href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2 mb-2">
                <h5>Navigasi</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="<?= base_url() ?>" class="nav-link p-0">Home</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0">Produk</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0">Kategori</a></li>
                    <li class="nav-item mb-2"><a href="<?= base_url('pesanan') ?>" class="nav-link p-0">Pesanan</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3 col-lg-2 mb-2">
                <h5>Bantuan</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0">Tentang Kami</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0">FAQs</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0">Kebijakan Privasi</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="col-md-6 col-lg-4 mb-2">
                <form>
                    <h5>Subscribe to our newsletter</h5>
                    <p style="font-size: 0.9rem; color: #6b525c;">Dapatkan info koleksi terbaru dan promo menarik setiap bulannya.</p>
                    <div class="d-flex flex-column flex-sm-row w-100 gap-2">
                        <label for="newsletter1" class="visually-hidden">Email address</label>
                        <input id="newsletter1" type="email" class="form-control footer-newsletter-input" placeholder="Alamat email kamu">
                        <button class="btn btn-pink-solid flex-shrink-0" type="button">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 mt-4 footer-divider">
            <p class="mb-2 mb-sm-0" style="font-size: 0.88rem; color: #6b525c;">
                © <?= date('Y') ?> Company, Inc. All rights reserved.
            </p>
            <p class="mb-0" style="font-size: 0.85rem; color: #b84a70;">
                Crafted with <i class="fas fa-heart mx-1"></i> Soft Pink Theme
            </p>
        </div>
    </div>
</footer>

<script src="<?= base_url() ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="<?= base_url() ?>assets/js/scripts.js"></script>
<script type="text/javascript" src="<?= base_url() ?>assets/plugins/slick/slick.min.js"></script>

</body>

</html>