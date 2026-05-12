<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
$pageTitle = 'Login / Register - Katsina Tourism';

if (isLoggedIn()) { header('Location: dashboard.php'); exit(); }

$pdo = getDB();
$mode = $_GET['mode'] ?? 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'login') {
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            flashMessage('success', 'Welcome back, ' . $user['fullname'] . '!');
            header('Location: ' . ($user['role'] === 'admin' ? 'admin/index.php' : 'dashboard.php'));
            exit();
        } else {
            flashMessage('error', 'Invalid email or password');
        }
    } elseif ($_POST['action'] === 'register') {
        $fullname = sanitize($_POST['fullname'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if ($password !== $confirm) {
            flashMessage('error', 'Passwords do not match');
        } elseif (strlen($password) < 6) {
            flashMessage('error', 'Password must be at least 6 characters');
        } else {
            $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
            $check->execute([$email]);
            if ($check->fetchColumn()) {
                flashMessage('error', 'Email already registered');
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, password) VALUES (?,?,?,?)");
                $stmt->execute([$fullname, $email, $phone, password_hash($password, PASSWORD_DEFAULT)]);
                flashMessage('success', 'Registration successful! Please login.');
                header('Location: login.php'); exit();
            }
        }
    }
    $mode = $_POST['action'] === 'register' ? 'register' : 'login';
}

include 'includes/header.php';
?>

<style>
.auth-wrapper {
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 5%;
    background: linear-gradient(135deg, var(--cream) 0%, white 100%);
}

.auth-box {
    background: white;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(139,26,26,0.12);
    overflow: hidden;
    width: 100%;
    max-width: 480px;
}

.auth-header {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    padding: 40px 40px 30px;
    text-align: center;
}

.auth-body { padding: 36px 40px; }

.tab-buttons {
    display: flex;
    gap: 0;
    background: var(--cream);
    border-radius: 12px;
    padding: 4px;
    margin-bottom: 28px;
}

.tab-btn {
    flex: 1;
    padding: 10px;
    border: none;
    background: transparent;
    border-radius: 10px;
    font-family: 'Outfit', sans-serif;
    font-weight: 600;
    cursor: pointer;
    font-size: 0.95rem;
    transition: all 0.2s;
    text-decoration: none;
    color: var(--text-light);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
}

.tab-btn.active {
    background: var(--primary);
    color: white;
    box-shadow: 0 2px 10px rgba(139,26,26,0.3);
}
</style>

<div class="auth-wrapper">
    <div class="auth-box">
        <div class="auth-header">
            <div style="font-size:3rem;margin-bottom:12px;">🕌</div>
            <h2 style="font-family:'Playfair Display',serif;color:white;font-size:1.5rem;margin-bottom:6px;">Katsina Tourism Portal</h2>
            <p style="color:rgba(255,255,255,0.75);font-size:0.9rem;">Your gateway to Katsina's heritage</p>
        </div>
        <div class="auth-body">
            <div class="tab-buttons">
                <a href="login.php?mode=login" class="tab-btn <?= $mode === 'login' ? 'active' : '' ?>">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="login.php?mode=register" class="tab-btn <?= $mode === 'register' ? 'active' : '' ?>">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            </div>

            <?php if ($mode === 'login'): ?>
            <form method="POST">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:1rem;margin-top:8px;">
                    <i class="fas fa-sign-in-alt"></i> Login to Account
                </button>
            </form>
            <div style="text-align:center;margin-top:20px;padding-top:20px;border-top:1px solid #f0e8dc;">
                <p style="font-size:0.88rem;color:var(--text-light);">Test: admin@katsinatourism.gov.ng / admin123</p>
            </div>
            <?php else: ?>
            <form method="POST">
                <input type="hidden" name="action" value="register">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="fullname" class="form-control" placeholder="Musa Ibrahim" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-control" placeholder="08012345678">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 chars" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:1rem;margin-top:8px;">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
