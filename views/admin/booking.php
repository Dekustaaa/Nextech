<?php

session_start();
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../repositories/services.php";
require_once __DIR__ . "/../../repositories/technicians.php";
require_once __DIR__ . "/../../repositories/dashboard.php";
require_once __DIR__ . "/../../repositories/auth.php";
require_once __DIR__ . "/../../components/admin/layout_admin.php";


require_admin();


$services = get_services($conn);
$technicians = get_technicians($conn);


$query = mysqli_query($conn, "SELECT * FROM technicians ORDER BY technician_name ASC");
$all_technicians = [];
while ($row = mysqli_fetch_assoc($query)) {
    $all_technicians[] = $row;
}

$query = mysqli_query($conn, "SELECT b.booking_id, b.no_booking, b.customer_name, b.phone, b.address, b.tanggal, b.jam, b.status, s.service_name, t.technician_name
                              FROM bookings b
                              LEFT JOIN services s ON b.service_id = s.service_id
                              LEFT JOIN technicians t ON b.technician_id = t.technician_id
                              ORDER BY b.created_at DESC");

$booking = [];
while ($row = mysqli_fetch_assoc($query)) {
    $booking[] = $row;
}

$message = $_SESSION["admin_message"] ?? "";
unset($_SESSION["admin_message"]);

admin_start("Booking Technicians", "Buat booking new and atur technicians + statusnya.", "booking.php");
?>
<?php if ($message != "") { ?>
    
    <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm rounded-2xl p-4">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php } ?>
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <form action="/PWL-SAS/actions/save_booking.php" method="POST" class="xl:col-span-4 bg-white rounded-2xl border border-slate-100 p-5 space-y-4">
        
        <h2 class="font-bold text-slate-900">Buat booking</h2>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Name</label>
            <input type="text" name="name" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Phone</label>
            <input type="text" name="phone" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Services</label>
            <select name="service_id" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">
                <option value="">-- Choose --</option>
                <?php ?>
                <?php foreach ($services as $s) { ?>
                    <option value="<?php echo $s["service_id"]; ?>"><?php echo htmlspecialchars($s["service_name"]); ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Technicians</label>
            <select name="technician_id" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">
                <option value="0">Choose otomatis</option>
                <?php foreach ($technicians as $t) { ?>
                    <option value="<?php echo $t["technician_id"]; ?>"><?php echo htmlspecialchars($t["technician_name"]); ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Date</label>
                
                <input type="date" name="date" required min="<?php echo date("Y-m-d"); ?>" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Time</label>
                <input type="time" name="time" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500">
            </div>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Address</label>
            <textarea name="address" rows="2" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500"></textarea>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Complaint</label>
            <textarea name="complaint" rows="2" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500"></textarea>
        </div>
        <button class="w-full bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold py-3 rounded-xl">Save booking</button>
    </form>
    <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-100 p-5">
        <h2 class="font-bold text-slate-900 mb-4">Register booking (<?php echo count($booking); ?>)</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="py-2 font-medium">Booking</th>
                        <th class="py-2 font-medium">Technicians</th>
                        <th class="py-2 font-medium">Status</th>
                        <th class="py-2 font-medium">Atur</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($booking) == 0) { ?>
                        
                        <tr><td colspan="4" class="py-8 text-center text-slate-400">Not yet available booking.</td></tr>
                    <?php } ?>
                    <?php foreach ($booking as $b) { ?>
                        
                        <tr class="border-b border-slate-50 last:border-0">
                            <td class="py-3">
                                <p class="font-bold text-slate-900">#<?php echo htmlspecialchars($b["no_booking"]); ?></p>
                                <p class="text-[11px] text-slate-500"><?php echo htmlspecialchars($b["customer_name"]); ?> - <?php echo htmlspecialchars($b["service_name"] ?? "-"); ?></p>
                                <p class="text-[11px] text-slate-500"><?php echo $b["date"]; ?> <?php echo $b["time"]; ?></p>
                            </td>
                            <td class="py-3 text-slate-600"><?php echo htmlspecialchars($b["technician_name"] ?? "Not yet available"); ?></td>
                            <td class="py-3">
                                <span class="text-[11px] font-semibold px-3 py-1.5 rounded-full <?php echo get_status_color($b["status"]); ?>">
                                    <?php echo htmlspecialchars($b["status"]); ?>
                                </span>
                            </td>
                            <td class="py-3">
                                <form action="/PWL-SAS/actions/update_booking.php" method="POST" class="flex gap-2 items-center">
                                    
                                    <input type="hidden" name="booking_id" value="<?php echo $b["booking_id"]; ?>">
                                    <select name="technician_id" class="border border-slate-200 rounded-lg px-2 py-1.5 text-[11px]">
                                        <option value="0">Technicians</option>
                                        <?php foreach ($all_technicians as $t) { ?>
                                            <option value="<?php echo $t["technician_id"]; ?>"><?php echo htmlspecialchars($t["technician_name"]); ?></option>
                                        <?php } ?>
                                    </select>
                                    <select name="status" class="border border-slate-200 rounded-lg px-2 py-1.5 text-[11px]">
                                        <option value="">Status</option>
                                        <option value="Menunggu">Menunggu</option>
                                        <option value="Dikonfirmasi">Dikonfirmasi</option>
                                        <option value="Completed">Completed</option>
                                        <option value="Cancelled">Cancelled</option>
                                    </select>
                                    <button class="bg-brand-600 hover:bg-brand-700 text-white text-[11px] font-semibold px-3 py-1.5 rounded-lg">OK</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php admin_end(); ?>
