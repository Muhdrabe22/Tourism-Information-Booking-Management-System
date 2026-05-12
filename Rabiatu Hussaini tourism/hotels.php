<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
$pageTitle = 'Hotels & Accommodation - Katsina Tourism';
include 'includes/header.php';

$pdo = getDB();
$search = sanitize($_GET['search'] ?? '');
$stars = sanitize($_GET['stars'] ?? '');
$max_price = sanitize($_GET['max_price'] ?? '');

$sql = "SELECT * FROM hotels WHERE status='active'";
$params = [];
if ($search) { $sql .= " AND (name LIKE ? OR location LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($stars) { $sql .= " AND star_rating = ?"; $params[] = $stars; }
if ($max_price) { $sql .= " AND price_per_night <= ?"; $params[] = $max_price; }
$sql .= " ORDER BY star_rating DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>Hotels & Accommodation</h1>
    <p>Find your perfect stay in Katsina — from luxury hotels to cozy lodges</p>
    <div class="breadcrumb">
        <a href="index.php">Home</a><span>/</span><span>Hotels</span>
    </div>
</div>

<section class="section">
    <div style="background:white;border-radius:16px;padding:24px;margin-bottom:36px;box-shadow:var(--shadow);">
        <form method="GET" style="display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="flex:2;min-width:200px;margin-bottom:0;">
                <label class="form-label">Search Hotels</label>
                <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Hotel name or location...">
            </div>
            <div class="form-group" style="flex:1;min-width:140px;margin-bottom:0;">
                <label class="form-label">Star Rating</label>
                <select name="stars" class="form-control">
                    <option value="">Any Stars</option>
                    <option value="5" <?= $stars=='5'?'selected':'' ?>>5 ★★★★★</option>
                    <option value="4" <?= $stars=='4'?'selected':'' ?>>4 ★★★★</option>
                    <option value="3" <?= $stars=='3'?'selected':'' ?>>3 ★★★</option>
                    <option value="2" <?= $stars=='2'?'selected':'' ?>>2 ★★</option>
                </select>
            </div>
            <div class="form-group" style="flex:1;min-width:160px;margin-bottom:0;">
                <label class="form-label">Max Price/Night</label>
                <select name="max_price" class="form-control">
                    <option value="">Any Price</option>
                    <option value="10000" <?= $max_price=='10000'?'selected':'' ?>>Under ₦10,000</option>
                    <option value="20000" <?= $max_price=='20000'?'selected':'' ?>>Under ₦20,000</option>
                    <option value="50000" <?= $max_price=='50000'?'selected':'' ?>>Under ₦50,000</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-bottom:0;">
                <i class="fas fa-search"></i> Filter
            </button>
            <?php if ($search || $stars || $max_price): ?>
            <a href="hotels.php" class="btn btn-outline" style="margin-bottom:0;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($hotels)): ?>
    <div style="text-align:center;padding:80px;background:white;border-radius:16px;">
        <div style="font-size:4rem;margin-bottom:16px;">🏨</div>
        <h3 style="font-family:'Playfair Display',serif;">No Hotels Found</h3>
        <a href="hotels.php" class="btn btn-primary" style="margin-top:20px;">View All Hotels</a>
    </div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:1fr;gap:28px;">
        <?php
        $hotelEmojis = ['🏨','🏩','🏡','🏘️','🛎️'];
        $gradients = ['#8B1A1A,#C9A84C','#1A3A5C,#4A8FC0','#1A5C2E,#5CB85C','#3A1A5C,#8B5CE2','#5C3A0A,#C9A84C'];
        foreach ($hotels as $i => $hotel): ?>
        <div style="background:white;border-radius:20px;overflow:hidden;box-shadow:var(--shadow);display:flex;transition:all 0.3s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 40px rgba(139,26,26,0.18)'" onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow)'">
            <div style="width:280px;min-height:200px;background:linear-gradient(135deg,<?= $gradients[$i%5] ?>);display:flex;align-items:center;justify-content:center;font-size:5rem;flex-shrink:0;">
                <?= $hotelEmojis[$i % count($hotelEmojis)] ?>
            </div>
            <div style="padding:28px;flex:1;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;flex-wrap:wrap;gap:10px;">
                    <div>
                        <h3 style="font-family:'Playfair Display',serif;font-size:1.3rem;margin-bottom:6px;"><?= htmlspecialchars($hotel['name']) ?></h3>
                        <p style="color:var(--text-light);font-size:0.9rem;"><i class="fas fa-map-marker-alt" style="color:var(--primary)"></i> <?= htmlspecialchars($hotel['location']) ?></p>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--primary);font-weight:700;"><?= formatCurrency($hotel['price_per_night']) ?></div>
                        <div style="font-size:0.8rem;color:var(--text-light);">per night</div>
                        <div style="color:var(--gold);margin-top:4px;"><?= str_repeat('★', $hotel['star_rating']) ?></div>
                    </div>
                </div>
                <p style="color:var(--text-light);font-size:0.9rem;margin-bottom:14px;line-height:1.7;"><?= mb_substr(htmlspecialchars($hotel['description']), 0, 180) ?>...</p>
                <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;">
                    <?php foreach (array_slice(explode('|', $hotel['amenities']), 0, 6) as $am): ?>
                    <span style="background:var(--cream);padding:4px 12px;border-radius:15px;font-size:0.8rem;color:var(--text-light);">
                        <i class="fas fa-check" style="color:green;font-size:0.7rem;"></i> <?= htmlspecialchars($am) ?>
                    </span>
                    <?php endforeach; ?>
                </div>
                <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                    <div style="font-size:0.85rem;color:var(--text-light);">
                        <i class="fas fa-bed" style="color:var(--gold)"></i> <?= $hotel['available_rooms'] ?> rooms available
                    </div>
                    <div style="font-size:0.85rem;color:var(--text-light);">
                        <i class="fas fa-phone" style="color:var(--gold)"></i> <?= htmlspecialchars($hotel['contact_phone']) ?>
                    </div>
                    <a href="book.php?type=hotel&id=<?= $hotel['id'] ?>" class="btn btn-primary btn-sm" style="margin-left:auto;">
                        <i class="fas fa-calendar-check"></i> Book Now
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
