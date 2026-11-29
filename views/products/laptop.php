<?php

session_start();
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../repositories/ratings.php";
require_once __DIR__ . "/../../components/landing/layout.php";

$id = (int)($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: /PWL-SAS/mainpage.php");
    exit;
}


$stmt = mysqli_prepare($conn, "SELECT products.*, categories.category_name, categories.image,
                                      brands.brand_name, brands.brand_slug
                               FROM products
                               LEFT JOIN categories ON products.category_id = categories.category_id
                               LEFT JOIN brands ON products.brand_id = brands.brand_id
                               WHERE products.product_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);


if (!$row) {
    header("Location: /PWL-SAS/mainpage.php");
    exit;
}


$summary = get_rating_summary($conn, $id);
$reviews = get_product_reviews($conn, $id);
$my_rating = null;
if (isset($_SESSION["user_id"])) {
    $my_rating = get_user_rating($conn, $id, $_SESSION["user_id"]);
}


$average = $summary["average_rating"] ? round((float)$summary["average_rating"], 1) : 0;
$rating_count = (int)$summary["count"];


$message = $_SESSION["rating_pesan"] ?? "";
$status = $_SESSION["rating_status"] ?? "ok";
unset($_SESSION["rating_pesan"]);
unset($_SESSION["rating_status"]);

$activeNav = 'products';
page_start("Details Products - " . $row["product_name"]);
?>

<div class="page-wrap page-wrap-narrow">

    <nav class="mb-3 flex flex-wrap items-center gap-1.5 text-[10.5px] text-slate-500" aria-label="Breadcrumb">
        
        <a href="/PWL-SAS/mainpage.php" class="font-semibold text-slate-500 hover:text-brand-600">Homepage</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="/PWL-SAS/pages/categories/index.php" class="font-semibold text-slate-500 hover:text-brand-600">Products</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <?php if (!empty($row["category_name"])) { ?>
            
            <a href="/PWL-SAS/pages/categories/index.php?category=<?php echo (int)$row["category_id"]; ?>" class="font-semibold text-slate-500 hover:text-brand-600">
                <?php echo htmlspecialchars($row["category_name"]); ?>
            </a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <?php } ?>
        <span class="truncate font-bold text-slate-700"><?php echo htmlspecialchars($row["product_name"]); ?></span>
    </nav>

    <section class="page-hero reveal" aria-labelledby="product-title">
        <div class="page-hero-copy">
            <p class="page-eyebrow">Product Details</p>
            <h1 id="product-title" class="page-title"><?php echo htmlspecialchars($row["product_name"]); ?></h1>
            <p class="page-subtitle">View informasi product, rating, and reviews buyer before membeli.</p>
            <div class="page-hero-actions">
                <a href="/PWL-SAS/mainpage.php#products" class="th-btn th-btn-outline th-btn-sm">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    Back
                </a>
                <?php if (!empty($row["brand_name"])) { ?>
                    
                    <span class="th-badge th-badge-blue">
                        <i data-lucide="award" class="w-3 h-3"></i>
                        <?php echo htmlspecialchars($row["brand_name"]); ?>
                    </span>
                <?php } ?>
                <a href="/PWL-SAS/views/cart.php" class="th-btn th-btn-ghost th-btn-sm">
                    <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                    View cart
                </a>
            </div>
        </div>
        <span class="page-hero-icon" aria-hidden="true"><i data-lucide="package"></i></span>
    </section>

    
    <section class="th-card p-4 sm:p-5">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            <div class="relative lg:col-span-6">
                <div class="relative overflow-hidden rounded-2xl bg-slate-100">
                    <img src="<?php echo htmlspecialchars($row["url"]); ?>"
                         alt="<?php echo htmlspecialchars($row["product_name"]); ?>"
                         class="h-[330px] w-full object-cover sm:h-[410px]">

                    <div class="absolute left-4 top-4 flex flex-wrap gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/60 bg-white/90 px-3 py-1.5 text-[10px] font-bold text-slate-800 shadow-sm backdrop-blur-md">
                            <i data-lucide="headphones" class="w-3.5 h-3.5 text-brand-600"></i>
                            Services 24/7
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/60 bg-white/90 px-3 py-1.5 text-[10px] font-bold text-slate-800 shadow-sm backdrop-blur-md">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i>
                            Warranty official
                        </span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <?php if (!empty($row["badge"])) { ?>
                    
                    <span class="th-badge th-badge-blue mb-3">
                        <i data-lucide="sparkles" class="w-3 h-3"></i>
                        <?php echo htmlspecialchars($row["badge"]); ?>
                    </span>
                <?php } ?>

                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    <?php echo htmlspecialchars($row["product_name"]); ?>
                </h2>

                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <div class="flex items-center gap-0.5">
                        <?php ?>
                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                            <i data-lucide="star" class="w-4 h-4 <?php echo $i <= round($average) ? "text-amber-400 fill-amber-400" : "text-slate-300"; ?>"></i>
                        <?php } ?>
                    </div>
                    <span class="text-[11px] font-extrabold text-slate-800"><?php echo number_format($average, 1, ",", "."); ?></span>
                    <span class="text-[11px] text-slate-500">(<?php echo $rating_count; ?> reviews)</span>
                    <a href="#reviews" class="text-[11px] font-bold text-brand-600 hover:underline">View reviews</a>
                </div>

                <p class="mt-4 text-[12px] leading-relaxed text-slate-500">
                    <?php echo htmlspecialchars($row["description"]); ?>
                </p>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                    <div>
                        <p class="text-[9.5px] font-semibold uppercase tracking-wide text-slate-400">Price</p>
                        <p class="mt-0.5 text-2xl font-extrabold tracking-tight text-slate-900">
                            Rp <?php echo number_format($row["price"], 0, ",", "."); ?>
                        </p>
                    </div>
                    <span class="th-badge th-badge-green">
                        <i data-lucide="check-circle-2" class="w-3 h-3"></i>
                        Stock available
                    </span>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    
                    <a href="/PWL-SAS/actions/cart.php?action=add&type=product&id=<?php echo (int)$row["product_id"]; ?>"
                       class="th-btn th-btn-primary th-btn-full">
                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                        Add ke cart
                    </a>
                    <a href="/PWL-SAS/pages/technician/" class="th-btn th-btn-outline th-btn-full">
                        <i data-lucide="wrench" class="w-4 h-4"></i>
                        Order technicians
                    </a>
                </div>

                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <a href="/PWL-SAS/views/checkout.php" class="th-btn th-btn-dark th-btn-full">
                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                        Checkout
                    </a>
                    <a href="/PWL-SAS/views/cart.php" class="th-btn th-btn-ghost th-btn-full">
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                        View cart
                    </a>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-100 pt-4">
                    <div class="text-center">
                        <i data-lucide="truck" class="mx-auto h-4 w-4 text-brand-600"></i>
                        <p class="mt-1 text-[9.5px] font-semibold text-slate-500">Shipping cepat</p>
                    </div>
                    <div class="text-center">
                        <i data-lucide="shield-check" class="mx-auto h-4 w-4 text-brand-600"></i>
                        <p class="mt-1 text-[9.5px] font-semibold text-slate-500">Warranty official</p>
                    </div>
                    <div class="text-center">
                        <i data-lucide="headphones" class="mx-auto h-4 w-4 text-brand-600"></i>
                        <p class="mt-1 text-[9.5px] font-semibold text-slate-500">Support 24/7</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section id="reviews" class="mt-5 scroll-mt-24">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 lg:items-start">
            <div class="lg:col-span-4 th-card th-card-pad">
                <div class="th-card-head">
                    <div>
                        <h2 class="th-card-title">Rating product</h2>
                        <p class="th-card-sub">Rating dari buyer that sudah login.</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-brand-100 bg-brand-50/60 p-4">
                    <div class="flex items-end gap-3">
                        <span class="text-4xl font-extrabold tracking-tight text-slate-900"><?php echo number_format($average, 1, ",", "."); ?></span>
                        <div class="pb-1">
                            <div class="flex items-center gap-0.5">
                                <?php for ($i = 1; $i <= 5; $i++) { ?>
                                    <i data-lucide="star" class="w-4 h-4 <?php echo $i <= round($average) ? "text-amber-400 fill-amber-400" : "text-slate-300"; ?>"></i>
                                <?php } ?>
                            </div>
                            <p class="mt-1 text-[10.5px] text-slate-500"><?php echo $rating_count; ?> reviews</p>
                        </div>
                    </div>
                </div>

                <?php if ($message != "") { ?>
                    
                    <div class="th-alert <?php echo $status == "ok" ? "th-alert-success" : "th-alert-danger"; ?> mt-3" role="status">
                        <i data-lucide="<?php echo $status == "ok" ? "check-circle-2" : "alert-circle"; ?>" class="w-4 h-4 shrink-0"></i>
                        <span><?php echo htmlspecialchars($message); ?></span>
                    </div>
                <?php } ?>

                <?php if (isset($_SESSION["user_id"])) { ?>
                    
                    <form action="/PWL-SAS/actions/save_rating.php" method="POST" class="mt-4 space-y-3.5 rounded-2xl border border-slate-200 p-4">
                        <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                        <div>
                            <p class="mb-2 text-[11px] font-semibold text-slate-700"><?php echo $my_rating ? "Change rating kamu" : "Beri rating"; ?></p>
                            <div class="flex items-center gap-1">
                                <?php ?>
                                <?php for ($i = 1; $i <= 5; $i++) { ?>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="<?php echo $i; ?>" class="peer sr-only" required
                                               <?php echo $my_rating && (int)$my_rating["rating"] == $i ? "checked" : ""; ?>>
                                        <span class="text-3xl leading-none text-slate-300 transition-colors peer-checked:text-amber-400">&#9733;</span>
                                    </label>
                                <?php } ?>
                            </div>
                        </div>
                        <div>
                            <label for="review" class="th-label">Reviews</label>
                            <textarea id="review" name="review" maxlength="1000" placeholder="Ceritakan experience kamu memakai product ini"
                                      class="th-textarea"><?php echo htmlspecialchars($my_rating["review"] ?? ""); ?></textarea>
                        </div>
                        <button type="submit" class="th-btn th-btn-primary th-btn-full">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <?php echo $my_rating ? "Update rating" : "Kirim rating"; ?>
                        </button>
                    </form>
                <?php } else { ?>
                    
                    <div class="mt-4 rounded-2xl border border-slate-200 p-4 text-center">
                        <span class="mx-auto flex h-9 w-9 items-center justify-center rounded-full bg-brand-50 text-brand-600">
                            <i data-lucide="log-in" class="w-4 h-4"></i>
                        </span>
                        <p class="mt-2 text-[12px] font-bold text-slate-800">Sign in for memberi rating</p>
                        <p class="mt-0.5 text-[10.5px] text-slate-500">Rating hanya bisa dikirim setelah kamu login.</p>
                        <div class="mt-3 flex justify-center gap-2">
                            <a href="/PWL-SAS/views/auth/login.php" class="th-btn th-btn-primary th-btn-sm">Sign in</a>
                            <a href="/PWL-SAS/views/auth/register.php" class="th-btn th-btn-outline th-btn-sm">Register</a>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="lg:col-span-8 th-card th-card-pad">
                <div class="th-card-head">
                    <div>
                        <h2 class="th-card-title">Reviews buyer</h2>
                        <p class="th-card-sub">Experience nyata dari customers Nexatech.</p>
                    </div>
                    <span class="th-badge th-badge-slate"><?php echo count($reviews); ?> reviews</span>
                </div>

                <?php if (count($reviews) == 0) { ?>
                    
                    <div class="empty-state">
                        <span class="empty-state-icon"><i data-lucide="message-square" class="w-5 h-5"></i></span>
                        <h3 class="empty-state-title">Not yet available reviews</h3>
                        <p class="empty-state-copy">Jadilah that pertama memberi rating for product ini.</p>
                    </div>
                <?php } ?>

                <div class="space-y-3">
                    <?php foreach ($reviews as $u) { ?>
                        
                        <article class="flex gap-3 rounded-2xl border border-slate-100 p-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-[11px] font-bold text-white">
                                <?php echo htmlspecialchars(strtoupper(substr($u["full_name"] ?: "User", 0, 1))); ?>
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-[12px] font-bold text-slate-900"><?php echo htmlspecialchars($u["full_name"] ?: "User"); ?></p>
                                    <span class="text-[9.5px] text-slate-400"><?php echo date("d M Y", strtotime($u["created_at"])); ?></span>
                                </div>
                                <div class="my-1 flex items-center gap-0.5">
                                    <?php for ($i = 1; $i <= 5; $i++) { ?>
                                        <i data-lucide="star" class="w-3.5 h-3.5 <?php echo $i <= (int)$u["rating"] ? "text-amber-400 fill-amber-400" : "text-slate-300"; ?>"></i>
                                    <?php } ?>
                                </div>
                                <?php $review_content = trim($u["review"] ?? ""); ?>
                                <?php if ($review_content != "") { ?>
                                    <p class="text-[10.5px] leading-relaxed text-slate-600"><?php echo nl2br(htmlspecialchars($review_content)); ?></p>
                                <?php } ?>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?php
page_end();
mysqli_close($conn);
?>
