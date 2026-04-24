<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Filters
$filter_state    = $_GET['state']    ?? 'all';
$filter_level    = $_GET['level']    ?? 'all';
$filter_gender   = $_GET['gender']   ?? 'all';
$filter_category = $_GET['category'] ?? 'all';

// Auto-defaults from user profile
$user_state = null; $user_level = null;
if (isLoggedIn()) {
    $u = $pdo->prepare("SELECT state, education_level FROM users WHERE id = ?");
    $u->execute([$_SESSION['user_id']]);
    $ud = $u->fetch();
    $user_state = $ud['state'] ?? null;
    $user_level = $ud['education_level'] ?? null;
    if ($filter_state === 'all' && $user_state)  $filter_state = $user_state;
    if ($filter_level === 'all' && $user_level)  $filter_level = $user_level;
}

$where = ["is_active = 1"];
$params = [];

if ($filter_state !== 'all') {
    $where[] = "(state_eligibility = 'All India' OR state_eligibility = ?)";
    $params[] = $filter_state;
}
if ($filter_level !== 'all') {
    $where[] = "(education_level = ? OR education_level = 'All')";
    $params[] = $filter_level;
}
if ($filter_gender !== 'all') {
    $where[] = "(gender_eligibility = 'All' OR gender_eligibility = ?)";
    $params[] = $filter_gender;
}
if ($filter_category !== 'all') {
    $where[] = "(career_category = 'General' OR career_category LIKE ?)";
    $params[] = "%$filter_category%";
}

$sql = "SELECT * FROM scholarships WHERE " . implode(' AND ', $where) . " ORDER BY deadline ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$scholarships = $stmt->fetchAll();

$total = $pdo->query("SELECT COUNT(*) FROM scholarships WHERE is_active = 1")->fetchColumn();

include 'includes/header.php';
?>

<main style="padding-top: 120px; min-height: 100vh; padding-bottom: 80px;">
<section>
    <!-- Header -->
    <div class="reveal active" style="text-align: center; margin-bottom: 60px;">
        <div class="hero-badge" style="display: inline-flex; margin-bottom: 24px;">
            <i class="fas fa-hand-holding-usd" style="margin-right: 8px;"></i> Free Money For Education
        </div>
        <h1 style="font-size: clamp(2.5rem, 5vw, 4rem); margin-bottom: 20px;">
            Scholarship <span style="background: linear-gradient(90deg, var(--neon-lime), var(--neon-cyan)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Finder</span>
        </h1>
        <p style="color: var(--text-mid); font-size: 1.15rem; max-width: 640px; margin: 0 auto;">
            <?php echo $total; ?>+ scholarships from Government, IIMs, Tata, and more. Many go unclaimed every year — find yours today.
        </p>
        <?php if (isLoggedIn() && $user_state): ?>
            <div style="margin-top: 20px; color: var(--text-dim); font-size: 0.9rem;">
                <i class="fas fa-map-marker-alt" style="color: var(--neon-lime); margin-right: 6px;"></i>
                Auto-filtered for <strong style="color: var(--neon-lime);"><?php echo htmlspecialchars($user_state); ?></strong> + your education level.
            </div>
        <?php endif; ?>
    </div>

    <!-- Filters -->
    <div class="reveal" style="margin-bottom: 50px;">
        <div class="glass" style="padding: 24px 30px; border-radius: 20px;">
            <form method="GET" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;">
                <div style="flex: 1; min-width: 180px;">
                    <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;"><i class="fas fa-map-marker-alt" style="color: var(--neon-lime); margin-right: 5px;"></i>State</label>
                    <select name="state" class="form-control" style="background: var(--c-surface);">
                        <option value="all">All India</option>
                        <?php foreach (['Delhi','Maharashtra','Karnataka','Tamil Nadu','Uttar Pradesh','Gujarat','Rajasthan','West Bengal','Andhra Pradesh','Kerala'] as $s): ?>
                            <option value="<?php echo $s; ?>" <?php echo $filter_state === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="flex: 1; min-width: 180px;">
                    <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;"><i class="fas fa-graduation-cap" style="color: var(--neon-cyan); margin-right: 5px;"></i>Education Level</label>
                    <select name="level" class="form-control" style="background: var(--c-surface);">
                        <option value="all" <?php echo $filter_level === 'all' ? 'selected' : ''; ?>>All Levels</option>
                        <option value="10th Standard" <?php echo $filter_level === '10th Standard' ? 'selected' : ''; ?>>10th Standard</option>
                        <option value="12th Standard / Pre-University" <?php echo $filter_level === '12th Standard / Pre-University' ? 'selected' : ''; ?>>12th / Pre-University</option>
                        <option value="Undergraduate Student" <?php echo $filter_level === 'Undergraduate Student' ? 'selected' : ''; ?>>Undergraduate</option>
                        <option value="Graduate / Working Professional" <?php echo $filter_level === 'Graduate / Working Professional' ? 'selected' : ''; ?>>Graduate / Professional</option>
                    </select>
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;"><i class="fas fa-venus-mars" style="color: var(--neon-violet); margin-right: 5px;"></i>Gender</label>
                    <select name="gender" class="form-control" style="background: var(--c-surface);">
                        <option value="all" <?php echo $filter_gender === 'all' ? 'selected' : ''; ?>>All</option>
                        <option value="Female" <?php echo $filter_gender === 'Female' ? 'selected' : ''; ?>>Female Only</option>
                        <option value="Male" <?php echo $filter_gender === 'Male' ? 'selected' : ''; ?>>Male Only</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary" style="padding: 14px 28px; margin-top: 28px;"><i class="fas fa-search"></i> Find Scholarships</button>
                </div>
                <?php if ($filter_state !== 'all' || $filter_level !== 'all' || $filter_gender !== 'all'): ?>
                    <div><a href="scholarships.php" class="btn btn-outline" style="padding: 14px 18px; margin-top: 28px;"><i class="fas fa-times"></i> Reset</a></div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Results header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 12px;">
        <h3 style="font-size: 1.1rem; color: var(--text-mid);">
            Showing <span style="color: var(--neon-lime); font-weight: 700;"><?php echo count($scholarships); ?></span> scholarships
        </h3>
        <?php if (!isLoggedIn()): ?>
            <a href="register.php" style="color: var(--text-dim); font-size: 0.85rem; text-decoration: none;">
                <i class="fas fa-info-circle" style="color: var(--neon-cyan);"></i> 
                <a href="register.php" style="color: var(--neon-cyan); text-decoration: none;">Register to auto-filter by your profile</a>
            </a>
        <?php endif; ?>
    </div>

    <!-- Scholarship Cards -->
    <?php if (empty($scholarships)): ?>
        <div class="glass" style="padding: 80px; text-align: center; border-radius: 28px;">
            <div style="font-size: 3rem; margin-bottom: 20px;">🔍</div>
            <h3>No scholarships found</h3>
            <p style="color: var(--text-mid); margin-top: 12px;"><a href="scholarships.php" style="color: var(--neon-cyan);">Clear all filters</a> to see all scholarships.</p>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 22px;">
            <?php foreach ($scholarships as $i => $s):
                $urgent = $s['deadline'] && floor((strtotime($s['deadline']) - time()) / 86400) <= 20 && floor((strtotime($s['deadline']) - time()) / 86400) >= 0;
                $days = $s['deadline'] ? floor((strtotime($s['deadline']) - time()) / 86400) : null;
            ?>
                <div class="glass reveal" style="padding: 32px 36px; border-radius: 22px; display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap; <?php echo $urgent ? 'border-color: rgba(244,63,94,0.3);' : ''; ?>">
                    <!-- Left -->
                    <div style="flex: 1; min-width: 280px;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px; flex-wrap: wrap;">
                            <h3 style="font-size: 1.2rem; line-height: 1.3;"><?php echo htmlspecialchars($s['title']); ?></h3>
                            <?php if ($s['gender_eligibility'] === 'Female'): ?>
                                <span style="background: rgba(244,63,94,0.1); color: #FB7185; padding: 3px 10px; border-radius: 99px; font-size: 0.72rem; font-weight: 700; border: 1px solid rgba(244,63,94,0.2);">Female Only</span>
                            <?php endif; ?>
                        </div>
                        <p style="color: var(--text-mid); font-size: 0.9rem; line-height: 1.7; margin-bottom: 16px;"><?php echo htmlspecialchars($s['description']); ?></p>

                        <!-- Eligibility chip -->
                        <div style="background: rgba(255,255,255,0.02); padding: 12px 16px; border-radius: 12px; border: 1px solid var(--c-edge); font-size: 0.84rem; color: var(--text-mid);">
                            <strong style="color: var(--text-bright);">Eligibility:</strong> <?php echo htmlspecialchars($s['eligibility_notes']); ?>
                        </div>
                    </div>

                    <!-- Right -->
                    <div style="display: flex; flex-direction: column; gap: 14px; min-width: 200px;">
                        <!-- Amount -->
                        <div style="background: linear-gradient(135deg, rgba(84,204,22,0.08), rgba(6,182,212,0.05)); padding: 16px 20px; border-radius: 16px; border: 1px solid rgba(84,204,22,0.2); text-align: center;">
                            <div style="color: var(--text-dim); font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 6px;">Award Amount</div>
                            <div style="font-size: 1.3rem; font-weight: 800; color: var(--neon-lime);"><?php echo htmlspecialchars($s['amount']); ?></div>
                        </div>

                        <!-- Deadline -->
                        <?php if ($s['deadline']): ?>
                            <div style="background: rgba(255,255,255,0.02); padding: 12px 16px; border-radius: 12px; border: 1px solid <?php echo $urgent ? 'rgba(244,63,94,0.3)' : 'var(--c-edge)'; ?>; text-align: center;">
                                <div style="color: var(--text-dim); font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 6px;">📅 Deadline</div>
                                <div style="font-weight: 700; color: <?php echo $urgent ? '#FB7185' : 'var(--text-bright)'; ?>;">
                                    <?php echo date('d M Y', strtotime($s['deadline'])); ?>
                                </div>
                                <?php if ($days !== null && $days >= 0): ?>
                                    <div style="font-size: 0.75rem; color: <?php echo $urgent ? '#FB7185' : 'var(--text-dim)'; ?>; margin-top: 4px;">
                                        <?php echo $urgent ? "⚡ Only $days days left!" : "$days days remaining"; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Tags -->
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; justify-content: center;">
                            <span style="background: rgba(255,255,255,0.04); color: var(--text-dim); padding: 4px 10px; border-radius: 8px; font-size: 0.72rem;"><?php echo htmlspecialchars($s['provider']); ?></span>
                            <span style="background: rgba(6,182,212,0.06); color: var(--neon-cyan); padding: 4px 10px; border-radius: 8px; font-size: 0.72rem;"><?php echo htmlspecialchars($s['state_eligibility']); ?></span>
                        </div>

                        <!-- Apply Button -->
                        <a href="<?php echo htmlspecialchars($s['apply_link']); ?>" target="_blank" rel="noopener" class="btn btn-primary" style="justify-content: center; padding: 13px;">
                            Apply Now <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
</main>

<?php include 'includes/footer.php'; ?>
