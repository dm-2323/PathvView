<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_location = $_SESSION['user_location'] ?? '';

// Fetch user's quiz history with top career info
$stmt = $pdo->prepare("SELECT r.*, c1.title as career_title, c1.icon as career_icon, c1.category as career_category
                       FROM user_results r 
                       LEFT JOIN career_paths c1 ON r.career_1_id = c1.id 
                       WHERE r.user_id = ? 
                       ORDER BY r.created_at DESC");
$stmt->execute([$user_id]);
$results = $stmt->fetchAll();

$total_assessments = count($results);
$top_match = $results[0]['career_title'] ?? 'None yet';
$top_icon = $results[0]['career_icon'] ?? '🎯';
$last_score = $results[0] ? round($results[0]['career_1_score'], 1) : 0;

include 'includes/header.php';
?>

<main style="padding-top: 100px; min-height: 100vh; padding-bottom: 60px;">
    <section style="padding: 40px 6%;">

        <!-- Header Row -->
        <div class="reveal active" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 50px; flex-wrap: wrap; gap: 20px;">
            <div>
                <div class="hero-badge" style="display: inline-flex; margin-bottom: 16px;">
                    <i class="fas fa-user-circle" style="margin-right: 8px;"></i>
                    <?php echo htmlspecialchars($user_location ?: 'Your Dashboard'); ?>
                </div>
                <h1 style="font-size: 3rem; margin-bottom: 8px;">
                    Hello, <span style="background: linear-gradient(90deg, var(--neon-cyan), var(--neon-violet)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?php echo htmlspecialchars($user_name); ?></span> 👋
                </h1>
                <p style="color: var(--text-mid); font-size: 1.1rem;">Here's a look at your career journey so far.</p>
            </div>
            <a href="quiz.php" class="btn btn-primary" style="padding: 14px 30px;">
                <i class="fas fa-redo"></i> Retake Assessment
            </a>
        </div>

        <!-- Stat Cards -->
        <div class="reveal-group active" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; margin-bottom: 50px;">
            <div class="glass" style="padding: 28px; border-radius: 22px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(6,182,212,0.2), transparent); border-radius: 50%;"></div>
                <div style="font-size: 1.8rem; margin-bottom: 12px;">📊</div>
                <div style="color: var(--text-mid); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 8px;">Total Assessments</div>
                <div style="font-size: 2.8rem; font-weight: 800; font-family: 'Outfit';"><?php echo $total_assessments; ?></div>
            </div>
            <div class="glass" style="padding: 28px; border-radius: 22px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(147,51,234,0.2), transparent); border-radius: 50%;"></div>
                <div style="font-size: 1.8rem; margin-bottom: 12px;"><?php echo $top_icon; ?></div>
                <div style="color: var(--text-mid); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 8px;">Top Career Match</div>
                <div style="font-size: 1.4rem; font-weight: 700; font-family: 'Outfit'; color: var(--neon-cyan);"><?php echo htmlspecialchars($top_match); ?></div>
            </div>
            <div class="glass" style="padding: 28px; border-radius: 22px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(84,204,22,0.15), transparent); border-radius: 50%;"></div>
                <div style="font-size: 1.8rem; margin-bottom: 12px;">🎯</div>
                <div style="color: var(--text-mid); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 8px;">Latest Score</div>
                <div style="font-size: 2.8rem; font-weight: 800; font-family: 'Outfit'; color: var(--neon-lime);"><?php echo $last_score; ?><span style="font-size: 1rem; opacity: 0.6;">pts</span></div>
            </div>
        </div>

        <!-- Assessment History -->
        <div class="reveal" style="margin-bottom: 40px;">
            <?php if (empty($results)): ?>
                <div class="glass" style="padding: 80px; text-align: center; border-radius: 28px;">
                    <div style="font-size: 4rem; margin-bottom: 20px;">🚀</div>
                    <h3 style="font-size: 1.8rem; margin-bottom: 16px;">Start Your Journey</h3>
                    <p style="color: var(--text-mid); margin-bottom: 35px; max-width: 500px; margin-left: auto; margin-right: auto;">You haven't completed a career assessment yet. Take the 5-minute quiz to discover your perfect path.</p>
                    <a href="quiz.php" class="btn btn-primary" style="padding: 16px 40px; font-size: 1.05rem;">Begin Assessment <i class="fas fa-arrow-right"></i></a>
                </div>
            <?php else: ?>
                <div class="glass" style="padding: 36px; border-radius: 28px; overflow: hidden;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 12px;">
                        <h3 style="font-size: 1.5rem;">Assessment History</h3>
                        <span style="color: var(--text-dim); font-size: 0.85rem;"><?php echo $total_assessments; ?> result<?php echo $total_assessments > 1 ? 's' : ''; ?> found</span>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 14px;">
                        <?php foreach ($results as $i => $res): ?>
                            <div class="institute-card" style="border-radius: 18px;">
                                <div style="display: flex; align-items: center; gap: 20px;">
                                    <div class="icon-box" style="width: 50px; height: 50px; font-size: 1.3rem; border-radius: 14px; flex-shrink: 0;">
                                        <?php echo $res['career_icon'] ?? '🎯'; ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: var(--neon-cyan); font-size: 1.1rem;"><?php echo htmlspecialchars($res['career_title'] ?? 'Career'); ?></div>
                                        <div style="color: var(--text-dim); font-size: 0.85rem; margin-top: 3px;">
                                            <i class="fas fa-calendar-alt" style="margin-right: 6px;"></i>
                                            <?php echo date('d M Y, h:i A', strtotime($res['created_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                                <div style="display: flex; align-items: center; gap: 20px;">
                                    <div style="text-align: right;">
                                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--neon-lime);"><?php echo round($res['career_1_score'], 1); ?></div>
                                        <div style="color: var(--text-dim); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Score</div>
                                    </div>
                                    <?php if($i === 0): ?>
                                        <span class="badge-near-you" style="white-space: nowrap;">Latest</span>
                                    <?php endif; ?>
                                    <a href="view-result.php?id=<?php echo $res['id']; ?>" class="btn btn-outline" style="padding: 10px 20px; font-size: 0.85rem; white-space: nowrap;">
                                        View Details <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </section>
</main>

<?php include 'includes/footer.php'; ?>
