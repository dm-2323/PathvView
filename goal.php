<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Handle: Set goal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['career_id'])) {
    $cid = (int)$_POST['career_id'];
    $stmt = $pdo->prepare("INSERT INTO user_goals (user_id, career_path_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE career_path_id = VALUES(career_path_id), set_at = CURRENT_TIMESTAMP");
    $stmt->execute([$user_id, $cid]);
    header("Location: goal.php");
    exit;
}

// Handle: Toggle milestone
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['milestone_id'])) {
    $mid = (int)$_POST['milestone_id'];
    // Check if already completed
    $check = $pdo->prepare("SELECT id FROM user_milestone_progress WHERE user_id = ? AND milestone_id = ?");
    $check->execute([$user_id, $mid]);
    if ($check->fetch()) {
        $pdo->prepare("DELETE FROM user_milestone_progress WHERE user_id = ? AND milestone_id = ?")->execute([$user_id, $mid]);
    } else {
        $pdo->prepare("INSERT IGNORE INTO user_milestone_progress (user_id, milestone_id) VALUES (?,?)")->execute([$user_id, $mid]);
    }
    header("Location: goal.php");
    exit;
}

// Fetch current goal
$goal = null; $career = null; $milestones = []; $completed_ids = []; $progress_pct = 0;
$gStmt = $pdo->prepare("SELECT g.*, c.title as career_title, c.icon as career_icon, c.slug as career_slug FROM user_goals g JOIN career_paths c ON g.career_path_id = c.id WHERE g.user_id = ?");
$gStmt->execute([$user_id]);
$goal = $gStmt->fetch();

if ($goal) {
    $mStmt = $pdo->prepare("SELECT * FROM career_milestones WHERE career_path_id = ? ORDER BY order_num ASC");
    $mStmt->execute([$goal['career_path_id']]);
    $milestones = $mStmt->fetchAll();

    $cStmt = $pdo->prepare("SELECT milestone_id FROM user_milestone_progress WHERE user_id = ?");
    $cStmt->execute([$user_id]);
    $completed_ids = array_column($cStmt->fetchAll(), 'milestone_id');
    $progress_pct = count($milestones) > 0 ? round(count($completed_ids) / count($milestones) * 100) : 0;

    // Update streak
    $pdo->prepare("UPDATE user_goals SET last_visited = CURRENT_TIMESTAMP WHERE user_id = ?")->execute([$user_id]);
}

// Get all careers for picker
$allCareers = $pdo->query("SELECT id, title, icon, category FROM career_paths WHERE is_active = 1 ORDER BY category, title")->fetchAll();

include 'includes/header.php';
?>

<main style="padding-top: 120px; min-height: 100vh; padding-bottom: 80px;">
<section>
    <!-- Header -->
    <div class="reveal active" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 50px; flex-wrap: wrap; gap: 20px;">
        <div>
            <div class="hero-badge" style="display: inline-flex; margin-bottom: 16px;">
                <i class="fas fa-chart-line" style="margin-right: 8px;"></i> Your Journey
            </div>
            <h1 style="font-size: 2.8rem; margin-bottom: 10px;">Progress <span style="background: linear-gradient(90deg, var(--neon-violet), var(--neon-rose)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Tracker</span></h1>
            <p style="color: var(--text-mid);">Set your career goal and track every milestone on your path to success.</p>
        </div>
        <?php if ($goal): ?>
            <button onclick="document.getElementById('changeGoalModal').style.display='flex'" class="btn btn-outline" style="padding: 12px 24px;">
                <i class="fas fa-edit"></i> Change Goal
            </button>
        <?php endif; ?>
    </div>

    <?php if (!$goal): ?>
        <!-- Set Goal Screen -->
        <div class="glass" style="padding: 50px; border-radius: 28px; max-width: 660px; margin: 0 auto; text-align: center;">
            <div style="font-size: 3.5rem; margin-bottom: 24px;">🎯</div>
            <h2 style="font-size: 2rem; margin-bottom: 16px;">Set Your Career Goal</h2>
            <p style="color: var(--text-mid); margin-bottom: 36px;">Choose the career you're working towards. PathFinder will give you a step-by-step milestone plan to get there.</p>
            <form method="POST">
                <div class="form-group" style="margin-bottom: 28px; text-align: left;">
                    <label style="color: var(--text-dim); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 12px;">
                        <i class="fas fa-briefcase" style="color: var(--neon-violet); margin-right: 6px;"></i> Choose Your Target Career
                    </label>
                    <select name="career_id" class="form-control" required style="background: var(--c-surface);">
                        <option value="">Select a career...</option>
                        <?php foreach ($allCareers as $c): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['icon'] . ' ' . $c['title']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 1rem; justify-content: center;">
                    Set This as My Goal <i class="fas fa-arrow-right"></i>
                </button>
            </form>
            <p style="color: var(--text-dim); font-size: 0.85rem; margin-top: 20px;">
                Don't have a match yet? <a href="quiz.php" style="color: var(--neon-cyan);">Take the assessment first</a>
            </p>
        </div>

    <?php else: ?>
        <!-- Progress Dashboard -->
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; margin-bottom: 40px; flex-wrap: wrap;">
            <!-- Progress Ring + Goal Info -->
            <div class="glass" style="padding: 36px; border-radius: 24px; display: flex; flex-direction: column; align-items: center; text-align: center;">
                <!-- SVG Ring -->
                <?php
                    $stroke_offset = 440 - ($progress_pct / 100 * 440);
                    $ring_color = $progress_pct >= 70 ? '#84CC16' : ($progress_pct >= 40 ? '#06B6D4' : '#9333EA');
                ?>
                <svg viewBox="0 0 160 160" width="160" height="160" style="margin-bottom: 20px;">
                    <circle cx="80" cy="80" r="70" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="12"/>
                    <circle cx="80" cy="80" r="70" fill="none" stroke="<?php echo $ring_color; ?>" stroke-width="12"
                        stroke-dasharray="440" stroke-dashoffset="<?php echo $stroke_offset; ?>"
                        stroke-linecap="round"
                        transform="rotate(-90 80 80)"
                        style="filter: drop-shadow(0 0 8px <?php echo $ring_color; ?>); transition: stroke-dashoffset 1s ease;"/>
                    <text x="80" y="76" text-anchor="middle" fill="white" font-size="22" font-weight="800" font-family="Outfit"><?php echo $progress_pct; ?>%</text>
                    <text x="80" y="95" text-anchor="middle" fill="rgba(255,255,255,0.4)" font-size="9">COMPLETE</text>
                </svg>

                <div style="font-size: 2rem; margin-bottom: 8px;"><?php echo $goal['career_icon']; ?></div>
                <h3 style="font-size: 1.3rem; color: var(--neon-cyan); margin-bottom: 6px;"><?php echo htmlspecialchars($goal['career_title']); ?></h3>
                <div style="color: var(--text-dim); font-size: 0.82rem; margin-bottom: 20px;">Your Current Goal</div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; width: 100%;">
                    <div style="background: rgba(255,255,255,0.03); padding: 14px; border-radius: 14px; border: 1px solid var(--c-edge);">
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--neon-lime);"><?php echo count($completed_ids); ?></div>
                        <div style="font-size: 0.72rem; color: var(--text-dim); margin-top: 4px;">Done</div>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); padding: 14px; border-radius: 14px; border: 1px solid var(--c-edge);">
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--text-bright);"><?php echo count($milestones) - count($completed_ids); ?></div>
                        <div style="font-size: 0.72rem; color: var(--text-dim); margin-top: 4px;">Remaining</div>
                    </div>
                </div>

                <a href="career-details.php?slug=<?php echo $goal['career_slug']; ?>" class="btn btn-outline" style="margin-top: 20px; width: 100%; justify-content: center; padding: 12px; font-size: 0.88rem;">
                    Full Roadmap <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Milestones List -->
            <div class="glass" style="padding: 36px; border-radius: 24px;">
                <h3 style="margin-bottom: 28px; font-size: 1.2rem;">
                    Your Milestone Roadmap
                    <?php if (empty($milestones)): ?>
                        <span style="color: var(--text-dim); font-size: 0.8rem; font-weight: 400;"> — milestones coming soon</span>
                    <?php endif; ?>
                </h3>

                <?php if (empty($milestones)): ?>
                    <div style="text-align: center; padding: 40px; color: var(--text-dim);">
                        <div style="font-size: 2.5rem; margin-bottom: 14px;">📋</div>
                        <p>No milestones found for this career yet.</p>
                        <p style="font-size: 0.85rem; margin-top: 8px;">Try a different career goal like <strong>Software Engineer</strong>, <strong>Doctor</strong>, <strong>CA</strong>, or <strong>Film Director</strong>.</p>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 14px;">
                        <?php foreach ($milestones as $i => $m):
                            $done = in_array($m['id'], $completed_ids);
                        ?>
                            <form method="POST" style="display: contents;">
                                <input type="hidden" name="milestone_id" value="<?php echo $m['id']; ?>">
                                <button type="submit" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;" title="Click to toggle completion">
                                    <div style="display: flex; gap: 18px; align-items: flex-start; padding: 18px 20px; border-radius: 18px; border: 1px solid <?php echo $done ? 'rgba(84,204,22,0.3)' : 'var(--c-edge)'; ?>; background: <?php echo $done ? 'rgba(84,204,22,0.05)' : 'rgba(255,255,255,0.02)'; ?>; transition: all 0.3s ease;">
                                        <!-- Step number / check -->
                                        <div style="width: 40px; height: 40px; border-radius: 12px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; background: <?php echo $done ? 'rgba(84,204,22,0.15)' : 'rgba(255,255,255,0.04)'; ?>; border: 1px solid <?php echo $done ? 'rgba(84,204,22,0.3)' : 'var(--c-edge)'; ?>;">
                                            <?php echo $done ? '✅' : $m['icon']; ?>
                                        </div>
                                        <div style="flex: 1;">
                                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                                                <div style="font-weight: 700; font-size: 0.95rem; color: <?php echo $done ? 'var(--neon-lime)' : 'var(--text-bright)'; ?>; text-decoration: <?php echo $done ? 'line-through' : 'none'; ?>; text-decoration-color: rgba(255,255,255,0.3);">
                                                    Step <?php echo $i + 1; ?>: <?php echo htmlspecialchars($m['title']); ?>
                                                </div>
                                                <?php if ($done): ?>
                                                    <span style="background: rgba(84,204,22,0.1); color: var(--neon-lime); padding: 2px 8px; border-radius: 6px; font-size: 0.68rem; font-weight: 800;">DONE</span>
                                                <?php endif; ?>
                                            </div>
                                            <div style="font-size: 0.85rem; color: var(--text-mid); line-height: 1.6;"><?php echo htmlspecialchars($m['description']); ?></div>
                                        </div>
                                    </div>
                                </button>
                            </form>
                        <?php endforeach; ?>
                    </div>
                    <p style="margin-top: 20px; color: var(--text-dim); font-size: 0.8rem; text-align: center;">
                        <i class="fas fa-hand-pointer" style="margin-right: 5px;"></i> Tap any milestone to mark it as complete or incomplete.
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Change Goal Modal -->
        <div id="changeGoalModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(8px);">
            <div class="glass" style="padding: 44px; border-radius: 28px; max-width: 520px; width: 90%; position: relative;">
                <button onclick="document.getElementById('changeGoalModal').style.display='none'" style="position: absolute; top: 20px; right: 20px; background: none; border: none; color: var(--text-dim); font-size: 1.3rem; cursor: pointer;">✕</button>
                <h3 style="margin-bottom: 20px; font-size: 1.5rem;">Change Career Goal</h3>
                <p style="color: var(--text-mid); margin-bottom: 28px; font-size: 0.9rem;">Your existing progress will be saved. You can switch back anytime.</p>
                <form method="POST">
                    <div class="form-group" style="margin-bottom: 24px;">
                        <select name="career_id" class="form-control" style="background: var(--c-surface);">
                            <?php foreach ($allCareers as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo $goal['career_path_id'] == $c['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['icon'] . ' ' . $c['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; justify-content: center;">Update Goal</button>
                </form>
            </div>
        </div>

    <?php endif; ?>
</section>
</main>

<?php include 'includes/footer.php'; ?>
