<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$id = $_GET['id'] ?? '';
$user_id = $_SESSION['user_id'];

if (empty($id)) {
    header("Location: dashboard.php");
    exit;
}

// Fetch the specific result and ensure it belongs to the user
$stmt = $pdo->prepare("SELECT r.*, 
                       c1.title as career_1_title, c1.icon as career_1_icon, c1.slug as career_1_slug,
                       c2.title as career_2_title, c2.icon as career_2_icon, c2.slug as career_2_slug,
                       c3.title as career_3_title, c3.icon as career_3_icon, c3.slug as career_3_slug
                       FROM user_results r
                       LEFT JOIN career_paths c1 ON r.career_1_id = c1.id
                       LEFT JOIN career_paths c2 ON r.career_2_id = c2.id
                       LEFT JOIN career_paths c3 ON r.career_3_id = c3.id
                       WHERE r.id = ? AND r.user_id = ?");
$stmt->execute([$id, $user_id]);
$result = $stmt->fetch();

if (!$result) {
    die("Result not found or access denied.");
}

$trait_scores = json_decode($result['trait_scores'], true);

// Fetch trait labels
$cat_stmt = $pdo->query("SELECT id, label FROM trait_categories");
$trait_labels = $cat_stmt->fetchAll(PDO::FETCH_KEY_PAIR); // Returns [id => label]

include 'includes/header.php';
?>

<main style="padding-top: 120px; background: var(--bg-darker); min-height: 100vh;">
    <section>
        <div style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="font-size: 2.5rem;">Assessment <span>Results</span></h1>
            <span style="color: var(--text-muted);">Taken on <?php echo date('F d, Y', strtotime($result['created_at'])); ?></span>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
            <div>
                <h3>Matching Careers</h3>
                <div style="display: flex; flex-direction: column; gap: 20px; margin-top: 25px;">
                    <?php for($i=1; $i<=3; $i++): 
                        $prefix = "career_$i";
                        $score_key = "career_{$i}_score";
                        if(!$result[$prefix."_id"]) continue;
                    ?>
                        <div class="glass" style="padding: 25px; display: flex; align-items: center; gap: 25px;">
                            <div class="icon-box" style="width: 70px; height: 70px; font-size: 2.2rem; flex-shrink: 0;">
                                <?php echo $result[$prefix."_icon"]; ?>
                            </div>
                            <div style="flex: 1;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <h3 style="margin: 0; font-size: 1.4rem;"><?php echo htmlspecialchars($result[$prefix."_title"]); ?></h3>
                                    <span style="color: var(--secondary); font-weight: 700;"><?php echo round($result[$score_key], 1); ?>% Match</span>
                                </div>
                                <div class="progress-container" style="height: 4px; margin-bottom: 15px;">
                                    <div class="progress-bar" style="width: <?php echo round($result[$score_key], 1); ?>%;"></div>
                                </div>
                                <a href="career-details.php?slug=<?php echo $result[$prefix.'_slug']; ?>" style="color: var(--secondary); text-decoration: none; font-size: 0.9rem; font-weight: 600;">Explore this path →</a>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div>
                <h3>Trait Profile</h3>
                <div class="glass" style="padding: 30px; margin-top: 25px;">
                    <?php foreach($trait_scores as $tid => $score): ?>
                        <div style="margin-bottom: 20px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.85rem;">
                                <span><?php echo htmlspecialchars($trait_labels[$tid] ?? 'Unknown'); ?></span>
                                <span style="font-weight: 600;"><?php echo $score; ?> pts</span>
                            </div>
                            <div style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden;">
                                <div style="height: 100%; border-radius: 10px; background: var(--primary); width: <?php echo min(100, ($score/25)*100); ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 60px;">
            <a href="dashboard.php" class="btn btn-outline">Back to Dashboard</a>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
