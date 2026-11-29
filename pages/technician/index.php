<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../repositories/services.php";


$fallback_photos = [
    "https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=400&h=400&fit=crop&crop=faces&q=80",
    "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop&crop=faces&q=80",
    "https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=400&fit=crop&crop=faces&q=80",
];
$technician_experience = [1 => 6, 2 => 4, 3 => 8, 4 => 5, 5 => 3];
$technician_reviews     = [1 => 84, 2 => 62, 3 => 120, 4 => 73, 5 => 41];


$all_technicians = [];
$query = mysqli_query($conn, "SELECT * FROM technicians ORDER BY (status = 'tersedia') DESC, rating DESC, technician_id ASC");
while ($row = mysqli_fetch_assoc($query)) {
    $id = (int)$row['technician_id'];
    $all_technicians[] = [
        'id'         => $id,
        'name'       => $row['technician_name'],
        'spesialis'  => $row['specialty'] ?: 'Technicians umum',
        'phone'    => $row['phone'] ?? '',
        'rating'     => (float)$row['rating'],
        'status'     => $row['status'] ?: 'available',
        'online'     => ($row['status'] ?? '') === 'available',
        'foto'       => !empty($row['photo_url']) ? $row['photo_url'] : $fallback_photos[($id - 1) % count($fallback_photos)],
        'experience' => $technician_experience[$id] ?? (3 + ($id % 5)),
        'reviews'     => $technician_reviews[$id] ?? (20 + $id * 7),
    ];
}

$available_techs = array_values(array_filter($all_technicians, function ($t) {
    return $t['online'];
}));
$visible_technicians = $available_techs;


$services = get_services($conn);


$old    = $_SESSION['booking_old'] ?? [];
$error  = $_SESSION['booking_error'] ?? '';
$success = $_SESSION['booking_sukses'] ?? null;
unset($_SESSION['booking_old'], $_SESSION['booking_error'], $_SESSION['booking_sukses']);

$value = function ($key, $default = '') use ($old) {
    return htmlspecialchars($old[$key] ?? $default);
};


$initial_technician = null;
if (!empty($old['technician_id'])) {
    foreach ($visible_technicians as $t) {
        if ((int)$t['id'] === (int)$old['technician_id']) {
            $initial_technician = $t;
            break;
        }
    }
}
if (!$initial_technician && !empty($visible_technicians)) {
    $initial_technician = $visible_technicians[0];
}
$initial_technician_id = $initial_technician ? (int)$initial_technician['id'] : 0;

$initial_services = null;
if (!empty($old['service_id'])) {
    foreach ($services as $s) {
        if ((int)$s['service_id'] === (int)$old['service_id']) {
            $initial_services = $s;
            break;
        }
    }
}
if (!$initial_services && !empty($services)) {
    $initial_services = $services[0];
}
$initial_service_id = $initial_services ? (int)$initial_services['service_id'] : 0;


$data_js = [
    'technicians'       => $all_technicians,
    'services'          => array_map(function ($s) {
        return [
            'id'          => (int)$s['service_id'],
            'name'        => $s['service_name'],
            'price'       => (float)$s['base_price'],
            'description'   => $s['description'] ?? '',
        ];
    }, $services),
    'selectedTechnician' => $initial_technician_id,
    'selectedService'    => $initial_service_id,
    'success'            => $success,
];

$data_js_json = json_encode($data_js, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);


require_once __DIR__ . "/../../components/landing/layout.php";


$GLOBALS['activeNav'] = 'booking';



$extraHead = '<meta name="description" content="Order technicians profesional for needs devices You. Choose technicians, services, schedule, and kirim permintaan in satu page.">'
    . '<link rel="stylesheet" href="/PWL-SAS/assets/css/technician.css?v=' . filemtime(__DIR__ . '/../../assets/css/technician.css') . '">';

page_start('Booking Technicians - Nexatech', $extraHead);
?>




<div class="page-shell">
    <div class="booking-layout">

        
        <section class="booking-main">

            
            <section class="hero-card" aria-labelledby="hero-title">
                <span class="hero-blob hero-blob-1" aria-hidden="true"></span>
                <span class="hero-blob hero-blob-2" aria-hidden="true"></span>

                <div class="hero-copy">
                    <p class="hero-eyebrow">Book a Technician</p>
                    <h1 id="hero-title" class="hero-title">
                        Find the right technician<br class="hidden sm:block">
                        for your device needs
                    </h1>
                    <p class="hero-description">
                        Fill in the details below to schedule a service request.<br class="hidden sm:block">
                        Our technician will get back to you as soon as possible.
                    </p>
                </div>

                <div class="hero-media" aria-hidden="true">
                    <img
                        src="https://images.unsplash.com/photo-1581092921461-eab62e97a780?w=900&auto=format&fit=crop&q=80"
                        alt=""
                        loading="eager"
                    >
                    <span class="hero-media-fade"></span>
                    <span class="script-tag">Fast<br>Reliable<br>Professional</span>
                    <svg class="script-arrow" viewBox="0 0 76 42" fill="none" aria-hidden="true">
                        <path d="M3 5c19 3 34 11 43 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M39 28c3-4 6-7 10-9M46 29c-1 5-1 8 0 11" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </div>
            </section>

            
            <section class="panel main-panel" aria-labelledby="available-title">

                <div class="available-head">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <span class="available-icon">
                            <i data-lucide="user-round-check" class="w-[21px] h-[21px]"></i>
                        </span>
                        <div class="min-w-0">
                            <h2 id="available-title" class="available-title">Available Technician</h2>
                            <p class="available-subtitle">Choose a technician based on your needs.</p>
                        </div>
                    </div>
                    <button type="button" id="view-all-tech" class="view-all-btn">
                        View All <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </button>
                </div>

                <?php if ($initial_technician) { ?>
                    <article class="featured-tech" id="featured-tech" data-tech-id="<?php echo $initial_technician_id; ?>">
                        <div class="featured-photo-wrap">
                            <img id="featured-tech-photo"
                                 src="<?php echo htmlspecialchars($initial_technician['foto']); ?>"
                                 alt="<?php echo htmlspecialchars($initial_technician['name']); ?>"
                                 class="featured-photo">
                        </div>

                        <div class="featured-info">
                            <div class="featured-topline">
                                <span class="online-badge" id="featured-online" data-i18n-skip>
                                    <span class="online-dot"></span> Online
                                </span>
                                <span class="featured-caption">Technicians options</span>
                            </div>

                            <h3 class="featured-name" id="featured-tech-name"><?php echo htmlspecialchars($initial_technician['name']); ?></h3>
                            <p class="featured-specialty" id="featured-tech-specialty"><?php echo htmlspecialchars($initial_technician['spesialis']); ?></p>

                            <div class="featured-badges">
                                <span class="pill-verified">
                                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                    Verified Technician
                                </span>
                                <span class="pill-experience">
                                    <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                                    <span><span id="featured-tech-exp"><?php echo (int)$initial_technician['experience']; ?></span>+ Years Experience</span>
                                </span>
                            </div>

                            <div class="featured-rating">
                                <i data-lucide="star" class="w-4 h-4 fill-amber-400 text-amber-400"></i>
                                <strong id="featured-tech-rating"><?php echo number_format((float)$initial_technician['rating'], 1, ',', '.'); ?></strong>
                                <span id="featured-tech-reviews" data-i18n-skip>(<?php echo (int)$initial_technician['reviews']; ?> Reviews)</span>
                            </div>
                        </div>

                        <button type="button" id="next-tech" class="featured-arrow" title="View technicians next" aria-label="View technicians next">
                            <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </button>
                    </article>

                    <div id="tech-dots" class="tech-dots" aria-label="Choose technicians">
                        <?php foreach ($visible_technicians as $index => $t) { ?>
                            <button type="button"
                                    class="tech-dot <?php echo $index === 0 ? 'is-active' : ''; ?>"
                                    data-tech-id="<?php echo (int)$t['id']; ?>"
                                    aria-label="Choose <?php echo htmlspecialchars($t['name']); ?>"></button>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <div class="empty-state">
                        <i data-lucide="user-round-x" class="w-5 h-5"></i>
                        <p>Not yet available technicians that terdaftar. You tetap bisa mengirim permintaan and we will mencarikan technicians for You.</p>
                    </div>
                <?php } ?>

                <?php if ($error) { ?>
                    <div class="form-alert" role="alert">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php } ?>

                <form action="/PWL-SAS/actions/technician_booking.php" method="POST" id="booking-form" class="booking-form" novalidate>
                    <div class="form-grid">
                        
                        <div class="field">
                            <label class="field-label" for="fullname">
                                <i data-lucide="user-round" class="w-3.5 h-3.5"></i> Fullname
                            </label>
                            <div class="input-wrap">
                                <i data-lucide="user-round" class="field-icon"></i>
                                <input type="text" id="fullname" name="name" class="field-input"
                                       placeholder="Fill the fullname" autocomplete="name"
                                       value="<?php echo $value('name'); ?>" required>
                            </div>
                        </div>

                        
                        <div class="field">
                            <label class="field-label" for="phone">
                                <i data-lucide="phone" class="w-3.5 h-3.5"></i> Phone Number
                            </label>
                            <div class="input-wrap">
                                <i data-lucide="phone" class="field-icon"></i>
                                <input type="tel" id="phone" name="phone" class="field-input"
                                       placeholder="+62 8789 6767 676" autocomplete="tel"
                                       value="<?php echo $value('phone'); ?>" required>
                            </div>
                        </div>

                        
                        <div class="field">
                            <label class="field-label" for="service">
                                <i data-lucide="wrench" class="w-3.5 h-3.5"></i> Type of Services
                            </label>
                            <div class="input-wrap">
                                <i data-lucide="wrench" class="field-icon"></i>
                                <select id="service" name="service_id" class="field-input field-select" required>
                                    <?php if (empty($services)) { ?>
                                        <option value="">Not yet available services</option>
                                    <?php } ?>
                                    <?php foreach ($services as $s) { ?>
                                        <option value="<?php echo (int)$s['service_id']; ?>"
                                            <?php echo $initial_service_id === (int)$s['service_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($s['service_name']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <i data-lucide="chevron-down" class="select-chevron"></i>
                            </div>
                        </div>

                        
                        <div class="field">
                            <label class="field-label" for="technician">
                                <i data-lucide="user-round" class="w-3.5 h-3.5"></i> Technician
                            </label>
                            <div class="input-wrap">
                                <i data-lucide="user-round" class="field-icon"></i>
                                <select id="technician" name="technician_id" class="field-input field-select" required>
                                    <?php if (empty($available_techs)) { ?>
                                        <option value="0">Choose otomatis</option>
                                    <?php } ?>
                                    <?php foreach ($available_techs as $t) { ?>
                                        <option value="<?php echo (int)$t['id']; ?>"
                                            <?php echo $initial_technician_id === (int)$t['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($t['name']); ?> - <?php echo htmlspecialchars($t['spesialis']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <i data-lucide="chevron-down" class="select-chevron"></i>
                            </div>
                        </div>

                        
                        <div class="field">
                            <label class="field-label" for="visit-date">
                                <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i> Date of Visit
                            </label>
                            <div class="input-wrap">
                                <i data-lucide="calendar-days" class="field-icon"></i>
                                <input type="date" id="visit-date" name="date" class="field-input"
                                       min="<?php echo date('Y-m-d'); ?>"
                                       value="<?php echo $value('date'); ?>" required>
                            </div>
                        </div>

                        
                        <div class="field">
                            <label class="field-label" for="visit-time">
                                <i data-lucide="clock-3" class="w-3.5 h-3.5"></i> Time
                            </label>
                            <div class="input-wrap">
                                <i data-lucide="clock-3" class="field-icon"></i>
                                <input type="time" id="visit-time" name="time" class="field-input"
                                       value="<?php echo $value('time'); ?>" required>
                            </div>
                        </div>

                        
                        <div class="field field-full">
                            <label class="field-label" for="address">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i> Complete Address
                            </label>
                            <div class="input-wrap">
                                <i data-lucide="map-pin" class="field-icon field-icon-textarea"></i>
                                <textarea id="address" name="address" class="field-input field-textarea"
                                          placeholder="Fill your address" rows="2" required><?php echo $value('address'); ?></textarea>
                            </div>
                        </div>

                        
                        <div class="field field-full">
                            <label class="field-label" for="notes">
                                <i data-lucide="message-square-text" class="w-3.5 h-3.5"></i> Note/Complain
                            </label>
                            <div class="input-wrap">
                                <i data-lucide="message-square-text" class="field-icon field-icon-textarea"></i>
                                <textarea id="notes" name="complaint" class="field-input field-textarea"
                                          placeholder="Fill your complain" rows="2"><?php echo $value('complaint'); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn" id="submit-btn">
                        <span class="submit-label">
                            <i data-lucide="send" class="w-[17px] h-[17px]"></i>
                            <span>Send request</span>
                        </span>
                        <i data-lucide="arrow-right" class="w-[18px] h-[18px]"></i>
                    </button>
                </form>
            </section>
        </section>

        
        <aside class="booking-side" aria-label="Ringkasan booking">

            
            <section class="trusted-banner">
                <span class="trusted-ring trusted-ring-1" aria-hidden="true"></span>
                <span class="trusted-ring trusted-ring-2" aria-hidden="true"></span>
                <div class="trusted-content">
                    <span class="trusted-icon">
                        <i data-lucide="shield-check" class="w-[22px] h-[22px]"></i>
                    </span>
                    <div>
                        <h2 class="trusted-title">Trusted &amp; Professional</h2>
                        <p class="trusted-copy">Our technicians are certified and ready to help you.</p>
                    </div>
                </div>
                <img
                    src="https://images.pexels.com/photos/8005368/pexels-photo-8005368.jpeg?auto=compress&cs=tinysrgb&w=700"
                    alt=""
                    class="trusted-photo"
                    loading="lazy"
                >
                <span class="trusted-photo-fade" aria-hidden="true"></span>
            </section>

            
            <section class="panel summary-card" aria-label="Ringkasan">
                <button type="button" class="summary-row" data-open-modal="summary">
                    <span class="summary-icon"><i data-lucide="clipboard-list" class="w-[19px] h-[19px]"></i></span>
                    <span class="summary-copy">
                        <span class="summary-title">Booking Summary</span>
                        <span class="summary-sub">View your booking details</span>
                    </span>
                    <i data-lucide="chevron-right" class="summary-chevron"></i>
                </button>

                <button type="button" class="summary-row" data-open-modal="technician">
                    <span class="summary-icon"><i data-lucide="user-round" class="w-[19px] h-[19px]"></i></span>
                    <span class="summary-copy">
                        <span class="summary-title">Technician</span>
                        <span class="summary-sub" id="summary-tech-name" data-i18n-skip><?php echo $initial_technician ? htmlspecialchars($initial_technician['name']) : 'Choose otomatis'; ?></span>
                    </span>
                    <?php if ($initial_technician) { ?>
                        <img id="summary-tech-photo" class="summary-avatar" src="<?php echo htmlspecialchars($initial_technician['foto']); ?>" alt="">
                    <?php } else { ?>
                        <img id="summary-tech-photo" class="summary-avatar" src="" alt="" hidden>
                    <?php } ?>
                    <i data-lucide="chevron-right" class="summary-chevron"></i>
                </button>

                <button type="button" class="summary-row" data-open-modal="services">
                    <span class="summary-icon"><i data-lucide="settings" class="w-[19px] h-[19px]"></i></span>
                    <span class="summary-copy">
                        <span class="summary-title">Services</span>
                        <span class="summary-sub" id="summary-service-name" data-i18n-skip><?php echo $initial_services ? htmlspecialchars($initial_services['service_name']) : 'Not yet selected'; ?></span>
                    </span>
                    <i data-lucide="chevron-right" class="summary-chevron"></i>
                </button>
            </section>

            
            <section class="panel selected-section" aria-labelledby="selected-title">
                <div class="selected-head">
                    <h2 id="selected-title" class="selected-title">Your Selected Technician</h2>
                    <span class="online-badge"><span class="online-dot"></span> Online</span>
                </div>

                <div class="selected-tech-panel">
                    <img id="selected-tech-photo"
                         src="<?php echo $initial_technician ? htmlspecialchars($initial_technician['foto']) : ''; ?>"
                         alt="<?php echo $initial_technician ? htmlspecialchars($initial_technician['name']) : ''; ?>"
                         class="selected-photo">

                    <div class="selected-info">
                        <h3 id="selected-tech-name"><?php echo $initial_technician ? htmlspecialchars($initial_technician['name']) : 'Not yet selected'; ?></h3>
                        <p id="selected-tech-specialty"><?php echo $initial_technician ? htmlspecialchars($initial_technician['spesialis']) : 'Choose technicians terlebih dahulu'; ?></p>
                        <div class="selected-rating">
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400 text-amber-400"></i>
                            <strong id="selected-tech-rating"><?php echo $initial_technician ? number_format((float)$initial_technician['rating'], 1, ',', '.') : '-'; ?></strong>
                            <span id="selected-tech-reviews" data-i18n-skip><?php echo $initial_technician ? '(' . (int)$initial_technician['reviews'] . ' Reviews)' : ''; ?></span>
                        </div>
                    </div>

                    <button type="button" id="change-tech" class="selected-arrow" aria-label="Ganti technicians">
                        <i data-lucide="arrow-right" class="w-[18px] h-[18px]"></i>
                    </button>
                </div>

                <div class="selected-features">
                    <div class="selected-feature">
                        <span class="feature-icon"><i data-lucide="shield-check" class="w-4 h-4"></i></span>
                        <span>Verified</span>
                    </div>
                    <div class="selected-feature">
                        <span class="feature-icon"><i data-lucide="badge-check" class="w-4 h-4"></i></span>
                        <span><span id="selected-tech-years"><?php echo $initial_technician ? (int)$initial_technician['experience'] : '0'; ?></span>+ Years</span>
                    </div>
                    <div class="selected-feature">
                        <span class="feature-icon"><i data-lucide="users-round" class="w-4 h-4"></i></span>
                        <span>Good Feedback</span>
                    </div>
                </div>
            </section>

            
            <section class="panel why-section" aria-labelledby="why-title">
                <h2 id="why-title" class="why-title">Why Choose Us?</h2>
                <div class="why-grid">
                    <div class="why-item">
                        <span class="why-icon"><i data-lucide="zap" class="w-[18px] h-[18px]"></i></span>
                        <div>
                            <p class="why-heading">Fast Response</p>
                            <p class="why-copy">Get help quickly</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <span class="why-icon"><i data-lucide="users-round" class="w-[18px] h-[18px]"></i></span>
                        <div>
                            <p class="why-heading">Professional Team</p>
                            <p class="why-copy">Experienced &amp; certified</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <span class="why-icon"><i data-lucide="credit-card" class="w-[18px] h-[18px]"></i></span>
                        <div>
                            <p class="why-heading">Secure Payment</p>
                            <p class="why-copy">Multiple payment methods</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <span class="why-icon"><i data-lucide="shield-check" class="w-[18px] h-[18px]"></i></span>
                        <div>
                            <p class="why-heading">100% Satisfaction</p>
                            <p class="why-copy">Your trust is our priority</p>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</div>


<div id="modal-technician" class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-tech-title" aria-hidden="true">
    <div class="modal-backdrop" data-close-modal></div>
    <div class="modal-panel modal-panel-lg">
        <div class="modal-head">
            <div>
                <p class="modal-eyebrow">Available Technician</p>
                <h2 id="modal-tech-title" class="modal-title">Choose technicians You</h2>
                <p class="modal-subtitle">All technicians terverifikasi and siap membantu.</p>
            </div>
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i>
            </button>
        </div>

        <div class="modal-search">
            <i data-lucide="search" class="w-4 h-4"></i>
            <input type="search" id="tech-search" placeholder="Search name atau keahlian technicians...">
        </div>

        <div id="tech-modal-list" class="modal-tech-list" data-i18n-skip></div>
        <p id="tech-empty" class="modal-empty" hidden>No available technicians that match with search.</p>
    </div>
</div>


<div id="modal-services" class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-service-title" aria-hidden="true">
    <div class="modal-backdrop" data-close-modal></div>
    <div class="modal-panel modal-panel-md">
        <div class="modal-head">
            <div>
                <p class="modal-eyebrow">Our Services</p>
                <h2 id="modal-service-title" class="modal-title">Choose service type</h2>
                <p class="modal-subtitle">Price akhir menyesuaikan kondisi devices.</p>
            </div>
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i>
            </button>
        </div>

        <div id="service-modal-list" class="modal-service-list" data-i18n-skip></div>
    </div>
</div>


<div id="modal-summary" class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-summary-title" aria-hidden="true">
    <div class="modal-backdrop" data-close-modal></div>
    <div class="modal-panel modal-panel-md">
        <div class="modal-head">
            <div>
                <p class="modal-eyebrow">Booking Summary</p>
                <h2 id="modal-summary-title" class="modal-title">Ringkasan permintaan</h2>
                <p class="modal-subtitle">Periksa back details before mengirim permintaan.</p>
            </div>
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup">
                <i data-lucide="x" class="w-[18px] h-[18px]"></i>
            </button>
        </div>

        <div class="summary-details">
            <div class="summary-details-row">
                <span>Name full</span>
                <strong id="summary-name">-</strong>
            </div>
            <div class="summary-details-row">
                <span>Nomor phone</span>
                <strong id="summary-phone">-</strong>
            </div>
            <div class="summary-details-row">
                <span>Services</span>
                <strong id="summary-service" data-i18n-skip>-</strong>
            </div>
            <div class="summary-details-row">
                <span>Technicians</span>
                <strong id="summary-technician" data-i18n-skip>-</strong>
            </div>
            <div class="summary-details-row">
                <span>Schedule</span>
                <strong id="summary-schedule">-</strong>
            </div>
            <div class="summary-details-row">
                <span>Address</span>
                <strong id="summary-address">-</strong>
            </div>
            <div class="summary-details-row">
                <span>Notes</span>
                <strong id="summary-notes">-</strong>
            </div>
        </div>

        <div class="modal-foot">
            <button type="button" class="btn-ghost" data-close-modal>Back</button>
            <button type="button" id="summary-send" class="btn-primary">
                <i data-lucide="send" class="w-4 h-4"></i> Kirim permintaan
            </button>
        </div>
    </div>
</div>


<div id="modal-success" class="modal" role="dialog" aria-modal="true" aria-labelledby="success-title" aria-hidden="true">
    <div class="modal-backdrop" data-close-modal></div>
    <div class="modal-panel modal-panel-md success-panel">
        <div class="success-check">
            <i data-lucide="check" class="w-8 h-8"></i>
        </div>
        <p class="modal-eyebrow">Request Sent</p>
        <h2 id="success-title" class="success-title">Permintaan berhasil dikirim!</h2>
        <p class="success-copy">Tim technicians we will menghubungi You for konfirmasi schedule.</p>

        <div class="success-code-box">
            <span>Nomor booking</span>
            <strong id="success-code"><?php echo htmlspecialchars($success['kode'] ?? '-'); ?></strong>
        </div>

        <div class="success-details">
            <div><span>Technicians</span><strong id="success-tech"><?php echo htmlspecialchars($success['technicians'] ?? '-'); ?></strong></div>
            <div><span>Services</span><strong id="success-service"><?php echo htmlspecialchars($success['services'] ?? '-'); ?></strong></div>
            <div><span>Schedule</span><strong id="success-schedule"><?php echo htmlspecialchars($success['schedule'] ?? '-'); ?></strong></div>
        </div>

        <div class="modal-foot justify-center">
            <a href="/PWL-SAS/mainpage.php" class="btn-ghost">Back ke home</a>
            <button type="button" class="btn-primary" data-close-modal>Booking lagi</button>
        </div>
    </div>
</div>


<div id="toast" class="toast" role="status" aria-live="polite">
    <span class="toast-icon"><i data-lucide="check" class="w-4 h-4"></i></span>
    <span id="toast-message" data-i18n-skip>Technicians selected.</span>
</div>

<?php

$extraScripts = '<script>window.TECHHUB_BOOKING = ' . ($data_js_json ?: '{}') . ';</script>'
    . '<script src="/PWL-SAS/assets/js/technician.js?v=' . filemtime(__DIR__ . '/../../assets/js/technician.js') . '"></script>';

page_end($extraScripts);
?>
