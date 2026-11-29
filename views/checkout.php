<?php

session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/auth.php";
require_once __DIR__ . "/../components/landing/layout.php";


require_login();


$checkoutError = $_SESSION["checkout_error"] ?? "";
unset($_SESSION["checkout_error"]);

if (!isset($_SESSION['cart']))    { $_SESSION['cart'] = []; }
if (!isset($_SESSION['services'])) { $_SESSION['services'] = []; }


if (count($_SESSION['cart']) == 0 && count($_SESSION['services']) == 0) {
    header("Location: cart.php");
    exit;
}

$subtotal    = 0;
$item_list = [];



foreach ($_SESSION['cart'] as $id => $count) {
    $id = (int)$id;
    $query  = mysqli_query($conn, "SELECT * FROM products WHERE product_id = $id");
    $products = mysqli_fetch_assoc($query);
    if (!$products) { continue; }

    $sub       = $products['price'] * $count;
    $subtotal += $sub;

    $item_list[] = [
        'name'      => $products['product_name'],
        'description' => $products['description'],
        'gambar'    => $products['url'],
        'qty'       => $count,
        'subtotal'  => $sub
    ];
}



foreach ($_SESSION['services'] as $id => $count) {
    $id = (int)$id;
    $query   = mysqli_query($conn, "SELECT * FROM services WHERE service_id = $id");
    $services = mysqli_fetch_assoc($query);
    if (!$services) { continue; }

    $sub       = $services['base_price'] * $count;
    $subtotal += $sub;

    $item_list[] = [
        'name'      => $services['service_name'],
        'description' => $services['description'],
        'gambar'    => '',
        'qty'       => $count,
        'subtotal'  => $sub
    ];
}

$total    = $subtotal;

$no_order = "TH-" . date("ymd");

$activeNav = 'cart';
page_start("Checkout - Nexatech");
?>

<div class="page-wrap page-wrap-narrow">

    <?php if ($checkoutError != "") { ?>
    
    <div class="th-alert th-alert-danger mb-4" role="alert">
        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
        <span><?php echo htmlspecialchars($checkoutError); ?></span>
    </div>
    <?php } ?>

    <section class="page-hero reveal" aria-labelledby="checkout-title">
        <div class="page-hero-copy">
            <p class="page-eyebrow">Secure Checkout</p>
            <h1 id="checkout-title" class="page-title">Selesaikan orders You</h1>
            <p class="page-subtitle">Periksa ringkasan belanja, choose method payment, lalu konfirmasi orders.</p>
            <div class="page-hero-actions">
                <span class="th-badge th-badge-blue"><i data-lucide="lock" class="w-3 h-3"></i> Payment secure</span>
                <span class="th-badge th-badge-green"><i data-lucide="shield-check" class="w-3 h-3"></i> Warranty official</span>
            </div>
        </div>
        <span class="page-hero-icon" aria-hidden="true"><i data-lucide="credit-card"></i></span>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        
        <section class="lg:col-span-7 th-card th-card-pad" aria-labelledby="items-title">
            <div class="th-card-head">
                <div>
                    <h2 id="items-title" class="th-card-title">Ringkasan belanja</h2>
                    <p class="th-card-sub">Products and services that will diproses.</p>
                </div>
                <span class="th-badge th-badge-blue"><?php echo count($item_list); ?> item</span>
            </div>

            <div class="divide-y divide-slate-100">
                <?php foreach ($item_list as $item) { ?>
                    <div class="flex items-center gap-3.5 py-3.5 first:pt-0 last:pb-0">
                        <?php if ($item['gambar'] != '') { ?>
                            
                            <div class="cart-thumb !h-16 !w-16">
                                <img src="<?php echo htmlspecialchars($item['gambar']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            </div>
                        <?php } else { ?>
                            
                            <div class="cart-service-icon !h-16 !w-16">
                                <i data-lucide="wrench" class="w-5 h-5"></i>
                            </div>
                        <?php } ?>

                        <div class="min-w-0 flex-1">
                            <h3 class="truncate text-[12.5px] font-extrabold text-slate-900"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="mt-0.5 truncate text-[10.5px] text-slate-500"><?php echo htmlspecialchars($item['description']); ?></p>
                            <span class="th-badge th-badge-slate mt-1.5">Qty <?php echo (int)$item['qty']; ?></span>
                        </div>

                        <p class="shrink-0 text-[12.5px] font-extrabold text-slate-900">
                            Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                        </p>
                    </div>
                <?php } ?>
            </div>

            <div class="mt-4 rounded-xl bg-slate-50 p-4">
                <div class="summary-list-row">
                    <span>Subtotal</span>
                    <strong>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></strong>
                </div>
                <div class="summary-list-row mt-2">
                    <span>Biaya services</span>
                    <strong class="text-emerald-600">Free</strong>
                </div>
                <div class="summary-total mt-3">
                    <span>Total</span>
                    <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                </div>
            </div>
        </section>

        
        
        <form action="../actions/payment.php" method="POST"
              class="lg:col-span-5 th-card th-card-pad lg:sticky lg:top-24">
            <input type="hidden" name="no_order" value="<?php echo htmlspecialchars($no_order); ?>">
            <input type="hidden" name="total" value="<?php echo (int)$total; ?>">

            <div class="th-card-head">
                <div>
                    <h2 class="th-card-title">Ringkasan orders</h2>
                    <p class="th-card-sub">Order #<?php echo htmlspecialchars($no_order); ?></p>
                </div>
                <span class="th-badge th-badge-green"><i data-lucide="shield-check" class="w-3 h-3"></i> Secure</span>
            </div>

            <div class="space-y-2.5">
                <?php foreach ($item_list as $item) { ?>
                    <div class="flex items-center gap-2.5">
                        <?php if ($item['gambar'] != '') { ?>
                            <div class="cart-thumb !h-10 !w-10 !rounded-lg">
                                <img src="<?php echo htmlspecialchars($item['gambar']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            </div>
                        <?php } else { ?>
                            
                            <div class="cart-service-icon !h-10 !w-10 !rounded-lg">
                                <i data-lucide="wrench" class="w-4 h-4"></i>
                            </div>
                        <?php } ?>

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[11px] font-bold text-slate-900"><?php echo htmlspecialchars($item['name']); ?></p>
                            <p class="text-[9.5px] text-slate-500">Qty <?php echo (int)$item['qty']; ?></p>
                        </div>

                        <p class="shrink-0 text-[10.5px] font-bold text-slate-900">
                            Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                        </p>
                    </div>
                <?php } ?>
            </div>

            <hr class="th-divider">

            <div class="summary-list">
                <div class="summary-list-row">
                    <span>Subtotal</span>
                    <strong>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></strong>
                </div>
            </div>

            <div class="mt-4">
                
                <label for="method" class="th-label">
                    <i data-lucide="wallet"></i>
                    Method payment
                </label>
                <select name="method" id="method" class="th-select">
                    
                    <option value="Kartu kredit">Kartu kredit</option>
                    <option value="Transfer bank">Transfer bank</option>
                    <option value="E-wallet">E-wallet</option>
                </select>
            </div>

            <div class="summary-total mt-4">
                <span>Total</span>
                <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
            </div>

            <button type="submit" class="th-btn th-btn-primary th-btn-full mt-4">
                <i data-lucide="lock" class="w-4 h-4"></i>
                Bayar sekarang
            </button>

            
            <a href="cart.php" class="th-btn th-btn-outline th-btn-full mt-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back ke cart
            </a>

            <div class="mt-4 flex items-start gap-2 rounded-xl bg-emerald-50 p-3 text-[10px] leading-relaxed text-slate-600">
                <i data-lucide="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600"></i>
                <span>Payment secure with encryption SSL and warranty product official.</span>
            </div>
        </form>
    </div>
</div>
<?php
page_end();
mysqli_close($conn);
?>
