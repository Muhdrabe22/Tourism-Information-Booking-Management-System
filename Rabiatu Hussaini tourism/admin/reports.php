<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();

$pdo = getDB();
$pageTitle = 'Reports & Analytics';

$total_revenue = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM bookings")->fetchColumn();
$monthly_revenue = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM bookings WHERE strftime('%Y-%m', created_at) = strftime('%Y-%m','now')")->fetchColumn();
$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$confirmed_bookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status='confirmed'")->fetchColumn();

$by_type = $pdo->query("SELECT booking_type, COUNT(*) as count, SUM(total_amount) as revenue FROM bookings GROUP BY booking_type")->fetchAll(PDO::FETCH_ASSOC);
$monthly = $pdo->query("SELECT strftime('%Y-%m', created_at) as month, COUNT(*) as bookings, SUM(total_amount) as revenue FROM bookings GROUP BY month ORDER BY month DESC LIMIT 12")->fetchAll(PDO::FETCH_ASSOC);
$top_attractions = $pdo->query("SELECT a.name, COUNT(b.id) as visits FROM attractions a LEFT JOIN bookings b ON b.item_id=a.id AND b.booking_type='attraction' GROUP BY a.id ORDER BY visits DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
$top_hotels = $pdo->query("SELECT h.name, COUNT(b.id) as bookings, COALESCE(SUM(b.total_amount),0) as revenue FROM hotels h LEFT JOIN bookings b ON b.item_id=h.id AND b.booking_type='hotel' GROUP BY h.id ORDER BY revenue DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

include 'partials/admin-header.php';
?>

<div class="page-content">
    <div style="margin-bottom:24px;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;">Reports & Analytics</h2>
        <p style="color:var(--text-light);font-size:0.88rem;">Overview of tourism system performance</p>
    </div>

    <!-- KPI CARDS -->
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:28px;">
        <?php
        $kpis = [
            ['Total Revenue', formatCurrency($total_revenue), 'fas fa-money-bill-wave', 'var(--gold)', '#C9A84C22'],
            ['This Month', formatCurrency($monthly_revenue), 'fas fa-calendar-alt', 'var(--primary)', '#8B1A1A22'],
            ['Total Bookings', $total_bookings, 'fas fa-calendar-check', '#28a745', '#28a74522'],
            ['Confirmed', $confirmed_bookings, 'fas fa-check-circle', '#1A3A5C', '#1A3A5C22'],
        ];
        foreach ($kpis as $k): ?>
        <div style="background:white;border-radius:14px;padding:20px;box-shadow:var(--shadow);display:flex;align-items:center;gap:14px;">
            <div style="width:48px;height:48px;background:<?= $k[4] ?>;border-radius:12px;display:flex;align-items:center;justify-content:center;color:<?= $k[2] == 'fas fa-money-bill-wave' ? $k[3] : $k[3] ?>;font-size:1.2rem;flex-shrink:0;">
                <i class="<?= $k[2] ?>" style="color:<?= $k[3] ?>"></i>
            </div>
            <div>
                <div style="font-size:0.78rem;color:var(--text-light);font-weight:500;"><?= $k[0] ?></div>
                <div style="font-family:'Playfair Display',serif;font-size:1.25rem;font-weight:700;"><?= $k[1] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px;">
        <!-- BOOKINGS BY TYPE -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h4><i class="fas fa-chart-pie" style="color:var(--primary);margin-right:8px;"></i>Bookings by Type</h4>
            </div>
            <div style="padding:24px;">
                <?php
                $typeColors = ['hotel'=>'var(--primary)', 'package'=>'var(--gold)', 'attraction'=>'#1A3A5C'];
                $typeIcons = ['hotel'=>'🏨', 'package'=>'🗺️', 'attraction'=>'🏛️'];
                $max_count = max(array_column($by_type, 'count') ?: [1]);
                foreach ($by_type as $t):
                    $pct = round(($t['count'] / max($total_bookings, 1)) * 100);
                    $bar_pct = round(($t['count'] / $max_count) * 100);
                ?>
                <div style="margin-bottom:20px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <span style="font-weight:600;font-size:0.9rem;"><?= $typeIcons[$t['booking_type']] ?? '📋' ?> <?= ucfirst($t['booking_type']) ?></span>
                        <div style="text-align:right;">
                            <span style="font-weight:700;color:var(--primary);"><?= $t['count'] ?> bookings</span>
                            <span style="color:var(--text-light);font-size:0.8rem;margin-left:8px;"><?= formatCurrency($t['revenue']) ?></span>
                        </div>
                    </div>
                    <div style="height:10px;background:#f0ece4;border-radius:5px;overflow:hidden;">
                        <div style="height:100%;width:<?= $bar_pct ?>%;background:<?= $typeColors[$t['booking_type']] ?? '#ccc' ?>;border-radius:5px;transition:width 0.5s;"></div>
                    </div>
                    <div style="font-size:0.78rem;color:var(--text-light);margin-top:4px;"><?= $pct ?>% of all bookings</div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($by_type)): ?>
                <p style="color:var(--text-light);text-align:center;padding:20px;">No booking data yet</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- MONTHLY BOOKINGS -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h4><i class="fas fa-chart-line" style="color:var(--primary);margin-right:8px;"></i>Monthly Overview</h4>
            </div>
            <div style="padding:20px;">
                <?php if (empty($monthly)): ?>
                <p style="color:var(--text-light);text-align:center;padding:30px;">No monthly data yet</p>
                <?php else: ?>
                <table style="font-size:0.85rem;">
                    <thead><tr>
                        <th style="font-size:0.78rem;">Month</th>
                        <th style="font-size:0.78rem;">Bookings</th>
                        <th style="font-size:0.78rem;">Revenue</th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($monthly as $m): ?>
                    <tr>
                        <td style="font-weight:600;"><?= date('M Y', strtotime($m['month'].'-01')) ?></td>
                        <td>
                            <span style="background:rgba(139,26,26,0.1);color:var(--primary);padding:2px 8px;border-radius:8px;font-weight:600;font-size:0.8rem;"><?= $m['bookings'] ?></span>
                        </td>
                        <td style="font-weight:700;color:var(--primary);"><?= formatCurrency($m['revenue']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
        <!-- TOP ATTRACTIONS -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h4><i class="fas fa-trophy" style="color:var(--gold);margin-right:8px;"></i>Top Attractions</h4>
            </div>
            <div style="padding:0;">
                <table>
                    <thead><tr><th>Attraction</th><th>Visits Booked</th></tr></thead>
                    <tbody>
                    <?php foreach ($top_attractions as $i => $a): ?>
                    <tr>
                        <td style="font-weight:500;">
                            <span style="color:var(--gold);font-weight:700;margin-right:8px;">#<?= $i+1 ?></span>
                            <?= htmlspecialchars($a['name']) ?>
                        </td>
                        <td><span style="background:rgba(201,168,76,0.15);color:#8B6914;padding:2px 10px;border-radius:8px;font-weight:600;font-size:0.82rem;"><?= $a['visits'] ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TOP HOTELS -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h4><i class="fas fa-medal" style="color:var(--primary);margin-right:8px;"></i>Top Hotels by Revenue</h4>
            </div>
            <div style="padding:0;">
                <table>
                    <thead><tr><th>Hotel</th><th>Bookings</th><th>Revenue</th></tr></thead>
                    <tbody>
                    <?php foreach ($top_hotels as $i => $h): ?>
                    <tr>
                        <td style="font-weight:500;">
                            <span style="color:var(--primary);font-weight:700;margin-right:8px;">#<?= $i+1 ?></span>
                            <?= htmlspecialchars(mb_substr($h['name'],0,22)) ?>
                        </td>
                        <td><?= $h['bookings'] ?></td>
                        <td style="font-weight:700;color:var(--primary);"><?= formatCurrency($h['revenue']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/admin-footer.php'; ?>
