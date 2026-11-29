<?php

session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../components/landing/layout.php";

require_login();


if (!isset($_SESSION['cart']))    { $_SESSION['cart'] = []; }
if (!isset($_SESSION['services'])) { $_SESSION['services'] = []; }


$product_subtotal  = 0;
$service_subtotal = 0;
$total_products    = 0;
$service_count   = 0;

$activeNav = 'cart';
page_start("Cart - Nexatech");
?>
<div class="page-wrap page-wrap-narrow">

    <section class="page-hero reveal" aria-labelledby="cart-title">
        <div class="page-hero-copy">
            <p class="page-eyebrow">Your Cart</p>
            <h1 id="cart-title" class="page-title">Cart belanja</h1>
            <p class="page-subtitle">Lengkapi orders product and services technicians You before melanjutkan ke checkout.</p>
            <div class="page-hero-actions">
                <a href="/PWL-SAS/mainpage.php#products" class="th-btn th-btn-outline th-btn-sm">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    Continue belanja
                </a>
            </div>
        </div>
        <span class="page-hero-icon" aria-hidden="true"><i data-lucide="shopping-cart"></i></span>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        
        <div class="lg:col-span-8 space-y-3.5">

            <?php
            
            foreach ($_SESSION['cart'] as $id => $count) {
                $id = (int)$id;
                $query  = mysqli_query($conn, "SELECT * FROM products WHERE product_id = $id");
                $products = mysqli_fetch_assoc($query);
                if (!$products) { continue; }

                $subtotal         = $products['price'] * $count;
                $product_subtotal += $subtotal;
                $total_products++;
            ?>
                <article class="cart-item">
                    <div class="cart-thumb">
                        <img src="<?php echo htmlspecialchars($products['url']); ?>" alt="<?php echo htmlspecialchars($products['product_name']); ?>">
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="th-badge th-badge-blue">Products</span>
                            <a href="../actions/cart.php?action=delete&type=product&id=<?php echo $id; ?>"
                               class="ml-auto inline-flex h-7 w-7 items-center justify-center rounded-full bg-slate-100 text-slate-400 transition-colors hover:bg-red-50 hover:text-red-600"
                               aria-label="Delete <?php echo htmlspecialchars($products['product_name']); ?>">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>

                        <h3 class="mt-1.5 text-[13px] font-extrabold text-slate-900"><?php echo htmlspecialchars($products['product_name']); ?></h3>
                        <p class="mt-0.5 truncate text-[10.5px] text-slate-500"><?php echo htmlspecialchars($products['description']); ?></p>

                        
                        <div class="qty-control">
                            <a href="../actions/cart.php?action=decrease&type=product&id=<?php echo $id; ?>" class="qty-btn" aria-label="Decrease count">&minus;</a>
                            <span class="min-w-4 text-center text-[11px] font-bold text-slate-900"><?php echo (int)$count; ?></span>
                            <a href="../actions/cart.php?action=add&type=product&id=<?php echo $id; ?>" class="qty-btn qty-plus" aria-label="Add count">+</a>
                        </div>
                    </div>

                    <div class="shrink-0 text-right">
                        <p class="text-[9.5px] font-medium uppercase tracking-wide text-slate-400">Subtotal</p>
                        <p class="mt-1 text-[13px] font-extrabold text-slate-900">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></p>
                    </div>
                </article>
            <?php } ?>

            <?php
            
            foreach ($_SESSION['services'] as $id => $count) {
                $id = (int)$id;
                $query   = mysqli_query($conn, "SELECT * FROM services WHERE service_id = $id");
                $services = mysqli_fetch_assoc($query);
                if (!$services) { continue; }

                $subtotal          = $services['base_price'] * $count;
                $service_subtotal += $subtotal;
                $service_count++;
            ?>
                <article class="cart-item">
                    <div class="cart-service-icon">
                        <i data-lucide="wrench" class="w-6 h-6"></i>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="th-badge th-badge-blue">Services</span>
                            <a href="../actions/cart.php?action=delete&type=services&id=<?php echo $id; ?>"
                               class="ml-auto inline-flex h-7 w-7 items-center justify-center rounded-full bg-slate-100 text-slate-400 transition-colors hover:bg-red-50 hover:text-red-600"
                               aria-label="Delete <?php echo htmlspecialchars($services['service_name']); ?>">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>

                        <h3 class="mt-1.5 text-[13px] font-extrabold text-slate-900"><?php echo htmlspecialchars($services['service_name']); ?></h3>
                        <p class="mt-0.5 text-[10.5px] leading-relaxed text-slate-500"><?php echo htmlspecialchars($services['description']); ?></p>

                        
                        <div class="qty-control">
                            <a href="../actions/cart.php?action=decrease&type=services&id=<?php echo $id; ?>" class="qty-btn" aria-label="Decrease count">&minus;</a>
                            <span class="min-w-4 text-center text-[11px] font-bold text-slate-900"><?php echo (int)$count; ?></span>
                            <a href="../actions/cart.php?action=add&type=services&id=<?php echo $id; ?>" class="qty-btn qty-plus" aria-label="Add count">+</a>
                        </div>
                    </div>

                    <div class="shrink-0 text-right">
                        <p class="text-[9.5px] font-medium uppercase tracking-wide text-slate-400">Subtotal</p>
                        <p class="mt-1 text-[13px] font-extrabold text-slate-900">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></p>
                    </div>
                </article>
            <?php } ?>

            <?php ?>
            <?php if ($total_products == 0 && $service_count == 0) { ?>
                <div class="empty-state">
                    <span class="empty-state-icon"><i data-lucide="shopping-bag" class="w-5 h-5"></i></span>
                    <h3 class="empty-state-title">Cart masih kosong</h3>
                    <p class="empty-state-copy">Let's, choose product atau services technicians that You butuhkan.</p>
                    <a href="../mainpage.php#products" class="th-btn th-btn-primary th-btn-sm mt-2">
                        Mulai belanja
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            <?php } ?>

            <?php
            
            $items = mysqli_query($conn, "SELECT * FROM services");
            if (mysqli_num_rows($items) > 0) {
            ?>
                <div class="th-card th-card-pad">
                    <div class="flex items-center justify-between gap-3 flex-wrap">
                        <div>
                            <h2 class="text-[12.5px] font-extrabold text-slate-900">Add services technicians</h2>
                            <p class="mt-0.5 text-[10.5px] text-slate-500">Services profesional directly dari technicians terverifikasi.</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <?php while ($s = mysqli_fetch_assoc($items)) { ?>
                                <a href="../actions/cart.php?action=add&type=services&id=<?php echo (int)$s['service_id']; ?>" class="th-btn th-btn-outline th-btn-sm">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    <?php echo htmlspecialchars($s['service_name']); ?>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        
        <aside class="lg:col-span-4 space-y-3.5 lg:sticky lg:top-24">
            <div class="th-card th-card-pad">
                <div class="th-card-head">
                    <div>
                        <h2 class="th-card-title">Ringkasan orders</h2>
                        <p class="th-card-sub"><?php echo $total_products; ?> product &bull; <?php echo $service_count; ?> services</p>
                    </div>
                    <span class="th-badge th-badge-blue"><?php echo $total_products + $service_count; ?> item</span>
                </div>

                <div class="summary-list">
                    <div class="summary-list-row">
                        <span>Subtotal product</span>
                        <strong>Rp <?php echo number_format($product_subtotal, 0, ',', '.'); ?></strong>
                    </div>
                    <div class="summary-list-row">
                        <span>Subtotal services</span>
                        <strong>Rp <?php echo number_format($service_subtotal, 0, ',', '.'); ?></strong>
                    </div>
                    <div class="summary-list-row">
                        <span>Biaya services</span>
                        <strong class="text-emerald-600">Free</strong>
                    </div>
                </div>

                <?php $total = $product_subtotal + $service_subtotal; ?>

                
                <div class="summary-total mt-3">
                    <span>Total</span>
                    <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                </div>

                <?php if ($total > 0) { ?>
                    
                    <a href="checkout.php" class="th-btn th-btn-primary th-btn-full mt-4">
                        Continue ke checkout
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                <?php } else { ?>
                    
                    <span class="th-btn th-btn-primary th-btn-full mt-4 is-disabled" aria-disabled="true">Continue ke checkout</span>
                <?php } ?>

                <a href="../mainpage.php#products" class="th-btn th-btn-outline th-btn-full mt-2">Continue belanja</a>

                <div class="mt-4 flex items-start gap-2 rounded-xl bg-slate-50 p-3 text-[10px] leading-relaxed text-slate-500">
                    <i data-lucide="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-600"></i>
                    <span>Payment secure, warranty official, and schedule technicians bisa diubah.</span>
                </div>
            </div>

            <div class="th-card th-card-pad">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <i data-lucide="headphones" class="w-4 h-4"></i>
                    </span>
                    <div>
                        <h3 class="text-[12px] font-extrabold text-slate-900">Butuh help?</h3>
                        <p class="mt-0.5 text-[10.5px] text-slate-500">Senin-Jumat, 09.00-18.00 WIB</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
<?php
page_end();
mysqli_close($conn);
?>
