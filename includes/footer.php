<?php
/**
 * EnrollFlow - Shared Footer & Scripts
 */
?>
    <footer class="ef-footer no-print">
        <div class="container ef-footer-grid">
            <div>
                <div class="ef-footer-brand">EnrollFlow</div>
                <p class="ef-footer-copy">
                    Seamless Student Admissions, Step by Step. Built with HTML5, CSS3, JavaScript, jQuery 3.7.1, and PHP 8+ Sessions for VTU BCSL504.
                </p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Portal Overview</a></li>
                    <li><a href="personal-details.php">Step 1: Personal Details</a></li>
                    <li><a href="academic-details.php">Step 2: Academic &amp; Upload</a></li>
                    <li><a href="confirmation.php">Step 3: Confirmation Receipt</a></li>
                </ul>
            </div>
            <div>
                <h4>Admissions Office</h4>
                <ul>
                    <li>Email: <a href="mailto:admissions@enrollflow.edu.in">admissions@enrollflow.edu.in</a></li>
                    <li>Helpline: +91 80 4123 9876</li>
                    <li>Campus: Bengaluru, Karnataka</li>
                </ul>
            </div>
        </div>
        <div class="container ef-footer-bottom">
            <span>&copy; <?= date('Y') ?> EnrollFlow Portal. All rights reserved.</span>
            <span class="ef-session-tag">Session-Only Mode (No Permanent Database)</span>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
