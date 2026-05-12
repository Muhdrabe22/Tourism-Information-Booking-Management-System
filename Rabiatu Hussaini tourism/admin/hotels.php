<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();

$pdo = getDB();
$pageTitle = 'Manage Hotels';

if (isset($_GET['delete'])) {
    $pdo->prepare("UPDATE hotels SET status='inactive' WHERE id=?")->execute([(int)$_GET['delete']]);
    flashMessage('success', 'Hotel removed.');
    header('Location: hotels.php'); exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        sanitize($_POST['name'] ?? ''),
        sanitize($_POST['location'] ?? ''),
        sanitize($_POST['description'] ?? ''),
        sanitize($_POST['amenities'] ?? ''),
        (float)($_POST['price_per_night'] ?? 0),
        (int)($_POST['star_rating'] ?? 3),
        sanitize($_POST['contact_phone'] ?? ''),
        sanitize($_POST['contact_email'] ?? ''),
        (int)($_POST['available_rooms'] ?? 10),
    ];
    if ($id) {
        $stmt = $pdo->prepare("UPDATE hotels SET name=?,location=?,description=?,amenities=?,price_per_night=?,star_rating=?,contact_phone=?,contact_email=?,available_rooms=? WHERE id=?");
        $data[] = $id;
    } else {
        $stmt = $pdo->prepare("INSERT INTO hotels (name,location,description,amenities,price_per_night,star_rating,contact_phone,contact_email,available_rooms) VALUES (?,?,?,?,?,?,?,?,?)");
    }
    $stmt->execute($data);
    flashMessage('success', $id ? 'Hotel updated.' : 'Hotel added.');
    header('Location: hotels.php'); exit();
}

$hotels = $pdo->query("SELECT * FROM hotels WHERE status='active' ORDER BY star_rating DESC")->fetchAll(PDO::FETCH_ASSOC);
include 'partials/admin-header.php';
?>

<div class="page-content">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <div>
            <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;">Manage Hotels</h2>
            <p style="color:var(--text-light);font-size:0.88rem;"><?= count($hotels) ?> hotels listed</p>
        </div>
        <button onclick="document.getElementById('hotelModal').style.display='flex'" class="btn-admin btn-sm-primary" style="padding:10px 20px;">
            <i class="fas fa-plus"></i> Add Hotel
        </button>
    </div>

    <div class="admin-card">
        <table>
            <thead>
                <tr><th>#</th><th>Hotel Name</th><th>Location</th><th>Stars</th><th>Price/Night</th><th>Rooms</th><th>Contact</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($hotels as $i => $h): ?>
                <tr>
                    <td style="color:var(--text-light);"><?= $i+1 ?></td>
                    <td style="font-weight:600;"><?= htmlspecialchars($h['name']) ?></td>
                    <td><i class="fas fa-map-marker-alt" style="color:var(--primary);"></i> <?= htmlspecialchars($h['location']) ?></td>
                    <td style="color:var(--gold);"><?= str_repeat('★', $h['star_rating']) ?></td>
                    <td style="font-weight:700;color:var(--primary);">₦<?= number_format($h['price_per_night']) ?></td>
                    <td><?= $h['available_rooms'] ?></td>
                    <td style="font-size:0.82rem;color:var(--text-light);"><?= htmlspecialchars($h['contact_phone']) ?></td>
                    <td style="display:flex;gap:6px;">
                        <button onclick='openHotelEdit(<?= json_encode($h) ?>)' class="btn-admin btn-sm-gold"><i class="fas fa-edit"></i></button>
                        <a href="hotels.php?delete=<?= $h['id'] ?>" class="btn-admin btn-sm-danger" onclick="return confirm('Remove hotel?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- HOTEL MODAL -->
<div id="hotelModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:1000;align-items:center;justify-content:center;padding:20px;">
    <div style="background:white;border-radius:20px;width:100%;max-width:640px;max-height:90vh;overflow-y:auto;">
        <div style="padding:22px 28px;border-bottom:1px solid #f0e8dc;display:flex;justify-content:space-between;align-items:center;">
            <h3 id="hotelModalTitle" style="font-family:'Playfair Display',serif;font-size:1.2rem;">Add New Hotel</h3>
            <button onclick="document.getElementById('hotelModal').style.display='none'" style="background:none;border:none;font-size:1.4rem;cursor:pointer;">×</button>
        </div>
        <form method="POST" style="padding:28px;">
            <input type="hidden" name="id" id="hId" value="0">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Hotel Name *</label>
                    <input type="text" name="name" id="hName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Location *</label>
                    <input type="text" name="location" id="hLocation" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Star Rating</label>
                    <select name="star_rating" id="hStars" class="form-control">
                        <option value="1">1 Star</option><option value="2">2 Stars</option>
                        <option value="3" selected>3 Stars</option><option value="4">4 Stars</option><option value="5">5 Stars</option>
                    </select>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Description *</label>
                    <textarea name="description" id="hDesc" class="form-control" rows="3" required></textarea>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Amenities (pipe-separated)</label>
                    <input type="text" name="amenities" id="hAmenities" class="form-control" placeholder="WiFi|Pool|Restaurant|AC|Parking">
                </div>
                <div class="form-group">
                    <label class="form-label">Price Per Night (₦) *</label>
                    <input type="number" name="price_per_night" id="hPrice" class="form-control" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Available Rooms</label>
                    <input type="number" name="available_rooms" id="hRooms" class="form-control" min="1" value="10">
                </div>
                <div class="form-group">
                    <label class="form-label">Contact Phone</label>
                    <input type="text" name="contact_phone" id="hPhone" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Contact Email</label>
                    <input type="email" name="contact_email" id="hEmail" class="form-control">
                </div>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px;">
                <button type="submit" class="btn-admin btn-sm-primary" style="padding:12px 28px;">Save Hotel</button>
                <button type="button" onclick="document.getElementById('hotelModal').style.display='none'" class="btn-admin" style="background:var(--cream);color:var(--text);padding:12px 20px;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openHotelEdit(h) {
    document.getElementById('hotelModal').style.display = 'flex';
    document.getElementById('hotelModalTitle').textContent = 'Edit Hotel';
    document.getElementById('hId').value = h.id;
    document.getElementById('hName').value = h.name;
    document.getElementById('hLocation').value = h.location;
    document.getElementById('hDesc').value = h.description;
    document.getElementById('hAmenities').value = h.amenities;
    document.getElementById('hPrice').value = h.price_per_night;
    document.getElementById('hStars').value = h.star_rating;
    document.getElementById('hRooms').value = h.available_rooms;
    document.getElementById('hPhone').value = h.contact_phone;
    document.getElementById('hEmail').value = h.contact_email;
}
</script>

<?php include 'partials/admin-footer.php'; ?>
