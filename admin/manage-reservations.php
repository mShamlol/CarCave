<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "employee") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    $sql = "SELECT * FROM reservations ORDER BY pickup_datetime DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(isset($_GET["Search"])){
        $sql = "SELECT * FROM reservations WHERE booking_number LIKE :search ORDER BY pickup_datetime DESC";
        $stmt = $pdo->prepare($sql);
        $search = '%'.$_GET['bookingNumber'].'%';
        $stmt->execute([':search' => $search]);
        $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Manage Reservations</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>

<body>

<?php include("staff-header.php"); ?>
<main>

    <h2>Manage Reservations</h2>

    <section>
        <h3>Search Reservations</h3>

        <form action="manage-reservations.php" method="get">
            <label for="bookingNumber">Booking Number:</label>
            <input type="text" id="bookingNumber" name="bookingNumber">
            <input type="submit" value="Search" name="Search">
        </form>
    </section>
    <br>
    <section>
        <h3>All Reservations</h3>

        <table border="1">

            <tr>
                <th>Booking Number</th>
                <th>Customer ID</th>
                <th>Car ID</th>
                <th>Pickup</th>
                <th>Dropoff</th>
                <th>Total</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach($reservations as $reservation){ ?>
            <tr>
                <td><?php echo $reservation['booking_number']; ?></td>
                <td><?php echo $reservation['customer_id']; ?></td>
                <td><?php echo $reservation['car_id']; ?></td>
                <td><?php echo $reservation['pickup_datetime']; ?></td>
                <td><?php echo $reservation['dropoff_datetime']; ?></td>
                <td><?php echo $reservation['total_price']; ?></td>
                <td><?php echo $reservation['status']; ?></td>
                <td>
                    <a href="cancel-reservation.php?id=<?php echo (int)$reservation['reservation_id']; ?>"
                    onclick="return confirm('Are you sure you want to cancel this reservation?');">Cancel reservation</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </section>
</main>
<footer><p>&copy; 2026 Car Cave. All Rights Reserved.</p></footer>
</body>
</html>