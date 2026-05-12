<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();

$pdo = getDB();
$pageTitle = 'Manage Tour Packages';

if (isset($_GET['delete'])) {
    $pdo->prepare("UPDATE tour_packages SET status='inactive' WHERE id=?")->execute([(int)$_GET['delete']]);
    flashMessage('success', 'Package removed.');
    header('Location: packages.php'); exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        sanitize($_POST['title'] ?? ''),
        sanitize($_POST['duration'] ?? ''),
        sanitize($_POST['destinations'] ?? ''),
        sanitize($_POST['description'] ?? ''),
        sanitize($_POST['inclusions'] ?? ''),
        sanitize($_POST['exclusions'] ?? ''),
        (float)($_POST['price'] ?? 0),
        (int)($_POST['max_persons'] ?? 10),
        isset($_POST['featured']) ? 1 : 0,
    ];
    if ($id) {
        $stmt = $pdo->prepare("UPDATE tour_packages SET title=?,duration=?,destinations=?,description=?,inclusions=?,exclusions=?,price=?,max_persons=?,featured=? WHERE id=?");
        $data[] = $id;
    } else {
        $stmt = $pdo->prepare("INSERT INTO tour_packages (title,duration,destinations,description,inclusions,exclusions,price,max_persons,featured) VALUES (?,?,?,?,?,?,?,?,?)");
    }
    $stmt->execute($data);
    flashMessage('success', $id ? 'Package updated.' : 'Package added.');
    header('Location: packages.php'); exit();
}

$packages = $pdo->query("SELECT * FROM tour_packages WHERE status='active' ORDER BY featured DESC, price ASC")->fetchAll(PDO::FETCH_ASSOC);
include 'partials/admin-header.php';
?>

<div class="page-content">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <div>
            <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;">Manage Tour Packages</h2>
            <p style="color:var(--text-light);font-size:0.88rem;"><?= count($packages) ?> active packages</p>
        </div>
        <button onclick="document.getElementById('pkgModal').style.display='flex'" class="btn-admin btn-sm-primary" style="padding:10px 20px;">
            <i class="fas fa-plus"></i> Add Package
        </button>
    </div>

    <div class="admin-card">
        <table>
            <thead>
                <tr><th>#</th><th>Package Title</th><th>Duration</th><th>Price</th><th>Max Persons</th><th>Featured</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($packages as $i => $p): ?>
                <tr>
                    <td style="color:var(--text-light);"><?= $i+1 ?></td>
                    <td style="font-weight:600;"><?= htmlspecialchars($p['title']) ?></td>
                    <td><span style="background:rgba(201,168,76,0.15);color:#8B6914;padding:2px 10px;border-radius:10px;font-size:0.8rem;"><?= htmlspecialchars($p['duration']) ?></span></td>
                    <td style="font-weight:700;color:var(--primary);">₦<?= number_format($p['price']) ?></td>
                    <td><i class="fas fa-users" style="color:var(--gold);"></i> <?= $p['max_persons'] ?></td>
                    <td><?= $p['featured'] ? '<span style="color:#28a745;font-size:1.1rem;">✓</span>' : '<span style="color:#ccc;">✗</span>' ?></td>
                    <td style="display:flex;gap:6px;">
                        <button onclick='openPkgEdit(<?= json_encode($p) ?>)' class="btn-admin btn-sm-gold"><i class="fas fa-edit"></i></button>
                        <a href="packages.php?delete=<?= $p['id'] ?>" class="btn-admin btn-sm-danger" onclick="return confirm('Remove this package?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- PACKAGE MODAL -->
<div id="pkgModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:1000;align-items:center;justify-content:center;padding:20px;">
    <div style="background:white;border-radius:20px;width:100%;max-width:660px;max-height:90vh;overflow-y:auto;">
        <div style="padding:22px 28px;border-bottom:1px solid #f0e8dc;display:flex;justify-content:space-between;align-items:center;">
            <h3 id="pkgModalTitle" style="font-family:'Playfair Display',serif;font-size:1.2rem;">Add New Package</h3>
            <button onclick="document.getElementById('pkgModal').style.display='none'" style="background:none;border:none;font-size:1.4rem;cursor:pointer;">×</button>
        </div>
        <form method="POST" style="padding:28px;">
            <input type="hidden" name="id" id="pId" value="0">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Package Title *</label>
                    <input type="text" name="title" id="pTitle" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Duration *</label>
                    <input type="text" name="duration" id="pDuration" class="form-control" placeholder="3 Days / 2 Nights" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Price Per Person (₦) *</label>
                    <input type="number" name="price" id="pPrice" class="form-control" min="0" required>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Destinations (pipe-separated) *</label>
                    <input type="text" name="destinations" id="pDests" class="form-control" placeholder="Gobarau Minaret|Emirate Palace|Museum" required>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Description *</label>
                    <textarea name="description" id="pDesc" class="form-control" rows="3" required></textarea>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Inclusions (pipe-separated)</label>
                    <input type="text" name="inclusions" id="pInclusions" class="form-control" placeholder="Hotel|Transport|Meals|Entry Fees">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Exclusions (pipe-separated)</label>
                    <input type="text" name="exclusions" id="pExclusions" class="form-control" placeholder="Personal Expenses|Insurance">
                </div>
                <div class="form-group">
                    <label class="form-label">Max Persons Per Group</label>
                    <input type="number" name="max_persons" id="pMax" class="form-control" min="1" value="10">
                </div>
                <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-top:28px;">
                    <input type="checkbox" name="featured" id="pFeatured" style="width:18px;height:18px;">
                    <label for="pFeatured" style="font-weight:600;font-size:0.9rem;cursor:pointer;">Mark as Featured</label>
                </div>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px;">
                <button type="submit" class="btn-admin btn-sm-primary" style="padding:12px 28px;">Save Package</button>
                <button type="button" onclick="document.getElementById('pkgModal').style.display='none'" class="btn-admin" style="background:var(--cream);color:var(--text);padding:12px 20px;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openPkgEdit(p) {
    document.getElementById('pkgModal').style.display = 'flex';
    document.getElementById('pkgModalTitle').textContent = 'Edit Package';
    document.getElementById('pId').value = p.id;
    document.getElementById('pTitle').value = p.title;
    document.getElementById('pDuration').value = p.duration;
    document.getElementById('pPrice').value = p.price;
    document.getElementById('pDests').value = p.destinations;
    document.getElementById('pDesc').value = p.description;
    document.getElementById('pInclusions').value = p.inclusions;
    document.getElementById('pExclusions').value = p.exclusions;
    document.getElementById('pMax').value = p.max_persons;
    document.getElementById('pFeatured').checked = p.featured == 1;
}
</script>

<?php include 'partials/admin-footer.php'; ?>
