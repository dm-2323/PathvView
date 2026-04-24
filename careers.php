<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$page_title  = 'Careers';
$active_page = 'careers';
$success = $error = '';
$edit_c  = null;

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'save') {
        $id          = (int)($_POST['id'] ?? 0);
        $title       = trim($_POST['title']);
        $category    = trim($_POST['category']);
        $slug        = trim($_POST['slug']) ?: strtolower(preg_replace('/[^a-z0-9]+/','-', $title));
        $description = trim($_POST['description']);
        $icon        = trim($_POST['icon']);
        $avg_salary  = trim($_POST['avg_salary']);
        $growth      = trim($_POST['growth_outlook']);
        $education   = trim($_POST['education_needed']);
        $skills      = trim($_POST['key_skills']);
        $resources   = trim($_POST['resources']);
        $active      = isset($_POST['is_active']) ? 1 : 0;

        if (empty($title)) { $error = "Title is required."; }
        else {
            if ($id) {
                $pdo->prepare("UPDATE career_paths SET title=?,category=?,slug=?,description=?,icon=?,avg_salary=?,growth_outlook=?,education_needed=?,key_skills=?,resources=?,is_active=? WHERE id=?")
                    ->execute([$title,$category,$slug,$description,$icon,$avg_salary,$growth,$education,$skills,$resources,$active,$id]);
            } else {
                $pdo->prepare("INSERT INTO career_paths (title,category,slug,description,icon,avg_salary,growth_outlook,education_needed,key_skills,resources,is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?)")
                    ->execute([$title,$category,$slug,$description,$icon,$avg_salary,$growth,$education,$skills,$resources,$active]);
            }
            $success = "Career saved successfully.";
            $action  = '';
        }
    }
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM career_paths WHERE id = ?")->execute([(int)$_POST['id']]);
        $success = "Career deleted.";
        $action  = '';
    }
    if ($action === 'toggle') {
        $pdo->prepare("UPDATE career_paths SET is_active = NOT is_active WHERE id = ?")->execute([(int)$_POST['id']]);
        $action = '';
    }
}

if ($action === 'edit' && isset($_GET['id'])) {
    $st = $pdo->prepare("SELECT * FROM career_paths WHERE id = ?");
    $st->execute([(int)$_GET['id']]);
    $edit_c = $st->fetch();
}

$search   = trim($_GET['q'] ?? '');
$cat_filter = $_GET['cat'] ?? 'all';
$where = [];
$params = [];
if ($search) { $where[] = "(title LIKE ? OR category LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($cat_filter !== 'all') { $where[] = "category = ?"; $params[] = $cat_filter; }
$sql = "SELECT * FROM career_paths" . ($where ? " WHERE ".implode(' AND ',$where) : "") . " ORDER BY category, title";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$careers = $stmt->fetchAll();

$cats = $pdo->query("SELECT DISTINCT category FROM career_paths ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

include 'sidebar.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:40px;flex-wrap:wrap;gap:16px;">
    <div>
        <h1 style="font-size:2.2rem;margin-bottom:8px;">Career Paths</h1>
        <p style="color:var(--text-mid);"><?php echo count($careers); ?> careers</p>
    </div>
    <button onclick="document.getElementById('careerModal').classList.add('open')" class="btn btn-primary" style="padding:13px 26px;">
        <i class="fas fa-plus"></i> Add Career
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

<!-- Filters -->
<div class="search-bar">
    <form method="GET" style="display:flex;gap:12px;flex:1;flex-wrap:wrap;">
        <input type="text" name="q" class="form-control" placeholder="Search careers..." value="<?php echo htmlspecialchars($search); ?>" style="flex:1;min-width:200px;">
        <select name="cat" class="form-control" style="background:var(--c-surface);min-width:180px;">
            <option value="all">All Categories</option>
            <?php foreach ($cats as $c): ?>
                <option value="<?php echo htmlspecialchars($c); ?>" <?php echo $cat_filter===$c?'selected':''; ?>><?php echo htmlspecialchars($c); ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary" style="padding:12px 22px;"><i class="fas fa-filter"></i></button>
        <?php if ($search || $cat_filter!=='all'): ?><a href="careers.php" class="btn btn-outline" style="padding:12px 16px;"><i class="fas fa-times"></i></a><?php endif; ?>
    </form>
</div>

<!-- Careers Table -->
<div class="glass" style="border-radius:22px;overflow:hidden;">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Career</th>
                <th>Category</th>
                <th>Salary</th>
                <th>Growth</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($careers as $c): ?>
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="font-size:1.5rem;"><?php echo $c['icon']; ?></div>
                        <div>
                            <div style="font-weight:600;"><?php echo htmlspecialchars($c['title']); ?></div>
                            <div style="font-size:0.75rem;color:var(--text-dim);font-family:monospace;">/<?php echo htmlspecialchars($c['slug']); ?></div>
                        </div>
                    </div>
                </td>
                <td><span style="background:rgba(147,51,234,0.08);color:var(--neon-violet);padding:3px 10px;border-radius:99px;font-size:0.75rem;border:1px solid rgba(147,51,234,0.15);"><?php echo htmlspecialchars($c['category']); ?></span></td>
                <td style="color:var(--neon-lime);font-weight:600;font-size:0.85rem;"><?php echo htmlspecialchars($c['avg_salary']); ?></td>
                <td style="font-size:0.82rem;color:var(--text-mid);"><?php echo htmlspecialchars($c['growth_outlook']); ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                        <button type="submit" class="<?php echo $c['is_active']?'badge-active':'badge-inactive'; ?>" style="cursor:pointer;border:none;font-family:inherit;">
                            <?php echo $c['is_active']?'Active':'Hidden'; ?>
                        </button>
                    </form>
                </td>
                <td>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <a href="?action=edit&id=<?php echo $c['id']; ?>" class="action-btn action-edit"><i class="fas fa-edit"></i> Edit</a>
                        <a href="../career-details.php?slug=<?php echo $c['slug']; ?>" target="_blank" class="action-btn action-view"><i class="fas fa-eye"></i></a>
                        <form method="POST" onsubmit="return confirm('Delete this career?');" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                            <button type="submit" class="action-btn action-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add / Edit Career Modal -->
<div class="modal-overlay <?php echo ($action==='edit'&&$edit_c)?'open':''; ?>" id="careerModal">
    <div class="modal-box" style="max-width:780px;">
        <button onclick="closeCModal()" style="position:absolute;top:20px;right:20px;background:none;border:none;color:var(--text-dim);font-size:1.3rem;cursor:pointer;">✕</button>
        <h3 style="margin-bottom:28px;font-size:1.4rem;"><?php echo $edit_c?'Edit Career':'Add New Career'; ?></h3>

        <form method="POST">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?php echo $edit_c['id']??''; ?>">

            <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px;">
                <div class="form-group" style="margin:0;">
                    <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Title *</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($edit_c['title']??''); ?>" required placeholder="e.g. Software Engineer">
                </div>
                <div class="form-group" style="margin:0;">
                    <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Icon (emoji)</label>
                    <input type="text" name="icon" class="form-control" value="<?php echo htmlspecialchars($edit_c['icon']??''); ?>" placeholder="💻">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                <div class="form-group" style="margin:0;">
                    <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Category</label>
                    <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($edit_c['category']??''); ?>" placeholder="e.g. Technology">
                </div>
                <div class="form-group" style="margin:0;">
                    <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">URL Slug</label>
                    <input type="text" name="slug" class="form-control" value="<?php echo htmlspecialchars($edit_c['slug']??''); ?>" placeholder="software-engineer (auto-generated if blank)">
                </div>
            </div>

            <div class="form-group">
                <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Description</label>
                <textarea name="description" class="form-control" rows="3" style="resize:vertical;"><?php echo htmlspecialchars($edit_c['description']??''); ?></textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                <div class="form-group" style="margin:0;">
                    <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Average Salary</label>
                    <input type="text" name="avg_salary" class="form-control" value="<?php echo htmlspecialchars($edit_c['avg_salary']??''); ?>" placeholder="₹6L – ₹30L/year">
                </div>
                <div class="form-group" style="margin:0;">
                    <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Growth Outlook</label>
                    <input type="text" name="growth_outlook" class="form-control" value="<?php echo htmlspecialchars($edit_c['growth_outlook']??''); ?>" placeholder="High growth expected">
                </div>
            </div>

            <div class="form-group">
                <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Education Needed</label>
                <input type="text" name="education_needed" class="form-control" value="<?php echo htmlspecialchars($edit_c['education_needed']??''); ?>" placeholder="B.Tech / B.E. in CSE or related">
            </div>

            <div class="form-group">
                <label style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;display:block;margin-bottom:10px;">Key Skills (comma-separated)</label>
                <input type="text" name="key_skills" class="form-control" value="<?php echo htmlspecialchars($edit_c['key_skills']??''); ?>" placeholder="Python, JavaScript, Problem Solving...">
            </div>

            <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;padding:14px;background:rgba(255,255,255,0.02);border-radius:12px;border:1px solid var(--c-edge);">
                <input type="checkbox" name="is_active" id="career_active" value="1" <?php echo (!isset($edit_c)||$edit_c['is_active'])?'checked':''; ?> style="width:18px;height:18px;accent-color:var(--neon-cyan);">
                <label for="career_active" style="font-size:0.9rem;cursor:pointer;">Active (visible on platform)</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;padding:15px;justify-content:center;">
                <i class="fas fa-save"></i> <?php echo $edit_c?'Save Changes':'Add Career'; ?>
            </button>
        </form>
    </div>
</div>

<script>
function closeCModal() {
    document.getElementById('careerModal').classList.remove('open');
    window.history.replaceState({}, '', 'careers.php');
}
document.getElementById('careerModal').addEventListener('click', function(e) {
    if (e.target === this) closeCModal();
});
</script>

</main>
<script src="../js/ui-interactions.js"></script>
</body>
</html>
