<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();

$pdo = getDB();
$pageTitle = 'Manage Attractions';

// Handle delete
if (isset($_GET['delete'])) {
    $pdo->prepare("UPDATE attractions SET status='inactive' WHERE id=?")->execute([(int)$_GET['delete']]);
    flashMessage('success', 'Attraction removed successfully.');
    header('Location: attractions.php'); exit();
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        sanitize($_POST['name'] ?? ''),
        sanitize($_POST['category'] ?? ''),
        sanitize($_POST['location'] ?? ''),
        sanitize($_POST['description'] ?? ''),
        sanitize($_POST['highlights'] ?? ''),
        (float)($_POST['entry_fee'] ?? 0),
        sanitize($_POST['opening_hours'] ?? ''),
        (float)($_POST['rating'] ?? 0),
        isset($_POST['featured']) ? 1 : 0,
    ];
    if ($id) {
        $stmt = $pdo->prepare("UPDATE attractions SET name=?,category=?,location=?,description=?,highlights=?,entry_fee=?,opening_hours=?,rating=?,featured=? WHERE id=?");
        $data[] = $id;
        $stmt->execute($data);
        flashMessage('success', 'Attraction updated successfully.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO attractions (name,category,location,description,highlights,entry_fee,opening_hours,rating,featured) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute($data);
        flashMessage('success', 'Attraction added successfully.');
    }
    header('Location: attractions.php'); exit();
}

$attractions = $pdo->query("SELECT * FROM attractions WHERE status='active' ORDER BY featured DESC, name ASC")->fetchAll(PDO::FETCH_ASSOC);
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM attractions WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

include 'partials/admin-header.php';
?>

<div class="page-content">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <div>
            <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;">Manage Attractions</h2>
            <p style="color:var(--text-light);font-size:0.88rem;"><?= count($attractions) ?> active attractions</p>
        </div>
        <button onclick="document.getElementById('addModal').style.display='flex'" class="btn-admin btn-sm-primary" style="padding:10px 20px;">
            <i class="fas fa-plus"></i> Add Attraction
        </button>
    </div>

    <div class="admin-card">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Entry Fee</th>
                    <th>Rating</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attractions as $i => $a): ?>
                <tr>
                    <td style="color:var(--text-light);"><?= $i+1 ?></td>
                    <td style="font-weight:600;"><?= htmlspecialchars($a['name']) ?></td>
                    <td><span style="background:rgba(139,26,26,0.08);color:var(--primary);padding:2px 9px;border-radius:8px;font-size:0.78rem;"><?= $a['category'] ?></span></td>
                    <td style="font-size:0.85rem;"><i class="fas fa-map-marker-alt" style="color:var(--primary);"></i> <?= htmlspecialchars($a['location']) ?></td>
                    <td style="font-weight:600;">₦<?= number_format($a['entry_fee']) ?></td>
                    <td><span style="color:var(--gold);">★</span> <?= $a['rating'] ?></td>
                    <td><?= $a['featured'] ? '<span style="color:#28a745;font-size:1.1rem;">✓</span>' : '<span style="color:#ccc;">✗</span>' ?></td>
                    <td style="display:flex;gap:6px;">
                        <a href="attractions.php?edit=<?= $a['id'] ?>" class="btn-admin btn-sm-gold" onclick="openEdit(<?= htmlspecialchars(json_encode($a)) ?>);return false;">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="attractions.php?delete=<?= $a['id'] ?>" class="btn-admin btn-sm-danger" onclick="return confirm('Remove this attraction?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ADD/EDIT MODAL -->
<div id="addModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:1000;align-items:center;justify-content:center;padding:20px;">
    <div style="background:white;border-radius:20px;width:100%;max-width:620px;max-height:90vh;overflow-y:auto;">
        <div style="padding:24px 28px;border-bottom:1px solid #f0e8dc;display:flex;justify-content:space-between;align-items:center;">
            <h3 id="modalTitle" style="font-family:'Playfair Display',serif;font-size:1.2rem;">Add New Attraction</h3>
            <button onclick="document.getElementById('addModal').style.display='none'" style="background:none;border:none;font-size:1.4rem;cursor:pointer;color:var(--text-light);">×</button>
        </div>
        <form method="POST" style="padding:28px;">
            <input type="hidden" name="id" id="editId" value="0">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Attraction Name *</label>
                    <input type="text" name="name" id="editName" class="form-control" required placeholder="e.g. Gobarau Minaret">
                </div>
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="category" id="editCategory" class="form-control" required>
                        <option>Historical</option>
                        <option>Cultural</option>
                        <option>Nature</option>
                        <option>Adventure</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Location *</label>
                    <input type="text" name="location" id="editLocation" class="form-control" required placeholder="e.g. Katsina City">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Description *</label>
                    <textarea name="description" id="editDescription" class="form-control" rows="3" required></textarea>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Highlights (pipe-separated)</label>
                    <input type="text" name="highlights" id="editHighlights" class="form-control" placeholder="Photography|Guided Tours|Historical">
                </div>
                <div class="form-group">
                    <label class="form-label">Entry Fee (₦)</label>
                    <input type="number" name="entry_fee" id="editFee" class="form-control" min="0" value="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Opening Hours</label>
                    <input type="text" name="opening_hours" id="editHours" class="form-control" placeholder="8am - 6pm">
                </div>
                <div class="form-group">
                    <label class="form-label">Rating (0-5)</label>
                    <input type="number" name="rating" id="editRating" class="form-control" min="0" max="5" step="0.1" value="4.5">
                </div>
                <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-top:24px;">
                    <input type="checkbox" name="featured" id="editFeatured" style="width:18px;height:18px;">
                    <label for="editFeatured" style="font-weight:600;font-size:0.9rem;cursor:pointer;">Mark as Featured</label>
                </div>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px;">
                <button type="submit" class="btn-admin btn-sm-primary" style="padding:12px 28px;font-size:0.95rem;">Save Attraction</button>
                <button type="button" onclick="document.getElementById('addModal').style.display='none'" class="btn-admin" style="background:var(--cream);color:var(--text);padding:12px 20px;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEdit(data) {
    document.getElementById('addModal').style.display = 'flex';
    document.getElementById('modalTitle').textContent = 'Edit Attraction';
    document.getElementById('editId').value = data.id;
    document.getElementById('editName').value = data.name;
    document.getElementById('editCategory').value = data.category;
    document.getElementById('editLocation').value = data.location;
    document.getElementById('editDescription').value = data.description;
    document.getElementById('editHighlights').value = data.highlights || '';
    document.getElementById('editFee').value = data.entry_fee;
    document.getElementById('editHours').value = data.opening_hours;
    document.getElementById('editRating').value = data.rating;
    document.getElementById('editFeatured').checked = data.featured == 1;
}
</script>

<?php include 'partials/admin-footer.php'; ?>
