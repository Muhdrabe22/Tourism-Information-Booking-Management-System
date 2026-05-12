<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
$pdo = getDB();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM tour_packages WHERE id=? AND status='active'");
$stmt->execute([$id]);
$pkg = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$pkg) { header('Location: packages.php'); exit(); }

$pageTitle = htmlspecialchars($pkg['title']) . ' - Katsina Tourism';
include 'includes/header.php';

$pkgEmojis = ['🗺️','🌄','🎭','🏔️','🌿'];
?>

<div class="page-header">
    <h1><?= htmlspecialchars($pkg['title']) ?></h1>
    <p><i class="fas fa-clock"></i> <?= htmlspecialchars($pkg['duration']) ?> &nbsp;|&nbsp; <i class="fas fa-users"></i> Up to <?= $pkg['max_persons'] ?> persons</p>
    <div class="breadcrumb">
        <a href="index.php">Home</a><span>/</span>
        <a href="packages.php">Packages</a><span>/</span>
        <span><?= htmlspecialchars($pkg['title']) ?></span>
    </div>
</div>

<section class="section">
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:36px;align-items:start;">
        <div>
            <div style="height:320px;background:linear-gradient(135deg,var(--primary) 0%,var(--gold) 100%);border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:9rem;margin-bottom:28px;">
                <?= $pkgEmojis[$id % count($pkgEmojis)] ?>
            </div>

            <h2 style="font-family:'Playfair Display',serif;font-size:1.6rem;margin-bottom:16px;">Package Overview</h2>
            <p style="color:var(--text-light);line-height:1.9;font-size:1rem;margin-bottom:30px;"><?= nl2br(htmlspecialchars($pkg['description'])) ?></p>

            <!-- DESTINATIONS -->
            <h3 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:16px;">📍 Destinations Covered</h3>
            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:30px;">
                <?php foreach (explode('|', $pkg['destinations']) as $i => $dest): ?>
                <div style="background:white;border-radius:12px;padding:10px 16px;box-shadow:var(--shadow);display:flex;align-items:center;gap:8px;">
                    <span style="background:var(--primary);color:white;width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;flex-shrink:0;"><?= $i+1 ?></span>
                    <span style="font-weight:500;font-size:0.9rem;"><?= htmlspecialchars($dest) ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- INCLUSIONS & EXCLUSIONS -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:30px;">
                <div style="background:#f0fff4;border-radius:14px;padding:22px;">
                    <h4 style="color:#155724;margin-bottom:14px;font-weight:700;display:flex;align-items:center;gap:8px;"><span style="font-size:1.2rem;">✅</span> Included</h4>
                    <?php foreach (explode('|', $pkg['inclusions']) as $inc): ?>
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;font-size:0.88rem;color:#155724;">
                        <i class="fas fa-check" style="color:#28a745;flex-shrink:0;"></i> <?= htmlspecialchars($inc) ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div style="background:#fff5f5;border-radius:14px;padding:22px;">
                    <h4 style="color:#721c24;margin-bottom:14px;font-weight:700;display:flex;align-items:center;gap:8px;"><span style="font-size:1.2rem;">❌</span> Not Included</h4>
                    <?php foreach (explode('|', $pkg['exclusions']) as $exc): ?>
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;font-size:0.88rem;color:#721c24;">
                        <i class="fas fa-times" style="color:#dc3545;flex-shrink:0;"></i> <?= htmlspecialchars($exc) ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- BOOKING SIDEBAR -->
        <div style="position:sticky;top:90px;">
            <div style="background:white;border-radius:20px;overflow:hidden;box-shadow:var(--shadow-lg);margin-bottom:20px;">
                <div style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));padding:24px;text-align:center;">
                    <p style="color:rgba(255,255,255,0.8);font-size:0.85rem;margin-bottom:6px;">Package Price</p>
                    <p style="font-family:'Playfair Display',serif;font-size:2.2rem;color:white;font-weight:700;"><?= formatCurrency($pkg['price']) ?></p>
                    <p style="color:rgba(255,255,255,0.7);font-size:0.82rem;">per person</p>
                </div>
                <div style="padding:22px;">
                    <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:20px;">
                        <div style="display:flex;align-items:center;gap:10px;font-size:0.88rem;">
                            <i class="fas fa-clock" style="color:var(--gold);width:18px;"></i>
                            <span><?= htmlspecialchars($pkg['duration']) ?></span>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;font-size:0.88rem;">
                            <i class="fas fa-users" style="color:var(--gold);width:18px;"></i>
                            <span>Max <?= $pkg['max_persons'] ?> persons per group</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;font-size:0.88rem;">
                            <i class="fas fa-shield-alt" style="color:var(--gold);width:18px;"></i>
                            <span>Free cancellation (48hrs)</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;font-size:0.88rem;">
                            <i class="fas fa-headset" style="color:var(--gold);width:18px;"></i>
                            <span>24/7 Support included</span>
                        </div>
                    </div>
                    <a href="book.php?type=package&id=<?= $pkg['id'] ?>" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:1rem;">
                        <i class="fas fa-calendar-check"></i> Book This Package
                    </a>
                    <a href="contact.php" class="btn btn-outline" style="width:100%;justify-content:center;padding:12px;margin-top:10px;font-size:0.9rem;">
                        <i class="fas fa-question-circle"></i> Ask a Question
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
