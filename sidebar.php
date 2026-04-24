<?php
/**
 * Admin Sidebar Include — shared across all admin pages
 * Usage: include 'sidebar.php'; (pass $active_page before including)
 */
$stats = [
    'users'     => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'results'   => $pdo->query("SELECT COUNT(*) FROM user_results")->fetchColumn(),
    'careers'   => $pdo->query("SELECT COUNT(*) FROM career_paths")->fetchColumn(),
    'questions' => $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn(),
];
$active_page = $active_page ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title ?? 'Admin'); ?> | PathFinder Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-sidebar {
            position: fixed; left: 0; top: 0;
            width: 260px; height: 100vh;
            background: rgba(5, 7, 13, 0.97);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--c-edge);
            padding: 28px 20px;
            display: flex; flex-direction: column;
            z-index: 100; overflow-y: auto;
        }
        .admin-main { margin-left: 260px; padding: 44px 50px; min-height: 100vh; }
        .nav-item {
            display: flex; align-items: center; gap: 13px;
            padding: 11px 16px; border-radius: 12px;
            text-decoration: none; color: var(--text-mid);
            font-weight: 500; font-size: 0.88rem;
            transition: all 0.25s ease; margin-bottom: 4px;
        }
        .nav-item:hover { background: var(--c-lift); color: var(--text-bright); }
        .nav-item.active { background: rgba(6,182,212,0.1); color: var(--neon-cyan); }
        .nav-item i { width: 18px; text-align: center; font-size: 0.85rem; }
        .nav-section-label {
            font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.12em;
            color: var(--text-dim); padding: 16px 16px 8px; font-weight: 600;
        }
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th {
            text-align: left; padding: 12px 16px;
            font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.08em;
            color: var(--text-dim); border-bottom: 1px solid var(--c-edge);
        }
        .admin-table td {
            padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,0.03);
            font-size: 0.9rem; vertical-align: middle;
        }
        .admin-table tr:hover td { background: rgba(255,255,255,0.015); }
        .badge-active   { background: rgba(84,204,22,0.1);  color: var(--neon-lime);   padding: 3px 10px; border-radius: 99px; font-size: 0.72rem; font-weight: 700; border: 1px solid rgba(84,204,22,0.2); }
        .badge-inactive { background: rgba(244,63,94,0.08); color: #FB7185; padding: 3px 10px; border-radius: 99px; font-size: 0.72rem; font-weight: 700; border: 1px solid rgba(244,63,94,0.15); }
        .action-btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 12px; border-radius: 8px; font-size: 0.78rem;
            font-weight: 600; text-decoration: none; cursor: pointer;
            border: none; font-family: inherit; transition: all 0.2s ease;
        }
        .action-edit   { background: rgba(6,182,212,0.1);  color: var(--neon-cyan);   border: 1px solid rgba(6,182,212,0.2); }
        .action-edit:hover   { background: rgba(6,182,212,0.2); }
        .action-delete { background: rgba(244,63,94,0.08); color: #FB7185; border: 1px solid rgba(244,63,94,0.15); }
        .action-delete:hover { background: rgba(244,63,94,0.15); }
        .action-view   { background: rgba(147,51,234,0.08); color: var(--neon-violet); border: 1px solid rgba(147,51,234,0.15); }
        .action-view:hover   { background: rgba(147,51,234,0.15); }
        .search-bar { display: flex; gap: 14px; margin-bottom: 28px; flex-wrap: wrap; }
        .admin-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.75); z-index: 9999;
            align-items: center; justify-content: center;
            backdrop-filter: blur(8px);
        }
        .modal-overlay.open { display: flex; }
        .modal-box {
            background: var(--c-surface); border: 1px solid var(--c-edge);
            border-radius: 24px; padding: 40px; width: 90%; max-width: 680px;
            max-height: 90vh; overflow-y: auto; position: relative;
        }
    </style>
</head>
<body style="background: var(--c-void);">
<div class="noise-overlay"></div>

<!-- Sidebar -->
<aside class="admin-sidebar">
    <div style="margin-bottom: 36px;">
        <div class="logo" style="font-size: 1.3rem;">PathFinder</div>
        <div style="color: var(--text-dim); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.1em; margin-top: 5px;">Admin Control Center</div>
    </div>

    <nav style="flex: 1;">
        <div class="nav-section-label">Overview</div>
        <a class="nav-item <?php echo $active_page==='dashboard'?'active':''; ?>" href="index.php">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <a class="nav-item <?php echo $active_page==='users'?'active':''; ?>" href="users.php">
            <i class="fas fa-users"></i> Users
            <span style="margin-left: auto; background: rgba(6,182,212,0.1); color: var(--neon-cyan); padding: 2px 8px; border-radius: 99px; font-size: 0.7rem;"><?php echo $stats['users']; ?></span>
        </a>

        <div class="nav-section-label">Content</div>
        <a class="nav-item <?php echo $active_page==='careers'?'active':''; ?>" href="careers.php">
            <i class="fas fa-briefcase"></i> Careers
            <span style="margin-left: auto; background: rgba(147,51,234,0.1); color: var(--neon-violet); padding: 2px 8px; border-radius: 99px; font-size: 0.7rem;"><?php echo $stats['careers']; ?></span>
        </a>
        <a class="nav-item <?php echo $active_page==='questions'?'active':''; ?>" href="questions.php">
            <i class="fas fa-question-circle"></i> Questions
            <span style="margin-left: auto; background: rgba(244,63,94,0.08); color: #FB7185; padding: 2px 8px; border-radius: 99px; font-size: 0.7rem;"><?php echo $stats['questions']; ?></span>
        </a>
        <a class="nav-item <?php echo $active_page==='exams'?'active':''; ?>" href="exams.php">
            <i class="fas fa-calendar-check"></i> Entrance Exams
        </a>
        <a class="nav-item <?php echo $active_page==='scholarships'?'active':''; ?>" href="scholarships.php">
            <i class="fas fa-graduation-cap"></i> Scholarships
        </a>

        <div class="nav-section-label">System</div>
        <a class="nav-item" href="../index.php" target="_blank">
            <i class="fas fa-external-link-alt"></i> View Public Site
        </a>
    </nav>

    <div style="border-top: 1px solid var(--c-edge); padding-top: 20px; margin-top: auto;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
            <div style="width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, var(--neon-violet), var(--neon-cyan)); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; color: var(--c-void);">
                <?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?>
            </div>
            <div>
                <div style="font-size: 0.85rem; font-weight: 600;"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
                <div style="font-size: 0.72rem; color: var(--text-dim);">Administrator</div>
            </div>
        </div>
        <a class="nav-item" href="../logout.php" style="color: #FB7185;">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>

<main class="admin-main">
