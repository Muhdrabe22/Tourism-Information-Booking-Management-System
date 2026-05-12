<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
requireLogin();
$pageTitle = 'My Dashboard - Katsina Tourism';
include 'includes/header.php';

$pdo = getDB();
$user_id = $_SESSION['user_id'];

$bookings = $pdo->prepare("SELECT * FROM bookings WHERE user_id=? ORDER BY created_at DESC");
$bookings->execute([$user_id]);
$bookings = $bookings->fetchAll(PDO::FETCH_ASSOC);

$user = $pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$user_id]);
$user = $user->fetch(PDO::FETCH_ASSOC);

$total_spent = array_sum(array_column($bookings, 'total_amount'));
$confirmed = count(array_filter($bookings, fn($b) => $b['booking_status'] === 'confirmed'));
?>

<div class="page-header">
    <h1>My Dashboard</h1>
    <p>Welcome back, <?= htmlspecialchars($user['fullname']) ?>!</p>
    <div class="breadcrumb">
        <a href="index.php">Home</a><span>/</span><span>Dashboard</span>
    </div>
</div>

<section class="section">
    <!-- STATS -->
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:36px;">
        <?php
        $stats = [
            ['Total Bookings', count($bookings), 'fas fa-calendar-check', '#8B1A1A'],
            ['Confirmed', $confirmed, 'fas fa-check-circle', '#28a745'],
            ['Total Spent', formatCurrency($total_spent), 'fas fa-money-bill-wave', '#C9A84C'],
            ['Member Since', date('M Y', strtotime($user['created_at'])), 'fas fa-user', '#1A3A5C'],
        ];
        foreach ($stats as $s): ?>
        <div style="background:white;border-radius:16px;padding:24px;box-shadow:var(--shadow);display:flex;align-items:center;gap:16px;">
            <div style="width:48px;height:48px;background:<?= $s[3] ?>22;border-radius:12px;display:flex;align-items:center;justify-content:center;color:<?= $s[3] ?>;font-size:1.3rem;">
                <i class="<?= $s[2] ?>"></i>
            </div>
            <div>
                <div style="font-size:0.8rem;color:var(--text-light);font-weight:500;"><?= $s[0] ?></div>
                <div style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--text);"><?= $s[1] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div style="display:grid;grid-template-columns:1fr 2fr;gap:28px;align-items:start;">
        <!-- PROFILE CARD -->
        <div style="background:white;border-radius:20px;padding:28px;box-shadow:var(--shadow);">
            <div style="text-align:center;margin-bottom:24px;padding-bottom:24px;border-bottom:1px solid #f0e8dc;">
                <div style="width:70px;height:70px;background:linear-gradient(135deg,var(--primary),var(--gold));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;color:white;font-weight:700;margin:0 auto 14px;">
                    <?= strtoupper(substr($user['fullname'], 0, 1)) ?>
                </div>
                <h4 style="font-family:'Playfair Display',serif;font-size:1.1rem;"><?= htmlspecialchars($user['fullname']) ?></h4>
                <p style="color:var(--text-light);font-size:0.85rem;"><?= htmlspecialchars($user['email']) ?></p>
                <span class="badge badge-gold" style="margin-top:8px;">Tourist Member</span>
            </div>
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;align-items:center;gap:10px;font-size:0.88rem;">
                    <i class="fas fa-phone" style="color:var(--gold);width:18px;"></i>
                    <span style="color:var(--text-light);"><?= htmlspecialchars($user['phone'] ?? 'Not provided') ?></span>
                </div>
                <div style="display:flex;align-items:center;gap:10px;font-size:0.88rem;">
                    <i class="fas fa-calendar" style="color:var(--gold);width:18px;"></i>
                    <span style="color:var(--text-light);">Joined <?= date('F Y', strtotime($user['created_at'])) ?></span>
                </div>
            </div>
            <div style="margin-top:20px;display:flex;flex-direction:column;gap:10px;">
                <a href="book.php" class="btn btn-primary btn-sm" style="justify-content:center;"><i class="fas fa-plus"></i> New Booking</a>
                <a href="attractions.php" class="btn btn-outline btn-sm" style="justify-content:center;"><i class="fas fa-compass"></i> Explore</a>
            </div>
        </div>

        <!-- BOOKINGS TABLE -->
        <div style="background:white;border-radius:20px;overflow:hidden;box-shadow:var(--shadow);">
            <div style="padding:20px 24px;border-bottom:1px solid #f0e8dc;display:flex;justify-content:space-between;align-items:center;">
                <h4 style="font-family:'Playfair Display',serif;font-size:1.1rem;">My Bookings</h4>
                <a href="book.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> New Booking</a>
            </div>
            <?php if (empty($bookings)): ?>
            <div style="padding:60px 24px;text-align:center;">
                <div style="font-size:3rem;margin-bottom:14px;">📅</div>
                <h4 style="font-family:'Playfair Display',serif;margin-bottom:8px;">No Bookings Yet</h4>
                <p style="color:var(--text-light);margin-bottom:20px;">Start exploring Katsina's amazing destinations</p>
                <a href="book.php" class="btn btn-primary btn-sm">Book Now</a>
            </div>
            <?php else: ?>
            <div class="table-wrapper" style="border-radius:0;box-shadow:none;">
                <table>
                    <thead>
                        <tr>
                            <th>Ref</th>
                            <th>Item</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><code style="font-size:0.8rem;background:var(--cream);padding:3px 8px;border-radius:6px;"><?= $b['booking_ref'] ?></code></td>
                            <td style="font-weight:500;"><?= htmlspecialchars(mb_substr($b['item_name'], 0, 30)) ?></td>
                            <td><span class="badge badge-primary"><?= ucfirst($b['booking_type']) ?></span></td>
                            <td style="font-size:0.85rem;color:var(--text-light);"><?= $b['checkin_date'] ?: date('d M Y', strtotime($b['created_at'])) ?></td>
                            <td style="font-weight:600;color:var(--primary);"><?= formatCurrency($b['total_amount']) ?></td>
                            <td>
                                <span style="padding:3px 10px;border-radius:12px;font-size:0.78rem;font-weight:600;background:<?= $b['booking_status']==='confirmed'?'#d4edda':'#fff3cd' ?>;color:<?= $b['booking_status']==='confirmed'?'#155724':'#856404' ?>;">
                                    <?= ucfirst($b['booking_status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
