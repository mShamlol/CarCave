<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "employee") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    $sql = "select count(*) from cars where status = 'available';";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $availablecarcount = $stmt->fetchColumn();

    $sql = "select count(*) from reservations where status = 'pending';";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $pendingreservations = $stmt->fetchColumn();

    $sql = "select count(*) from inquiries where status = 'open';";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $openinquiries = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Employee Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
<?php include("staff-header.php"); ?>
<main>

    <section>
        <h2>Employee Dashboard</h2>
        <p>Welcome back, <?php echo $_SESSION["name"]; ?>!</p>
        <p>Manage cars, reservations and customer inquiries from here.</p>
    </section>

    <section>
        <h2>Workload</h2>
        <p>Available Cars: <?php echo $availablecarcount; ?></p>
        <p>Pending Reservations: <?php echo $pendingreservations; ?></p>
        <p>Open Inquiries: <?php echo $openinquiries; ?></p>
    </section>

    <section>
        <h2>Quick Actions</h2>
        <p><a href="manage-cars.php">Manage Cars</a></p>
        <p><a href="manage-reservations.php">Manage Reservations</a></p>
        <p><a href="manage-inquiries.php">Handle Inquiries</a></p>
    </section>
</main>
<footer>
    <p>&copy; 2026 Car Cave. All Rights Reserved.</p>
</footer>
</body>
</html>
