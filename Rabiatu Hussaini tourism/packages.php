<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
$pageTitle = 'Tour Packages - Katsina Tourism';
include 'includes/header.php';

$pdo = getDB();
$packages = $pdo->query("SELECT * FROM tour_packages WHERE status='active' ORDER BY featured DESC, price ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>Tour Packages</h1>
    <p>Explore our carefully curated all-inclusive tour packages for every budget</p>
    <div class="breadcrumb">
        <a href="index.php">Home</a><span>/</span><span>Tour Packages</span>
    </div>
</div>

<section class="section">
    <div class="grid-3">
        <?php
        $pkgEmojis = ['🗺️','🌄','🎭','🏔️','🌿'];
        $gradients = ['var(--primary),#C9A84C','#1A3A5C,#C9A84C','#1A5C2E,#C9A84C','var(--primary-dark),#8B4A1A','#3A1A5C,#C9A84C'];
        foreach ($packages as $i => $pkg): ?>
        <div style="background:white;border-radius:20px;overflow:hidden;box-shadow:var(--shadow);transition:all 0.3s;display:flex;flex-direction:column;" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 48px rgba(139,26,26,0.2)'" onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow)'">
            <div style="height:220px;background:linear-gradient(135deg,<?= $gradients[$i%5] ?>);display:flex;align-items:center;justify-content:center;font-size:5.5rem;position:relative;">
                <?= $pkgEmojis[$i % count($pkgEmojis)] ?>
                <?php if ($pkg['featured']): ?>
                <span style="position:absolute;top:14px;left:14px;background:var(--gold);color:var(--primary-dark);padding:5px 14px;border-radius:20px;font-size:0.75rem;font-weight:700;">⭐ Popular</span>
                <?php endif; ?>
                <span style="position:absolute;top:14px;right:14px;background:rgba(0,0,0,0.5);color:white;padding:5px 12px;border-radius:20px;font-size:0.8rem;">
                    <i class="fas fa-clock"></i> <?= htmlspecialchars($pkg['duration']) ?>
                </span>
            </div>
            <div style="padding:24px;flex:1;display:flex;flex-direction:column;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
                    <h3 style="font-family:'Playfair Display',serif;font-size:1.2rem;flex:1;"><?= htmlspecialchars($pkg['title']) ?></h3>
                    <div style="text-align:right;margin-left:12px;">
                        <div style="font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--primary);font-weight:700;"><?= formatCurrency($pkg['price']) ?></div>
                        <div style="font-size:0.78rem;color:var(--text-light);">per person</div>
                    </div>
                </div>

                <p style="color:var(--text-light);font-size:0.88rem;margin-bottom:14px;line-height:1.7;"><?= mb_substr(htmlspecialchars($pkg['description']), 0, 120) ?>...</p>

                <div style="margin-bottom:14px;">
                    <div style="font-size:0.82rem;font-weight:600;color:var(--text);margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                        <i class="fas fa-map-pin" style="color:var(--primary)"></i> Destinations
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                        <?php foreach (array_slice(explode('|', $pkg['destinations']), 0, 3) as $dest): ?>
                        <span style="background:var(--cream);padding:3px 10px;border-radius:12px;font-size:0.78rem;color:var(--text-light);"><?= htmlspecialchars($dest) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div style="margin-bottom:18px;border-top:1px solid #f0e8dc;padding-top:14px;">
                    <div style="font-size:0.82rem;font-weight:600;margin-bottom:8px;color:green;">✅ Included</div>
                    <?php foreach (array_slice(explode('|', $pkg['inclusions']), 0, 3) as $inc): ?>
                    <div style="font-size:0.82rem;color:var(--text-light);margin-bottom:4px;"><i class="fas fa-check" style="color:green;margin-right:6px;"></i><?= htmlspecialchars($inc) ?></div>
                    <?php endforeach; ?>
                </div>

                <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;font-size:0.85rem;color:var(--text-light);">
                    <i class="fas fa-users" style="color:var(--gold)"></i> Max <?= $pkg['max_persons'] ?> persons per group
                </div>

                <div style="display:flex;gap:8px;margin-top:auto;">
                    <a href="package-detail.php?id=<?= $pkg['id'] ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">
                        <i class="fas fa-info-circle"></i> Details
                    </a>
                    <a href="book.php?type=package&id=<?= $pkg['id'] ?>" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">
                        <i class="fas fa-calendar-check"></i> Book Now
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
