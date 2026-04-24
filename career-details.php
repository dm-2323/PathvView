<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM career_paths WHERE slug = ? AND is_active = 1");
$stmt->execute([$slug]);
$career = $stmt->fetch();

if (!$career) {
    die("Career path not found.");
}

include 'includes/header.php';
?>

<main style="padding-top: 120px; min-height: 90vh; background: var(--bg-darker);">
    <section>
        <div style="display: flex; gap: 40px; align-items: flex-start; flex-wrap: wrap;">
            <div class="glass" style="flex: 1; min-width: 300px; padding: 40px;">
                <div class="icon-box" style="width: 80px; height: 80px; font-size: 3rem; margin-bottom: 25px;"><?php echo $career['icon']; ?></div>
                <h1 style="font-size: 3rem; margin-bottom: 20px;"><?php echo htmlspecialchars($career['title']); ?></h1>
                <p style="font-size: 1.2rem; color: var(--text-white); margin-bottom: 30px; line-height: 1.8;">
                    <?php echo nl2br(htmlspecialchars($career['description'])); ?>
                </p>

                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-top: 50px;">
                    <div>
                        <h4 style="color: var(--secondary); margin-bottom: 10px;">Average Salary</h4>
                        <p style="font-size: 1.1rem; font-weight: 600;"><?php echo htmlspecialchars($career['avg_salary']); ?></p>
                    </div>
                    <div>
                        <h4 style="color: var(--secondary); margin-bottom: 10px;">Growth Outlook</h4>
                        <p style="font-size: 1.1rem; font-weight: 600;"><?php echo htmlspecialchars($career['growth_outlook']); ?></p>
                    </div>
                </div>
            </div>

            <div style="flex: 0 0 350px;">
                <div class="glass" style="padding: 30px; margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px;"><i class="fas fa-graduation-cap" style="color: var(--secondary); margin-right: 10px;"></i> Education</h3>
                    <p style="color: var(--text-muted);"><?php echo htmlspecialchars($career['education_needed']); ?></p>
                </div>

                <div class="glass" style="padding: 30px; margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px;"><i class="fas fa-tools" style="color: var(--secondary); margin-right: 10px;"></i> Key Skills</h3>
                    <ul style="list-style: none;">
                        <?php 
                        $skills = explode(',', $career['key_skills']);
                        foreach($skills as $skill): ?>
                            <li style="margin-bottom: 10px; display: flex; align-items: center;">
                                <i class="fas fa-check-circle" style="color: var(--secondary); margin-right: 12px; font-size: 0.8rem;"></i>
                                <?php echo htmlspecialchars(trim($skill)); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="glass" style="padding: 30px;">
                    <h3 style="margin-bottom: 20px;"><i class="fas fa-book" style="color: var(--secondary); margin-right: 10px;"></i> Top Resources</h3>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <?php 
                        $resources = explode(',', $career['resources']);
                        foreach($resources as $res): ?>
                            <div style="background: rgba(255,255,255,0.05); padding: 10px 15px; border-radius: 8px; font-size: 0.9rem;">
                                <?php echo htmlspecialchars(trim($res)); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

<?php 
// 1. Fetch user personalization data if logged in
$user_data = null;
if (isLoggedIn()) {
    $uStmt = $pdo->prepare("SELECT city, state, education_level FROM users WHERE id = ?");
    $uStmt->execute([$_SESSION['user_id']]);
    $user_data = $uStmt->fetch();
}

// 2. Fetch institutes for this career (prioritize proximity if location exists)
$institutes = [];
if ($user_data && (!empty($user_data['city']) || !empty($user_data['state']))) {
    // Proximity match: same city first, then same state, then others
    $iStmt = $pdo->prepare("
        SELECT *, 
        (CASE WHEN city = ? THEN 2 WHEN state = ? THEN 1 ELSE 0 END) as relevance
        FROM institutes 
        WHERE career_path_id = ? 
        ORDER BY relevance DESC, name ASC
    ");
    $iStmt->execute([$user_data['city'], $user_data['state'], $career['id']]);
} else {
    $iStmt = $pdo->prepare("SELECT * FROM institutes WHERE career_path_id = ? ORDER BY name ASC");
    $iStmt->execute([$career['id']]);
}
$institutes = $iStmt->fetchAll();

// 3. Determine current roadmap step based on education level
$current_step_index = 0;
if ($user_data) {
    $lvl = $user_data['education_level'];
    if (strpos($lvl, '10th') !== false) $current_step_index = 1;
    elseif (strpos($lvl, '12th') !== false) $current_step_index = 2;
    elseif (strpos($lvl, 'Undergraduate') !== false) $current_step_index = 3;
    elseif (strpos($lvl, 'Graduate') !== false) $current_step_index = 5;
}
?>

        <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 60px;">
            <!-- Career Roadmap Section -->
            <div class="glass" style="padding: 40px;">
                <h2 style="margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between;">
                    <span style="display: flex; align-items: center; gap: 15px;">
                        <i class="fas fa-map-signs" style="color: var(--secondary);"></i> Career Roadmap
                    </span>
                    <?php if ($user_data): ?>
                        <span class="badge" style="background: rgba(6, 182, 212, 0.1); color: var(--secondary); font-size: 0.7rem; border: 1px solid var(--secondary);">Personalized for You</span>
                    <?php endif; ?>
                </h2>
                
                <div style="position: relative; padding-left: 30px; border-left: 2px dashed rgba(6, 182, 212, 0.3);">
                    <?php 
                    $roadmap = json_decode($career['roadmap'], true);
                    if ($roadmap):
                        foreach($roadmap as $index => $step): 
                            $is_current = ($index === $current_step_index);
                            $is_past = ($index < $current_step_index);
                        ?>
                            <div style="position: relative; margin-bottom: 30px; opacity: <?php echo $is_past ? '0.6' : '1'; ?>">
                                <div style="position: absolute; left: -41px; top: 0; width: 20px; height: 20px; background: <?php echo $is_current ? 'var(--secondary)' : ($is_past ? '#10b981' : '#334155'); ?>; border-radius: 50%; border: 4px solid var(--bg-dark); box-shadow: <?php echo $is_current ? '0 0 15px var(--secondary)' : 'none'; ?>;"></div>
                                
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                                    <h4 style="color: <?php echo $is_current ? 'var(--secondary)' : 'inherit'; ?>;">Step <?php echo $index + 1; ?></h4>
                                    <?php if ($is_current): ?>
                                        <span style="font-size: 0.7rem; color: var(--secondary); font-weight: 700;">[ YOUR NEXT STEP ]</span>
                                    <?php elseif ($is_past): ?>
                                        <i class="fas fa-check-circle" style="color: #10b981; font-size: 0.8rem;"></i>
                                    <?php endif; ?>
                                </div>
                                <p style="line-height: 1.6;"><?php echo htmlspecialchars($step); ?></p>
                            </div>
                    <?php endforeach; 
                    else: ?>
                        <p style="color: var(--text-muted);">Roadmap data is currently being updated.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Institutes Section -->
            <div class="glass" style="padding: 40px;">
                <h2 style="margin-bottom: 30px; display: flex; align-items: center; gap: 15px;">
                    <i class="fas fa-university" style="color: var(--secondary);"></i> Recommended Institutes
                </h2>
                
                <?php if ($user_data && !empty($user_data['city'])): ?>
                    <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 0.9rem;">
                        Showing institutes near <span style="color: var(--secondary); font-weight: 600;"><?php echo htmlspecialchars($user_data['city']); ?>, <?php echo htmlspecialchars($user_data['state']); ?></span> first.
                    </p>
                <?php else: ?>
                    <p style="color: var(--text-muted); margin-bottom: 25px;">Top-tier colleges and universities to pursue this career in India:</p>
                <?php endif; ?>

                <div style="display: grid; gap: 15px;">
                    <?php 
                    if ($institutes):
                        foreach($institutes as $inst): 
                            $is_local = ($user_data && ($inst['city'] === $user_data['city'] || $inst['state'] === $user_data['state']));
                        ?>
                            <div style="background: rgba(255, 255, 255, 0.03); padding: 15px 20px; border-radius: 12px; border-left: 4px solid <?php echo $is_local ? 'var(--secondary)' : '#334155'; ?>; display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <i class="fas fa-school" style="color: <?php echo $is_local ? 'var(--secondary)' : 'var(--text-muted)'; ?>; font-size: 1.2rem;"></i>
                                    <div>
                                        <div style="font-weight: 500; display: flex; align-items: center; gap: 8px;">
                                            <?php echo htmlspecialchars($inst['name']); ?>
                                            <?php if ($is_local): ?>
                                                <span style="font-size: 0.6rem; background: var(--secondary); color: var(--bg-dark); padding: 2px 6px; border-radius: 4px; font-weight: 800;">NEAR YOU</span>
                                            <?php endif; ?>
                                        </div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($inst['city']); ?>, <?php echo htmlspecialchars($inst['state']); ?> • <?php echo $inst['type']; ?></div>
                                    </div>
                                </div>
                                <i class="fas fa-external-link-alt" style="font-size: 0.8rem; opacity: 0.3;"></i>
                            </div>
                    <?php endforeach; 
                    else: ?>
                        <div style="text-align: center; padding: 40px; opacity: 0.5;">
                            <i class="fas fa-search-location" style="font-size: 2rem; margin-bottom: 10px;"></i>
                            <p>No specific institutes listed for your location yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>


<?php
// 4. Fetch skill resources
$rStmt = $pdo->prepare("SELECT * FROM skill_resources WHERE career_path_id = ? ORDER BY FIELD(level,'beginner','intermediate','advanced'), title");
$rStmt->execute([$career['id']]);
$resources_all = $rStmt->fetchAll();
$resources_by_level = ['beginner' => [], 'intermediate' => [], 'advanced' => []];
foreach ($resources_all as $res) $resources_by_level[$res['level']][] = $res;

$type_icons = ['course' => 'fas fa-laptop-code', 'book' => 'fas fa-book', 'youtube' => 'fab fa-youtube', 'platform' => 'fas fa-layer-group', 'tool' => 'fas fa-tools'];
$level_colors = ['beginner' => 'var(--neon-lime)', 'intermediate' => 'var(--neon-cyan)', 'advanced' => 'var(--neon-violet)'];
$level_labels = ['beginner' => '🌱 Beginner', 'intermediate' => '⚡ Intermediate', 'advanced' => '🚀 Advanced'];
?>

<?php if (!empty($resources_all)): ?>
<div class="glass reveal" style="padding: 44px; border-radius: 28px; margin-top: 50px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 36px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h2 style="font-size: 1.8rem; margin-bottom: 8px;"><i class="fas fa-book-open" style="color: var(--neon-cyan); margin-right: 12px;"></i>Start Learning Now</h2>
            <p style="color: var(--text-mid); font-size: 0.95rem;">Hand-picked free and paid resources to build your skills at every stage.</p>
        </div>
        <div class="hero-badge" style="display: inline-flex;">
            <?php echo count(array_column(array_filter($resources_all, fn($r) => $r['is_free']), 'id')); ?> free resources
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 28px;">
        <?php foreach ($resources_by_level as $level => $res_list):
            if (empty($res_list)) continue;
        ?>
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                    <div style="width: 4px; height: 24px; background: <?php echo $level_colors[$level]; ?>; border-radius: 4px; box-shadow: 0 0 8px <?php echo $level_colors[$level]; ?>;"></div>
                    <h4 style="font-size: 1rem; color: <?php echo $level_colors[$level]; ?>;"><?php echo $level_labels[$level]; ?></h4>
                </div>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach ($res_list as $r): ?>
                        <a href="<?php echo htmlspecialchars($r['link']); ?>" target="_blank" rel="noopener" style="text-decoration: none;">
                            <div style="display: flex; gap: 14px; align-items: flex-start; padding: 16px 18px; border-radius: 16px; background: rgba(255,255,255,0.02); border: 1px solid var(--c-edge); transition: all 0.3s ease;" onmouseover="this.style.borderColor='<?php echo $level_colors[$level]; ?>44'; this.style.transform='translateX(4px)';" onmouseout="this.style.borderColor='var(--c-edge)'; this.style.transform='';">
                                <div style="width: 38px; height: 38px; border-radius: 10px; background: <?php echo $level_colors[$level]; ?>15; border: 1px solid <?php echo $level_colors[$level]; ?>33; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="<?php echo $type_icons[$r['type']] ?? 'fas fa-link'; ?>" style="color: <?php echo $level_colors[$level]; ?>; font-size: 0.9rem;"></i>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="font-weight: 600; font-size: 0.9rem; color: var(--text-bright); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($r['title']); ?></div>
                                    <div style="color: var(--text-dim); font-size: 0.78rem; margin-top: 3px;"><?php echo htmlspecialchars($r['provider']); ?> <?php echo $r['duration'] ? ' • ' . $r['duration'] : ''; ?></div>
                                </div>
                                <div style="flex-shrink: 0;">
                                    <?php if ($r['is_free']): ?>
                                        <span style="background: rgba(84,204,22,0.1); color: var(--neon-lime); padding: 3px 8px; border-radius: 6px; font-size: 0.68rem; font-weight: 800; border: 1px solid rgba(84,204,22,0.2);">FREE</span>
                                    <?php else: ?>
                                        <span style="background: rgba(255,255,255,0.04); color: var(--text-dim); padding: 3px 8px; border-radius: 6px; font-size: 0.68rem;">Paid</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

        <div style="margin-top: 60px; text-align: center; display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
            <a href="compare.php?c1=<?php echo $career['id']; ?>" class="btn btn-outline" style="padding: 14px 30px;">
                <i class="fas fa-balance-scale"></i> Compare This Career
            </a>
            <a href="quiz.php" class="btn btn-outline" style="padding: 14px 30px;">
                <i class="fas fa-redo"></i> Retake Assessment
            </a>
            <a href="goal.php" class="btn btn-primary" style="padding: 14px 30px;">
                <i class="fas fa-bullseye"></i> Set as My Goal
            </a>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
