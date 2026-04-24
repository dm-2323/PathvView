<?php
http_response_code(404);
include 'includes/db.php';
$page_title = '404 — Page Not Found';
include 'includes/header.php';
?>
<main style="padding-top: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center;">
    <div style="max-width: 600px; padding: 60px 30px;">
        <!-- Glitch number -->
        <div style="font-size: clamp(7rem, 20vw, 12rem); font-weight: 800; font-family: 'Outfit'; line-height: 1; position: relative; margin-bottom: 10px;">
            <span class="glitch-404" style="
                background: linear-gradient(135deg, var(--neon-cyan), var(--neon-violet));
                -webkit-background-clip: text; -webkit-text-fill-color: transparent;
                display: block; animation: glitch404 3s infinite;
            ">404</span>
        </div>
        <div class="hero-badge" style="display:inline-flex;margin-bottom:24px;">
            <i class="fas fa-compass" style="margin-right: 8px;"></i> Page Not Found
        </div>
        <h1 style="font-size: 2rem; margin-bottom: 16px;">Lost in the Career Cosmos?</h1>
        <p style="color: var(--text-mid); font-size: 1.05rem; line-height: 1.7; margin-bottom: 40px;">
            The page you're looking for doesn't exist or has moved.<br>
            Let's get you back on track.
        </p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            <a href="index.php" class="btn btn-primary" style="padding:14px 32px;">
                <i class="fas fa-home"></i> Go Home
            </a>
            <a href="quiz.php" class="btn btn-outline" style="padding:14px 32px;">
                <i class="fas fa-bolt"></i> Take the Quiz
            </a>
        </div>

        <!-- Quick links -->
        <div style="margin-top:50px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <?php
            $links = [
                ['exams.php','fa-calendar-check','Exam Tracker','var(--neon-cyan)'],
                ['compare.php','fa-balance-scale','Compare Careers','var(--neon-violet)'],
                ['scholarships.php','fa-graduation-cap','Scholarships','var(--neon-lime)'],
            ];
            foreach ($links as [$href, $icon, $label, $color]): ?>
                <a href="<?php echo $href; ?>" style="display:flex;align-items:center;gap:8px;padding:10px 18px;border-radius:12px;background:rgba(255,255,255,0.04);border:1px solid var(--c-edge);text-decoration:none;color:var(--text-mid);font-size:0.85rem;transition:all 0.2s;" onmouseover="this.style.color='var(--text-bright)'" onmouseout="this.style.color='var(--text-mid)'">
                    <i class="fas <?php echo $icon; ?>" style="color:<?php echo $color; ?>;"></i> <?php echo $label; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<style>
@keyframes glitch404 {
    0%,100%{ text-shadow: none; transform: none; }
    2%     { text-shadow: -3px 0 var(--neon-rose); transform: translateX(2px); }
    4%     { text-shadow:  3px 0 var(--neon-cyan); transform: translateX(-2px); }
    6%     { text-shadow: none; transform: none; }
}
</style>

<?php include 'includes/footer.php'; ?>
