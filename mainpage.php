<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/repositories/products.php";
require_once __DIR__ . "/repositories/categories.php";
require_once __DIR__ . "/repositories/brands.php";
require_once __DIR__ . "/repositories/ratings.php";
require_once __DIR__ . "/components/landing/layout.php";

$message = "";


if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    if ($id > 0 && delete_product($conn, $id)) {
        $message = "Data berhasil dihapus";
    } else {
        $message = "Failed delete";
    }
    header("Location: /PWL-SAS/mainpage.php");
    exit;
}


$products = get_products($conn);
$keyword = trim($_GET['q'] ?? '');
if ($keyword !== '') {
    $products = get_products_by_keyword($conn, $keyword);
}
$categories = get_categories_with_brands($conn);
$product_ratings = get_all_ratings($conn);


$activeNav = 'home';
$pageTitle = "Nexatech - Solusi Teknologi & Services Technicians";
page_start($pageTitle);
?>
<div class="page-wrap">

    <?php if ($message != "") { ?>
        <div class="th-alert th-alert-success mb-4" role="status">
            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
            <span><?php echo htmlspecialchars($message); ?></span>
        </div>
    <?php } ?>

    
    <section class="home-hero reveal" aria-labelledby="home-title">
        <div class="home-hero-copy">
            <span class="home-badge">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                Nexatech 2.0
            </span>

            <h1 id="home-title" class="home-title">
                Solusi teknologi full for <span>bisnis and rumahan</span>
            </h1>

            <p class="home-copy">
                Buy product teknologi, order service technicians, and manage needs devices You
                dari satu tempat that cepat, rapi, and mudah dipahami.
            </p>

            <div class="home-actions">
                <a href="#products" class="th-btn th-btn-primary">
                    Belanja sekarang
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="/PWL-SAS/pages/technician/" class="th-btn th-btn-outline">
                    <i data-lucide="wrench" class="w-4 h-4"></i>
                    Order technicians
                </a>
            </div>

            <div class="home-trust">
                <span class="home-trust-item">
                    <i data-lucide="shield-check"></i>
                    Warranty official
                </span>
                <span class="home-trust-item">
                    <i data-lucide="headphones"></i>
                    Services 24/7
                </span>
                <span class="home-trust-item">
                    <i data-lucide="badge-check"></i>
                    Technicians terverifikasi
                </span>
            </div>
        </div>

        <div class="home-media" aria-hidden="true">
            <div class="home-media-frame">
                <img
                    src="https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=900&auto=format&fit=crop&q=80"
                    alt=""
                    loading="eager"
                >
            </div>

            <div class="home-float home-float-top">
                <span class="home-float-icon"><i data-lucide="star" class="w-4 h-4 fill-amber-400 text-amber-400"></i></span>
                <div>
                    <strong>4.9 / 5.0</strong>
                    <span>Rating customers</span>
                </div>
            </div>

            <div class="home-float home-float-bottom">
                <span class="home-float-icon"><i data-lucide="user-round-check" class="w-4 h-4"></i></span>
                <div>
                    <strong>Technicians siap membantu</strong>
                    <span>Online hari ini</span>
                </div>
            </div>
        </div>
    </section>

    
    <section class="home-section" id="category" aria-labelledby="category-title">
        <div class="home-section-head">
            <div>
                <h2 id="category-title" class="th-section-title">Categories product &amp; services</h2>
                <p class="th-section-sub">Choose category, lalu jelajahi brand that available in dalamnya.</p>
            </div>
            <a href="/PWL-SAS/pages/categories/index.php" class="th-btn th-btn-ghost th-btn-sm">
                View all category
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        
        <div class="home-category-grid grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3.5">
            <?php foreach ($categories as $cat) { ?>
                <a href="/PWL-SAS/pages/categories/index.php?category=<?php echo (int)$cat['category_id']; ?>" class="category-card">
                    <div class="category-card-top">
                        <span class="category-icon">
                            <i data-lucide="<?php echo htmlspecialchars($cat['image'] ?: 'cpu'); ?>"></i>
                        </span>
                        <span class="category-count"><?php echo count($cat['brands']); ?> brand</span>
                    </div>
                    <div>
                        <h3 class="text-[12.5px] font-extrabold text-slate-900">
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                        </h3>
                        <p class="mt-1 text-[10.5px] leading-relaxed text-slate-500 line-clamp-2">
                            <?php echo htmlspecialchars($cat['cat_description']); ?>
                        </p>
                    </div>
                    <div class="category-brands">
                        <?php foreach ($cat['brands'] as $brand) { ?>
                            <span class="brand-pill"><?php echo htmlspecialchars($brand['brand_name']); ?></span>
                        <?php } ?>
                    </div>
                </a>
            <?php } ?>
        </div>
    </section>

    
    <section class="home-section" id="products" aria-labelledby="products-title">
        <div class="home-section-head">
            <div>
                <h2 id="product-title" class="th-section-title">
                    <?php echo $keyword !== '' ? 'Hasil search' : 'Products populer'; ?>
                </h2>
                <p class="th-section-sub">
                    <?php if ($keyword !== '') { ?>
                        <?php echo count($products); ?> hasil for "<span class="font-semibold text-slate-700"><?php echo htmlspecialchars($keyword); ?></span>"
                        <a href="/PWL-SAS/mainpage.php#products" class="ml-1 font-semibold text-brand-600 hover:underline">Reset</a>
                    <?php } else { ?>
                        Recommendations devices for kerja, belajar, and kreativitas.
                    <?php } ?>
                </p>
            </div>

            <form action="/PWL-SAS/mainpage.php#products" method="GET" class="home-search" role="search">
                <span class="home-search-icon"><i data-lucide="search" class="w-4 h-4"></i></span>
                <input type="search" name="q" value="<?php echo htmlspecialchars($keyword); ?>" placeholder="Search laptop, mouse, aksesori...">
                <button type="submit" class="th-btn th-btn-primary">Search</button>
            </form>
        </div>

        <?php if (empty($products)) { ?>
            <div class="empty-state">
                <span class="empty-state-icon"><i data-lucide="search-x" class="w-5 h-5"></i></span>
                <h3 class="empty-state-title">Products no found</h3>
                <p class="empty-state-copy">Coba kata kunci lain, misalnya "laptop" atau "mouse".</p>
                <a href="/PWL-SAS/mainpage.php#products" class="th-btn th-btn-outline th-btn-sm mt-2">View all product</a>
            </div>
        <?php } else { ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php foreach ($products as $row) { ?>
                    <?php
                    
                    $r = $product_ratings[$row['product_id']] ?? null;
                    $average = $r ? round((float)$r['average_rating'], 1) : 0;
                    $rating_count = $r ? (int)$r['count'] : 0;
                    ?>
                    <article class="product-card">
                        <div>
                            <div class="product-media">
                                <img src="<?php echo htmlspecialchars($row['url']); ?>"
                                     alt="<?php echo htmlspecialchars($row['product_name']); ?>"
                                     loading="lazy">
                            </div>

                            <span class="product-category">
                                <i data-lucide="tag" class="w-3 h-3"></i>
                                <?php
                                $product_label = trim(($row['brand_name'] ?? '') . ' · ' . ($row['category_name'] ?? ''), ' ·');
                                echo htmlspecialchars($product_label !== '' ? $product_label : 'Products');
                                ?>
                            </span>

                            <h3 class="product-name"><?php echo htmlspecialchars($row['product_name']); ?></h3>
                            <p class="product-desc"><?php echo htmlspecialchars($row['description']); ?></p>

                            <div class="mt-2 flex items-center gap-1">
                                <?php for ($i = 1; $i <= 5; $i++) { ?>
                                    <i data-lucide="star" class="w-3 h-3 <?php echo $i <= round($average) ? 'text-amber-400 fill-amber-400' : 'text-slate-300'; ?>"></i>
                                <?php } ?>
                                <span class="ml-1 text-[10px] text-slate-500">
                                    <?php echo $rating_count > 0 ? number_format($average, 1, ',', '.') . ' (' . $rating_count . ')' : 'Not yet available rating'; ?>
                                </span>
                            </div>
                        </div>

                        <div class="product-footer">
                            <div class="flex items-center justify-between gap-2">
                                <span class="product-price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></span>
                                <span class="th-badge th-badge-green">Stock available</span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 mt-3">
                                <a href="/PWL-SAS/views/products/laptop.php?id=<?php echo (int)$row['product_id']; ?>" class="th-btn th-btn-outline th-btn-sm">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    View
                                </a>
                                <a href="/PWL-SAS/actions/cart.php?action=add&type=product&id=<?php echo (int)$row['product_id']; ?>" class="th-btn th-btn-primary th-btn-sm">
                                    <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                                    Cart
                                </a>
                            </div>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } ?>
    </section>

    
    <section class="home-cta">
        <div class="home-cta-copy">
            <h2 class="home-cta-title">Devices bermasalah? Technicians we siap datang.</h2>
            <p class="home-cta-sub">
                Choose technicians, tentukan services and schedule kunjungan. Proses cepat, price transparan,
                and technicians terverifikasi.
            </p>
        </div>
        <a href="/PWL-SAS/pages/technician/" class="th-btn th-btn-primary">
            Booking technicians
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </section>
</div>
<?php
page_end();
mysqli_close($conn);
?>
