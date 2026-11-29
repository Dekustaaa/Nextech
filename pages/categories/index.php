<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../repositories/categories.php";
require_once __DIR__ . "/../../repositories/brands.php";
require_once __DIR__ . "/../../repositories/products.php";
require_once __DIR__ . "/../../repositories/ratings.php";
require_once __DIR__ . "/../../components/landing/layout.php";


$category_list = get_categories_with_brands($conn);


$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$selected = null;
foreach ($category_list as $category) {
    if ((int)$category['category_id'] === $category_id) {
        $selected = $category;
        break;
    }
}
if ($selected === null) {
    $selected = $category_list[0] ?? null;
}


$brand_slug = trim($_GET['brand'] ?? '');
$active_brand = null;
if ($selected !== null) {
    foreach ($selected['brands'] as $brand) {
        if ($brand['brand_slug'] === $brand_slug) {
            $active_brand = $brand;
            break;
        }
    }
}
if ($brand_slug !== '' && $active_brand === null) {
    $brand_slug = '';
}


$all_category_products = $selected ? get_products_by_category($conn, $selected['category_id']) : [];
$products = $selected ? get_products_by_category($conn, $selected['category_id'], $brand_slug) : [];
$product_ratings = get_all_ratings($conn);


$activeNav = 'products';
$pageTitle = $selected
    ? $selected['category_name'] . " - Categories & Brand | Nexatech"
    : "Categories & Brand | Nexatech";
page_start($pageTitle);
?>
<div class="page-wrap">

    <section class="page-hero reveal" aria-labelledby="katalog-title">
        <div class="page-hero-copy">
            <p class="page-eyebrow">Katalog Nexatech</p>
            <h1 id="katalog-title" class="page-title">
                <?php echo $selected ? 'Jelajahi ' . htmlspecialchars($selected['category_name']) : 'Jelajahi category'; ?>
            </h1>
            <p class="page-subtitle">
                <?php if ($selected) { ?>
                    <?php echo htmlspecialchars($selected['cat_description']); ?>
                    Choose brand favoritmu for mempersempit search.
                <?php } else { ?>
                    Temukan product teknologi based on category and brand that available.
                <?php } ?>
            </p>
            <div class="page-hero-actions">
                <span class="th-badge th-badge-blue">
                    <i data-lucide="layers-3" class="w-3 h-3"></i>
                    <?php echo count($category_list); ?> category
                </span>
                <?php if ($selected) { ?>
                    <span class="th-badge th-badge-slate">
                        <i data-lucide="award" class="w-3 h-3"></i>
                        <?php echo count($selected['brands']); ?> brand
                    </span>
                <?php } ?>
            </div>
        </div>

        <div class="page-hero-icon" aria-hidden="true">
            <i data-lucide="<?php echo htmlspecialchars($selected['image'] ?? 'layout-grid'); ?>"></i>
        </div>
    </section>

    
    <section class="home-section" id="category" aria-labelledby="choose-category-title">
        <div class="home-section-head">
            <div>
                <h2 id="choose-category-title" class="th-section-title">Choose category</h2>
                <p class="th-section-sub">All category product and services Nexatech.</p>
            </div>
            <a href="/PWL-SAS/mainpage.php#products" class="th-btn th-btn-ghost th-btn-sm">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                Back ke home
            </a>
        </div>

        <div class="catalog-categories">
            <?php foreach ($category_list as $category) { ?>
                <?php $active = $selected && (int)$selected['category_id'] === (int)$category['category_id']; ?>
                <a
                    href="/PWL-SAS/pages/categories/index.php?category=<?php echo (int)$category['category_id']; ?>#brand"
                    class="catalog-category<?php echo $active ? ' is-active' : ''; ?>"
                    <?php echo $active ? 'aria-current="page"' : ''; ?>
                >
                    <span class="catalog-category-icon">
                        <i data-lucide="<?php echo htmlspecialchars($category['image'] ?: 'cpu'); ?>"></i>
                    </span>
                    <span class="catalog-category-copy">
                        <strong><?php echo htmlspecialchars($category['category_name']); ?></strong>
                        <small><?php echo count($category['brands']); ?> brand available</small>
                    </span>
                    <i data-lucide="chevron-right" class="catalog-category-arrow"></i>
                </a>
            <?php } ?>
        </div>
    </section>

    <?php if ($selected) { ?>
        
        <section class="home-section" id="brand" aria-labelledby="brand-title">
            <div class="home-section-head">
                <div>
                    <h2 id="brand-title" class="th-section-title">Brand <?php echo htmlspecialchars($selected['category_name']); ?></h2>
                    <p class="th-section-sub">Choose brand for melihat product that available.</p>
                </div>
                <?php if ($active_brand) { ?>
                    <a href="/PWL-SAS/pages/categories/index.php?category=<?php echo (int)$selected['category_id']; ?>#products" class="th-btn th-btn-ghost th-btn-sm">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        Reset brand
                    </a>
                <?php } ?>
            </div>

            
            <div class="brand-grid">
                <a href="/PWL-SAS/pages/categories/index.php?category=<?php echo (int)$selected['category_id']; ?>#products"
                   class="brand-card<?php echo $active_brand === null ? ' is-active' : ''; ?>">
                    <span class="brand-mark brand-mark-all"><i data-lucide="layout-grid"></i></span>
                    <span class="brand-card-copy">
                        <strong>All</strong>
                        <small><?php echo count($all_category_products); ?> product</small>
                    </span>
                    <span class="brand-check"><i data-lucide="check"></i></span>
                </a>

                <?php foreach ($selected['brands'] as $brand) { ?>
                    <?php $active_brand_item = $active_brand && $active_brand['brand_id'] === $brand['brand_id']; ?>
                    <a href="/PWL-SAS/pages/categories/index.php?category=<?php echo (int)$selected['category_id']; ?>&amp;brand=<?php echo urlencode($brand['brand_slug']); ?>#products"
                       class="brand-card<?php echo $active_brand_item ? ' is-active' : ''; ?>">
                        <span class="brand-mark"><?php echo htmlspecialchars(strtoupper(substr($brand['brand_name'], 0, 2))); ?></span>
                        <span class="brand-card-copy">
                            <strong><?php echo htmlspecialchars($brand['brand_name']); ?></strong>
                            <small>View product</small>
                        </span>
                        <span class="brand-check"><i data-lucide="check"></i></span>
                    </a>
                <?php } ?>
            </div>
        </section>

        
        <section class="home-section" id="products" aria-labelledby="products-category-title">
            <div class="home-section-head">
                <div>
                    <h2 id="product-category-title" class="th-section-title">
                        <?php echo $active_brand ? 'Products ' . htmlspecialchars($active_brand['brand_name']) : 'All product ' . htmlspecialchars($selected['category_name']); ?>
                    </h2>
                    <p class="th-section-sub">
                        <?php echo count($products); ?> product found
                        <?php if ($active_brand) { ?>
                            for brand <span class="font-semibold text-slate-700"><?php echo htmlspecialchars($active_brand['brand_name']); ?></span>
                        <?php } ?>
                    </p>
                </div>
                <a href="/PWL-SAS/mainpage.php#products" class="th-btn th-btn-outline th-btn-sm">
                    <i data-lucide="shopping-bag" class="w-3.5 h-3.5"></i>
                    All product
                </a>
            </div>

            <?php if (empty($products)) { ?>
                <div class="empty-state">
                    <span class="empty-state-icon"><i data-lucide="package-search" class="w-5 h-5"></i></span>
                    <h3 class="empty-state-title">Products not yet available</h3>
                    <p class="empty-state-copy">
                        <?php if ($active_brand) { ?>
                            Not yet available product <?php echo htmlspecialchars($active_brand['brand_name']); ?> in category <?php echo htmlspecialchars($selected['category_name']); ?>. Coba brand lain atau view all product category ini.
                        <?php } else { ?>
                            Products for category <?php echo htmlspecialchars($selected['category_name']); ?> will soon hadir.
                        <?php } ?>
                    </p>
                    <a href="/PWL-SAS/pages/categories/index.php?category=<?php echo (int)$selected['category_id']; ?>#products" class="th-btn th-btn-outline th-btn-sm mt-2">
                        View all brand
                    </a>
                </div>
            <?php } else { ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <?php foreach ($products as $row) { ?>
                        <?php
                        $r = $product_ratings[$row['product_id']] ?? null;
                        $average = $r ? round((float)$r['average_rating'], 1) : 0;
                        $rating_count = $r ? (int)$r['count'] : 0;
                        $product_label = trim(($row['brand_name'] ?? '') . ' · ' . ($row['category_name'] ?? ''), ' ·');
                        ?>
                        <article class="product-card">
                            <div>
                                <div class="product-media">
                                    <img src="<?php echo htmlspecialchars($row['url'] ?? ''); ?>"
                                         alt="<?php echo htmlspecialchars($row['product_name']); ?>"
                                         loading="lazy">
                                </div>

                                <span class="product-category">
                                    <i data-lucide="tag" class="w-3 h-3"></i>
                                    <?php echo htmlspecialchars($product_label !== '' ? $product_label : 'Products'); ?>
                                </span>

                                <h3 class="product-name"><?php echo htmlspecialchars($row['product_name']); ?></h3>
                                <p class="product-desc"><?php echo htmlspecialchars($row['description'] ?? ''); ?></p>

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
                                    <span class="product-price">Rp <?php echo number_format((int)$row['price'], 0, ',', '.'); ?></span>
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
    <?php } ?>
</div>
<?php
page_end();
mysqli_close($conn);
?>
