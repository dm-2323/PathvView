<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $city = $_POST['city'] ?? null;
    $state = $_POST['state'] ?? null;
    $education_level = $_POST['education_level'] ?? null;

    if (!empty($full_name) && !empty($email) && !empty($password)) {
        // Check if email exists
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "Email already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, city, state, education_level) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$full_name, $email, $hashed, $city, $state, $education_level])) {
                $user_id = $pdo->lastInsertId();
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $full_name;
                $_SESSION['user_location'] = "$city, $state";

                // Link guest results
                $session_id = session_id();
                $update_stmt = $pdo->prepare("UPDATE user_results SET user_id = ? WHERE session_id = ? AND user_id IS NULL");
                $update_stmt->execute([$user_id, $session_id]);

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Registration failed. Try again.";
            }
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

include 'includes/header.php';
?>

<main style="padding-top: 120px; min-height: 90vh; background: var(--bg-darker);">
    <div class="form-container glass">
        <h2 style="text-align: center; margin-bottom: 30px;">Create Account</h2>

        <?php if ($error): ?>
            <div
                style="background: rgba(244, 63, 94, 0.1); color: var(--accent); padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid rgba(244, 63, 94, 0.2);">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required
                    minlength="8">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label>City</label>
                    <input type="text" name="city" class="form-control" placeholder="e.g. Mumbai" required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label>State</label>
                    <select name="state" class="form-control" required style="background: var(--bg-dark);">
                        <option value="">Select State</option>
                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                        <option value="Assam">Assam</option>
                        <option value="Bihar">Bihar</option>
                        <option value="Chhattisgarh">Chhattisgarh</option>
                        <option value="Goa">Goa</option>
                        <option value="Gujarat">Gujarat</option>
                        <option value="Haryana">Haryana</option>
                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                        <option value="Jharkhand">Jharkhand</option>
                        <option value="Karnataka">Karnataka</option>
                        <option value="Kerala">Kerala</option>
                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                        <option value="Maharashtra">Maharashtra</option>
                        <option value="Manipur">Manipur</option>
                        <option value="Meghalaya">Meghalaya</option>
                        <option value="Mizoram">Mizoram</option>
                        <option value="Nagaland">Nagaland</option>
                        <option value="Odisha">Odisha</option>
                        <option value="Punjab">Punjab</option>
                        <option value="Rajasthan">Rajasthan</option>
                        <option value="Sikkim">Sikkim</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Telangana">Telangana</option>
                        <option value="Tripura">Tripura</option>
                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                        <option value="Uttarakhand">Uttarakhand</option>
                        <option value="West Bengal">West Bengal</option>
                        <option value="Delhi">Delhi</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Current Education Level</label>
                <select name="education_level" class="form-control" required style="background: var(--bg-dark);">
                    <option value="">Where are you now?</option>
                    <option value="School (Below 10th)">School (Below 10th)</option>
                    <option value="10th Standard">10th Standard</option>
                    <option value="12th Standard / Pre-University">12th Standard / Pre-University</option>
                    <option value="Undergraduate Student">Undergraduate Student</option>
                    <option value="Graduate / Working Professional">Graduate / Working Professional</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">Sign Up &
                Personalize</button>
        </form>

        <p style="text-align: center; margin-top: 25px; color: var(--text-muted);">
            Already have an account? <a href="login.php" style="color: var(--secondary); text-decoration: none;">Log
                in</a>
        </p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>