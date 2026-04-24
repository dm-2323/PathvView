<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PathFinder | Automated Career Counseling</title>
    <meta name="description" content="Discover your ideal career path with our AI-driven automated counseling system. Take the quiz and find your future today.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Interactive Background Elements -->
    <div class="mouse-glow" id="mouseGlow"></div>
    <div class="noise-overlay"></div>
    
    <?php include_once 'auth.php'; ?>
    <nav id="navbar">
        <a href="index.php" class="logo">PathFinder</a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li class="nav-dropdown">
                <a href="#" style="display: flex; align-items: center; gap: 6px;">
                    Tools <i class="fas fa-chevron-down" style="font-size: 0.65rem; opacity: 0.6;"></i>
                </a>
                <div class="nav-dropdown-menu">
                    <a href="exams.php">
                        <span class="nav-dd-icon" style="background: rgba(6,182,212,0.1);"><i class="fas fa-calendar-check" style="color: var(--neon-cyan);"></i></span>
                        <span>
                            <strong>Exam Tracker</strong>
                            <small>JEE, NEET, CAT &amp; more with countdowns</small>
                        </span>
                    </a>
                    <a href="compare.php">
                        <span class="nav-dd-icon" style="background: rgba(147,51,234,0.1);"><i class="fas fa-balance-scale" style="color: var(--neon-violet);"></i></span>
                        <span>
                            <strong>Compare Careers</strong>
                            <small>Side-by-side radar chart analysis</small>
                        </span>
                    </a>
                    <a href="scholarships.php">
                        <span class="nav-dd-icon" style="background: rgba(84,204,22,0.1);"><i class="fas fa-graduation-cap" style="color: var(--neon-lime);"></i></span>
                        <span>
                            <strong>Scholarships</strong>
                            <small>Find scholarships matching your profile</small>
                        </span>
                    </a>
                    <?php if (isLoggedIn()): ?>
                    <a href="goal.php">
                        <span class="nav-dd-icon" style="background: rgba(244,63,94,0.1);"><i class="fas fa-chart-line" style="color: var(--neon-rose);"></i></span>
                        <span>
                            <strong>Progress Tracker</strong>
                            <small>Set your goal &amp; track milestones</small>
                        </span>
                    </a>
                    <?php endif; ?>
                </div>
            </li>
            <li><a href="quiz.php">Take Quiz</a></li>
            <?php if(isLoggedIn()): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
            <?php endif; ?>
        </ul>
        <div class="nav-btns">
            <?php if(isLoggedIn()): ?>
                <a href="profile.php" title="Edit Profile" style="width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--neon-violet), var(--neon-cyan)); display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; text-decoration: none; color: var(--c-deep); margin-right: 10px; box-shadow: 0 0 14px rgba(147,51,234,0.3); transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 0 24px rgba(6,182,212,0.5)'" onmouseout="this.style.boxShadow='0 0 14px rgba(147,51,234,0.3)'">
                    <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)); ?>
                </a>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline" style="margin-right: 10px;">Login</a>
                <a href="register.php" class="btn btn-primary">Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>

