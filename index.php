<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$page_title  = 'Dashboard';
$active_page = 'dashboard';

// Stats
$user_count    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$result_count  = $pdo->query("SELECT COUNT(*) FROM user_results")->fetchColumn();
$career_count  = $pdo->query("SELECT COUNT(*) FROM career_paths")->fetchColumn();
$question_count = $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();

// Most matched careers
$top_careers = $pdo->query("SELECT c.title, COUNT(*) as count 
                            FROM user_results r 
                            JOIN career_paths c ON r.career_1_id = c.id 
                            GROUP BY c.id 
                            ORDER BY count DESC 
                            LIMIT 5")->fetchAll();

// Recent users
$recent_users = $pdo->query("SELECT full_name, email, city, state, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Registrations per day (last 7 days)
$daily = $pdo->query("SELECT DATE(created_at) as d, COUNT(*) as c FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) GROUP BY DATE(created_at) ORDER BY d ASC")->fetchAll();

include 'sidebar.php';
?>

        <!-- Header -->
        <div style="margin-bottom: 48px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
            <div>
                <h1 style="font-size: 2.4rem; margin-bottom: 8px;">Dashboard Overview</h1>
                <p style="color: var(--text-mid);">Welcome back, <span style="color: var(--neon-cyan); font-weight: 600;"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>. Here's what's happening.</p>
            </div>
            <div style="font-size:0.8rem;color:var(--text-dim);">
                <i class="fas fa-clock" style="color:var(--neon-cyan);margin-right:5px;"></i>
                <?php echo date('d M Y, g:i A'); ?>
            </div>
        </div>

        <!-- Stat Cards -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-bottom: 50px;">
            <?php $stat_cards = [
                ['👥','Total Users',       $user_count,     'rgba(6,182,212,0.3)',   'users.php'],
                ['📝','Quiz Submissions',  $result_count,   'rgba(147,51,234,0.3)',  '#'],
                ['💼','Active Careers',    $career_count,   'rgba(244,63,94,0.2)',   'careers.php'],
                ['❓','Questions',          $question_count, 'rgba(84,204,22,0.2)',   'questions.php'],
            ];
            foreach ($stat_cards as [$emoji, $label, $count, $glow, $href]): ?>
            <a href="<?php echo $href; ?>" style="text-decoration:none;" class="glass stat-card" style="padding:28px;border-radius:22px;position:relative;overflow:hidden;display:block;">
                <div class="stat-card" style="padding:28px;border-radius:22px;position:relative;overflow:hidden;">
                    <div class="stat-card-orb" style="position:absolute;top:-20px;right:-20px;width:80px;height:80px;border-radius:50%;background:radial-gradient(circle,<?php echo $glow; ?>,transparent);"></div>
                    <div style="font-size:1.5rem;margin-bottom:14px;"><?php echo $emoji; ?></div>
                    <div style="color:var(--text-dim);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:8px;"><?php echo $label; ?></div>
                    <div style="font-size:2.6rem;font-weight:800;font-family:'Outfit';"><?php echo number_format($count); ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Charts Row -->
        <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 30px; margin-bottom: 40px;">
            <!-- Career Trends -->
            <div class="glass" style="padding: 36px; border-radius: 24px;">
                <h3 style="margin-bottom: 30px; font-size: 1.2rem;">Top Career Trends</h3>
                <div style="display: flex; flex-direction: column; gap: 18px;">
                    <?php if (empty($top_careers)): ?>
                        <p style="color: var(--text-dim);">No data yet. Once users take the quiz, trends will appear here.</p>
                    <?php else: ?>
                        <?php 
                            $max_count = $top_careers[0]['count'];
                            $bar_colors = ['var(--neon-cyan)', 'var(--neon-violet)', 'var(--neon-rose)', 'var(--neon-lime)', 'var(--text-mid)'];
                        ?>
                        <?php foreach($top_careers as $i => $tc): ?>
                            <div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.9rem;">
                                    <span><?php echo htmlspecialchars($tc['title']); ?></span>
                                    <span style="color: <?php echo $bar_colors[$i]; ?>; font-weight: 700;"><?php echo $tc['count']; ?></span>
                                </div>
                                <div style="height: 8px; background: rgba(255,255,255,0.04); border-radius: 10px; overflow: hidden;">
                                    <div style="height: 100%; width: <?php echo ($tc['count'] / $max_count) * 100; ?>%; background: linear-gradient(90deg, <?php echo $bar_colors[$i]; ?>, transparent); border-radius: 10px; box-shadow: 0 0 8px <?php echo $bar_colors[$i]; ?>;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="glass" style="padding: 36px; border-radius: 24px;">
                <h3 style="margin-bottom: 24px; font-size: 1.2rem;">Quick Actions</h3>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php $actions = [
                        ['questions.php?action=add', 'fas fa-plus', 'var(--neon-cyan)',   'Add New Question'],
                        ['careers.php?action=add',   'fas fa-plus', 'var(--neon-violet)', 'Add New Career Path'],
                        ['users.php',                'fas fa-users','var(--neon-rose)',   'Manage Users'],
                        ['exams.php',                'fas fa-calendar-check','var(--neon-lime)', 'Manage Exams'],
                        ['scholarships.php',         'fas fa-graduation-cap','var(--neon-cyan)', 'Manage Scholarships'],
                        ['../index.php',             'fas fa-external-link-alt','var(--text-dim)', 'View Public Site', 'target="_blank"'],
                    ];
                    foreach ($actions as $a): ?>
                        <a href="<?php echo $a[0]; ?>" <?php echo $a[4]??''; ?> class="btn btn-outline" style="text-align:left;gap:12px;padding:12px 18px;font-size:0.88rem;">
                            <i class="<?php echo $a[1]; ?>" style="color:<?php echo $a[2]; ?>;"></i> <?php echo $a[3]; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Recent Users -->
        <?php if (!empty($recent_users)): ?>
        <div class="glass" style="padding: 36px; border-radius: 24px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;">
                <h3 style="font-size: 1.2rem;">Recent Registrations</h3>
                <a href="users.php" class="action-btn action-view"><i class="fas fa-arrow-right"></i> View All</a>
            </div>
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <?php foreach ($recent_users as $u): ?>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px;background:rgba(255,255,255,0.02);border-radius:14px;border:1px solid var(--c-edge);">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div style="width: 42px; height: 42px; background: linear-gradient(135deg, var(--neon-violet), var(--neon-cyan)); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem; color: var(--c-void);">
                                <?php echo strtoupper(substr($u['full_name'], 0, 1)); ?>
                            </div>
                            <div>
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($u['full_name']); ?></div>
                                <div style="color: var(--text-dim); font-size: 0.8rem;"><?php echo htmlspecialchars($u['email']); ?></div>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 0.8rem; color: var(--neon-cyan); font-weight: 600;"><?php echo htmlspecialchars(trim($u['city'].', '.$u['state'], ', ')); ?></div>
                            <div style="color: var(--text-dim); font-size: 0.75rem; margin-top: 3px;"><?php echo date('d M Y', strtotime($u['created_at'])); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

</main>
<script src="../js/ui-interactions.js"></script>
</body>
</html>

