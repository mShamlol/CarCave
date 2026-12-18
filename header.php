
<header class="navbar">

    <h1>Welcome to Car Cave</h1>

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
            <a href="dashboard.php">My Account</a>
            <a href="logout.php">Logout</a>
        </nav>

    <?php endif; ?>

</header>
