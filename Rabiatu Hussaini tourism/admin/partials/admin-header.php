<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin - Katsina Tourism' ?></title>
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
        .sidebar { width:260px; background:var(--sidebar-bg); min-height:100vh; position:fixed; left:0; top:0; display:flex; flex-direction:column; z-index:100; }
        .sidebar-brand { padding:24px 20px; border-bottom:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; gap:12px; }
        .sidebar-brand-icon { width:40px; height:40px; background:linear-gradient(135deg,var(--primary),var(--gold)); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; }
        .sidebar-brand-text .name { color:white; font-family:'Playfair Display',serif; font-size:0.95rem; font-weight:700; }
        .sidebar-brand-text .sub { font-size:0.7rem; color:rgba(255,255,255,0.4); text-transform:uppercase; letter-spacing:1.5px; }
        .sidebar-nav { flex:1; padding:16px 0; overflow-y:auto; }
        .nav-section-label { padding:10px 20px 6px; font-size:0.65rem; font-weight:700; color:rgba(255,255,255,0.3); text-transform:uppercase; letter-spacing:2px; }
        .sidebar-link { display:flex; align-items:center; gap:12px; padding:11px 20px; color:rgba(255,255,255,0.65); text-decoration:none; font-size:0.9rem; font-weight:500; transition:all 0.2s; border-left:3px solid transparent; }
        .sidebar-link:hover, .sidebar-link.active { background:rgba(139,26,26,0.4); color:white; border-left-color:var(--gold); }
        .sidebar-link i { width:18px; text-align:center; font-size:0.95rem; }
        .badge-count { margin-left:auto; background:var(--primary); color:white; padding:2px 8px; border-radius:10px; font-size:0.75rem; }
        .sidebar-footer { padding:16px 20px; border-top:1px solid rgba(255,255,255,0.08); }
        .sidebar-avatar { width:36px; height:36px; background:linear-gradient(135deg,var(--primary),var(--gold)); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:0.9rem; }
        .main-content { margin-left:260px; flex:1; }
        .topbar { background:white; padding:0 30px; height:64px; display:flex; align-items:center; justify-content:space-between; box-shadow:var(--shadow); position:sticky; top:0; z-index:50; border-bottom:2px solid var(--gold); }
        .topbar-title { font-family:'Playfair Display',serif; font-size:1.3rem; font-weight:700; }
        .page-content { padding:28px 30px; }
        .admin-card { background:white; border-radius:16px; box-shadow:var(--shadow); overflow:hidden; margin-bottom:24px; }
        .admin-card-header { padding:18px 22px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid #f5f0e8; }
        .admin-card-header h4 { font-family:'Playfair Display',serif; font-size:1.05rem; }
        table { width:100%; border-collapse:collapse; font-size:0.88rem; }
        thead { background:#faf6f0; }
        th { padding:12px 16px; text-align:left; font-weight:600; font-size:0.82rem; text-transform:uppercase; letter-spacing:0.5px; color:var(--text-light); }
        td { padding:12px 16px; border-bottom:1px solid #f8f4f0; }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:#fdf9f4; }
        .btn-admin { padding:6px 14px; border-radius:8px; font-size:0.82rem; font-weight:600; cursor:pointer; border:none; font-family:'Outfit',sans-serif; text-decoration:none; display:inline-flex; align-items:center; gap:5px; }
        .btn-sm-primary { background:var(--primary); color:white; }
        .btn-sm-success { background:#28a745; color:white; }
        .btn-sm-warning { background:#ffc107; color:#333; }
        .btn-sm-danger { background:#dc3545; color:white; }
        .btn-sm-gold { background:var(--gold); color:var(--primary-dark); }
        .form-control { width:100%; padding:10px 14px; border:2px solid #e8e0d0; border-radius:8px; font-family:'Outfit',sans-serif; font-size:0.9rem; color:var(--text); }
        .form-control:focus { outline:none; border-color:var(--primary); }
        .form-group { margin-bottom:18px; }
        .form-label { display:block; margin-bottom:7px; font-weight:600; font-size:0.88rem; }
        .flash-msg { padding:12px 20px; border-radius:10px; margin:16px 30px; font-size:0.9rem; display:flex; align-items:center; gap:8px; }
        .flash-success { background:#d4edda; color:#155724; }
        .flash-error { background:#f8d7da; color:#721c24; }
    </style>
</head>
<body>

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
        <a href="index.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="bookings.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='bookings.php'?'active':'' ?>"><i class="fas fa-calendar-check"></i> Bookings</a>
        <div class="nav-section-label">Content</div>
        <a href="attractions.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='attractions.php'?'active':'' ?>"><i class="fas fa-monument"></i> Attractions</a>
        <a href="hotels.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='hotels.php'?'active':'' ?>"><i class="fas fa-hotel"></i> Hotels</a>
        <a href="packages.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='packages.php'?'active':'' ?>"><i class="fas fa-route"></i> Tour Packages</a>
        <div class="nav-section-label">Management</div>
        <a href="users.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='users.php'?'active':'' ?>"><i class="fas fa-users"></i> Users</a>
        <a href="messages.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='messages.php'?'active':'' ?>"><i class="fas fa-envelope"></i> Messages</a>
        <a href="reports.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='reports.php'?'active':'' ?>"><i class="fas fa-chart-bar"></i> Reports</a>
        <div class="nav-section-label">System</div>
        <a href="../index.php" class="sidebar-link"><i class="fas fa-globe"></i> View Website</a>
        <a href="../logout.php" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
    <div class="sidebar-footer">
        <div style="display:flex;align-items:center;gap:10px;">
            <div class="sidebar-avatar"><?= strtoupper(substr($_SESSION['fullname']??'A',0,1)) ?></div>
            <div>
                <div style="color:white;font-size:0.85rem;font-weight:600;"><?= htmlspecialchars($_SESSION['fullname']??'Admin') ?></div>
                <div style="color:rgba(255,255,255,0.4);font-size:0.75rem;">Administrator</div>
            </div>
        </div>
    </div>
</aside>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-title"><?= $pageTitle ?? 'Admin Panel' ?></div>
        <div style="display:flex;align-items:center;gap:14px;">
            <span style="font-size:0.85rem;color:var(--text-light);"><?= date('D, d M Y') ?></span>
            <a href="../index.php" class="btn-admin btn-sm-gold"><i class="fas fa-external-link-alt"></i> View Site</a>
        </div>
    </div>

    <?php
    $flash = getFlash();
    if ($flash): ?>
    <div class="flash-msg flash-<?= $flash['type'] ?>">
        <i class="fas fa-<?= $flash['type']=='success'?'check-circle':'exclamation-circle' ?>"></i>
        <?= htmlspecialchars($flash['message']) ?>
    </div>
    <?php endif; ?>
