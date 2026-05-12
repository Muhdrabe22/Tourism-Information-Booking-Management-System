<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
$pageTitle = 'Book Now - Katsina Tourism';
include 'includes/header.php';

$pdo = getDB();
$type = sanitize($_GET['type'] ?? '');
$id = (int)($_GET['id'] ?? 0);

// Get item based on type
$item = null;
if ($type === 'hotel' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM hotels WHERE id=? AND status='active'");
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
} elseif ($type === 'package' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM tour_packages WHERE id=? AND status='active'");
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
} elseif ($type === 'attraction' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM attractions WHERE id=? AND status='active'");
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
}

$hotels = $pdo->query("SELECT id, name, price_per_night FROM hotels WHERE status='active'")->fetchAll(PDO::FETCH_ASSOC);
$packages = $pdo->query("SELECT id, title, price FROM tour_packages WHERE status='active'")->fetchAll(PDO::FETCH_ASSOC);
$attractions = $pdo->query("SELECT id, name, entry_fee FROM attractions WHERE status='active'")->fetchAll(PDO::FETCH_ASSOC);

// Process booking
$success = false;
$booking_ref = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_type = sanitize($_POST['booking_type'] ?? '');
    $item_id = (int)($_POST['item_id'] ?? 0);
    $checkin = sanitize($_POST['checkin_date'] ?? '');
    $checkout = sanitize($_POST['checkout_date'] ?? '');
    $persons = max(1, (int)($_POST['persons'] ?? 1));
    $guest_name = sanitize($_POST['guest_name'] ?? '');
    $guest_email = sanitize($_POST['guest_email'] ?? '');
    $guest_phone = sanitize($_POST['guest_phone'] ?? '');
    $special_requests = sanitize($_POST['special_requests'] ?? '');
    $payment_method = sanitize($_POST['payment_method'] ?? '');

    if ($guest_name && $guest_email && $guest_phone && $booking_type && $item_id) {
        // Get item details
        $item_name = '';
        $amount = 0;
        if ($booking_type === 'hotel') {
            $s = $pdo->prepare("SELECT name, price_per_night FROM hotels WHERE id=?");
            $s->execute([$item_id]);
            $h = $s->fetch(PDO::FETCH_ASSOC);
            if ($h) {
                $item_name = $h['name'];
                $nights = max(1, (strtotime($checkout) - strtotime($checkin)) / 86400);
                $amount = $h['price_per_night'] * $nights * $persons;
            }
        } elseif ($booking_type === 'package') {
            $s = $pdo->prepare("SELECT title, price FROM tour_packages WHERE id=?");
            $s->execute([$item_id]);
            $p = $s->fetch(PDO::FETCH_ASSOC);
            if ($p) { $item_name = $p['title']; $amount = $p['price'] * $persons; }
        } elseif ($booking_type === 'attraction') {
            $s = $pdo->prepare("SELECT name, entry_fee FROM attractions WHERE id=?");
            $s->execute([$item_id]);
            $a = $s->fetch(PDO::FETCH_ASSOC);
            if ($a) { $item_name = $a['name']; $amount = $a['entry_fee'] * $persons; }
        }

        $booking_ref = generateBookingRef();
        $user_id = $_SESSION['user_id'] ?? null;

        $stmt = $pdo->prepare("INSERT INTO bookings (booking_ref, user_id, booking_type, item_id, item_name, checkin_date, checkout_date, persons, total_amount, guest_name, guest_email, guest_phone, special_requests, payment_status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$booking_ref, $user_id, $booking_type, $item_id, $item_name, $checkin, $checkout, $persons, $amount, $guest_name, $guest_email, $guest_phone, $special_requests, 'pending']);
        $success = true;
    } else {
        flashMessage('error', 'Please fill in all required fields');
    }
}
?>

<div class="page-header">
    <h1><?= $success ? 'Booking Confirmed! 🎉' : 'Book Your Experience' ?></h1>
    <p><?= $success ? 'Your booking has been received successfully' : 'Complete your booking in a few simple steps' ?></p>
    <div class="breadcrumb">
        <a href="index.php">Home</a><span>/</span><span>Book Now</span>
    </div>
</div>

<section class="section">
<?php if ($success): ?>
<!-- SUCCESS STATE -->
<div style="max-width:600px;margin:0 auto;text-align:center;">
    <div style="background:white;border-radius:24px;padding:50px 40px;box-shadow:var(--shadow-lg);">
        <div style="width:80px;height:80px;background:linear-gradient(135deg,#28a745,#5cb85c);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:2.5rem;">✅</div>
        <h2 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin-bottom:10px;">Booking Confirmed!</h2>
        <p style="color:var(--text-light);margin-bottom:24px;">Your booking has been received. We'll contact you shortly to confirm details.</p>

        <div style="background:var(--cream);border-radius:16px;padding:24px;margin-bottom:24px;border:2px dashed var(--gold);">
            <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:8px;">Your Booking Reference</p>
            <p style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--primary);font-weight:700;"><?= $booking_ref ?></p>
            <p style="font-size:0.82rem;color:var(--text-light);margin-top:8px;">Save this reference for future correspondence</p>
        </div>

        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
            <a href="index.php" class="btn btn-outline"><i class="fas fa-home"></i> Back to Home</a>
            <a href="dashboard.php" class="btn btn-primary"><i class="fas fa-list"></i> My Bookings</a>
        </div>
    </div>
</div>

<?php else: ?>
<!-- BOOKING FORM -->
<div style="display:grid;grid-template-columns:1.5fr 1fr;gap:32px;align-items:start;">

    <div style="background:white;border-radius:20px;padding:36px;box-shadow:var(--shadow);">
        <h3 style="font-family:'Playfair Display',serif;font-size:1.5rem;margin-bottom:28px;color:var(--primary);">
            <i class="fas fa-calendar-check"></i> Booking Details
        </h3>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Booking Type *</label>
                <select name="booking_type" class="form-control" id="bookingType" onchange="updateItems()" required>
                    <option value="">Select Booking Type</option>
                    <option value="hotel" <?= ($type === 'hotel') ? 'selected' : '' ?>>🏨 Hotel Accommodation</option>
                    <option value="package" <?= ($type === 'package') ? 'selected' : '' ?>>🗺️ Tour Package</option>
                    <option value="attraction" <?= ($type === 'attraction') ? 'selected' : '' ?>>🏛️ Attraction Visit</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Select Item *</label>
                <select name="item_id" class="form-control" id="itemSelect" required>
                    <option value="">-- Choose --</option>
                    <?php if ($type === 'hotel'): ?>
                        <?php foreach ($hotels as $h): ?>
                        <option value="<?= $h['id'] ?>" data-price="<?= $h['price_per_night'] ?>" data-unit="per night" <?= ($id == $h['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($h['name']) ?> - <?= formatCurrency($h['price_per_night']) ?>/night
                        </option>
                        <?php endforeach; ?>
                    <?php elseif ($type === 'package'): ?>
                        <?php foreach ($packages as $p): ?>
                        <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>" data-unit="per person" <?= ($id == $p['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['title']) ?> - <?= formatCurrency($p['price']) ?>/person
                        </option>
                        <?php endforeach; ?>
                    <?php elseif ($type === 'attraction'): ?>
                        <?php foreach ($attractions as $a): ?>
                        <option value="<?= $a['id'] ?>" data-price="<?= $a['entry_fee'] ?>" data-unit="per person" <?= ($id == $a['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['name']) ?> - <?= formatCurrency($a['entry_fee']) ?>/person
                        </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Select booking type first</option>
                    <?php endif; ?>
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Check-in / Visit Date *</label>
                    <input type="date" name="checkin_date" class="form-control" min="<?= date('Y-m-d') ?>" required onchange="calcTotal()">
                </div>
                <div class="form-group" id="checkoutGroup">
                    <label class="form-label">Check-out Date</label>
                    <input type="date" name="checkout_date" class="form-control" id="checkoutDate" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" onchange="calcTotal()">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Number of Persons *</label>
                <input type="number" name="persons" class="form-control" min="1" max="50" value="1" id="personsInput" onchange="calcTotal()" required>
            </div>

            <hr style="border:1px solid #f0e8dc;margin:24px 0;">
            <h4 style="font-family:'Playfair Display',serif;margin-bottom:18px;color:var(--primary);">Guest Information</h4>

            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="guest_name" class="form-control" placeholder="Your full name" value="<?= htmlspecialchars($_SESSION['fullname'] ?? '') ?>" required>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="guest_email" class="form-control" placeholder="your@email.com" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number *</label>
                    <input type="tel" name="guest_phone" class="form-control" placeholder="08012345678" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Special Requests</label>
                <textarea name="special_requests" class="form-control" rows="3" placeholder="Dietary requirements, accessibility needs, special occasions..."></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-control">
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="cash">Pay on Arrival</option>
                    <option value="card">Online Card Payment</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:16px;font-size:1.05rem;margin-top:8px;">
                <i class="fas fa-check-circle"></i> Confirm Booking
            </button>
        </form>
    </div>

    <!-- BOOKING SUMMARY -->
    <div>
        <?php if ($item): ?>
        <div style="background:white;border-radius:20px;overflow:hidden;box-shadow:var(--shadow);margin-bottom:24px;">
            <div style="height:160px;background:linear-gradient(135deg,var(--primary),var(--gold));display:flex;align-items:center;justify-content:center;font-size:5rem;">
                <?= $type === 'hotel' ? '🏨' : ($type === 'package' ? '🗺️' : '🏛️') ?>
            </div>
            <div style="padding:24px;">
                <div class="badge badge-primary" style="margin-bottom:10px;"><?= ucfirst($type) ?></div>
                <h4 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:8px;">
                    <?= htmlspecialchars($item['name'] ?? $item['title'] ?? '') ?>
                </h4>
                <p style="color:var(--text-light);font-size:0.88rem;line-height:1.7;">
                    <?= mb_substr(htmlspecialchars($item['description']), 0, 150) ?>...
                </p>
                <?php if ($type === 'hotel'): ?>
                <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f0e8dc;">
                    <span style="font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--primary);font-weight:700;"><?= formatCurrency($item['price_per_night']) ?></span>
                    <span style="color:var(--text-light);font-size:0.85rem;"> per night</span>
                </div>
                <?php elseif ($type === 'package'): ?>
                <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f0e8dc;">
                    <span style="font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--primary);font-weight:700;"><?= formatCurrency($item['price']) ?></span>
                    <span style="color:var(--text-light);font-size:0.85rem;"> per person</span>
                </div>
                <?php elseif ($type === 'attraction'): ?>
                <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f0e8dc;">
                    <span style="font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--primary);font-weight:700;"><?= formatCurrency($item['entry_fee']) ?></span>
                    <span style="color:var(--text-light);font-size:0.85rem;"> per person</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <div style="background:white;border-radius:20px;padding:24px;box-shadow:var(--shadow);margin-bottom:20px;">
            <h4 style="font-family:'Playfair Display',serif;margin-bottom:16px;color:var(--primary);">Price Summary</h4>
            <div id="priceBreakdown">
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f5f0e8;font-size:0.9rem;">
                    <span style="color:var(--text-light);">Base Price</span>
                    <span id="basePrice">₦0.00</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f5f0e8;font-size:0.9rem;">
                    <span style="color:var(--text-light);">Persons</span>
                    <span id="personsDisplay">1</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:12px 0;font-size:1.1rem;font-weight:700;color:var(--primary);">
                    <span>Total Amount</span>
                    <span id="totalAmount">₦0.00</span>
                </div>
            </div>
        </div>

        <div style="background:linear-gradient(135deg,var(--cream),white);border-radius:16px;padding:20px;border:1px solid var(--sand);">
            <h5 style="font-weight:600;margin-bottom:12px;font-size:0.9rem;">Why Book With Us?</h5>
            <?php foreach(['No hidden charges', 'Free cancellation (48hrs)', '24/7 customer support', 'Verified local guides', 'Secure booking process'] as $benefit): ?>
            <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;font-size:0.85rem;color:var(--text-light);">
                <i class="fas fa-check-circle" style="color:green;"></i> <?= $benefit ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
const hotels = <?= json_encode($hotels) ?>;
const packages = <?= json_encode($packages) ?>;
const attractions = <?= json_encode($attractions) ?>;

function updateItems() {
    const type = document.getElementById('bookingType').value;
    const select = document.getElementById('itemSelect');
    select.innerHTML = '<option value="">-- Choose --</option>';

    let items = [];
    if (type === 'hotel') items = hotels.map(h => ({id: h.id, label: h.name + ' - ₦' + parseFloat(h.price_per_night).toLocaleString() + '/night', price: h.price_per_night}));
    else if (type === 'package') items = packages.map(p => ({id: p.id, label: p.title + ' - ₦' + parseFloat(p.price).toLocaleString() + '/person', price: p.price}));
    else if (type === 'attraction') items = attractions.map(a => ({id: a.id, label: a.name + ' - ₦' + parseFloat(a.entry_fee).toLocaleString() + '/person', price: a.entry_fee}));

    items.forEach(item => {
        const opt = document.createElement('option');
        opt.value = item.id;
        opt.dataset.price = item.price;
        opt.textContent = item.label;
        select.appendChild(opt);
    });
    calcTotal();
}

function calcTotal() {
    const type = document.getElementById('bookingType').value;
    const select = document.getElementById('itemSelect');
    const selectedOpt = select.options[select.selectedIndex];
    const price = parseFloat(selectedOpt?.dataset?.price || 0);
    const persons = parseInt(document.getElementById('personsInput').value || 1);
    const checkin = document.querySelector('[name=checkin_date]').value;
    const checkout = document.getElementById('checkoutDate').value;

    let total = 0;
    let base = price;

    if (type === 'hotel' && checkin && checkout) {
        const nights = Math.max(1, (new Date(checkout) - new Date(checkin)) / 86400000);
        total = price * nights * persons;
        base = price * nights;
        document.getElementById('personsDisplay').textContent = persons + ' person(s) × ' + nights + ' night(s)';
    } else {
        total = price * persons;
        document.getElementById('personsDisplay').textContent = persons + ' person(s)';
    }

    document.getElementById('basePrice').textContent = '₦' + base.toLocaleString('en-NG', {minimumFractionDigits: 2});
    document.getElementById('totalAmount').textContent = '₦' + total.toLocaleString('en-NG', {minimumFractionDigits: 2});
}

document.getElementById('itemSelect').addEventListener('change', calcTotal);
calcTotal();
</script>
<?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
