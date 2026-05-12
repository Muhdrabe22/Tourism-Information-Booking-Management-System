<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Katsina Tourism - Discover the Ancient City' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #8B1A1A;
            --primary-dark: #5C1010;
            --primary-light: #C0392B;
            --gold: #C9A84C;
            --gold-light: #E8C97A;
            --cream: #FDF6EC;
            --sand: #E8D5B0;
            --text: #1A1A2E;
            --text-light: #555566;
            --white: #FFFFFF;
            --shadow: 0 4px 24px rgba(139,26,26,0.12);
            --shadow-lg: 0 8px 48px rgba(139,26,26,0.18);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--cream);
            color: var(--text);
            line-height: 1.7;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(20px);
            border-bottom: 2px solid var(--gold);
            padding: 0 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(139,26,26,0.08);
            min-height: 70px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            background: linear-gradient(135deg, var(--primary), var(--gold));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: 0.5px;
        }

        .brand-tagline {
            font-size: 0.7rem;
            color: var(--gold);
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-links a:hover, .nav-links a.active {
            background: var(--cream);
            color: var(--primary);
        }

        .nav-links .btn-book {
            background: var(--primary);
            color: white !important;
            padding: 9px 20px;
            border-radius: 25px;
            font-weight: 600;
            margin-left: 8px;
        }

        .nav-links .btn-book:hover {
            background: var(--primary-dark) !important;
            color: white !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(139,26,26,0.3);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--gold));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
        }

        /* FLASH MESSAGES */
        .flash-msg {
            padding: 14px 24px;
            border-radius: 10px;
            margin: 16px 5%;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .flash-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .flash-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .flash-info { background: #cce5ff; color: #004085; border: 1px solid #b8daff; }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 30px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.25s;
            letter-spacing: 0.3px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(139,26,26,0.3);
        }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(139,26,26,0.4); }

        .btn-gold {
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            color: var(--primary-dark);
        }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(201,168,76,0.4); }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }
        .btn-outline:hover { background: var(--primary); color: white; }

        .btn-sm { padding: 8px 18px; font-size: 0.85rem; }

        /* CARDS */
        .card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s;
        }
        .card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }

        .card-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: linear-gradient(135deg, var(--sand), var(--gold));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
        }

        .card-body { padding: 20px; }
        .card-title { font-family: 'Playfair Display', serif; font-size: 1.15rem; font-weight: 700; color: var(--text); margin-bottom: 8px; }
        .card-text { color: var(--text-light); font-size: 0.9rem; margin-bottom: 14px; }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .badge-primary { background: rgba(139,26,26,0.1); color: var(--primary); }
        .badge-gold { background: rgba(201,168,76,0.15); color: #8B6914; }
        .badge-success { background: #d4edda; color: #155724; }

        /* SECTION STYLES */
        .section { padding: 80px 5%; }
        .section-alt { background: white; }

        .section-header {
            text-align: center;
            margin-bottom: 55px;
        }

        .section-label {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 12px;
            display: block;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .section-subtitle {
            color: var(--text-light);
            font-size: 1.05rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* GRID */
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 28px; }
        .grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 28px; }

        /* FORMS */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 7px; font-weight: 600; font-size: 0.9rem; color: var(--text); }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e8e0d0;
            border-radius: 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            color: var(--text);
            transition: border-color 0.2s;
            background: white;
        }
        .form-control:focus { outline: none; border-color: var(--primary); }
        select.form-control { cursor: pointer; }

        /* FOOTER */
        .footer {
            background: var(--text);
            color: rgba(255,255,255,0.8);
            padding: 60px 5% 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 48px;
            margin-bottom: 40px;
        }

        .footer-title {
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 1.1rem;
            margin-bottom: 16px;
        }

        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 8px; }
        .footer-links a { color: rgba(255,255,255,0.65); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .footer-links a:hover { color: var(--gold); }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
        }

        .rating-stars { color: var(--gold); font-size: 1.1rem; }

        /* TABLE */
        .table-wrapper { overflow-x: auto; border-radius: 12px; box-shadow: var(--shadow); }
        table { width: 100%; border-collapse: collapse; background: white; }
        thead { background: var(--primary); color: white; }
        th { padding: 14px 18px; text-align: left; font-weight: 600; font-size: 0.9rem; }
        td { padding: 13px 18px; border-bottom: 1px solid #f0e8dc; font-size: 0.9rem; }
        tr:hover td { background: var(--cream); }

        /* MOBILE MENU */
        .hamburger { display: none; cursor: pointer; font-size: 1.4rem; color: var(--primary); }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hamburger { display: block; }
            .footer-grid { grid-template-columns: 1fr; }
            .section-title { font-size: 1.8rem; }
            .grid-3, .grid-4, .grid-2 { grid-template-columns: 1fr; }
        }

        /* Page header */
        .page-header {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 50%, #A52020 100%);
            padding: 60px 5%;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .page-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .page-header h1 { font-family: 'Playfair Display', serif; font-size: 2.4rem; color: white; margin-bottom: 10px; position: relative; }
        .page-header p { color: rgba(255,255,255,0.8); font-size: 1.05rem; position: relative; }
        .breadcrumb { display: flex; justify-content: center; gap: 8px; margin-top: 16px; font-size: 0.88rem; position: relative; }
        .breadcrumb a { color: var(--gold-light); text-decoration: none; }
        .breadcrumb span { color: rgba(255,255,255,0.6); }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        <div class="brand-icon">🕌</div>
        <div class="brand-text">
            <span class="brand-name">Katsina Tourism</span>
            <span class="brand-tagline">Ancient City Awaits</span>
        </div>
    </a>

    <ul class="nav-links">
        <li><a href="index.php" <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : '' ?>><i class="fas fa-home"></i> Home</a></li>
        <li><a href="attractions.php" <?= basename($_SERVER['PHP_SELF']) == 'attractions.php' ? 'class="active"' : '' ?>><i class="fas fa-monument"></i> Attractions</a></li>
        <li><a href="hotels.php" <?= basename($_SERVER['PHP_SELF']) == 'hotels.php' ? 'class="active"' : '' ?>><i class="fas fa-hotel"></i> Hotels</a></li>
        <li><a href="packages.php" <?= basename($_SERVER['PHP_SELF']) == 'packages.php' ? 'class="active"' : '' ?>><i class="fas fa-route"></i> Tour Packages</a></li>
        <li><a href="contact.php" <?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'class="active"' : '' ?>><i class="fas fa-envelope"></i> Contact</a></li>

        <?php if (isLoggedIn()): ?>
            <li>
                <div class="user-menu">
                    <a href="dashboard.php"><i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['fullname'] ?? 'My Account') ?></a>
                    <?php if (isAdmin()): ?>
                        <a href="admin/index.php" class="btn btn-gold btn-sm">Admin Panel</a>
                    <?php endif; ?>
                    <a href="logout.php" style="color:var(--primary-light)"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </li>
        <?php else: ?>
            <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            <li><a href="book.php" class="btn-book"><i class="fas fa-calendar-check"></i> Book Now</a></li>
        <?php endif; ?>
    </ul>
    <div class="hamburger">☰</div>
</nav>

<?php
$flash = getFlash();
if ($flash): ?>
<div class="flash-msg flash-<?= $flash['type'] ?>">
    <i class="fas fa-<?= $flash['type'] == 'success' ? 'check-circle' : ($flash['type'] == 'error' ? 'exclamation-circle' : 'info-circle') ?>"></i>
    <?= htmlspecialchars($flash['message']) ?>
</div>
<?php endif; ?>
