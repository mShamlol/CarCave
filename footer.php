<footer>

        <h2>CAR CAVE</h2>

        <?php if (!isset($_SESSION['customer_id'])): ?>

        <nav>
            <a href="index.php">Home</a>
            <a href="cars.php">Cars</a>
            <a href="about.html">About Us</a>
            <a href="contact.php">Contact Us</a>
            <a href="login.php">Login</a>
            <a href="signup.php">Sign Up</a>
        </nav>
            <?php else: ?>
        <nav>
            <a href="index.php">Home</a>
            <a href="cars.php">Cars</a>
            <a href="about.html">About Us</a>
            <a href="contact.php">Contact Us</a>
            <a href="logout.php">Logout</a>
        </nav>

            <?php endif; ?>

        <p>
            &copy; 2026 Car Cave. All rights reserved.
        </p>

    </footer>