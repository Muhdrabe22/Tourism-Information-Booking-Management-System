<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();

$pdo = getDB();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $bid = (int)$_POST['booking_id'];
    $status = sanitize($_POST['status']);
    $pdo->prepare("UPDATE bookings SET booking_status=? WHERE id=?")->execute([$status, $bid]);
    flashMessage('success', 'Booking status updated.');
    header('Location: bookings.php'); exit();
}

$filter = sanitize($_GET['filter'] ?? '');
$search = sanitize($_GET['search'] ?? '');

$sql = "SELECT * FROM bookings";
$params = [];
if ($filter) { $sql .= " WHERE booking_type=?"; $params[] = $filter; }
if ($search) {
    $sql .= ($filter ? ' AND' : ' WHERE') . " (booking_ref LIKE ? OR guest_name LIKE ? OR guest_email LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total_rev = array_sum(array_column($bookings, 'total_amount'));

include 'partials/admin-header.php';
?>

<div class="page-content">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <div>
            <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;">Booking Management</h2>
            <p style="color:var(--text-light);font-size:0.88rem;"><?= count($bookings) ?> bookings | Total: <?= formatCurrency($total_rev) ?></p>
        </div>
    </div>

    <!-- FILTERS -->
    <div style="background:white;border-radius:14px;padding:20px;margin-bottom:24px;box-shadow:var(--shadow);display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end;">
        <form method="GET" style="display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end;width:100%;">
            <div style="flex:2;min-width:200px;">
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px;">Search</label>
                <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Ref, guest name or email..." style="padding:10px 14px;border:2px solid #e8e0d0;border-radius:8px;font-family:'Outfit',sans-serif;width:100%;">
            </div>
            <div style="min-width:150px;">
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px;">Type</label>
                <select name="filter" style="padding:10px 14px;border:2px solid #e8e0d0;border-radius:8px;font-family:'Outfit',sans-serif;width:100%;">
                    <option value="">All Types</option>
                    <option value="hotel" <?= $filter=='hotel'?'selected':'' ?>>Hotels</option>
                    <option value="package" <?= $filter=='package'?'selected':'' ?>>Packages</option>
                    <option value="attraction" <?= $filter=='attraction'?'selected':'' ?>>Attractions</option>
                </select>
            </div>
            <button type="submit" class="btn-admin btn-sm-primary" style="padding:10px 20px;">Filter</button>
            <?php if ($filter || $search): ?>
            <a href="bookings.php" class="btn-admin" style="background:var(--cream);color:var(--text);padding:10px 20px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <table>
                <thead>
                    <tr>
                        <th>Booking Ref</th>
                        <th>Guest</th>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Persons</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><code style="font-size:0.78rem;background:#faf6f0;padding:2px 7px;border-radius:5px;"><?= $b['booking_ref'] ?></code></td>
                        <td>
                            <div style="font-weight:600;font-size:0.88rem;"><?= htmlspecialchars($b['guest_name']) ?></div>
                            <div style="color:var(--text-light);font-size:0.78rem;"><?= htmlspecialchars($b['guest_email']) ?></div>
                        </td>
                        <td style="font-size:0.85rem;max-width:180px;"><?= htmlspecialchars(mb_substr($b['item_name'],0,35)) ?></td>
                        <td><span style="background:rgba(139,26,26,0.08);color:var(--primary);padding:2px 9px;border-radius:8px;font-size:0.78rem;font-weight:600;"><?= ucfirst($b['booking_type']) ?></span></td>
                        <td style="text-align:center;"><?= $b['persons'] ?></td>
                        <td style="font-weight:700;color:var(--primary);"><?= formatCurrency($b['total_amount']) ?></td>
                        <td style="font-size:0.82rem;color:var(--text-light);"><?= date('d M Y', strtotime($b['created_at'])) ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                <select name="status" onchange="this.form.submit()" style="padding:3px 8px;border-radius:6px;font-size:0.78rem;border:1px solid #ddd;background:<?= $b['booking_status']==='confirmed'?'#d4edda':($b['booking_status']==='cancelled'?'#f8d7da':'#fff3cd') ?>;">
                                    <option value="confirmed" <?= $b['booking_status']==='confirmed'?'selected':'' ?>>Confirmed</option>
                                    <option value="pending" <?= $b['booking_status']==='pending'?'selected':'' ?>>Pending</option>
                                    <option value="cancelled" <?= $b['booking_status']==='cancelled'?'selected':'' ?>>Cancelled</option>
                                    <option value="completed" <?= $b['booking_status']==='completed'?'selected':'' ?>>Completed</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td>
                            <a href="view-booking.php?id=<?= $b['id'] ?>" class="btn-admin btn-sm-gold" style="font-size:0.75rem;padding:4px 10px;">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bookings)): ?>
                    <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-light);">No bookings found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'partials/admin-footer.php'; ?>
