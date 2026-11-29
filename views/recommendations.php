<?php

session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/ratings.php";
require_once __DIR__ . "/../components/landing/layout.php";

$budget   = 0;
$category = 0;
$best  = null;
$others  = [];
$cheapest = null;
$search_performed = false;



if (isset($_GET['budget']) && $_GET['budget'] != '') {

    $search_performed = true;

    
    $budget   = (int) preg_replace('/\D/', '', $_GET['budget']);
    $category = (int) ($_GET['category'] ?? 0);

    
    $category_where = "";
    if ($category > 0) {
        $category_where = "AND p.category_id = $category";
    }

    $query = mysqli_query($conn, "SELECT p.*, c.category_name, b.brand_name
                                  FROM products p
                                  LEFT JOIN categories c ON p.category_id = c.category_id
                                  LEFT JOIN brands b ON p.brand_id = b.brand_id
                                  WHERE p.price <= $budget $category_where
                                  ORDER BY p.price DESC");

    
    $results = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $results[] = $row;
    }

    if (count($results) > 0) {
        
        $best = $results[0];
        $others = array_slice($results, 1, 6);
    } else {
        
        $q2 = mysqli_query($conn, "SELECT p.*, c.category_name, b.brand_name
                                   FROM products p
                                   LEFT JOIN categories c ON p.category_id = c.category_id
                                   LEFT JOIN brands b ON p.brand_id = b.brand_id
                                   WHERE 1=1 $category_where
                                   ORDER BY p.price ASC LIMIT 1");
        $cheapest = mysqli_fetch_assoc($q2);
    }
}


$category_list = mysqli_query($conn, "SELECT * FROM categories");

$product_ratings = get_all_ratings($conn);

$activeNav = 'nexsearch';
page_start("Nexsearch - Search Sesuai Budget - Nexatech");
?>

<div class="page-wrap page-wrap-narrow">

    <section class="page-hero reveal" aria-labelledby="reco-title">
        <div class="page-hero-copy">
            <p class="page-eyebrow">Nexsearch</p>
            <h1 id="reco-title" class="page-title">Search product sesuai budget</h1>
            <p class="page-subtitle">Enter budget and category, we carikan product that most pas for You.</p>
        </div>
        <span class="page-hero-icon" aria-hidden="true"><i data-lucide="search"></i></span>
    </section>

    
    
    <form action="" method="GET" class="th-card th-card-pad">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
            <div class="md:col-span-5">
                <label for="budget" class="th-label"><i data-lucide="wallet"></i> Budget You (Rp)</label>
                <input type="text" id="budget" name="budget" placeholder="example: 10000000"
                       value="<?php echo $budget > 0 ? $budget : ''; ?>"
                       class="th-input" inputmode="numeric">
            </div>

            <div class="md:col-span-4">
                <label for="category" class="th-label"><i data-lucide="layout-grid"></i> Categories</label>
                <select name="category" id="category" class="th-select">
                    <option value="0">All category</option>
                    <?php ?>
                    <?php while ($k = mysqli_fetch_assoc($category_list)) { ?>
                        <option value="<?php echo (int)$k['category_id']; ?>"
                            <?php if ($category == $k['category_id']) { echo 'selected'; } ?>>
                            <?php echo htmlspecialchars($k['category_name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="md:col-span-3">
                <button type="submit" class="th-btn th-btn-primary th-btn-full md:min-h-[43px]">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    Search recommendations
                </button>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-2 text-[10px] text-slate-500">
            <span class="font-semibold">Example budget:</span>
            <?php ?>
            <?php foreach ([5000000, 10000000, 15000000, 20000000] as $example) { ?>
                <a href="?budget=<?php echo $example; ?>&category=<?php echo (int)$category; ?>"
                   class="rounded-full border border-slate-200 bg-white px-2.5 py-1 font-semibold text-slate-600 transition-colors hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                    Rp <?php echo number_format($example, 0, ',', '.'); ?>
                </a>
            <?php } ?>
        </div>
    </form>

    <?php if ($search_performed) { ?>

        <?php if ($best) { ?>

            <?php
            
            $remaining   = $budget - $best['price'];
            $percentage = $budget > 0 ? min(100, round($best['price'] / $budget * 100)) : 0;
            ?>

            
            <section class="relative mt-5 rounded-[20px] border-2 border-brand-500 bg-white p-4 shadow-[0_24px_46px_-32px_rgba(37,99,235,0.5)] sm:p-5">
                <span class="absolute left-5 top-0 -translate-y-1/2 rounded-full bg-gradient-to-r from-brand-600 to-brand-700 px-3.5 py-1.5 text-[9.5px] font-extrabold text-white shadow-sm">
                    <i data-lucide="award" class="mr-1 inline h-3 w-3"></i>
                    Most match for budget You
                </span>

                <div class="mt-4 grid grid-cols-1 items-center gap-5 md:grid-cols-12">
                    <div class="md:col-span-5">
                        <div class="overflow-hidden rounded-2xl bg-slate-100">
                            <img src="<?php echo htmlspecialchars($best['url']); ?>" alt="<?php echo htmlspecialchars($best['product_name']); ?>"
                                 class="h-64 w-full object-cover">
                        </div>
                    </div>

                    <div class="md:col-span-7">
                        <span class="th-badge th-badge-blue mb-2">Best match</span>
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl"><?php echo htmlspecialchars($best['product_name']); ?></h2>
                        <p class="mt-1 text-[10px] font-extrabold uppercase tracking-wide text-brand-600">
                            <?php echo htmlspecialchars(trim(($best['brand_name'] ?? '') . ' · ' . ($best['category_name'] ?? ''), ' ·')); ?>
                        </p>
                        <p class="mt-1 text-[11.5px] leading-relaxed text-slate-500"><?php echo htmlspecialchars($best['description']); ?></p>

                        <?php $best_rating = $product_ratings[$best['product_id']] ?? null; ?>
                        <div class="mt-2 flex items-center gap-1">
                            <?php ?>
                            <?php for ($i = 1; $i <= 5; $i++) { ?>
                                <i data-lucide="star" class="w-4 h-4 <?php echo $best_rating && $i <= round((float)$best_rating['average_rating']) ? "text-amber-400 fill-amber-400" : "text-slate-300"; ?>"></i>
                            <?php } ?>
                            <span class="ml-1 text-[11px] text-slate-500">
                                <?php echo $best_rating ? number_format((float)$best_rating['average_rating'], 1, ",", ".") . " (" . (int)$best_rating['count'] . " reviews)" : "Not yet available rating"; ?>
                            </span>
                        </div>

                        <p class="mt-3 text-2xl font-extrabold tracking-tight text-brand-600">
                            Rp <?php echo number_format($best['price'], 0, ',', '.'); ?>
                        </p>

                        <div class="mt-3">
                            <div class="mb-1 flex justify-between text-[10px] text-slate-500">
                                <span>Using <?php echo $percentage; ?>% budget</span>
                                <span>Sisa Rp <?php echo number_format($remaining, 0, ',', '.'); ?></span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-gradient-to-r from-brand-500 to-brand-700" style="width: <?php echo $percentage; ?>%"></div>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            
                            <a href="../actions/cart.php?action=add&type=product&id=<?php echo (int)$best['product_id']; ?>"
                               class="th-btn th-btn-primary">
                                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                Add ke cart
                            </a>
                            <a href="products/laptop.php?id=<?php echo (int)$best['product_id']; ?>"
                               class="th-btn th-btn-outline">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                View details
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            
            <?php if (count($others) > 0) { ?>
                <section class="mt-6">
                    <div class="home-section-head">
                        <div>
                            <h2 class="th-section-title">Options lain in budget You</h2>
                            <p class="th-section-sub">All price in bawah Rp <?php echo number_format($budget, 0, ',', '.'); ?></p>
                        </div>
                        <span class="th-badge th-badge-slate"><?php echo count($others); ?> recommendations</span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($others as $p) { ?>
                            <?php ?>
                            <?php $other_rating = $product_ratings[$p['product_id']] ?? null; ?>
                            <article class="product-card">
                                <div>
                                    <div class="product-media !h-40">
                                        <img src="<?php echo htmlspecialchars($p['url']); ?>" alt="<?php echo htmlspecialchars($p['product_name']); ?>" loading="lazy">
                                    </div>
                                    <span class="product-category">
                                        <i data-lucide="tag" class="w-3 h-3"></i>
                                        <?php echo htmlspecialchars(trim(($p['brand_name'] ?? '') . ' · ' . ($p['category_name'] ?? ''), ' ·')); ?>
                                    </span>
                                    <h3 class="product-name"><?php echo htmlspecialchars($p['product_name']); ?></h3>
                                    <p class="product-desc"><?php echo htmlspecialchars($p['description']); ?></p>

                                    <div class="mt-2 flex items-center gap-1">
                                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                                            <i data-lucide="star" class="w-3 h-3 <?php echo $other_rating && $i <= round((float)$other_rating['average_rating']) ? "text-amber-400 fill-amber-400" : "text-slate-300"; ?>"></i>
                                        <?php } ?>
                                        <span class="ml-1 text-[10px] text-slate-500">
                                            <?php echo $other_rating ? number_format((float)$other_rating['average_rating'], 1, ",", ".") . " (" . (int)$other_rating['count'] . ")" : "-"; ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="product-footer">
                                    <div class="flex items-end justify-between gap-2">
                                        <span class="product-price">Rp <?php echo number_format($p['price'], 0, ',', '.'); ?></span>
                                        <span class="text-[9.5px] font-semibold text-emerald-600">
                                            Sisa Rp <?php echo number_format($budget - $p['price'], 0, ',', '.'); ?>
                                        </span>
                                    </div>
                                    <div class="mt-3 grid grid-cols-2 gap-2">
                                        <a href="products/laptop.php?id=<?php echo (int)$p['product_id']; ?>" class="th-btn th-btn-outline th-btn-sm">
                                            View
                                        </a>
                                        <a href="../actions/cart.php?action=add&type=product&id=<?php echo (int)$p['product_id']; ?>" class="th-btn th-btn-primary th-btn-sm">
                                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                            Cart
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php } ?>
                    </div>
                </section>
            <?php } ?>

        <?php } else { ?>

            
            
            <div class="empty-state mt-5">
                <span class="empty-state-icon !bg-amber-50 !text-amber-500"><i data-lucide="search-x" class="w-5 h-5"></i></span>
                <h3 class="empty-state-title">Not yet available product in budget ini</h3>

                <?php if ($cheapest) { ?>
                    <p class="empty-state-copy">
                        Products cheapest we adalah <b><?php echo htmlspecialchars($cheapest['product_name']); ?></b>
                        seharga Rp <?php echo number_format($cheapest['price'], 0, ',', '.'); ?>.
                        Budget You is short by Rp <?php echo number_format($cheapest['price'] - $budget, 0, ',', '.'); ?>.
                    </p>
                    <a href="products/laptop.php?id=<?php echo (int)$cheapest['product_id']; ?>" class="th-btn th-btn-primary th-btn-sm mt-2">
                        View product cheapest
                    </a>
                <?php } else { ?>
                    <p class="empty-state-copy">Not yet available product in category ini.</p>
                <?php } ?>
            </div>

        <?php } ?>

    <?php } else { ?>

        
        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="th-card th-card-pad flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="wallet" class="w-4 h-4"></i></span>
                <div>
                    <p class="text-[11.5px] font-extrabold text-slate-900">Sesuai budget</p>
                    <p class="mt-0.5 text-[10px] text-slate-500">Products best in bawah budget You.</p>
                </div>
            </div>
            <div class="th-card th-card-pad flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="scale" class="w-4 h-4"></i></span>
                <div>
                    <p class="text-[11.5px] font-extrabold text-slate-900">Perbandingan jelas</p>
                    <p class="mt-0.5 text-[10px] text-slate-500">View options lain in satu daftar.</p>
                </div>
            </div>
            <div class="th-card th-card-pad flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i data-lucide="sparkles" class="w-4 h-4"></i></span>
                <div>
                    <p class="text-[11.5px] font-extrabold text-slate-900">Recommendations cepat</p>
                    <p class="mt-0.5 text-[10px] text-slate-500">Hasil directly tanpa proses panjang.</p>
                </div>
            </div>
        </div>

    <?php } ?>
</div>
<?php page_end(); ?>
