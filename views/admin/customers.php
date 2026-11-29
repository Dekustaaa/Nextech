<?php

session_start();
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../repositories/customers.php";
require_once __DIR__ . "/../../repositories/auth.php";
require_once __DIR__ . "/../../components/admin/layout_admin.php";


require_admin();


$customers = get_customers($conn);

admin_start("Customers", "View profile and aktivitas belanja tiap customers.", "customers.php");
?>
<div class="bg-white rounded-2xl border border-slate-100 p-5">
    <h2 class="font-bold text-slate-900 mb-4">Register customers (<?php echo count($customers); ?>)</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="text-left text-slate-500 border-b border-slate-100">
                    <th class="py-2 font-medium">Customers</th>
                    <th class="py-2 font-medium">Kontak</th>
                    <th class="py-2 font-medium">Orders</th>
                    <th class="py-2 font-medium">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($customers) == 0) { ?>
                    
                    <tr><td colspan="4" class="py-8 text-center text-slate-400">Not yet available customers.</td></tr>
                <?php } ?>
                <?php foreach ($customers as $p) { ?>
                    
                    <tr class="border-b border-slate-50 last:border-0">
                        <td class="py-4">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 bg-brand-600 text-white text-[11px] font-bold rounded-xl flex items-center justify-center shrink-0">
                                    <?php echo strtoupper(substr($p["full_name"], 0, 2)); ?>
                                </span>
                                <div>
                                    <p class="font-bold text-slate-900"><?php echo htmlspecialchars($p["full_name"]); ?></p>
                                    <p class="text-[11px] text-slate-500"><?php echo htmlspecialchars($p["address"] ?? "Not yet available address"); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4">
                            <p class="text-slate-700"><?php echo htmlspecialchars($p["email"]); ?></p>
                            <p class="text-[11px] text-slate-500"><?php echo htmlspecialchars($p["phone_number"] ?? "-"); ?></p>
                        </td>
                        <td class="py-4">
                            <span class="bg-brand-50 text-brand-600 text-[11px] font-bold px-3 py-1 rounded-full"><?php echo $p["order_count"]; ?>x</span>
                        </td>
                        <td class="py-4">
                            
                            <a href="customer_detail.php?id=<?php echo $p["user_id"]; ?>" class="bg-brand-600 text-white text-[11px] font-semibold px-3 py-1.5 rounded-lg">View</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php admin_end(); ?>


