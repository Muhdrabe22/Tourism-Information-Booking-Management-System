<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
$pageTitle = 'Attractions - Katsina Tourism';
include 'includes/header.php';

$pdo = getDB();
$search = sanitize($_GET['search'] ?? '');
$category = sanitize($_GET['category'] ?? '');
$location = sanitize($_GET['location'] ?? '');

$sql = "SELECT * FROM attractions WHERE status='active'";
$params = [];

if ($search) {
    $sql .= " AND (name LIKE ? OR description LIKE ? OR location LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}
if ($location) {
    $sql .= " AND location LIKE ?";
    $params[] = "%$location%";
}
$sql .= " ORDER BY featured DESC, rating DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$attractions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories_list = $pdo->query("SELECT DISTINCT category FROM attractions")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="page-header">
    <h1>Tourist Attractions</h1>
    <p>Discover Katsina's most remarkable historical, cultural and natural sites</p>
    <div class="breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <span>Attractions</span>
    </div>
</div>

<section class="section">
    <!-- FILTERS -->
    <div style="background:white;border-radius:16px;padding:24px;margin-bottom:36px;box-shadow:var(--shadow);">
        <form method="GET" style="display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="flex:2;min-width:200px;margin-bottom:0;">
                <label class="form-label">Search Attractions</label>
                <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name, location...">
            </div>
            <div class="form-group" style="flex:1;min-width:160px;margin-bottom:0;">
                <label class="form-label">Category</label>
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php foreach ($categories_list as $cat): ?>
                    <option value="<?= $cat ?>" <?= $category == $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="flex:1;min-width:160px;margin-bottom:0;">
                <label class="form-label">Location</label>
                <select name="location" class="form-control">
                    <option value="">All Locations</option>
                    <option value="Katsina City" <?= $location == 'Katsina City' ? 'selected' : '' ?>>Katsina City</option>
                    <option value="Daura" <?= $location == 'Daura' ? 'selected' : '' ?>>Daura LGA</option>
                    <option value="Dutsin-Ma" <?= $location == 'Dutsin-Ma' ? 'selected' : '' ?>>Dutsin-Ma</option>
                    <option value="Ingawa" <?= $location == 'Ingawa' ? 'selected' : '' ?>>Ingawa</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-bottom:0;padding:12px 24px;">
                <i class="fas fa-search"></i> Filter
            </button>
            <?php if ($search || $category || $location): ?>
            <a href="attractions.php" class="btn btn-outline" style="margin-bottom:0;padding:12px 24px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <p style="color:var(--text-light);">Showing <strong><?= count($attractions) ?></strong> attraction<?= count($attractions) != 1 ? 's' : '' ?></p>
    </div>

    <?php if (empty($attractions)): ?>
    <div style="text-align:center;padding:80px 20px;background:white;border-radius:16px;">
        <div style="font-size:4rem;margin-bottom:16px;">🔍</div>
        <h3 style="font-family:'Playfair Display',serif;margin-bottom:10px;">No Attractions Found</h3>
        <p style="color:var(--text-light);">Try adjusting your search filters</p>
        <a href="attractions.php" class="btn btn-primary" style="margin-top:20px;">View All Attractions</a>
    </div>
    <?php else: ?>
    <div class="grid-3">
        <?php
        $emojis = ['🕌','🏰','🌿','🦁','🏛️','⛰️','🌳','💧','🎭','🦅'];
        foreach ($attractions as $i => $attr): ?>
        <div style="background:white;border-radius:18px;overflow:hidden;box-shadow:var(--shadow);transition:all 0.3s;" onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 40px rgba(139,26,26,0.18)'" onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow)'">
            <div style="height:220px;background:linear-gradient(135deg,<?= ['#8B1A1A,#C9A84C','#1A3A5C,#4A8FC0','#1A5C2E,#5CB85C','#5C3A0A,#C9A84C','#3A0A5C,#8B5CE2'][$i%5] ?>);display:flex;align-items:center;justify-content:center;font-size:5rem;position:relative;">
                <?= $emojis[$i % count($emojis)] ?>
                <?php if ($attr['featured']): ?>
                <span style="position:absolute;top:14px;left:14px;background:var(--gold);color:var(--primary-dark);padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:700;">⭐ Featured</span>
                <?php endif; ?>
                <span style="position:absolute;top:14px;right:14px;background:var(--primary);color:white;padding:5px 12px;border-radius:20px;font-size:0.8rem;font-weight:600;"><?= formatCurrency($attr['entry_fee']) ?></span>
            </div>
            <div style="padding:22px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <span class="badge badge-primary"><?= htmlspecialchars($attr['category']) ?></span>
                    <div style="display:flex;align-items:center;gap:6px;">
                        <span style="color:var(--gold);">★</span>
                        <span style="font-weight:600;font-size:0.9rem;"><?= $attr['rating'] ?></span>
                        <span style="color:var(--text-light);font-size:0.8rem;">(<?= $attr['review_count'] ?>)</span>
                    </div>
                </div>
                <h3 style="font-family:'Playfair Display',serif;font-size:1.15rem;margin-bottom:8px;"><?= htmlspecialchars($attr['name']) ?></h3>
                <p style="color:var(--text-light);font-size:0.88rem;margin-bottom:10px;display:flex;align-items:center;gap:6px;">
                    <i class="fas fa-map-marker-alt" style="color:var(--primary)"></i><?= htmlspecialchars($attr['location']) ?>
                </p>
                <p style="color:var(--text-light);font-size:0.88rem;margin-bottom:16px;line-height:1.6;"><?= mb_substr(htmlspecialchars($attr['description']), 0, 110) ?>...</p>
                <div style="display:flex;align-items:center;gap:6px;margin-bottom:16px;font-size:0.82rem;color:var(--text-light);">
                    <i class="fas fa-clock" style="color:var(--gold)"></i><?= htmlspecialchars($attr['opening_hours']) ?>
                </div>
                <div style="display:flex;gap:8px;">
                    <a href="attraction-detail.php?id=<?= $attr['id'] ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">
                        <i class="fas fa-info-circle"></i> Details
                    </a>
                    <a href="book.php?type=attraction&id=<?= $attr['id'] ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-calendar"></i> Visit
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
