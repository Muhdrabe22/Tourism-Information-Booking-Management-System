<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
$pdo = getDB();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: attractions.php'); exit(); }

$stmt = $pdo->prepare("SELECT * FROM attractions WHERE id=? AND status='active'");
$stmt->execute([$id]);
$attr = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$attr) { header('Location: attractions.php'); exit(); }

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_submit'])) {
    $name = sanitize($_POST['reviewer_name'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $comment = sanitize($_POST['comment'] ?? '');
    if ($name && $comment) {
        $stmt2 = $pdo->prepare("INSERT INTO reviews (attraction_id, reviewer_name, rating, comment) VALUES (?,?,?,?)");
        $stmt2->execute([$id, $name, $rating, $comment]);
        // Update avg rating
        $pdo->prepare("UPDATE attractions SET rating=ROUND((SELECT AVG(rating) FROM reviews WHERE attraction_id=?),1), review_count=(SELECT COUNT(*) FROM reviews WHERE attraction_id=?) WHERE id=?")->execute([$id, $id, $id]);
        flashMessage('success', 'Review submitted! Thank you.');
        header("Location: attraction-detail.php?id=$id"); exit();
    }
}

$reviews = $pdo->prepare("SELECT * FROM reviews WHERE attraction_id=? ORDER BY created_at DESC LIMIT 10");
$reviews->execute([$id]);
$reviews = $reviews->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = htmlspecialchars($attr['name']) . ' - Katsina Tourism';
include 'includes/header.php';
?>

<div class="page-header">
    <h1><?= htmlspecialchars($attr['name']) ?></h1>
    <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($attr['location']) ?></p>
    <div class="breadcrumb">
        <a href="index.php">Home</a><span>/</span>
        <a href="attractions.php">Attractions</a><span>/</span>
        <span><?= htmlspecialchars($attr['name']) ?></span>
    </div>
</div>

<section class="section">
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:36px;align-items:start;">
        <!-- MAIN CONTENT -->
        <div>
            <!-- HERO IMAGE -->
            <div style="height:340px;background:linear-gradient(135deg,var(--primary),var(--gold));border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:8rem;margin-bottom:28px;">
                <?= ['🕌','🏰','🌿','🦁','🏛️','⛰️','🌳','💧'][$id % 8] ?>
            </div>

            <!-- HIGHLIGHTS -->
            <?php if ($attr['highlights']): ?>
            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:24px;">
                <?php foreach (explode('|', $attr['highlights']) as $h): ?>
                <span style="background:rgba(139,26,26,0.08);color:var(--primary);padding:6px 16px;border-radius:20px;font-size:0.85rem;font-weight:600;">
                    <i class="fas fa-tag" style="font-size:0.75rem;margin-right:5px;"></i><?= htmlspecialchars($h) ?>
                </span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <h2 style="font-family:'Playfair Display',serif;font-size:1.6rem;margin-bottom:16px;">About This Attraction</h2>
            <p style="color:var(--text-light);line-height:1.9;font-size:1rem;margin-bottom:28px;"><?= nl2br(htmlspecialchars($attr['description'])) ?></p>

            <!-- PRACTICAL INFO -->
            <div style="background:var(--cream);border-radius:16px;padding:24px;margin-bottom:32px;">
                <h4 style="font-family:'Playfair Display',serif;margin-bottom:18px;color:var(--primary);">Visitor Information</h4>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <?php
                    $info = [
                        ['fas fa-ticket-alt', 'Entry Fee', formatCurrency($attr['entry_fee']) . ' per person'],
                        ['fas fa-clock', 'Opening Hours', $attr['opening_hours']],
                        ['fas fa-map-marker-alt', 'Location', $attr['location']],
                        ['fas fa-tag', 'Category', $attr['category']],
                    ];
                    foreach ($info as $inf): ?>
                    <div style="display:flex;gap:12px;align-items:flex-start;">
                        <div style="width:36px;height:36px;background:rgba(139,26,26,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:0.9rem;flex-shrink:0;">
                            <i class="<?= $inf[0] ?>"></i>
                        </div>
                        <div>
                            <div style="font-size:0.78rem;color:var(--text-light);font-weight:500;"><?= $inf[1] ?></div>
                            <div style="font-weight:600;font-size:0.9rem;"><?= $inf[2] ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- REVIEWS -->
            <h3 style="font-family:'Playfair Display',serif;font-size:1.3rem;margin-bottom:20px;">
                Visitor Reviews <span style="color:var(--text-light);font-size:1rem;font-family:'Outfit',sans-serif;">(<?= $attr['review_count'] ?>)</span>
            </h3>

            <?php if (empty($reviews)): ?>
            <div style="background:var(--cream);border-radius:14px;padding:30px;text-align:center;margin-bottom:24px;">
                <p style="color:var(--text-light);">No reviews yet. Be the first to share your experience!</p>
            </div>
            <?php else: ?>
            <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:28px;">
                <?php foreach ($reviews as $r): ?>
                <div style="background:white;border-radius:14px;padding:20px;box-shadow:var(--shadow);">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:38px;height:38px;background:linear-gradient(135deg,var(--primary),var(--gold));border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;">
                                <?= strtoupper($r['reviewer_name'][0]) ?>
                            </div>
                            <div>
                                <div style="font-weight:600;"><?= htmlspecialchars($r['reviewer_name']) ?></div>
                                <div style="color:var(--gold);"><?= str_repeat('★', $r['rating']) ?><?= str_repeat('☆', 5-$r['rating']) ?></div>
                            </div>
                        </div>
                        <span style="font-size:0.8rem;color:var(--text-light);"><?= date('d M Y', strtotime($r['created_at'])) ?></span>
                    </div>
                    <p style="color:var(--text-light);font-size:0.9rem;line-height:1.7;"><?= htmlspecialchars($r['comment']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- REVIEW FORM -->
            <div style="background:white;border-radius:16px;padding:28px;box-shadow:var(--shadow);">
                <h4 style="font-family:'Playfair Display',serif;font-size:1.1rem;margin-bottom:20px;color:var(--primary);">
                    <i class="fas fa-pen"></i> Write a Review
                </h4>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Your Name *</label>
                        <input type="text" name="reviewer_name" class="form-control" required placeholder="Your full name" value="<?= htmlspecialchars($_SESSION['fullname'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Rating *</label>
                        <select name="rating" class="form-control">
                            <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                            <option value="4">⭐⭐⭐⭐ Very Good</option>
                            <option value="3">⭐⭐⭐ Good</option>
                            <option value="2">⭐⭐ Fair</option>
                            <option value="1">⭐ Poor</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Your Review *</label>
                        <textarea name="comment" class="form-control" rows="4" required placeholder="Share your experience..."></textarea>
                    </div>
                    <button type="submit" name="review_submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Review
                    </button>
                </form>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div>
            <!-- BOOKING CARD -->
            <div style="background:white;border-radius:20px;overflow:hidden;box-shadow:var(--shadow-lg);position:sticky;top:90px;margin-bottom:20px;">
                <div style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));padding:20px;text-align:center;">
                    <p style="color:rgba(255,255,255,0.8);font-size:0.82rem;margin-bottom:4px;">Entry Fee</p>
                    <p style="font-family:'Playfair Display',serif;font-size:2rem;color:white;font-weight:700;"><?= formatCurrency($attr['entry_fee']) ?></p>
                    <p style="color:rgba(255,255,255,0.7);font-size:0.8rem;">per person</p>
                    <div style="color:var(--gold-light);margin-top:8px;">★ <?= $attr['rating'] ?> (<?= $attr['review_count'] ?> reviews)</div>
                </div>
                <div style="padding:20px;">
                    <a href="book.php?type=attraction&id=<?= $attr['id'] ?>" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:1rem;">
                        <i class="fas fa-calendar-check"></i> Book a Visit
                    </a>
                    <div style="margin-top:16px;display:flex;flex-direction:column;gap:10px;">
                        <div style="display:flex;align-items:center;gap:8px;font-size:0.85rem;color:var(--text-light);">
                            <i class="fas fa-clock" style="color:var(--gold)"></i> <?= htmlspecialchars($attr['opening_hours']) ?>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;font-size:0.85rem;color:var(--text-light);">
                            <i class="fas fa-users" style="color:var(--gold)"></i> Open to all visitors
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;font-size:0.85rem;color:var(--text-light);">
                            <i class="fas fa-camera" style="color:var(--gold)"></i> Photography allowed
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
