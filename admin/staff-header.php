<header class="navbar">
    <h1>Welcome to Car Cave</h1>

    <?php if ($_SESSION["role"] == "admin"): ?>
    <nav>
        <a href="admin-dashboard.php">Dashboard</a>
        <a href="manage-customers.php">Manage Customers</a>
        <a href="manage-employees.php">Manage Employees</a>
        <a href="logout.php">Logout</a>
    </nav>
    <?php else: ?>
    <nav>
        <a href="employee-dashboard.php">Dashboard</a>
        <a href="manage-cars.php">Manage Cars</a>
        <a href="manage-reservations.php">Manage Reservations</a>
        <a href="manage-inquiries.php">Inquiries</a>
        <a href="logout.php">Logout</a>
    </nav>
    <?php endif; ?>
</header>
