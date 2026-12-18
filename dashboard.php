<?php session_start(); 
    if (!isset($_SESSION["customer_id"])) {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("database.php");
    $pdo = connect();

    $sql = "SELECT first_name from customers WHERE customer_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_SESSION["customer_id"]]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$customer) {
        exit("Customer not found.");
    }

    $sql = "SELECT COUNT(*) AS total_reservations FROM reservations WHERE customer_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_SESSION['customer_id']]);
    $totalReservations = $stmt->fetch(PDO::FETCH_ASSOC)['total_reservations'];

    $sql = "SELECT COUNT(*) AS upcoming_reservations
        FROM reservations
        WHERE customer_id = :id
        AND pickup_datetime > NOW()
        AND status IN ('pending', 'confirmed')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_SESSION['customer_id']]);
    $upcomingReservations = $stmt->fetch(PDO::FETCH_ASSOC)['upcoming_reservations'];
    
    $sql = "SELECT COUNT(*) AS completed_reservations
        FROM reservations
        WHERE customer_id = :id
        AND status IN ('completed')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_SESSION['customer_id']]);
    $completedReservations = $stmt->fetch(PDO::FETCH_ASSOC)['completed_reservations'];

    $sql = "SELECT COUNT(*) AS cancelled_reservations
        FROM reservations
        WHERE customer_id = :id
        AND status IN ('cancelled')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_SESSION['customer_id']]);
    $cancelledReservations = $stmt->fetch(PDO::FETCH_ASSOC)['cancelled_reservations'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Customer Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
    <?php include("header.php"); ?>
    <main>
        <section>
            <h2>Welcome Back, <?php echo $customer['first_name'];?>!</h2>
            <p>
                Manage your reservations, update your profile,
                and find your next ride with Car Cave.
            </p>
            <a href="cars.php">Browse Available Cars</a>
        </section>

        <section>

            <h2>My Booking Overview</h2>

            <article>
                <h3>Total Reservations</h3>
                <p><?php echo $totalReservations; ?></p>
            </article>

            <article>
                <h3>Upcoming Reservations</h3>
                <p><?php echo $upcomingReservations; ?></p>
            </article>

            <article>
                <h3>Completed Rentals</h3>
                <p><?php echo $completedReservations; ?></p>
            </article>

            <article>
                <h3>Cancelled Reservations</h3>
                <p><?php echo $cancelledReservations; ?></p>
            </article>

            <a href="reservations.php">View All Reservations</a>
        </section>

        <section>
            <h2>Upcoming Reservation</h2>

            <article> <a href="reservations.php">View All Upcoming Reservations</a> </article>
        </section>

        <section>

            <h2>Quick Actions</h2>
            <ul>
                <li><a href="cars.php">Browse Available Cars</a></li>
                <li><a href="reservations.php">Manage My Reservations</a></li>
                <li><a href="profile.php">View My Profile</a></li>
                <li><a href="edit-profile.php">Edit My Profile</a></li>
                <li><a href="contact.php">Contact Support</a></li>
            </ul>
        </section>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>