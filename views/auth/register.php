<?php

session_start();
require_once __DIR__ . "/../../components/landing/layout.php";


$message = $_SESSION["auth_message"] ?? "";
unset($_SESSION["auth_message"]);


$activeNav = '';
page_start("Register - Nexatech");
?>
<div class="auth-shell">
    <div class="auth-card">
        <aside class="auth-visual">
            <div class="auth-visual-content">
                <span class="auth-visual-badge">
                    <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                    Join Nexatech
                </span>
                <h1 class="auth-visual-title">Mulai perjalanan teknologi You bersama Nexatech.</h1>
                <p class="auth-visual-copy">
                    Buat account gratis for berbelanja, menyimpan history orders, and memesan technicians kapan saja.
                </p>

                <div class="auth-benefits">
                    <div class="auth-benefit">
                        <span class="auth-benefit-icon"><i data-lucide="gift" class="w-4 h-4"></i></span>
                        Promo and penawaran spesial
                    </div>
                    <div class="auth-benefit">
                        <span class="auth-benefit-icon"><i data-lucide="history" class="w-4 h-4"></i></span>
                        History orders tersimpan
                    </div>
                    <div class="auth-benefit">
                        <span class="auth-benefit-icon"><i data-lucide="headphones" class="w-4 h-4"></i></span>
                        Help customers 24/7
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

                <h2 class="auth-title">Buat account new</h2>
                <p class="auth-subtitle">Register gratis and mulai gunakan all services Nexatech.</p>

                <?php ?>
                <?php if ($message != "") { ?>
                    <div class="th-alert th-alert-danger mb-4" role="alert">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span><?php echo htmlspecialchars($message); ?></span>
                    </div>
                <?php } ?>

                
                <form action="/PWL-SAS/actions/register.php" method="POST" class="space-y-3.5">
                    <div>
                        <label for="name" class="th-label"><i data-lucide="user-round"></i> Name full</label>
                        <input type="text" id="name" name="name" required placeholder="Name kamu"
                               class="th-input" autocomplete="name">
                    </div>

                    <div>
                        <label for="email" class="th-label"><i data-lucide="mail"></i> Email</label>
                        <input type="email" id="email" name="email" required placeholder="name@email.com"
                               class="th-input" autocomplete="email">
                    </div>

                    <div>
                        <label for="password" class="th-label"><i data-lucide="key-round"></i> Password</label>
                        <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter"
                               class="th-input" autocomplete="new-password">
                    </div>

                    <button type="submit" class="th-btn th-btn-primary th-btn-full !mt-4">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        Register
                    </button>
                </form>

                <p class="auth-switch">Sudah punya account? <a href="/PWL-SAS/views/auth/login.php">Sign in in sini</a></p>
                <a href="/PWL-SAS/mainpage.php" class="auth-back">Back ke home</a>
            </div>
        </section>
    </div>
</div>
<?php page_end(); ?>
