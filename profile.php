<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success = '';
$error   = '';

// Fetch current data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $full_name       = trim($_POST['full_name'] ?? '');
        $phone           = trim($_POST['phone'] ?? '');
        $age             = (int)($_POST['age'] ?? 0);
        $education_level = trim($_POST['education_level'] ?? '');
        $city            = trim($_POST['city'] ?? '');
        $state           = trim($_POST['state'] ?? '');

        if (empty($full_name)) {
            $error = "Full name cannot be empty.";
        } else {
            $upd = $pdo->prepare("UPDATE users SET full_name=?, phone=?, age=?, education_level=?, city=?, state=? WHERE id=?");
            $upd->execute([$full_name, $phone, $age, $education_level, $city, $state, $user_id]);
            $_SESSION['user_name'] = $full_name;
            $success = "Profile updated successfully!";
            // Refresh data
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        }
    }

    if ($action === 'change_password') {
        $current  = $_POST['current_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (!password_verify($current, $user['password'])) {
            $error = "Current password is incorrect.";
        } elseif (strlen($new_pass) < 6) {
            $error = "New password must be at least 6 characters.";
        } elseif ($new_pass !== $confirm) {
            $error = "New passwords do not match.";
        } else {
            $hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $user_id]);
            $success = "Password changed successfully!";
        }
    }
}

include 'includes/header.php';
?>

<main style="padding-top: 120px; min-height: 100vh; padding-bottom: 80px;">
<section>

    <!-- Header -->
    <div class="reveal active" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 50px; flex-wrap: wrap; gap: 20px;">
        <div>
            <div class="hero-badge" style="display: inline-flex; margin-bottom: 16px;">
                <i class="fas fa-user-circle" style="margin-right: 8px;"></i> Account Settings
            </div>
            <h1 style="font-size: 2.8rem; margin-bottom: 10px;">
                My <span style="background: linear-gradient(90deg, var(--neon-cyan), var(--neon-violet)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Profile</span>
            </h1>
            <p style="color: var(--text-mid);">Update your personal details, location, and password.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline" style="padding: 12px 24px;">
            <i class="fas fa-arrow-left"></i> Dashboard
        </a>
    </div>

    <!-- Alert -->
    <?php if ($success): ?>
        <div style="background: rgba(84,204,22,0.08); color: var(--neon-lime); padding: 16px 22px; border-radius: 16px; margin-bottom: 32px; border: 1px solid rgba(84,204,22,0.2); display: flex; align-items: center; gap: 12px; font-weight: 600;">
            <i class="fas fa-check-circle" style="font-size: 1.1rem;"></i> <?php echo htmlspecialchars($success); ?>
        </div>
    <?php elseif ($error): ?>
        <div style="background: rgba(244,63,94,0.08); color: #FB7185; padding: 16px 22px; border-radius: 16px; margin-bottom: 32px; border: 1px solid rgba(244,63,94,0.2); display: flex; align-items: center; gap: 12px; font-weight: 600;">
            <i class="fas fa-exclamation-triangle" style="font-size: 1.1rem;"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 30px; align-items: start;">

        <!-- LEFT: Avatar + summary card -->
        <div style="display: flex; flex-direction: column; gap: 24px;">

            <!-- Avatar card -->
            <div class="glass reveal" style="padding: 36px; border-radius: 24px; text-align: center;">
                <!-- Avatar initials -->
                <div style="width: 90px; height: 90px; border-radius: 50%; background: linear-gradient(135deg, var(--neon-violet), var(--neon-cyan)); display: flex; align-items: center; justify-content: center; font-size: 2.2rem; font-weight: 800; margin: 0 auto 20px; box-shadow: 0 0 30px rgba(147,51,234,0.3);">
                    <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                </div>
                <h3 style="font-size: 1.3rem; margin-bottom: 6px;"><?php echo htmlspecialchars($user['full_name']); ?></h3>
                <p style="color: var(--text-dim); font-size: 0.85rem; margin-bottom: 16px;"><?php echo htmlspecialchars($user['email']); ?></p>
                <?php if ($user['city']): ?>
                    <div style="color: var(--text-mid); font-size: 0.85rem;">
                        <i class="fas fa-map-marker-alt" style="color: var(--neon-cyan); margin-right: 5px;"></i>
                        <?php echo htmlspecialchars($user['city'] . ', ' . $user['state']); ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Info chips -->
            <div class="glass reveal" style="padding: 28px; border-radius: 24px;">
                <h4 style="font-size: 0.85rem; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 20px;">Account Info</h4>
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <?php $meta = [
                        ['fas fa-graduation-cap', 'Education', $user['education_level'] ?: 'Not set', 'var(--neon-violet)'],
                        ['fas fa-phone', 'Phone', $user['phone'] ?: 'Not set', 'var(--neon-cyan)'],
                        ['fas fa-birthday-cake', 'Age', $user['age'] ? $user['age'] . ' years' : 'Not set', 'var(--neon-lime)'],
                        ['fas fa-clock', 'Member Since', date('d M Y', strtotime($user['created_at'])), 'var(--neon-rose)'],
                    ];
                    foreach ($meta as [$icon, $label, $value, $color]): ?>
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <div style="width: 34px; height: 34px; border-radius: 10px; background: <?php echo $color; ?>10; border: 1px solid <?php echo $color; ?>22; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="<?php echo $icon; ?>" style="color: <?php echo $color; ?>; font-size: 0.8rem;"></i>
                            </div>
                            <div>
                                <div style="font-size: 0.7rem; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.06em;"><?php echo $label; ?></div>
                                <div style="font-size: 0.88rem; font-weight: 600; color: var(--text-bright);"><?php echo htmlspecialchars($value); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Quick links -->
            <div class="glass reveal" style="padding: 24px 28px; border-radius: 24px;">
                <h4 style="font-size: 0.85rem; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 16px;">Quick Actions</h4>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="goal.php" style="display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 12px; background: rgba(147,51,234,0.06); border: 1px solid rgba(147,51,234,0.12); text-decoration: none; color: var(--neon-violet); font-size: 0.88rem; font-weight: 600; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(147,51,234,0.12)'" onmouseout="this.style.background='rgba(147,51,234,0.06)'">
                        <i class="fas fa-chart-line"></i> My Progress Tracker
                    </a>
                    <a href="quiz.php" style="display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 12px; background: rgba(6,182,212,0.06); border: 1px solid rgba(6,182,212,0.12); text-decoration: none; color: var(--neon-cyan); font-size: 0.88rem; font-weight: 600; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(6,182,212,0.12)'" onmouseout="this.style.background='rgba(6,182,212,0.06)'">
                        <i class="fas fa-redo"></i> Retake Assessment
                    </a>
                    <a href="scholarships.php" style="display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 12px; background: rgba(84,204,22,0.06); border: 1px solid rgba(84,204,22,0.12); text-decoration: none; color: var(--neon-lime); font-size: 0.88rem; font-weight: 600; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(84,204,22,0.12)'" onmouseout="this.style.background='rgba(84,204,22,0.06)'">
                        <i class="fas fa-graduation-cap"></i> Find Scholarships
                    </a>
                </div>
            </div>

        </div>

        <!-- RIGHT: Edit forms -->
        <div style="display: flex; flex-direction: column; gap: 30px;">

            <!-- Edit Profile Form -->
            <div class="glass reveal" style="padding: 40px; border-radius: 24px;">
                <h3 style="font-size: 1.3rem; margin-bottom: 30px; display: flex; align-items: center; gap: 12px;">
                    <span style="width: 36px; height: 36px; border-radius: 10px; background: rgba(6,182,212,0.1); border: 1px solid rgba(6,182,212,0.2); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-edit" style="color: var(--neon-cyan); font-size: 0.85rem;"></i>
                    </span>
                    Personal Details
                </h3>

                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group" style="margin: 0;">
                            <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;">
                                <i class="fas fa-user" style="color: var(--neon-cyan); margin-right: 5px;"></i> Full Name
                            </label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;">
                                <i class="fas fa-envelope" style="color: var(--neon-violet); margin-right: 5px;"></i> Email (read-only)
                            </label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="opacity: 0.5; cursor: not-allowed;">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group" style="margin: 0;">
                            <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;">
                                <i class="fas fa-phone" style="color: var(--neon-lime); margin-right: 5px;"></i> Phone
                            </label>
                            <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="+91 9876543210">
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;">
                                <i class="fas fa-birthday-cake" style="color: var(--neon-rose); margin-right: 5px;"></i> Age
                            </label>
                            <input type="number" name="age" class="form-control" value="<?php echo htmlspecialchars($user['age'] ?? ''); ?>" min="10" max="80" placeholder="e.g. 18">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;">
                            <i class="fas fa-graduation-cap" style="color: var(--neon-violet); margin-right: 5px;"></i> Education Level
                        </label>
                        <select name="education_level" class="form-control" style="background: var(--c-surface);">
                            <?php
                            $levels = ['10th Standard', '12th Standard / Pre-University', 'Undergraduate Student', 'Graduate / Working Professional', 'Postgraduate'];
                            foreach ($levels as $lvl):
                                $sel = ($user['education_level'] === $lvl) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $lvl; ?>" <?php echo $sel; ?>><?php echo $lvl; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                        <div class="form-group" style="margin: 0;">
                            <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;">
                                <i class="fas fa-city" style="color: var(--neon-cyan); margin-right: 5px;"></i> City
                            </label>
                            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" placeholder="e.g. Ahmedabad">
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;">
                                <i class="fas fa-map-marker-alt" style="color: var(--neon-violet); margin-right: 5px;"></i> State
                            </label>
                            <select name="state" class="form-control" style="background: var(--c-surface);">
                                <?php
                                $states = ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Delhi','Jammu & Kashmir','Ladakh'];
                                foreach ($states as $s):
                                    $sel = ($user['state'] === $s) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo $s; ?>" <?php echo $sel; ?>><?php echo $s; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 1rem; justify-content: center;">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>

            <!-- Change Password Form -->
            <div class="glass reveal" style="padding: 40px; border-radius: 24px;">
                <h3 style="font-size: 1.3rem; margin-bottom: 30px; display: flex; align-items: center; gap: 12px;">
                    <span style="width: 36px; height: 36px; border-radius: 10px; background: rgba(244,63,94,0.08); border: 1px solid rgba(244,63,94,0.15); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-lock" style="color: var(--neon-rose); font-size: 0.85rem;"></i>
                    </span>
                    Change Password
                </h3>

                <form method="POST">
                    <input type="hidden" name="action" value="change_password">

                    <div class="form-group">
                        <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;">
                            <i class="fas fa-key" style="color: var(--neon-rose); margin-right: 5px;"></i> Current Password
                        </label>
                        <div style="position: relative;">
                            <input type="password" name="current_password" id="cur_pw" class="form-control" placeholder="Enter current password" required style="padding-right: 48px;">
                            <button type="button" onclick="togglePw('cur_pw','eye1')" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-dim); cursor: pointer; font-size: 0.9rem;">
                                <i class="fas fa-eye" id="eye1"></i>
                            </button>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 28px;">
                        <div class="form-group" style="margin: 0;">
                            <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;">
                                <i class="fas fa-lock" style="color: var(--neon-violet); margin-right: 5px;"></i> New Password
                            </label>
                            <div style="position: relative;">
                                <input type="password" name="new_password" id="new_pw" class="form-control" placeholder="Min. 6 characters" required style="padding-right: 48px;">
                                <button type="button" onclick="togglePw('new_pw','eye2')" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-dim); cursor: pointer; font-size: 0.9rem;">
                                    <i class="fas fa-eye" id="eye2"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label style="color: var(--text-dim); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 10px;">
                                <i class="fas fa-check-double" style="color: var(--neon-lime); margin-right: 5px;"></i> Confirm New
                            </label>
                            <input type="password" name="confirm_password" id="conf_pw" class="form-control" placeholder="Repeat new password" required>
                        </div>
                    </div>

                    <!-- Strength indicator -->
                    <div style="margin-bottom: 24px;">
                        <div style="height: 4px; border-radius: 4px; background: rgba(255,255,255,0.06); overflow: hidden;">
                            <div id="strengthBar" style="height: 100%; width: 0%; border-radius: 4px; transition: all 0.4s ease; background: var(--neon-rose);"></div>
                        </div>
                        <div id="strengthLabel" style="font-size: 0.73rem; color: var(--text-dim); margin-top: 6px;"></div>
                    </div>

                    <button type="submit" class="btn" style="width: 100%; padding: 16px; font-size: 1rem; justify-content: center; background: linear-gradient(135deg, rgba(244,63,94,0.15), rgba(147,51,234,0.15)); border: 1px solid rgba(244,63,94,0.3); color: var(--neon-rose);">
                        <i class="fas fa-shield-alt"></i> Update Password
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>
</main>

<script>
function togglePw(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

// Password strength meter
document.getElementById('new_pw')?.addEventListener('input', function() {
    const val = this.value;
    const bar = document.getElementById('strengthBar');
    const lbl = document.getElementById('strengthLabel');
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { w: '0%',   c: '',                    t: '' },
        { w: '25%',  c: 'var(--neon-rose)',    t: 'Weak' },
        { w: '50%',  c: '#FB923C',             t: 'Fair' },
        { w: '75%',  c: 'var(--neon-cyan)',    t: 'Good' },
        { w: '100%', c: 'var(--neon-lime)',    t: 'Strong 💪' },
    ];
    const l = levels[Math.min(score, 4)] || levels[0];
    bar.style.width = l.w;
    bar.style.background = l.c;
    lbl.textContent = l.t ? `Password strength: ${l.t}` : '';
    lbl.style.color = l.c;
});
</script>

<?php include 'includes/footer.php'; ?>
