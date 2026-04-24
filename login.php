<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

if (isAdminLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid admin credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Portal | PathFinder</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px;">
    <div class="noise-overlay"></div>

    <div style="width: 100%; max-width: 420px;">
        <div style="text-align: center; margin-bottom: 40px;">
            <div class="hero-badge" style="display: inline-flex; margin-bottom: 20px;">
                <i class="fas fa-shield-alt" style="margin-right: 8px;"></i> Restricted Access
            </div>
            <h1 style="font-size: 2.2rem; margin-bottom: 10px;">Admin Portal</h1>
            <p style="color: var(--text-mid); font-size: 0.95rem;">PathFinder Control Center — Authorized personnel only.</p>
        </div>

        <div class="glass" style="padding: 44px; border-radius: 28px;">
            <?php if($error): ?>
                <div style="background: rgba(244,63,94,0.08); color: #FB7185; padding: 14px 18px; border-radius: 14px; margin-bottom: 24px; font-size: 0.9rem; border: 1px solid rgba(244,63,94,0.2); display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 8px; color: var(--text-mid); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 10px;">
                        <i class="fas fa-user-tie" style="color: var(--neon-cyan); font-size: 0.8rem;"></i> Username
                    </label>
                    <input type="text" name="username" class="form-control" placeholder="admin" required autocomplete="off">
                </div>
                <div class="form-group" style="margin-bottom: 28px;">
                    <label style="display: flex; align-items: center; gap: 8px; color: var(--text-mid); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 10px;">
                        <i class="fas fa-key" style="color: var(--neon-violet); font-size: 0.8rem;"></i> Password
                    </label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 1rem; justify-content: center;">
                    Access Dashboard <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </div>

        <p style="text-align: center; margin-top: 24px; color: var(--text-dim); font-size: 0.85rem;">
            <a href="../index.php" style="color: var(--text-dim); text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='var(--neon-cyan)'" onmouseout="this.style.color='var(--text-dim)'">
                <i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to PathFinder
            </a>
        </p>
    </div>

    <script src="../js/ui-interactions.js"></script>
</body>
</html>
