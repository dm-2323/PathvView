<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$page_title  = 'Questions';
$active_page = 'questions';
$success = $error = '';
$edit_q  = null;

// Handle actions
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'save') {
        $id    = (int)($_POST['id'] ?? 0);
        $text  = trim($_POST['question_text']);
        $order = (int)$_POST['question_order'];
        $cat   = trim($_POST['category']);
        $active= isset($_POST['is_active']) ? 1 : 0;

        // Build answers array
        $options  = $_POST['options'] ?? [];
        $scores_raw = $_POST['scores'] ?? [];

        if (empty($text)) {
            $error = "Question text is required.";
        } else {
            if ($id) {
                $pdo->prepare("UPDATE questions SET question_text=?, question_order=?, category=?, is_active=? WHERE id=?")
                    ->execute([$text, $order, $cat, $active, $id]);
                // Update options: delete old, insert new
                $pdo->prepare("DELETE FROM question_options WHERE question_id = ?")->execute([$id]);
            } else {
                $pdo->prepare("INSERT INTO questions (question_text, question_order, category, is_active) VALUES (?,?,?,?)")
                    ->execute([$text, $order, $cat, $active]);
                $id = $pdo->lastInsertId();
            }
            // Insert options if table exists
            try {
                $ins = $pdo->prepare("INSERT INTO question_options (question_id, option_text, scores) VALUES (?,?,?)");
                foreach ($options as $i => $opt) {
                    if (trim($opt)) $ins->execute([$id, trim($opt), $scores_raw[$i] ?? '']);
                }
            } catch (Exception $e) {}
            $success = $id ? "Question saved successfully." : "Question added.";
        }
    }
    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare("DELETE FROM questions WHERE id = ?")->execute([$id]);
        $success = "Question deleted.";
    }
    if ($action === 'toggle') {
        $id = (int)$_POST['id'];
        $pdo->prepare("UPDATE questions SET is_active = NOT is_active WHERE id = ?")->execute([$id]);
    }
}

// Edit mode
if ($action === 'edit' && isset($_GET['id'])) {
    $edit_q = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
    $edit_q->execute([(int)$_GET['id']]);
    $edit_q = $edit_q->fetch();
}

// Fetch all questions
$questions = $pdo->query("SELECT * FROM questions ORDER BY question_order ASC, id ASC")->fetchAll();

include 'sidebar.php';
?>

<!-- Header -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:40px; flex-wrap:wrap; gap:16px;">
    <div>
        <h1 style="font-size:2.2rem; margin-bottom:8px;">Quiz Questions</h1>
        <p style="color:var(--text-mid);"><?php echo count($questions); ?> questions total</p>
    </div>
    <button onclick="document.getElementById('addModal').classList.add('open')" class="btn btn-primary" style="padding:13px 26px;">
        <i class="fas fa-plus"></i> Add Question
    </button>
</div>

<?php if ($success): ?>
    <div style="background:rgba(84,204,22,0.08);color:var(--neon-lime);padding:14px 20px;border-radius:14px;margin-bottom:24px;border:1px solid rgba(84,204,22,0.2);display:flex;align-items:center;gap:10px;">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
    </div>
<?php elseif ($error): ?>
    <div style="background:rgba(244,63,94,0.08);color:#FB7185;padding:14px 20px;border-radius:14px;margin-bottom:24px;border:1px solid rgba(244,63,94,0.15);display:flex;align-items:center;gap:10px;">
        <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<!-- Questions Table -->
<div class="glass" style="border-radius:22px; overflow:hidden;">
    <table class="admin-table">
        <thead>
            <tr>
                <th style="width:50px;">#</th>
                <th>Question</th>
                <th>Category</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($questions as $q): ?>
            <tr>
                <td style="color:var(--text-dim);font-weight:700;"><?php echo $q['question_order']; ?></td>
                <td>
                    <div style="font-weight:500;max-width:500px;line-height:1.5;"><?php echo htmlspecialchars($q['question_text']); ?></div>
                </td>
                <td>
                    <?php if ($q['category']): ?>
                        <span style="background:rgba(147,51,234,0.08);color:var(--neon-violet);padding:3px 10px;border-radius:99px;font-size:0.75rem;border:1px solid rgba(147,51,234,0.15);">
                            <?php echo htmlspecialchars($q['category']); ?>
                        </span>
                    <?php else: ?>
                        <span style="color:var(--text-dim);font-size:0.8rem;">—</span>
                    <?php endif; ?>
                </td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="id" value="<?php echo $q['id']; ?>">
                        <button type="submit" class="<?php echo $q['is_active'] ? 'badge-active' : 'badge-inactive'; ?>" style="cursor:pointer;border:none;font-family:inherit;">
                            <?php echo $q['is_active'] ? 'Active' : 'Inactive'; ?>
                        </button>
                    </form>
                </td>
                <td>
                    <div style="display:flex;gap:8px;">
                        <a href="?action=edit&id=<?php echo $q['id']; ?>" class="action-btn action-edit"><i class="fas fa-edit"></i> Edit</a>
                        <form method="POST" onsubmit="return confirm('Delete this question?');" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $q['id']; ?>">
                            <button type="submit" class="action-btn action-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add/Edit Modal -->
<div class="modal-overlay <?php echo ($action==='edit' && $edit_q) ? 'open' : ''; ?>" id="addModal">
    <div class="modal-box">
        <button onclick="closeModal()" style="position:absolute;top:20px;right:20px;background:none;border:none;color:var(--text-dim);font-size:1.3rem;cursor:pointer;">✕</button>
        <h3 style="margin-bottom:28px;font-size:1.4rem;"><?php echo $edit_q ? 'Edit Question' : 'Add New Question'; ?></h3>

        <form method="POST">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?php echo $edit_q['id'] ?? ''; ?>">

            <div class="form-group">
                <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Question Text *</label>
                <textarea name="question_text" class="form-control" rows="3" required style="resize:vertical;"><?php echo htmlspecialchars($edit_q['question_text'] ?? ''); ?></textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
                <div class="form-group" style="margin:0;">
                    <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Order (position in quiz)</label>
                    <input type="number" name="question_order" class="form-control" value="<?php echo $edit_q['question_order'] ?? (count($questions) + 1); ?>" min="1">
                </div>
                <div class="form-group" style="margin:0;">
                    <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Category</label>
                    <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($edit_q['category'] ?? ''); ?>" placeholder="e.g. Personality, Skills...">
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;padding:14px;background:rgba(255,255,255,0.02);border-radius:12px;border:1px solid var(--c-edge);">
                <input type="checkbox" name="is_active" id="is_active_chk" value="1" <?php echo (!isset($edit_q) || $edit_q['is_active']) ? 'checked' : ''; ?> style="width:18px;height:18px;accent-color:var(--neon-cyan);">
                <label for="is_active_chk" style="font-size:0.9rem;cursor:pointer;">Active (shown in quiz)</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;padding:15px;justify-content:center;">
                <i class="fas fa-save"></i> <?php echo $edit_q ? 'Save Changes' : 'Add Question'; ?>
            </button>
        </form>
    </div>
</div>

<script>
function closeModal() {
    document.getElementById('addModal').classList.remove('open');
    window.history.replaceState({}, '', 'questions.php');
}
document.getElementById('addModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>

</main>
<script src="../js/ui-interactions.js"></script>
</body>
</html>
