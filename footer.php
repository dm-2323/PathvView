<section class="reveal" style="padding-bottom: 0;">
    <div class="footer-cta">
        <h2 style="font-size: 2.8rem; margin-bottom: 20px;">Ready to find your <span>true calling?</span></h2>
        <p style="color: var(--text-muted); font-size: 1.2rem; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto;">
            Join thousands of students who have discovered their perfect career path using PathFinder's advanced trait-matching intelligence.
        </p>
        <div style="display: flex; gap: 20px; justify-content: center;">
            <a href="quiz.php" class="btn btn-primary" style="padding: 16px 40px;">Get Started Free <i class="fas fa-magic"></i></a>
            <?php if(!isLoggedIn()): ?>
                <a href="register.php" class="btn btn-outline" style="padding: 16px 40px;">Create Account</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer style="margin-top: 40px; border-radius: 50px 50px 0 0; background: rgba(5, 7, 10, 0.8); backdrop-filter: blur(30px);">
    <div class="footer-content" style="padding: 80px 10% 50px;">
        <div class="footer-info">
            <a href="index.php" class="logo footer-logo" style="font-size: 2rem;">PathFinder</a>
            <p style="color: var(--text-muted); margin-top: 25px; max-width: 400px; line-height: 1.8;">
                Empowering the next generation of professionals through data-driven insights and personalized career guidance. Built for the future of education.
            </p>
            <div style="display: flex; gap: 15px; margin-top: 30px;">
                <a href="#" class="icon-box" style="width: 40px; height: 40px; font-size: 1rem; border-radius: 10px;"><i class="fab fa-twitter"></i></a>
                <a href="#" class="icon-box" style="width: 40px; height: 40px; font-size: 1rem; border-radius: 10px;"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="icon-box" style="width: 40px; height: 40px; font-size: 1rem; border-radius: 10px;"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        <div class="footer-links">
            <h4 style="font-size: 1.2rem; margin-bottom: 30px; letter-spacing: 0.05em; text-transform: uppercase;">Explore</h4>
            <ul style="opacity: 0.8;">
                <li><a href="index.php">Home Page</a></li>
                <li><a href="quiz.php">Career Assessment</a></li>
                <li><a href="#features">Platform Features</a></li>
                <li><a href="dashboard.php">User Dashboard</a></li>
            </ul>
        </div>
        <div class="footer-links">
            <h4 style="font-size: 1.2rem; margin-bottom: 30px; letter-spacing: 0.05em; text-transform: uppercase;">Support</h4>
            <ul style="opacity: 0.8;">
                <li><a href="login.php">Login Access</a></li>
                <li><a href="register.php">New Registration</a></li>
                <li><a href="admin/login.php">Admin Portal</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>
    </div>
    <div class="copyright" style="padding: 30px; border-top: 1px solid var(--glass-border); opacity: 0.5; font-size: 0.85rem;">
        &copy; <?php echo date('Y'); ?> PathFinder Intelligence. Architected for Excellence.
    </div>
</footer>

    <!-- Custom JS -->
    <script src="js/main.js"></script>
    <script src="js/ui-interactions.js"></script>
</body>
</html>
