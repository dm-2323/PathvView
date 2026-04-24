<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: quiz.php");
    exit;
}

// 1. Get all selected option IDs from POST
$selected_options = [];
foreach ($_POST as $key => $value) {
    if (strpos($key, 'q') === 0) {
        $selected_options[] = (int)$value;
    }
}

if (empty($selected_options)) {
    die("No answers submitted.");
}

// 2. Initialize trait scores
$trait_scores = [];
$stmt = $pdo->query("SELECT id, name, label FROM trait_categories");
$categories = $stmt->fetchAll();
foreach ($categories as $cat) {
    $trait_scores[$cat['id']] = 0;
}

// 3. Sum up scores from selected options
$placeholders = implode(',', array_fill(0, count($selected_options), '?'));
$score_stmt = $pdo->prepare("SELECT trait_category_id, score FROM option_traits WHERE option_id IN ($placeholders)");
$score_stmt->execute($selected_options);
$scores = $score_stmt->fetchAll();

foreach ($scores as $s) {
    $trait_scores[$s['trait_category_id']] += $s['score'];
}

// 4. Match against careers
// Logic: Calculate a "match score" for each career based on trait weights
$career_matches = [];
$career_stmt = $pdo->query("SELECT id, title, description, icon, slug, avg_salary FROM career_paths WHERE is_active = 1");
$all_careers = $career_stmt->fetchAll();

foreach ($all_careers as $career) {
    $match_score = 0;
    $trait_weight_stmt = $pdo->prepare("SELECT trait_category_id, weight FROM career_traits WHERE career_path_id = ?");
    $trait_weight_stmt->execute([$career['id']]);
    $weights = $trait_weight_stmt->fetchAll();
    
    foreach ($weights as $w) {
        $user_score = $trait_scores[$w['trait_category_id']] ?? 0;
        $match_score += ($user_score * $w['weight']);
    }
    
    $career_matches[] = [
        'id' => $career['id'],
        'title' => $career['title'],
        'description' => $career['description'],
        'icon' => $career['icon'],
        'slug' => $career['slug'],
        'salary' => $career['avg_salary'],
        'match_score' => $match_score
    ];
}

// Sort careers by match score descending
usort($career_matches, function($a, $b) {
    return $b['match_score'] <=> $a['match_score'];
});

// Take top 3
$top_matches = array_slice($career_matches, 0, 3);

// 5. Save results to database (if logged in or session)
$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

try {
    $save_stmt = $pdo->prepare("INSERT INTO user_results (user_id, session_id, career_1_id, career_1_score, career_2_id, career_2_score, career_3_id, career_3_score, trait_scores) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $trait_scores_json = json_encode($trait_scores);
    
    $save_stmt->execute([
        $user_id,
        $session_id,
        $top_matches[0]['id'] ?? null,
        $top_matches[0]['match_score'] ?? 0,
        $top_matches[1]['id'] ?? null,
        $top_matches[1]['match_score'] ?? 0,
        $top_matches[2]['id'] ?? null,
        $top_matches[2]['match_score'] ?? 0,
        $trait_scores_json
    ]);
    
    $result_id = $pdo->lastInsertId();
    
    // Save per-question details
    $detail_stmt = $pdo->prepare("INSERT INTO result_details (result_id, question_id, option_id) VALUES (?, ?, ?)");
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'q') === 0) {
            $question_id = (int)substr($key, 1);
            $option_id = (int)$value;
            $detail_stmt->execute([$result_id, $question_id, $option_id]);
        }
    }
} catch (Exception $e) {
    // Silent fail on save for now, just show results
}

include 'includes/header.php';
?>

<style>
@media print {
    body { background: #fff !important; color: #000 !important; cursor: auto !important; }
    .noise-overlay, nav, .hero-badge, .no-print,
    footer, .cursor-dot, .cursor-ring, .mouse-glow,
    #navbar, .nav-btns { display: none !important; }
    main { padding-top: 20px !important; }
    .glass { background: #f8f9fa !important; border: 1px solid #ddd !important; box-shadow: none !important; }
    .card { break-inside: avoid; }
    h1, h2, h3 { color: #1a1a2e !important; -webkit-text-fill-color: #1a1a2e !important; }
    p, span, div { color: #333 !important; }
    .btn { display: none !important; }
    a { color: #333 !important; }
    @page { margin: 20mm; }
}
</style>

<main style="padding-top: 120px; min-height: 100vh; padding-bottom: 80px;" id="resultPage">
    <section>
        <!-- Header -->
        <div class="reveal active" style="text-align: center; margin-bottom: 50px;">
            <div class="hero-badge" style="display: inline-flex; margin-bottom: 24px;">
                <i class="fas fa-check-circle" style="margin-right: 8px;"></i> Analysis Complete
            </div>
            <h1 style="font-size: clamp(2.5rem, 5vw, 4rem); margin-bottom: 20px;">
                Your Career <span style="background: linear-gradient(90deg, var(--neon-cyan), var(--neon-violet), var(--neon-rose)); background-size: 200%; -webkit-background-clip: text; -webkit-text-fill-color: transparent; animation: textShimmer 4s linear infinite;">Matches</span>
            </h1>
            <p style="color: var(--text-mid); font-size: 1.2rem; max-width: 620px; margin: 0 auto 32px;">
                Our algorithm processed your responses across 8 personality dimensions to find your ideal paths.
            </p>
            <!-- Action Bar -->
            <div class="no-print" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:12px;">
                <button onclick="window.print()" class="btn btn-outline" style="padding:11px 22px;font-size:0.9rem;">
                    <i class="fas fa-file-pdf" style="color:var(--neon-rose);"></i> Save as PDF
                </button>
                <?php
                $share_text = urlencode('I just discovered my top career match on PathFinder! 🎯 Check yours out:');
                $share_url  = urlencode('http://localhost:8888/dt/quiz.php');
                ?>
                <a href="https://api.whatsapp.com/send?text=<?php echo $share_text . '%20' . $share_url; ?>" target="_blank" class="btn btn-outline" style="padding:11px 22px;font-size:0.9rem;">
                    <i class="fab fa-whatsapp" style="color:#25D366;"></i> Share on WhatsApp
                </a>
                <button onclick="copyLink()" class="btn btn-outline" id="copyBtn" style="padding:11px 22px;font-size:0.9rem;">
                    <i class="fas fa-link" style="color:var(--neon-cyan);"></i> Copy Link
                </button>
            </div>
        </div>

        <!-- Career Match Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; margin-bottom: 70px;">
            <?php foreach ($top_matches as $index => $match): 
                $rank_labels = ['🥇 Top Match', '🥈 Runner Up', '🥉 Third Pick'];
                $rank_colors = ['var(--neon-cyan)', 'var(--neon-violet)', 'var(--text-mid)'];
                $border_colors = ['rgba(6,182,212,0.4)', 'rgba(147,51,234,0.3)', 'rgba(255,255,255,0.08)'];
                $glow_colors = ['rgba(6,182,212,0.1)', 'rgba(147,51,234,0.08)', 'transparent'];
            ?>
                <div class="glass card reveal" style="
                    padding: 40px;
                    border-color: <?php echo $border_colors[$index]; ?>;
                    background: linear-gradient(160deg, <?php echo $glow_colors[$index]; ?>, var(--c-surface) 60%);
                    <?php echo $index === 0 ? 'box-shadow: 0 0 60px rgba(6,182,212,0.1), 0 30px 80px rgba(0,0,0,0.5);' : ''; ?>
                ">
                    <!-- Rank Badge -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
                        <div style="font-size: 2.5rem;"><?php echo $match['icon']; ?></div>
                        <div style="
                            background: rgba(255,255,255,0.04);
                            color: <?php echo $rank_colors[$index]; ?>;
                            padding: 6px 14px; border-radius: 99px;
                            font-size: 0.8rem; font-weight: 700;
                            border: 1px solid <?php echo $border_colors[$index]; ?>;
                        "><?php echo $rank_labels[$index]; ?></div>
                    </div>

                    <h3 style="font-size: 1.6rem; margin-bottom: 14px;"><?php echo htmlspecialchars($match['title']); ?></h3>
                    <p style="color: var(--text-mid); font-size: 0.95rem; line-height: 1.7; margin-bottom: 28px;"><?php echo htmlspecialchars($match['description']); ?></p>

                    <!-- Score bar -->
                    <div style="margin-bottom: 24px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="color: var(--text-dim); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.08em;">Match Score</span>
                            <span style="font-weight: 700; color: <?php echo $rank_colors[$index]; ?>;"><?php echo round($match['match_score'], 1); ?> pts</span>
                        </div>
                        <div style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden;">
                            <?php 
                                $max_score = $top_matches[0]['match_score'];
                                $pct = $max_score > 0 ? ($match['match_score'] / $max_score) * 100 : 0;
                            ?>
                            <div style="height: 100%; width: <?php echo round($pct); ?>%; background: linear-gradient(90deg, <?php echo $rank_colors[$index]; ?>, <?php echo $index === 0 ? 'var(--neon-violet)' : 'rgba(255,255,255,0.3)'; ?>); border-radius: 10px; box-shadow: 0 0 10px <?php echo $rank_colors[$index]; ?>;"></div>
                        </div>
                    </div>

                    <!-- Salary -->
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 0; border-top: 1px solid var(--c-edge); border-bottom: 1px solid var(--c-edge); margin-bottom: 24px;">
                        <span style="color: var(--text-dim); font-size: 0.85rem;"><i class="fas fa-rupee-sign" style="margin-right: 6px;"></i>Avg. Salary</span>
                        <span style="font-weight: 700; color: var(--neon-lime);"><?php echo htmlspecialchars($match['salary']); ?></span>
                    </div>

                    <a href="career-details.php?slug=<?php echo $match['slug']; ?>" class="btn <?php echo $index === 0 ? 'btn-primary' : 'btn-outline'; ?>" style="width: 100%; justify-content: center; padding: 14px;">
                        Explore Roadmap <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Save / Dashboard CTA -->
        <?php if (!isLoggedIn()): ?>
            <div class="glass footer-cta reveal no-print" style="max-width: 700px; margin: 0 auto;">
                <div style="font-size: 2.5rem; margin-bottom: 20px;">💾</div>
                <h3 style="font-size: 2rem; margin-bottom: 14px;">Don't lose your results!</h3>
                <p style="color: var(--text-mid); margin-bottom: 32px; max-width: 500px; margin-left: auto; margin-right: auto;">Create a free account to save your career matches, track progress, and access personalized institute recommendations.</p>
                <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                    <a href="register.php" class="btn btn-primary" style="padding: 14px 35px;">Create Free Account</a>
                    <a href="login.php" class="btn btn-outline" style="padding: 14px 35px;">Sign In</a>
                </div>
            </div>
        <?php else: ?>
            <div style="text-align: center;" class="no-print">
                <a href="dashboard.php" class="btn btn-primary" style="padding: 16px 45px; font-size: 1.05rem;">
                    <i class="fas fa-tachometer-alt"></i> Go to My Dashboard
                </a>
            </div>
        <?php endif; ?>

    </section>
</main>

<script>
function copyLink() {
    navigator.clipboard.writeText('http://localhost:8888/dt/quiz.php').then(() => {
        const btn = document.getElementById('copyBtn');
        btn.innerHTML = '<i class="fas fa-check" style="color:var(--neon-lime);"></i> Copied!';
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-link" style="color:var(--neon-cyan);"></i> Copy Link';
        }, 2500);
    });
}
</script>

<?php include 'includes/footer.php'; ?>
