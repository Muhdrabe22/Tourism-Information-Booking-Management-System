<?php
require_once '../includes/functions.php';
require_once '../includes/db.php';
requireAdmin();

$pdo = getDB();
$pageTitle = 'Contact Messages';

// Mark as read
if (isset($_GET['read'])) {
    $pdo->prepare("UPDATE contacts SET status='read' WHERE id=?")->execute([(int)$_GET['read']]);
    header('Location: messages.php'); exit();
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([(int)$_GET['delete']]);
    flashMessage('success', 'Message deleted.');
    header('Location: messages.php'); exit();
}

$messages = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
include 'partials/admin-header.php';
?>

<div class="page-content">
    <div style="margin-bottom:24px;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;">Contact Messages</h2>
        <p style="color:var(--text-light);font-size:0.88rem;"><?= count($messages) ?> total messages</p>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px;">
        <?php foreach ($messages as $msg): ?>
        <div style="background:white;border-radius:14px;padding:22px;box-shadow:var(--shadow);border-left:4px solid <?= $msg['status']==='unread'?'var(--primary)':'#ddd' ?>;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;">
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:42px;height:42px;background:linear-gradient(135deg,var(--primary),var(--gold));border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:1rem;flex-shrink:0;">
                        <?= strtoupper($msg['name'][0]) ?>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:0.95rem;"><?= htmlspecialchars($msg['name']) ?></div>
                        <div style="font-size:0.82rem;color:var(--text-light);"><?= htmlspecialchars($msg['email']) ?></div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <?php if ($msg['status'] === 'unread'): ?>
                    <span style="background:rgba(139,26,26,0.1);color:var(--primary);padding:3px 10px;border-radius:10px;font-size:0.75rem;font-weight:700;">NEW</span>
                    <?php endif; ?>
                    <span style="font-size:0.82rem;color:var(--text-light);"><?= date('d M Y H:i', strtotime($msg['created_at'])) ?></span>
                </div>
            </div>
            <?php if ($msg['subject']): ?>
            <div style="margin-top:12px;font-weight:600;font-size:0.9rem;color:var(--primary);">
                <i class="fas fa-tag" style="margin-right:6px;"></i><?= htmlspecialchars($msg['subject']) ?>
            </div>
            <?php endif; ?>
            <p style="margin-top:10px;color:var(--text-light);font-size:0.9rem;line-height:1.7;"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
            <div style="margin-top:14px;display:flex;gap:8px;">
                <?php if ($msg['status']==='unread'): ?>
                <a href="messages.php?read=<?= $msg['id'] ?>" class="btn-admin btn-sm-success" style="font-size:0.8rem;">
                    <i class="fas fa-check"></i> Mark Read
                </a>
                <?php endif; ?>
                <a href="mailto:<?= htmlspecialchars($msg['email']) ?>" class="btn-admin btn-sm-primary" style="font-size:0.8rem;">
                    <i class="fas fa-reply"></i> Reply
                </a>
                <a href="messages.php?delete=<?= $msg['id'] ?>" class="btn-admin btn-sm-danger" style="font-size:0.8rem;" onclick="return confirm('Delete this message?')">
                    <i class="fas fa-trash"></i> Delete
                </a>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($messages)): ?>
        <div style="background:white;border-radius:14px;padding:60px;text-align:center;box-shadow:var(--shadow);">
            <div style="font-size:3.5rem;margin-bottom:14px;">📭</div>
            <h4 style="font-family:'Playfair Display',serif;">No Messages Yet</h4>
            <p style="color:var(--text-light);margin-top:8px;">Contact messages from tourists will appear here</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'partials/admin-footer.php'; ?>
