<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();

$pdo = getDB();
$pageTitle = 'Admin Dashboard - Katsina Tourism';

// Stats
$stats = [
    'total_bookings' => $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'confirmed_bookings' => $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status='confirmed'")->fetchColumn(),
    'total_revenue' => $pdo->query("SELECT SUM(total_amount) FROM bookings")->fetchColumn() ?: 0,
    'total_users' => $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
    'attractions' => $pdo->query("SELECT COUNT(*) FROM attractions")->fetchColumn(),
    'hotels' => $pdo->query("SELECT COUNT(*) FROM hotels")->fetchColumn(),
    'packages' => $pdo->query("SELECT COUNT(*) FROM tour_packages")->fetchColumn(),
    'messages' => $pdo->query("SELECT COUNT(*) FROM contacts WHERE status='unread'")->fetchColumn(),
];

$recent_bookings = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
$recent_contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #8B1A1A; --primary-dark: #5C1010; --gold: #C9A84C;
            --gold-light: #E8C97A; --sidebar-bg: #1A0A0A; --cream: #FDF6EC;
            --text: #1A1A2E; --text-light: #666; --white: #fff;
            --shadow: 0 2px 16px rgba(0,0,0,0.08);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Outfit',sans-serif; background:#f5f0e8; display:flex; min-height:100vh; }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            min-height: 100vh;
            position: fixed;
            left:0; top:0;
            display:flex; flex-direction:column;
            z-index:100;
        }

        .sidebar-brand {
            padding:24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display:flex; align-items:center; gap:12px;
        }

        .sidebar-brand-icon {
            width:40px; height:40px;
            background:linear-gradient(135deg,var(--primary),var(--gold));
            border-radius:10px; display:flex; align-items:center;
            justify-content:center; font-size:1.2rem;
        }

        .sidebar-brand-text { color:white; }
        .sidebar-brand-text .name { font-family:'Playfair Display',serif; font-size:0.95rem; font-weight:700; }
        .sidebar-brand-text .sub { font-size:0.7rem; color:rgba(255,255,255,0.4); text-transform:uppercase; letter-spacing:1.5px; }

        .sidebar-nav { flex:1; padding:16px 0; overflow-y:auto; }

        .nav-section-label {
            padding:10px 20px 6px;
            font-size:0.65rem; font-weight:700;
            color:rgba(255,255,255,0.3);
            text-transform:uppercase; letter-spacing:2px;
        }

        .sidebar-link {
            display:flex; align-items:center; gap:12px;
            padding:11px 20px;
            color:rgba(255,255,255,0.65);
            text-decoration:none; font-size:0.9rem; font-weight:500;
            transition:all 0.2s;
            border-left:3px solid transparent;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background:rgba(139,26,26,0.4);
            color:white;
            border-left-color:var(--gold);
        }
        .sidebar-link i { width:18px; text-align:center; font-size:0.95rem; }

        .sidebar-link .badge-count {
            margin-left:auto; background:var(--primary);
            color:white; padding:2px 8px; border-radius:10px;
            font-size:0.75rem;
        }

        .sidebar-footer {
            padding:16px 20px;
            border-top:1px solid rgba(255,255,255,0.08);
        }

        .sidebar-user { display:flex; align-items:center; gap:10px; margin-bottom:12px; }
        .sidebar-avatar { width:36px; height:36px; background:linear-gradient(135deg,var(--primary),var(--gold)); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:0.9rem; }

        /* MAIN */
        .main-content { margin-left:260px; flex:1; }

        .topbar {
            background:white; padding:0 30px; height:64px;
            display:flex; align-items:center; justify-content:space-between;
            box-shadow:var(--shadow); position:sticky; top:0; z-index:50;
            border-bottom:2px solid var(--gold);
        }

        .topbar-title { font-family:'Playfair Display',serif; font-size:1.3rem; font-weight:700; }

        .topbar-right { display:flex; align-items:center; gap:16px; }

        .notification-btn {
            width:38px; height:38px; background:var(--cream); border:none;
            border-radius:10px; display:flex; align-items:center; justify-content:center;
            cursor:pointer; position:relative; font-size:1rem; color:var(--text);
        }
        .notif-dot { position:absolute; top:6px; right:6px; width:8px; height:8px; background:var(--primary); border-radius:50%; }

        .page-content { padding:28px 30px; }

        /* STAT CARDS */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:28px; }

        .stat-card {
            background:white; border-radius:16px; padding:22px;
            box-shadow:var(--shadow); display:flex; align-items:center; gap:16px;
            border-left:4px solid transparent;
        }

        .stat-icon { width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; flex-shrink:0; }

        .stat-content .label { font-size:0.8rem; color:var(--text-light); font-weight:500; margin-bottom:4px; }
        .stat-content .value { font-family:'Playfair Display',serif; font-size:1.5rem; font-weight:700; line-height:1; }
        .stat-content .change { font-size:0.75rem; color:#28a745; margin-top:4px; }

        /* CARD */
        .admin-card { background:white; border-radius:16px; box-shadow:var(--shadow); overflow:hidden; margin-bottom:24px; }
        .admin-card-header { padding:18px 22px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid #f5f0e8; }
        .admin-card-header h4 { font-family:'Playfair Display',serif; font-size:1.05rem; }
        .admin-card-body { padding:0; }

        /* TABLE */
        table { width:100%; border-collapse:collapse; font-size:0.88rem; }
        thead { background:#faf6f0; }
        th { padding:12px 16px; text-align:left; font-weight:600; font-size:0.82rem; text-transform:uppercase; letter-spacing:0.5px; color:var(--text-light); }
        td { padding:12px 16px; border-bottom:1px solid #f8f4f0; }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:#fdf9f4; }

        .status-badge { padding:3px 10px; border-radius:12px; font-size:0.75rem; font-weight:600; display:inline-block; }
        .status-confirmed { background:#d4edda; color:#155724; }
        .status-pending { background:#fff3cd; color:#856404; }
        .status-cancelled { background:#f8d7da; color:#721c24; }

        .btn-admin { padding:6px 14px; border-radius:8px; font-size:0.82rem; font-weight:600; cursor:pointer; border:none; font-family:'Outfit',sans-serif; text-decoration:none; display:inline-flex; align-items:center; gap:5px; }
        .btn-sm-primary { background:var(--primary); color:white; }
        .btn-sm-success { background:#28a745; color:white; }
        .btn-sm-warning { background:#ffc107; color:#333; }
        .btn-sm-danger { background:#dc3545; color:white; }
        .btn-sm-gold { background:var(--gold); color:var(--primary-dark); }

        /* CHART AREA */
        .chart-grid { display:grid; grid-template-columns:1.5fr 1fr; gap:20px; margin-bottom:24px; }

        .mini-bar { height:8px; background:#f0ece4; border-radius:4px; overflow:hidden; }
        .mini-bar-fill { height:100%; background:linear-gradient(90deg,var(--primary),var(--gold)); border-radius:4px; }

        @media (max-width:1100px) { .stats-grid { grid-template-columns:repeat(2,1fr); } .chart-grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">🕌</div>
        <div class="sidebar-brand-text">
            <div class="name">Katsina Tourism</div>
            <div class="sub">Admin Panel</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="index.php" class="sidebar-link active"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="bookings.php" class="sidebar-link"><i class="fas fa-calendar-check"></i> Bookings <span class="badge-count"><?= $stats['total_bookings'] ?></span></a>

        <div class="nav-section-label">Content</div>
        <a href="attractions.php" class="sidebar-link"><i class="fas fa-monument"></i> Attractions <span class="badge-count"><?= $stats['attractions'] ?></span></a>
        <a href="hotels.php" class="sidebar-link"><i class="fas fa-hotel"></i> Hotels <span class="badge-count"><?= $stats['hotels'] ?></span></a>
        <a href="packages.php" class="sidebar-link"><i class="fas fa-route"></i> Tour Packages <span class="badge-count"><?= $stats['packages'] ?></span></a>

        <div class="nav-section-label">Management</div>
        <a href="users.php" class="sidebar-link"><i class="fas fa-users"></i> Users <span class="badge-count"><?= $stats['total_users'] ?></span></a>
        <a href="messages.php" class="sidebar-link"><i class="fas fa-envelope"></i> Messages <?php if($stats['messages']>0): ?><span class="badge-count"><?= $stats['messages'] ?></span><?php endif; ?></a>
        <a href="reports.php" class="sidebar-link"><i class="fas fa-chart-bar"></i> Reports</a>

        <div class="nav-section-label">System</div>
        <a href="../index.php" class="sidebar-link"><i class="fas fa-globe"></i> View Website</a>
        <a href="../logout.php" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?= strtoupper(substr($_SESSION['fullname']??'A',0,1)) ?></div>
            <div>
                <div style="color:white;font-size:0.85rem;font-weight:600;"><?= htmlspecialchars($_SESSION['fullname']??'Admin') ?></div>
                <div style="color:rgba(255,255,255,0.4);font-size:0.75rem;">Administrator</div>
            </div>
        </div>
    </div>
</aside>

<!-- MAIN -->
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">📊 Admin Dashboard</div>
        <div class="topbar-right">
            <button class="notification-btn"><i class="fas fa-bell"></i><?php if($stats['messages']>0): ?><span class="notif-dot"></span><?php endif; ?></button>
            <div style="font-size:0.88rem;color:var(--text-light);"><?= date('D, d M Y') ?></div>
            <a href="../index.php" class="btn-admin btn-sm-gold"><i class="fas fa-external-link-alt"></i> View Site</a>
        </div>
    </div>

    <div class="page-content">
        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card" style="border-color:var(--primary)">
                <div class="stat-icon" style="background:#8B1A1A22;color:var(--primary)"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-content">
                    <div class="label">Total Bookings</div>
                    <div class="value"><?= $stats['total_bookings'] ?></div>
                    <div class="change">↑ <?= $stats['confirmed_bookings'] ?> confirmed</div>
                </div>
            </div>
            <div class="stat-card" style="border-color:var(--gold)">
                <div class="stat-icon" style="background:#C9A84C22;color:var(--gold)"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-content">
                    <div class="label">Total Revenue</div>
                    <div class="value" style="font-size:1.2rem;"><?= formatCurrency($stats['total_revenue']) ?></div>
                    <div class="change">All-time</div>
                </div>
            </div>
            <div class="stat-card" style="border-color:#28a745">
                <div class="stat-icon" style="background:#28a74522;color:#28a745"><i class="fas fa-users"></i></div>
                <div class="stat-content">
                    <div class="label">Registered Users</div>
                    <div class="value"><?= $stats['total_users'] ?></div>
                    <div class="change">Active tourists</div>
                </div>
            </div>
            <div class="stat-card" style="border-color:#1A3A5C">
                <div class="stat-icon" style="background:#1A3A5C22;color:#1A3A5C"><i class="fas fa-envelope"></i></div>
                <div class="stat-content">
                    <div class="label">Unread Messages</div>
                    <div class="value"><?= $stats['messages'] ?></div>
                    <div class="change">Need attention</div>
                </div>
            </div>
        </div>

        <!-- QUICK STATS ROW 2 -->
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px;">
            <div style="background:white;border-radius:14px;padding:18px;box-shadow:var(--shadow);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                    <span style="font-size:0.85rem;font-weight:600;">Attractions</span>
                    <span style="font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--primary);"><?= $stats['attractions'] ?></span>
                </div>
                <div class="mini-bar"><div class="mini-bar-fill" style="width:<?= min(100, $stats['attractions']*12) ?>%"></div></div>
                <a href="attractions.php" style="font-size:0.78rem;color:var(--gold);margin-top:8px;display:inline-block;text-decoration:none;">Manage →</a>
            </div>
            <div style="background:white;border-radius:14px;padding:18px;box-shadow:var(--shadow);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                    <span style="font-size:0.85rem;font-weight:600;">Hotels</span>
                    <span style="font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--primary);"><?= $stats['hotels'] ?></span>
                </div>
                <div class="mini-bar"><div class="mini-bar-fill" style="width:<?= min(100, $stats['hotels']*18) ?>%"></div></div>
                <a href="hotels.php" style="font-size:0.78rem;color:var(--gold);margin-top:8px;display:inline-block;text-decoration:none;">Manage →</a>
            </div>
            <div style="background:white;border-radius:14px;padding:18px;box-shadow:var(--shadow);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                    <span style="font-size:0.85rem;font-weight:600;">Tour Packages</span>
                    <span style="font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--primary);"><?= $stats['packages'] ?></span>
                </div>
                <div class="mini-bar"><div class="mini-bar-fill" style="width:<?= min(100, $stats['packages']*18) ?>%"></div></div>
                <a href="packages.php" style="font-size:0.78rem;color:var(--gold);margin-top:8px;display:inline-block;text-decoration:none;">Manage →</a>
            </div>
        </div>

        <!-- CHARTS + MESSAGES -->
        <div class="chart-grid">
            <!-- RECENT BOOKINGS -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h4><i class="fas fa-calendar-check" style="color:var(--primary);margin-right:8px;"></i> Recent Bookings</h4>
                    <a href="bookings.php" class="btn-admin btn-sm-primary">View All</a>
                </div>
                <div class="admin-card-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Ref</th>
                                <th>Guest</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($recent_bookings, 0, 8) as $b): ?>
                            <tr>
                                <td><code style="font-size:0.75rem;background:#faf6f0;padding:2px 6px;border-radius:4px;"><?= $b['booking_ref'] ?></code></td>
                                <td style="font-weight:500;"><?= htmlspecialchars(mb_substr($b['guest_name'], 0, 18)) ?></td>
                                <td><span style="font-size:0.78rem;background:rgba(139,26,26,0.08);color:var(--primary);padding:2px 8px;border-radius:8px;"><?= ucfirst($b['booking_type']) ?></span></td>
                                <td style="font-weight:600;color:var(--primary);"><?= formatCurrency($b['total_amount']) ?></td>
                                <td>
                                    <span class="status-badge status-<?= $b['booking_status'] ?>">
                                        <?= ucfirst($b['booking_status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_bookings)): ?>
                            <tr><td colspan="5" style="text-align:center;color:var(--text-light);padding:30px;">No bookings yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MESSAGES + QUICK ACTIONS -->
            <div>
                <div class="admin-card" style="margin-bottom:20px;">
                    <div class="admin-card-header">
                        <h4><i class="fas fa-bolt" style="color:var(--gold);margin-right:8px;"></i> Quick Actions</h4>
                    </div>
                    <div style="padding:16px;display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <a href="attractions.php" class="btn-admin btn-sm-primary" style="justify-content:center;padding:10px;"><i class="fas fa-plus"></i> Add Attraction</a>
                        <a href="hotels.php" class="btn-admin btn-sm-gold" style="justify-content:center;padding:10px;color:var(--primary-dark);"><i class="fas fa-plus"></i> Add Hotel</a>
                        <a href="packages.php" class="btn-admin btn-sm-success" style="justify-content:center;padding:10px;"><i class="fas fa-plus"></i> Add Package</a>
                        <a href="reports.php" class="btn-admin" style="background:#1A3A5C;color:white;justify-content:center;padding:10px;"><i class="fas fa-chart-bar"></i> Reports</a>
                    </div>
                </div>

                <div class="admin-card">
                    <div class="admin-card-header">
                        <h4><i class="fas fa-envelope" style="color:var(--primary);margin-right:8px;"></i> Recent Messages</h4>
                        <a href="messages.php" class="btn-admin btn-sm-primary">View All</a>
                    </div>
                    <div class="admin-card-body">
                        <?php if (empty($recent_contacts)): ?>
                        <p style="padding:20px;color:var(--text-light);text-align:center;font-size:0.88rem;">No messages yet</p>
                        <?php else: ?>
                        <?php foreach ($recent_contacts as $msg): ?>
                        <div style="padding:12px 16px;border-bottom:1px solid #f8f4f0;display:flex;align-items:flex-start;gap:10px;">
                            <div style="width:34px;height:34px;background:linear-gradient(135deg,var(--primary),var(--gold));border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:0.85rem;font-weight:700;flex-shrink:0;"><?= strtoupper($msg['name'][0]) ?></div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-weight:600;font-size:0.85rem;"><?= htmlspecialchars($msg['name']) ?></div>
                                <div style="color:var(--text-light);font-size:0.78rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars(mb_substr($msg['message'],0,50)) ?>...</div>
                            </div>
                            <?php if ($msg['status'] === 'unread'): ?>
                            <div style="width:8px;height:8px;background:var(--primary);border-radius:50%;flex-shrink:0;margin-top:5px;"></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
