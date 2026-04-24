<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$page_title  = 'Users';
$active_page = 'users';
$success = $error = '';

// Delete user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $uid = (int)$_POST['user_id'];
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$uid]);
    $success = "User deleted successfully.";
}

// Search
$search = trim($_GET['q'] ?? '');
$where  = $search ? "WHERE full_name LIKE ? OR email LIKE ? OR city LIKE ?" : "";
$params = $search ? ["%$search%", "%$search%", "%$search%"] : [];

$stmt = $pdo->prepare("SELECT u.*, (SELECT COUNT(*) FROM user_results r WHERE r.user_id = u.id) as quiz_count FROM users u $where ORDER BY u.created_at DESC");
$stmt->execute($params);
$users = $stmt->fetchAll();

include 'sidebar.php';
?>

<!-- Header -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:40px; flex-wrap:wrap; gap:16px;">
    <div>
        <h1 style="font-size:2.2rem; margin-bottom:8px;">User Management</h1>
        <p style="color:var(--text-mid);"><?php echo count($users); ?> registered users<?php echo $search ? " matching \"$search\"" : ''; ?></p>
    </div>
</div>

<?php if ($success): ?>
    <div style="background:rgba(84,204,22,0.08);color:var(--neon-lime);padding:14px 20px;border-radius:14px;margin-bottom:24px;border:1px solid rgba(84,204,22,0.2);display:flex;align-items:center;gap:10px;">
        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
    </div>
<?php endif; ?>

<!-- Search -->
<div class="search-bar">
    <form method="GET" style="display:flex;gap:12px;flex:1;">
        <input type="text" name="q" class="form-control" placeholder="Search by name, email or city..." value="<?php echo htmlspecialchars($search); ?>" style="flex:1;">
        <button type="submit" class="btn btn-primary" style="padding:12px 24px;"><i class="fas fa-search"></i> Search</button>
        <?php if ($search): ?><a href="users.php" class="btn btn-outline" style="padding:12px 20px;"><i class="fas fa-times"></i></a><?php endif; ?>
    </form>
</div>

<!-- Users Table -->
<div class="glass" style="border-radius:22px; overflow:hidden;">
    <table class="admin-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Location</th>
                <th>Education</th>
                <th>Quizzes</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($users)): ?>
            <tr><td colspan="7" style="text-align:center;padding:50px;color:var(--text-dim);">No users found.</td></tr>
        <?php else: foreach ($users as $u): ?>
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--neon-violet),var(--neon-cyan));display:flex;align-items:center;justify-content:center;font-weight:800;font-size:0.85rem;color:var(--c-void);flex-shrink:0;">
                            <?php echo strtoupper(substr($u['full_name'],0,1)); ?>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:0.9rem;"><?php echo htmlspecialchars($u['full_name']); ?></div>
                            <?php if ($u['age']): ?><div style="font-size:0.75rem;color:var(--text-dim);"><?php echo $u['age']; ?> yrs</div><?php endif; ?>
                        </div>
                    </div>
                </td>
                <td style="color:var(--text-mid);font-size:0.85rem;"><?php echo htmlspecialchars($u['email']); ?></td>
                <td style="font-size:0.85rem;"><?php echo htmlspecialchars(trim($u['city'].', '.$u['state'], ', ')); ?></td>
                <td style="font-size:0.82rem;color:var(--text-mid);"><?php echo htmlspecialchars($u['education_level'] ?? '—'); ?></td>
                <td>
                    <span style="background:rgba(6,182,212,0.08);color:var(--neon-cyan);padding:3px 10px;border-radius:99px;font-size:0.78rem;font-weight:700;">
                        <?php echo $u['quiz_count']; ?>
                    </span>
                </td>
                <td style="font-size:0.8rem;color:var(--text-dim);"><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                <td>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <form method="POST" onsubmit="return confirm('Delete this user and all their data?');" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                            <button type="submit" class="action-btn action-delete"><i class="fas fa-trash"></i> Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

</main>
<script src="../js/ui-interactions.js"></script>
</body>
</html>
