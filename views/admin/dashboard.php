<?php

session_start();
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../repositories/dashboard.php";
require_once __DIR__ . "/../../repositories/auth.php";
require_once __DIR__ . "/../../components/admin/layout_admin.php";


require_admin();


$total_orders = total_orders($conn);
$todays_orders = todays_orders($conn);
$revenue = monthly_revenue($conn);
$total_technicians = total_technicians($conn);
$available_technicians = available_technicians($conn);
$customers = total_customers($conn);
$product_count = total_products($conn);
$bestseller = top_products($conn);
$order_list = latest_orders($conn);
$service_list = popular_services($conn);


$card = [
    ["Total orders", "All", number_format($total_orders, 0, ",", "."), $todays_orders . " orders new hari ini"],
    ["Pendapatan", "Bulan ini", format_compact($revenue), "Omzet bulan ini"],
    ["Technicians active", "dari " . $total_technicians, number_format($available_technicians, 0, ",", "."), "Siap menerima kunjungan"],
    ["Customers", "Terdaftar", number_format($customers, 0, ",", "."), "User with role user"]
];

admin_start("Dashboard Admin", "Manage product, orders, technicians, and operasional bisnis dari satu tempat.", "dashboard.php");
?>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    
    <a href="products.php" class="bg-white rounded-2xl border border-slate-100 p-4 flex items-center gap-3 hover:shadow-sm">
        <span class="w-10 h-10 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center">
            <i data-lucide="plus" class="w-4 h-4"></i>
        </span>
        <div>
            <p class="font-bold text-sm text-slate-900">Add product</p>
            <p class="text-[11px] text-slate-500">Buat listing new</p>
        </div>
    </a>
    <a href="booking.php" class="bg-white rounded-2xl border border-slate-100 p-4 flex items-center gap-3 hover:shadow-sm">
        <span class="w-10 h-10 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center">
            <i data-lucide="calendar" class="w-4 h-4"></i>
        </span>
        <div>
            <p class="font-bold text-sm text-slate-900">Jadwalkan technicians</p>
            <p class="text-[11px] text-slate-500">Atur kunjungan</p>
        </div>
    </a>
    <a href="customers.php" class="bg-white rounded-2xl border border-slate-100 p-4 flex items-center gap-3 hover:shadow-sm">
        <span class="w-10 h-10 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center">
            <i data-lucide="users" class="w-4 h-4"></i>
        </span>
        <div>
            <p class="font-bold text-sm text-slate-900">Manage customers</p>
            <p class="text-[11px] text-slate-500">View profile & aktivitas</p>
        </div>
    </a>
</div>
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <div class="xl:col-span-8 grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php ?>
        <?php foreach ($card as $k) { ?>
            <div class="bg-white rounded-2xl border border-slate-100 p-4 space-y-2">
                <div class="flex justify-between items-start gap-1">
                    <p class="text-xs text-slate-500"><?php echo $k[0]; ?></p>
                    <span class="bg-brand-50 text-brand-600 text-[10px] font-semibold px-2 py-0.5 rounded-full whitespace-nowrap">
                        <?php echo $k[1]; ?>
                    </span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900"><?php echo $k[2]; ?></p>
                <p class="text-[11px] text-slate-500"><?php echo $k[3]; ?></p>
            </div>
        <?php } ?>
    </div>
    <div class="xl:col-span-4 bg-white rounded-2xl border border-slate-100 p-5 space-y-3">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-slate-900">Ringkasan</h2>
            <span class="bg-brand-50 text-brand-600 text-[10px] font-semibold px-3 py-1 rounded-full">Hari ini</span>
        </div>
        <div class="flex justify-between text-xs text-slate-500">
            <span>Orders new</span>
            <span class="font-bold text-slate-900"><?php echo $todays_orders; ?></span>
        </div>
        <div class="flex justify-between text-xs text-slate-500">
            <span>Technicians available</span>
            <span class="font-bold text-slate-900"><?php echo $available_technicians; ?></span>
        </div>
        <div class="flex justify-between text-xs text-slate-500">
            <span>Products terlaris</span>
            <span class="font-bold text-slate-900">
                <?php echo $bestseller ? htmlspecialchars($bestseller["product_name"]) : "-"; ?>
            </span>
        </div>
        <div class="flex justify-between text-xs text-slate-500">
            <span>Total product</span>
            <span class="font-bold text-slate-900"><?php echo $product_count; ?></span>
        </div>
    </div>
</div>
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-100 p-5">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h2 class="font-bold text-slate-900">Orders terbaru</h2>
                <p class="text-xs text-slate-500"><?php echo count($order_list); ?> orders that memerlukan tindak continue</p>
            </div>
            <a href="orders.php" class="bg-brand-50 text-brand-600 text-[11px] font-semibold px-3 py-1.5 rounded-full">View all</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="py-2 font-medium">Orders</th>
                        <th class="py-2 font-medium">Customers</th>
                        <th class="py-2 font-medium">Status</th>
                        <th class="py-2 font-medium">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($order_list) == 0) { ?>
                        
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">Not yet available orders.</td>
                        </tr>
                    <?php } ?>
                    <?php foreach ($order_list as $p) { ?>
                        
                        <tr class="border-b border-slate-50 last:border-0">
                            <td class="py-4 font-bold text-slate-900">#<?php echo htmlspecialchars($p["kode"]); ?></td>
                            <td class="py-4">
                                <p class="font-bold text-slate-900"><?php echo htmlspecialchars($p["customers"]); ?></p>
                                <p class="text-[11px] text-slate-500"><?php echo htmlspecialchars($p["item"]); ?></p>
                            </td>
                            <td class="py-4">
                                <span class="text-[11px] font-semibold px-3 py-1.5 rounded-full <?php echo get_status_color($p["status"]); ?>">
                                    <?php echo htmlspecialchars($p["status"]); ?>
                                </span>
                            </td>
                            <td class="py-4 font-bold text-slate-900"><?php echo format_rupiah($p["total"]); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="xl:col-span-4 bg-white rounded-2xl border border-slate-100 p-5">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-slate-900">Services populer</h2>
            <span class="bg-brand-50 text-brand-600 text-[10px] font-semibold px-3 py-1 rounded-full">
                <?php echo count($service_list); ?> services
            </span>
        </div>
        <div class="space-y-3">
            <?php foreach ($service_list as $l) { ?>
                
                <div class="bg-slate-50 rounded-xl p-3 flex items-center gap-3">
                    <span class="w-9 h-9 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center shrink-0">
                        <i data-lucide="wrench" class="w-4 h-4"></i>
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-xs text-slate-900 truncate"><?php echo htmlspecialchars($l["service_name"]); ?></p>
                        <p class="text-[11px] text-slate-500">Mulai <?php echo format_rupiah($l["base_price"]); ?></p>
                    </div>
                    <span class="bg-brand-50 text-brand-600 text-[11px] font-bold px-3 py-1 rounded-full">
                        <?php echo $l["count"]; ?>
                    </span>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<?php admin_end(); ?>


