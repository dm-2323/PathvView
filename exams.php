<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Filters
$filter_category  = $_GET['category'] ?? 'all';
$filter_level     = $_GET['level'] ?? 'all';
$user_level       = null;

// Auto-filter by user education level if logged in
if (isLoggedIn()) {
    $u = $pdo->prepare("SELECT education_level FROM users WHERE id = ?");
    $u->execute([$_SESSION['user_id']]);
    $ud = $u->fetch();
    $user_level = $ud['education_level'] ?? null;
}

// Build query
$where = ["is_active = 1"];
$params = [];

if ($filter_category !== 'all') {
    $where[] = "career_category LIKE ?";
    $params[] = "%$filter_category%";
}
if ($filter_level !== 'all') {
    $where[] = "education_level = ?";
    $params[] = $filter_level;
}

$sql = "SELECT * FROM entrance_exams WHERE " . implode(' AND ', $where) . " ORDER BY exam_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$exams = $stmt->fetchAll();

// Get unique categories for filter
$categories = $pdo->query("SELECT DISTINCT career_category FROM entrance_exams WHERE is_active = 1 ORDER BY career_category")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<main style="padding-top: 120px; min-height: 100vh; padding-bottom: 80px;">
<section>
    <!-- Header -->
    <div class="reveal active" style="text-align: center; margin-bottom: 60px;">
        <div class="hero-badge" style="display: inline-flex; margin-bottom: 24px;">
            <i class="fas fa-calendar-check" style="margin-right: 8px;"></i> Never Miss a Deadline
        </div>
        <h1 style="font-size: clamp(2.5rem, 5vw, 4rem); margin-bottom: 20px;">
            Entrance Exam <span style="background: linear-gradient(90deg, var(--neon-cyan), var(--neon-violet)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Tracker</span>
        </h1>
        <p style="color: var(--text-mid); font-size: 1.15rem; max-width: 640px; margin: 0 auto;">
            Every major Indian entrance exam — JEE, NEET, CAT, CLAT, CUET and more — with live countdowns and direct application links.
        </p>
        <?php if ($user_level): ?>
            <div style="margin-top: 20px; color: var(--text-dim); font-size: 0.9rem;">
                <i class="fas fa-user-check" style="color: var(--neon-cyan); margin-right: 6px;"></i>
                Filtered for your level: <strong style="color: var(--neon-cyan);"><?php echo htmlspecialchars($user_level); ?></strong>
            </div>
        <?php endif; ?>
    </div>

    <!-- Filters -->
    <div class="reveal" style="margin-bottom: 50px;">
        <div class="glass" style="padding: 24px 30px; border-radius: 20px;">
            <form method="GET" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;">
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 10px;">
                        <i class="fas fa-filter" style="margin-right: 5px; color: var(--neon-cyan);"></i> Filter by Field
                    </label>
                    <select name="category" class="form-control" style="background: var(--c-surface);">
                        <option value="all">All Fields</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $filter_category === $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 10px;">
                        <i class="fas fa-graduation-cap" style="margin-right: 5px; color: var(--neon-violet);"></i> Education Level
                    </label>
                    <select name="level" class="form-control" style="background: var(--c-surface);">
                        <option value="all">All Levels</option>
                        <option value="10th Standard" <?php echo $filter_level === '10th Standard' ? 'selected' : ''; ?>>10th Standard</option>
                        <option value="12th Standard / Pre-University" <?php echo $filter_level === '12th Standard / Pre-University' ? 'selected' : ''; ?>>12th / Pre-University</option>
                        <option value="Undergraduate Student" <?php echo $filter_level === 'Undergraduate Student' ? 'selected' : ''; ?>>Undergraduate</option>
                        <option value="Graduate / Working Professional" <?php echo $filter_level === 'Graduate / Working Professional' ? 'selected' : ''; ?>>Graduate / Professional</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary" style="padding: 14px 30px;">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                </div>
                <?php if ($filter_category !== 'all' || $filter_level !== 'all'): ?>
                    <div>
                        <a href="exams.php" class="btn btn-outline" style="padding: 14px 20px;">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Exam Cards -->
    <?php if (empty($exams)): ?>
        <div class="glass" style="padding: 80px; text-align: center; border-radius: 28px;">
            <div style="font-size: 3rem; margin-bottom: 20px;">🔍</div>
            <h3>No exams found for these filters</h3>
            <p style="color: var(--text-mid); margin-top: 12px;"><a href="exams.php" style="color: var(--neon-cyan);">Clear all filters</a></p>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap: 26px;">
            <?php foreach ($exams as $i => $exam):
                $days_to_app_end = $exam['application_end'] ? floor((strtotime($exam['application_end']) - time()) / 86400) : null;
                $days_to_exam    = $exam['exam_date']       ? floor((strtotime($exam['exam_date']) - time()) / 86400) : null;
                $app_urgent = $days_to_app_end !== null && $days_to_app_end >= 0 && $days_to_app_end <= 15;
                $app_open   = $days_to_app_end !== null && $days_to_app_end >= 0;
            ?>
                <div class="glass card reveal" style="padding: 34px; <?php echo $app_urgent ? 'border-color: rgba(244,63,94,0.4);' : ''; ?>">
                    <!-- Shortname badge + status -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <div style="background: linear-gradient(135deg, rgba(6,182,212,0.15), rgba(147,51,234,0.15)); color: var(--neon-cyan); padding: 6px 14px; border-radius: 10px; font-weight: 800; font-size: 0.85rem; letter-spacing: 0.04em; border: 1px solid rgba(6,182,212,0.2);">
                            <?php echo htmlspecialchars($exam['short_name']); ?>
                        </div>
                        <?php if ($app_urgent): ?>
                            <div style="background: rgba(244,63,94,0.1); color: #FB7185; padding: 5px 12px; border-radius: 99px; font-size: 0.75rem; font-weight: 700; border: 1px solid rgba(244,63,94,0.3); animation: pulse-dot 1.5s ease-in-out infinite;">
                                ⚡ Closing in <?php echo $days_to_app_end; ?>d
                            </div>
                        <?php elseif ($app_open): ?>
                            <div style="background: rgba(16,185,129,0.08); color: #34D399; padding: 5px 12px; border-radius: 99px; font-size: 0.75rem; font-weight: 700; border: 1px solid rgba(16,185,129,0.2);">
                                ✅ Applications Open
                            </div>
                        <?php else: ?>
                            <div style="color: var(--text-dim); font-size: 0.75rem; font-weight: 600;">Applications Closed</div>
                        <?php endif; ?>
                    </div>

                    <h3 style="font-size: 1.25rem; margin-bottom: 10px; line-height: 1.3;"><?php echo htmlspecialchars($exam['title']); ?></h3>
                    <p style="color: var(--text-mid); font-size: 0.88rem; line-height: 1.65; margin-bottom: 22px;"><?php echo htmlspecialchars($exam['description']); ?></p>

                    <!-- Dates row -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px;">
                        <div style="background: rgba(255,255,255,0.02); padding: 14px; border-radius: 14px; border: 1px solid var(--c-edge);">
                            <div style="color: var(--text-dim); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 5px;">📝 Apply By</div>
                            <div style="font-weight: 700; font-size: 0.95rem; color: <?php echo $app_urgent ? '#FB7185' : 'var(--text-bright)'; ?>;">
                                <?php echo $exam['application_end'] ? date('d M Y', strtotime($exam['application_end'])) : 'TBA'; ?>
                            </div>
                        </div>
                        <div style="background: rgba(255,255,255,0.02); padding: 14px; border-radius: 14px; border: 1px solid var(--c-edge);">
                            <div style="color: var(--text-dim); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 5px;">🎯 Exam Date</div>
                            <div style="font-weight: 700; font-size: 0.95rem;">
                                <?php echo $exam['exam_date'] ? date('d M Y', strtotime($exam['exam_date'])) : 'TBA'; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Countdown -->
                    <?php if ($days_to_exam !== null && $days_to_exam > 0): ?>
                        <div style="background: linear-gradient(90deg, rgba(6,182,212,0.06), rgba(147,51,234,0.06)); padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; border: 1px solid var(--c-edge); display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: var(--text-dim); font-size: 0.8rem;">⏱️ Exam in</span>
                            <span style="font-weight: 800; color: var(--neon-cyan); font-size: 1rem;"><?php echo $days_to_exam; ?> days</span>
                        </div>
                    <?php endif; ?>

                    <!-- Meta tags -->
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px;">
                        <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 8px; font-size: 0.75rem; color: var(--text-dim);">
                            <i class="fas fa-building"></i> <?php echo htmlspecialchars($exam['conducting_body']); ?>
                        </span>
                        <?php if ($exam['registration_fee']): ?>
                            <span style="background: rgba(255,255,255,0.04); padding: 4px 10px; border-radius: 8px; font-size: 0.75rem; color: var(--text-dim);">
                                💰 <?php echo htmlspecialchars($exam['registration_fee']); ?>
                            </span>
                        <?php endif; ?>
                        <span style="background: rgba(6,182,212,0.06); padding: 4px 10px; border-radius: 8px; font-size: 0.75rem; color: var(--neon-cyan);">
                            <?php echo htmlspecialchars($exam['career_category']); ?>
                        </span>
                    </div>

                    <a href="<?php echo htmlspecialchars($exam['official_link']); ?>" target="_blank" rel="noopener" class="btn btn-outline" style="width: 100%; justify-content: center; padding: 12px;">
                        Official Website <i class="fas fa-external-link-alt" style="font-size: 0.8rem;"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
</main>

<?php include 'includes/footer.php'; ?>
