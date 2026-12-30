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

    .pink-card {
        background-color: #ffffff;
        border: 1px solid var(--pink-border, #fad3e1);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(250, 158, 188, 0.2);
        overflow: hidden;
    }

    .pink-card-icon {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background-color: var(--pink-soft, #fff2f6);
        border: 1px solid var(--pink-border, #fad3e1);
        color: var(--pink-text, #b84a70);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 0.9rem;
    }

    .pink-input {
        border: 1.5px solid var(--pink-border, #fad3e1);
        border-radius: 12px;
        color: var(--pink-dark-text, #3b1c28);
        background-color: #fffdfd;
    }

    .pink-input:focus {
        border-color: var(--pink-primary, #FA9EBC);
        background-color: #ffffff;
        box-shadow: 0 0 0 0.22rem rgba(250, 158, 188, 0.28);
    }

    .form-floating > label {
        color: #8a6c77;
    }

    .pink-check:checked {
        background-color: var(--pink-primary, #FA9EBC);
        border-color: var(--pink-primary, #FA9EBC);
    }

    .pink-check:focus {
        border-color: var(--pink-primary, #FA9EBC);
        box-shadow: 0 0 0 0.2rem rgba(250, 158, 188, 0.28);
    }

    .pink-pass-toggle {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        z-index: 5;
        background: transparent;
        border: 0;
        color: var(--pink-text, #b84a70);
        padding: 0.35rem;
        cursor: pointer;
    }

    .pink-pass-toggle:hover {
        color: var(--pink-dark-text, #3b1c28);
    }

    .pink-btn-primary {
        background-color: var(--pink-primary, #FA9EBC);
        border: 2px solid var(--pink-primary, #FA9EBC);
        color: var(--pink-dark-text, #3b1c28);
        font-weight: 700;
        border-radius: 999px;
        padding: 0.7rem 1.5rem;
        transition: all 0.2s ease;
    }

    .pink-btn-primary:hover,
    .pink-btn-primary:focus {
        background-color: var(--pink-hover, #f284a9);
        border-color: var(--pink-hover, #f284a9);
        color: var(--pink-dark-text, #3b1c28);
        box-shadow: 0 6px 18px rgba(250, 158, 188, 0.45);
        transform: translateY(-1px);
    }

    .pink-btn-outline {
        background-color: #ffffff;
        border: 2px solid var(--pink-primary, #FA9EBC);
        color: var(--pink-text, #b84a70);
        font-weight: 600;
        border-radius: 999px;
        padding: 0.68rem 1.5rem;
        transition: all 0.2s ease;
    }

    .pink-btn-outline:hover,
    .pink-btn-outline:focus {
        background-color: var(--pink-soft, #fff2f6);
        border-color: var(--pink-primary, #FA9EBC);
        color: var(--pink-text, #b84a70);
    }

    .pink-divider {
        display: flex;
        align-items: center;
        text-align: center;
        color: #9e7e8a;
        font-size: 0.85rem;
        margin: 1.35rem 0;
    }

    .pink-divider::before,
    .pink-divider::after {
        content: "";
        flex: 1;
        border-bottom: 1px solid var(--pink-border, #fad3e1);
    }

    .pink-divider span {
        padding: 0 0.85rem;
    }
</style>

<div class="container mb-5 mt-4">
    <div class="pink-hero">
        <h4 class="pink-hero-title">Login</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Login</li>
            </ol>
        </nav>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <?php if ($this->session->flashdata('message')) : ?>
                <div class="mb-3">
                    <?= $this->session->flashdata('message') ?>
                </div>
            <?php endif; ?>

            <div class="pink-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="pink-card-icon">
                        <i class="fas fa-user-lock"></i>
                    </div>
                    <h5 class="fw-bold mb-1" style="color: #3b1c28;">Selamat Datang Kembali</h5>
                    <p class="mb-0" style="font-size: 0.9rem; color: #7d5c69;">Masuk untuk melanjutkan belanja dan melihat pesananmu.</p>
                </div>

                <main class="form-signin w-100 m-auto">
                    <form id="form_login" method="POST">
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control pink-input" id="email" name="email" placeholder="name@example.com" required>
                            <label for="email">Alamat Email</label>
                        </div>

                        <div class="position-relative mb-3">
                            <div class="form-floating">
                                <input type="password" class="form-control pink-input pe-5" name="password" id="password" placeholder="Password" required>
                                <label for="password">Password</label>
                            </div>
                            <button type="button" class="pink-pass-toggle" data-target="password" aria-label="Tampilkan password">
                                <span class="pass-show"><i class="fas fa-eye"></i></span>
                                <span class="pass-hide d-none"><i class="fas fa-eye-slash"></i></span>
                            </button>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input pink-check" type="checkbox" value="remember-me" id="remember_me">
                            <label class="form-check-label" for="remember_me" style="color: #5c434d; font-size: 0.92rem;">
                                Remember me
                            </label>
                        </div>

                        <button form="form_login" class="w-100 btn pink-btn-primary" type="submit">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>

                        <div class="pink-divider">
                            <span>Belum punya akun?</span>
                        </div>

                        <a href="<?= base_url('register') ?>" class="w-100 btn pink-btn-outline">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </a>
                    </form>
                </main>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var toggles = document.querySelectorAll('.pink-pass-toggle');
    for (var i = 0; i < toggles.length; i++) {
        toggles[i].addEventListener('click', function () {
            var input = document.getElementById(this.getAttribute('data-target'));
            if (!input) return;
            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            var showIcon = this.querySelector('.pass-show');
            var hideIcon = this.querySelector('.pass-hide');
            if (showIcon && hideIcon) {
                showIcon.classList.toggle('d-none', isPassword);
                hideIcon.classList.toggle('d-none', !isPassword);
            }
        });
    }
});
</script>