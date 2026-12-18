<?php session_start(); 
    if (!isset($_SESSION["customer_id"])) {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("database.php");
    $pdo = connect();

    $sql = "SELECT * from reservations WHERE customer_id = :id ORDER BY pickup_datetime DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_SESSION["customer_id"]]);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$reservations) {
        echo "You have no reservations.";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - My Reservations</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
   <?php include("header.php"); ?>
    <main>
        <h2>My Reservations</h2>

        <?php if (empty($reservations)) { ?>
            <p>You don't have any reservations yet.</p>
        <?php } 
        else { ?>
            <?php foreach($reservations as $reservation){ ?>
            <?php $sql = "SELECT brand, model from cars WHERE car_id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':id' => $reservation['car_id']]);
                $car = $stmt->fetch(PDO::FETCH_ASSOC);

                $sql = "SELECT * FROM branches WHERE branch_id = :bid";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':bid' => $reservation['pickup_branch_id']]);
                $pbranch = $stmt->fetch(PDO::FETCH_ASSOC);

                $sql = "SELECT * FROM branches WHERE branch_id = :bid";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':bid' => $reservation['dropoff_branch_id']]);
                $dbranch = $stmt->fetch(PDO::FETCH_ASSOC);
                ?>
                <section>
                    <h3>Upcoming Reservation</h3>

                    <p>Booking Number: <?php echo $reservation['booking_number']?></p>
                    <p>Car: <?php echo $car['brand'] . ' ' . $car['model'];?></p>
                    <p>Pick-up: <?php echo $pbranch['branch_name']?></p>
                    <p>Drop-off: <?php echo $dbranch['branch_name']?></p>
                    <p>Pick-up: <?php echo $reservation['pickup_datetime']?></p>
                    <p>Drop-off: <?php echo $reservation['dropoff_datetime']?></p>
                    <p>Status: <?php echo $reservation['status']?></p>
                    <p>Total: $<?php echo $reservation['total_price']?></p>
                    <?php if($reservation['status'] == "pending" || $reservation['status'] == "confirmed"){ ?>
                    <a href="cancel-reservation.php?id=<?php echo (int)$reservation['reservation_id']; ?>"
                    onclick="return confirm('Are you sure you want to cancel this reservation?');">Cancel reservation | </a>
                    <?php } ?>
                    <a href="feedback-reservation.php?id=<?php echo (int)$reservation['reservation_id']; ?>"> Rate & feedback </a>
                </section>
            <?php } }?>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>