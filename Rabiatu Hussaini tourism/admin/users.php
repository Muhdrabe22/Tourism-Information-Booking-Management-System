<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();

$pdo = getDB();
$pageTitle = 'Manage Users';

$users = $pdo->query("
    SELECT u.*, 
    (SELECT COUNT(*) FROM bookings WHERE user_id = u.id) as booking_count 
    FROM users u 
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

include 'partials/admin-header.php';
?>

<div class="page-content">
    <div style="margin-bottom:24px;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;">Manage Users</h2>
        <p style="color:var(--text-light);font-size:0.88rem;"><?= count($users) ?> registered users</p>
    </div>

    <div class="admin-card">
        <table>
            <thead>
                <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Bookings</th><th>Joined</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $i => $u): ?>
                <tr>
                    <td style="color:var(--text-light);"><?= $i+1 ?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;background:linear-gradient(135deg,var(--primary),var(--gold));border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:0.85rem;flex-shrink:0;">
                                <?= strtoupper(substr($u['fullname'],0,1)) ?>
                            </div>
                            <span style="font-weight:600;"><?= htmlspecialchars($u['fullname']) ?></span>
                        </div>
                    </td>
                    <td style="color:var(--text-light);font-size:0.88rem;"><?= htmlspecialchars($u['email']) ?></td>
                    <td style="font-size:0.88rem;"><?= htmlspecialchars($u['phone'] ?? 'N/A') ?></td>
                    <td>
                        <span style="padding:3px 10px;border-radius:10px;font-size:0.78rem;font-weight:700;background:<?= $u['role']==='admin'?'rgba(139,26,26,0.12)':'rgba(40,167,69,0.1)' ?>;color:<?= $u['role']==='admin'?'var(--primary)':'#155724' ?>;">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td>
                        <span style="background:rgba(201,168,76,0.15);color:#8B6914;padding:2px 10px;border-radius:10px;font-size:0.82rem;font-weight:600;">
                            <?= $u['booking_count'] ?> bookings
                        </span>
                    </td>
                    <td style="font-size:0.82rem;color:var(--text-light);"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'partials/admin-footer.php'; ?>
