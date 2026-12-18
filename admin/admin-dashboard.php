<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "admin") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    $sql = "select count(*) from cars;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $carcount = $stmt->fetchColumn();

    $sql = "select count(*) from cars where status = 'available';";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $availablecarcount = $stmt->fetchColumn();

    $sql = "select count(*) from reservations where status = 'confirmed' or status = 'pending' ;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $activereservations = $stmt->fetchColumn();

    $sql = "select count(*) from customers;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $customercount = $stmt->fetchColumn();

    $sql = "select count(*) from admins where role = 'employee';";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $employeecount = $stmt->fetchColumn();

    $sql = "select count(*) from inquiries where status = 'open';";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $openinquiries = $stmt->fetchColumn();

    $sql = "SELECT * FROM reservations ORDER BY pickup_datetime DESC LIMIT 3";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>

<body>

<?php include("staff-header.php"); ?>

<main>

    <section>
        <h2>Admin Dashboard</h2>
        <p>Welcome back, <?php echo $_SESSION["name"]; ?>!</p>
        <p>Manage the Car Cave rental system from this dashboard.</p>
    </section>

    <section>
        <h2>System Overview</h2>

        <p>Total Cars: <?php echo $carcount; ?></p>
        <p>Available Cars: <?php echo $availablecarcount; ?></p>
        <p>Active Reservations: <?php echo $activereservations; ?></p>
        <p>Total Customers: <?php echo $customercount; ?></p>
        <p>Total Employees: <?php echo $employeecount; ?></p>
        <p>Open Inquiries: <?php echo $openinquiries; ?></p>
    </section>

    <section>
        <h2>Quick Actions</h2>

            <p><a href="manage-customers.php">Manage Customers</a></p>
            <p><a href="manage-employees.php">Manage Employees</a></p>
    </section>

    <section>
        <h2>Recent Reservations</h2>

        <table border="1">
            <tr>
                <th>Booking Number</th>
                <th>Customer ID</th>
                <th>Car ID</th>
                <th>Pickup Date</th>
                <th>Status</th>
            </tr>
            <?php foreach($reservations as $reservation) { ?>
            <tr>
                <td><?php echo $reservation['booking_number']; ?></td>
                <td><?php echo $reservation['customer_id']; ?></td>
                <td><?php echo $reservation['car_id']; ?></td>
                <td><?php echo $reservation['pickup_datetime']; ?></td>
                <td><?php echo $reservation['status']; ?></td>
            </tr>
            <?php } ?>
        </table>
        <p><a href="manage-reservations.php">View All Reservations</a></p>
    </section>
</main>
<footer>
    <p>&copy; 2026 Car Cave. All Rights Reserved.</p>
</footer>
</body>
</html>