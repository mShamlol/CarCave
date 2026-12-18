<?php 
    session_start(); 
    if (!isset($_SESSION["customer_id"])) {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("database.php");
    $pdo = connect();

    $sql = "SELECT cars.*, categories.category_name
                    FROM cars
                    JOIN categories
                    ON cars.category_id = categories.category_id 
                    WHERE cars.car_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_POST['id']]);
    $car = $stmt->fetch(PDO::FETCH_ASSOC);

    $pickup = $_POST['pickupDate'].' '.$_POST['pickupTime'];
    $dropoff = $_POST['dropoffDate'].' '.$_POST['dropoffTime'];


    $licenseNumber = $_POST['licenseNumber'];
    $licenseExpiry = $_POST['licenseExpiry'];
    $paymentMethod = $_POST['paymentMethod'];

    $totalPrice = $_POST["price"];
    $selectedExtras = [];

    // 4. Generate a booking number
    $bookingNumber = 'CC' . date('Ymd') . random_int(1000, 9999);

    // 5. Insert reservation
    $sql = "INSERT INTO reservations
            (booking_number, customer_id, car_id,
             pickup_branch_id, dropoff_branch_id,
             pickup_datetime, dropoff_datetime,
             driver_license_number, license_expiry,
             total_price, status, special_requests)
            VALUES
            (:booking, :customer, :car,
             :pickup_branch, :dropoff_branch,
             :pickup, :dropoff,
             :license, :expiry,
             :total, 'pending', :requests)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':booking' => $bookingNumber,
        ':customer' => $_SESSION['customer_id'],
        ':car' => $_POST['id'],
        ':pickup_branch' => $_POST['pickupbranch'],
        ':dropoff_branch' => $_POST['dropoffbranch'],
        ':pickup' => $pickup,
        ':dropoff' => $dropoff,
        ':license' => $_POST['licenseNumber'],
        ':expiry' => $_POST['licenseExpiry'],
        ':total' => $totalPrice,
        ':requests' => $_POST['specialRequests']]);

        $reservationId = $pdo->lastInsertId();

    // 6. Insert selected extras
    if (isset($_POST['additionalDriver'])){
        $sql = "INSERT INTO reservation_extras
                (reservation_id, extra_id, quantity, price_at_booking)
                VALUES (:reservation, 1, 1, 650)";
        $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':reservation' => $reservationId]);}
    if (isset($_POST['childSeat'])){
    $sql = "INSERT INTO reservation_extras
            (reservation_id, extra_id, quantity, price_at_booking)
            VALUES (:reservation, 2, 1, 50)";
    $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':reservation' => $reservationId]);}

    // 7. Insert payment record

    $sql = "INSERT INTO payments
            (reservation_id, payment_method, payment_status, amount)
            VALUES (:reservation, :method, 'pending', :amount)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':reservation' => $reservationId,
        ':method' => $paymentMethod,
        ':amount' => $totalPrice
    ]);

// 8. Prepare confirmation information

$_SESSION['booking_confirmation'] = [
    'booking_number' => $bookingNumber,
    'car' => $car['brand'] . ' ' . $car['model'],
    'category' => $car['category_name'],
    'pickup_branch' => $_POST['pickupbranch'],
    'dropoff_branch' => $_POST['dropoffbranch'],
    'pickup' => $pickup,
    'dropoff' => $dropoff,
    'total' => $totalPrice,
    'payment_status' => "pending"];

    $sql = "SELECT * FROM reservations WHERE booking_number = :bid";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':bid' => $bookingNumber]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Car Cave - Booking Confirmation</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
    <?php include("header.php"); ?>
    <main>        
        <section>
            <h2>Booking Confirmed!</h2>

            <p>Your reservation has been successfully submitted.</p>

            <p>Booking Number: <?php echo $booking['booking_number']; ?> </p>

            <p>Payment Status: <?php echo $booking['status']; ?></p>
        </section>

        <section>
            <h2>Booking Summary</h2>

            <ul>
                <li>Car: <?php echo $car['brand'].' '.$car['model'];?></li>
                <li>Pick-up: <?php echo $pickup;?></li>
                <li>Drop-off: <?php echo $dropoff;?></li>
                <li>Total: $<?php echo $totalPrice;?></li>
            </ul>
        </section>

        <section>
            <p>Would you like to view your <a href="reservations.php">reservations</a> or return to <a href="index.php">home</a>?</p>
        </section>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>