<?php

session_start();
require_once __DIR__ . "/../../components/landing/layout.php";


$message = $_SESSION["auth_message"] ?? "";
unset($_SESSION["auth_message"]);


$activeNav = '';
page_start("Sign in - Nexatech");
?>
<div class="auth-shell">
    <div class="auth-card">
        <aside class="auth-visual">
            <div class="auth-visual-content">
                <span class="auth-visual-badge">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    Nexatech Account
                </span>
                <h1 class="auth-visual-title">Satu account for all needs teknologi.</h1>
                <p class="auth-visual-copy">
                    Belanja product, pantau orders, and order technicians with experience that lebih cepat and secure.
                </p>

                <div class="auth-benefits">
                    <div class="auth-benefit">
                        <span class="auth-benefit-icon"><i data-lucide="shopping-bag" class="w-4 h-4"></i></span>
                        Belanja product teknologi options
                    </div>
                    <div class="auth-benefit">
                        <span class="auth-benefit-icon"><i data-lucide="wrench" class="w-4 h-4"></i></span>
                        Booking technicians terverifikasi
                    </div>
                    <div class="auth-benefit">
                        <span class="auth-benefit-icon"><i data-lucide="package-check" class="w-4 h-4"></i></span>
                        Pantau orders in satu tempat
                    </div>
                </div>
            </div>

            <div class="auth-visual-footer">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                Nexatech 2.0 &mdash; teknologi for ide besarmu.
            </div>
        </aside>

        <section class="auth-form">
            <div class="auth-form-inner">
                <div class="auth-brand">
                    <img src="/PWL-SAS/assets/img/logo.svg" alt="" class="brand-logo" width="34" height="31">
                    <span class="brand-text">Nexatech<span>.</span></span>
                </div>

                <h2 class="auth-title">Selamat datang back</h2>
                <p class="auth-subtitle">Sign in for melanjutkan belanja and mengelola orders You.</p>

                <?php ?>
                <?php if ($message != "") { ?>
                    <div class="th-alert th-alert-danger mb-4" role="alert">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span><?php echo htmlspecialchars($message); ?></span>
                    </div>
                <?php } ?>

                
                <form action="/PWL-SAS/actions/login.php" method="POST" class="space-y-3.5">
                    <input type="hidden" name="origin" value="user">

                    <div>
                        <label for="email" class="th-label"><i data-lucide="mail"></i> Email</label>
                        <input type="email" id="email" name="email" required placeholder="name@email.com"
                               class="th-input" autocomplete="email">
                    </div>

                    <div>
                        <label for="password" class="th-label"><i data-lucide="key-round"></i> Password</label>
                        <input type="password" id="password" name="password" required placeholder="Enter password"
                               class="th-input" autocomplete="current-password">
                    </div>

                    <button type="submit" class="th-btn th-btn-primary th-btn-full !mt-4">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        Sign in
                    </button>
                </form>

                <p class="auth-switch">Not yet punya account? <a href="/PWL-SAS/views/auth/register.php">Register sekarang</a></p>
                <a href="/PWL-SAS/mainpage.php" class="auth-back">Back ke home</a>
            </div>
        </section>
    </div>
</div>
<?php page_end(); ?>
