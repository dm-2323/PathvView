<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Get all active careers for selector
$careers = $pdo->query("SELECT id, title, icon, category FROM career_paths WHERE is_active = 1 ORDER BY category, title")->fetchAll();

// Get selected careers
$career1_id = (int)($_GET['c1'] ?? 0);
$career2_id = (int)($_GET['c2'] ?? 0);

$career1 = null; $career2 = null; $meta1 = null; $meta2 = null;

function fetchCareerWithMeta($pdo, $id) {
    if (!$id) return [null, null];
    $c = $pdo->prepare("SELECT * FROM career_paths WHERE id = ?");
    $c->execute([$id]);
    $career = $c->fetch();
    $m = $pdo->prepare("SELECT * FROM career_meta WHERE career_path_id = ?");
    $m->execute([$id]);
    $meta = $m->fetch();
    return [$career, $meta];
}

if ($career1_id) [$career1, $meta1] = fetchCareerWithMeta($pdo, $career1_id);
if ($career2_id) [$career2, $meta2] = fetchCareerWithMeta($pdo, $career2_id);

$can_compare = $career1 && $career2 && $meta1 && $meta2;

include 'includes/header.php';

// Helper: render radar polygon from 5 values (0-10)
function radarPolygon($values, $color, $fill = true) {
    $cx = 150; $cy = 150; $r = 110;
    $axes = count($values);
    $points = [];
    for ($i = 0; $i < $axes; $i++) {
        $angle = (pi() / 2) + (2 * pi() * $i / $axes);
        $v = max(0, min(10, $values[$i])) / 10;
        $x = $cx + $r * $v * cos($angle);
        $y = $cy - $r * $v * sin($angle);
        $points[] = "$x,$y";
    }
    $pts = implode(' ', $points);
    if ($fill) {
        return "<polygon points='$pts' fill='$color' fill-opacity='0.15' stroke='$color' stroke-width='2' />";
    }
    return "<polygon points='$pts' fill='none' stroke='$color' stroke-width='1.5' stroke-opacity='0.3' />";
}
?>

<main style="padding-top: 120px; min-height: 100vh; padding-bottom: 80px;">
<section>
    <!-- Header -->
    <div class="reveal active" style="text-align: center; margin-bottom: 60px;">
        <div class="hero-badge" style="display: inline-flex; margin-bottom: 24px;">
            <i class="fas fa-balance-scale" style="margin-right: 8px;"></i> Side-by-Side Analysis
        </div>
        <h1 style="font-size: clamp(2.5rem, 5vw, 4rem); margin-bottom: 20px;">
            Career <span style="background: linear-gradient(90deg, var(--neon-violet), var(--neon-rose)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Comparison</span> Tool
        </h1>
        <p style="color: var(--text-mid); font-size: 1.15rem; max-width: 640px; margin: 0 auto;">
            Pick any two careers and compare them across 7 key dimensions — salary, growth, creativity, competition and more.
        </p>
    </div>

    <!-- Career Picker -->
    <div class="glass reveal" style="padding: 36px; border-radius: 24px; margin-bottom: 50px;">
        <form method="GET" style="display: grid; grid-template-columns: 1fr auto 1fr auto; gap: 20px; align-items: flex-end;">
            <div>
                <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 12px;">
                    <i class="fas fa-briefcase" style="color: var(--neon-cyan); margin-right: 6px;"></i> First Career
                </label>
                <select name="c1" class="form-control" style="background: var(--c-surface);">
                    <option value="">Select career...</option>
                    <?php foreach ($careers as $c): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $career1_id === (int)$c['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['icon'] . ' ' . $c['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="text-align: center; padding-bottom: 14px; font-size: 1.5rem; font-weight: 800; color: var(--text-dim);">vs</div>
            <div>
                <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 12px;">
                    <i class="fas fa-briefcase" style="color: var(--neon-violet); margin-right: 6px;"></i> Second Career
                </label>
                <select name="c2" class="form-control" style="background: var(--c-surface);">
                    <option value="">Select career...</option>
                    <?php foreach ($careers as $c): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $career2_id === (int)$c['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['icon'] . ' ' . $c['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary" style="padding: 14px 30px; width: 100%;">
                    <i class="fas fa-chart-radar"></i> Compare
                </button>
            </div>
        </form>
    </div>

    <?php if (!$career1_id || !$career2_id): ?>
        <!-- Empty state -->
        <div class="glass" style="padding: 80px; text-align: center; border-radius: 28px;">
            <div style="font-size: 4rem; margin-bottom: 20px;">⚖️</div>
            <h3 style="margin-bottom: 14px;">Select two careers to compare</h3>
            <p style="color: var(--text-mid);">Choose any two careers from the dropdowns above to see a detailed side-by-side breakdown.</p>
            <div style="margin-top: 30px; display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; font-size: 0.9rem; color: var(--text-dim);">
                <span>🔬 Engineering vs Medicine</span>
                <span>🎬 Acting vs Direction</span>
                <span>💼 CA vs MBA</span>
                <span>💻 Software vs Data Science</span>
            </div>
        </div>
    <?php elseif (!$can_compare): ?>
        <div class="glass" style="padding: 40px; text-align: center; border-radius: 28px;">
            <p style="color: #FB7185;">Comparison data not available for one or both careers yet. Try different combinations.</p>
        </div>
    <?php else: ?>
        <!-- === COMPARISON LAYOUT === -->
        <?php
            $axes_labels = ['Job Growth', 'Work-Life Balance', 'Creativity', 'Remote Work', 'Competition'];
            $v1 = [$meta1['job_growth'], $meta1['work_life_balance'], $meta1['creativity_index'], $meta1['remote_possibility'], 10 - $meta1['competition_level']];
            $v2 = [$meta2['job_growth'], $meta2['work_life_balance'], $meta2['creativity_index'], $meta2['remote_possibility'], 10 - $meta2['competition_level']];
        ?>

        <!-- Title row -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px;">
            <?php foreach ([[$career1, $meta1, 'var(--neon-cyan)', '1'], [$career2, $meta2, 'var(--neon-violet)', '2']] as [$c, $m, $col, $num]): ?>
                <div class="glass" style="padding: 32px; border-radius: 22px; border-color: <?php echo "{$col}44"; ?>; text-align: center; background: linear-gradient(160deg, <?php echo $col; ?>0f, var(--c-surface));">
                    <div style="font-size: 3rem; margin-bottom: 14px;"><?php echo $c['icon']; ?></div>
                    <h2 style="font-size: 1.8rem; color: <?php echo $col; ?>; margin-bottom: 8px;"><?php echo htmlspecialchars($c['title']); ?></h2>
                    <div style="color: var(--text-dim); font-size: 0.85rem;"><?php echo htmlspecialchars($c['category'] ?? ''); ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Radar Chart + Stats -->
        <div style="display: grid; grid-template-columns: 1fr 1.4fr; gap: 30px; margin-bottom: 40px;">
            <!-- Radar SVG -->
            <div class="glass" style="padding: 36px; border-radius: 22px; display: flex; flex-direction: column; align-items: center;">
                <h3 style="margin-bottom: 24px; font-size: 1.1rem;">Radar Analysis</h3>
                <svg viewBox="0 0 300 300" width="260" height="260">
                    <!-- Grid circles -->
                    <?php for ($ring = 2; $ring <= 10; $ring += 2): ?>
                        <circle cx="150" cy="150" r="<?php echo $ring * 11; ?>" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/>
                    <?php endfor; ?>
                    <!-- Axis lines -->
                    <?php for ($i = 0; $i < 5; $i++):
                        $a = (pi()/2) + (2*pi()*$i/5);
                        $x = 150 + 110 * cos($a); $y = 150 - 110 * sin($a);
                    ?>
                        <line x1="150" y1="150" x2="<?php echo $x; ?>" y2="<?php echo $y; ?>" stroke="rgba(255,255,255,0.06)" stroke-width="1"/>
                        <text x="<?php echo 150 + 128 * cos($a); ?>" y="<?php echo 150 - 128 * sin($a) + 4; ?>" text-anchor="middle" fill="rgba(255,255,255,0.4)" font-size="9">
                            <?php echo $axes_labels[$i]; ?>
                        </text>
                    <?php endfor; ?>
                    <!-- Career 1 -->
                    <?php echo radarPolygon($v1, '#06B6D4'); ?>
                    <!-- Career 2 -->
                    <?php echo radarPolygon($v2, '#9333EA'); ?>
                </svg>
                <!-- Legend -->
                <div style="display: flex; gap: 24px; margin-top: 16px; font-size: 0.82rem;">
                    <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #06B6D4; border-radius: 50%;"></span><?php echo htmlspecialchars($career1['title']); ?></span>
                    <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #9333EA; border-radius: 50%;"></span><?php echo htmlspecialchars($career2['title']); ?></span>
                </div>
            </div>

            <!-- Metric table -->
            <div class="glass" style="padding: 36px; border-radius: 22px; overflow: hidden;">
                <h3 style="margin-bottom: 28px; font-size: 1.1rem;">Head-to-Head Breakdown</h3>
                <?php
                $metrics = [
                    ['💰 Avg Salary Range', '₹'. number_format($meta1['salary_min']/100000,1).'L – ₹'.number_format($meta1['salary_max']/100000,0).'L', '₹'.number_format($meta2['salary_min']/100000,1).'L – ₹'.number_format($meta2['salary_max']/100000,0).'L', false],
                    ['📚 Education Needed', $meta1['education_years'] . ' years', $meta2['education_years'] . ' years', false],
                    ['📈 Job Growth', $meta1['job_growth'] . '/10', $meta2['job_growth'] . '/10', true],
                    ['⚖️ Work-Life Balance', $meta1['work_life_balance'] . '/10', $meta2['work_life_balance'] . '/10', true],
                    ['🎨 Creativity Index', $meta1['creativity_index'] . '/10', $meta2['creativity_index'] . '/10', true],
                    ['🌍 Remote Possibility', $meta1['remote_possibility'] . '/10', $meta2['remote_possibility'] . '/10', true],
                    ['🏆 Competition Level', $meta1['competition_level'] . '/10 (higher=harder)', $meta2['competition_level'] . '/10 (higher=harder)', false],
                ];
                ?>
                <div style="display: flex; flex-direction: column; gap: 0;">
                    <?php foreach ($metrics as $i => [$label, $val1, $val2, $higher_better]):
                        $n1 = (int)$val1; $n2 = (int)$val2;
                        $c1_wins = $higher_better ? ($n1 > $n2) : false;
                        $c2_wins = $higher_better ? ($n2 > $n1) : false;
                    ?>
                        <div style="display: grid; grid-template-columns: 1fr 1.2fr 1fr; gap: 16px; padding: 14px 0; border-bottom: 1px solid var(--c-edge); align-items: center;">
                            <div style="font-weight: 600; color: <?php echo $c1_wins ? 'var(--neon-cyan)' : 'var(--text-bright)'; ?>; font-size: 0.9rem;"><?php echo $val1; ?></div>
                            <div style="text-align: center; color: var(--text-dim); font-size: 0.78rem;"><?php echo $label; ?></div>
                            <div style="text-align: right; font-weight: 600; color: <?php echo $c2_wins ? 'var(--neon-violet)' : 'var(--text-bright)'; ?>; font-size: 0.9rem;"><?php echo $val2; ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Skills comparison -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px;">
            <?php foreach ([[$career1, $meta1, 'var(--neon-cyan)'], [$career2, $meta2, 'var(--neon-violet)']] as [$c, $m, $col]): ?>
                <div class="glass" style="padding: 32px; border-radius: 22px;">
                    <h4 style="color: <?php echo $col; ?>; margin-bottom: 20px; font-size: 1rem;"><?php echo htmlspecialchars($c['icon'] . ' ' . $c['title']); ?> — Key Skills</h4>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <?php foreach (explode(',', $m['skill_tags'] ?? '') as $skill): ?>
                            <span style="background: rgba(255,255,255,0.04); color: <?php echo $col; ?>; border: 1px solid <?php echo $col; ?>33; padding: 6px 14px; border-radius: 99px; font-size: 0.8rem; font-weight: 600;">
                                <?php echo htmlspecialchars(trim($skill)); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- CTA: Take quiz for these two careers -->
        <div class="glass footer-cta reveal" style="border-radius: 28px;">
            <h3 style="font-size: 2rem; margin-bottom: 14px;">Not sure which one fits <em>you</em>?</h3>
            <p style="color: var(--text-mid); margin-bottom: 30px; max-width: 500px; margin-left: auto; margin-right: auto;">Our trait-matching quiz analyses 8 dimensions of your personality to tell you which career path is your natural fit.</p>
            <a href="quiz.php" class="btn btn-primary" style="padding: 16px 45px; font-size: 1.05rem;">
                <i class="fas fa-magic"></i> Take the Assessment
            </a>
        </div>
    <?php endif; ?>
</section>
</main>

<?php include 'includes/footer.php'; ?>
