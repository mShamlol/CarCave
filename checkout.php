<?php session_start(); 
    if (!isset($_SESSION["customer_id"])) {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("database.php");
    $pdo = connect();

    $pbranch = $_POST["pickupbranch"];
    $dbranch = $_POST["dropoffbranch"];
    $pickup = $_POST["pickupDate"] . " " . $_POST["pickupTime"];
    $dropoff = $_POST["dropoffDate"] . " " . $_POST["dropoffTime"];


    $pickupDT = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $pickup);
    $dropoffDT = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $dropoff);

    if ($dropoffDT <= $pickupDT) {
        header("Location: cars.php");
        exit("Drop-off must be later than pick-up.");
    }

    if ($pickupDT < new DateTimeImmutable()) {
        header("Location: cars.php");
        exit("Pick-up date cannot be in the past.");
    }

    $sql = "SELECT * FROM branches WHERE branch_id = :bid";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':bid' => $_POST['pickupbranch']]);
    $pbranch = $stmt->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT * FROM branches WHERE branch_id = :bid";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':bid' => $_POST['dropoffbranch']]);
    $dbranch = $stmt->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT cars.*, categories.category_name
                    FROM cars
                    JOIN categories
                    ON cars.category_id = categories.category_id 
                    WHERE cars.car_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_POST['id']]);
    $car = $stmt->fetch(PDO::FETCH_ASSOC);

    $pickup = strtotime($_POST['pickupDate'] . ' ' . $_POST['pickupTime']);
    $dropoff = strtotime($_POST['dropoffDate'] . ' ' . $_POST['dropoffTime']);
    $totalDays = ceil(($dropoff - $pickup) / 86400);
    $basePrice = $car['price_per_day'] * $totalDays;
    $totalPrice = $basePrice;
    if (isset($_POST['additionalDriver'])) {
        $totalPrice += 650;
    }
    if (isset($_POST['childSeat'])) {
        $totalPrice += 50;
    }

    if (!$car) {
        exit("Car not found.");
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Car Cave - Booking Details</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>

<body>

   <?php include("header.php"); ?>
    <main>

    <h2>Checkout & Payment</h2>

    <!-- Booking Summary -->
    <section>

        <h3>Booking Summary</h3>

        <ul>
            <li>Car: <?php echo $car['brand'] . ' ' . $car['model'];?></li>
            <li>Category: <?php echo $car['category_name'];?></li>
            <li>Pick-up: <?php echo $pbranch['branch_name'];?></li>
            <li>Drop-off: <?php echo $dbranch['branch_name'];?></li>
            <li>Pick-up: <?php echo $_POST['pickupDate']." ".$_POST['pickupTime'];?></li>
            <li>Drop-off: <?php echo $_POST['dropoffDate']." ".$_POST['dropoffTime'];?></li>
        </ul>

    </section>


    <!-- Price Summary -->
    <section>

        <h3>Price Summary</h3>

        <table border="1">

            <tr>
                <th>Item</th>
                <th>Price</th>
            </tr>

            <tr>
                <td>Car Rental</td>
                <td><?php echo $basePrice;?></td>
            </tr>
        <?php if (isset($_POST['additionalDriver'])) {?>
            <tr>
                <td>Additional Driver</td>
                <td>$650</td>
            </tr>
        <?php }?>
        <?php if (isset($_POST['childSeat'])) {?>
            <tr>
                <td>Child Seat</td>
                <td>$50</td>
            </tr>
        <?php }?>
            <tr>
                <th>Total</th>
                <th><?php echo $totalPrice;?></th>
            </tr>

        </table>

    </section>


    <!-- Payment -->
    <section>

        <h3>Payment Information</h3>

        <form action="confirmation.php" method="post">
            <label for="paymentMethod">Payment Method: </label>
            <select id="paymentMethod" name="paymentMethod" required>
                <option value="card">Credit/Debit Card</option>
                <option value="cash">Cash on Delivery</option>
            </select>
            <br><br>
            <label for="cardName">Cardholder Name: </label>
            <input type="text" id="cardName" name="cardName">
            <br><br>
            <label for="cardNumber">Card Number: </label>
            <input type="text" id="cardNumber" name="cardNumber">
            <br><br>
            <label for="expiryDate">Expiry Date: </label>
            <input type="month" id="expiryDate" name="expiryDate">
            <br><br>
            <label for="cvv">CVV: </label>
            <input type="password" id="cvv" name="cvv">
            <br><br>
            <input type="hidden" name="id" value="<?php echo $car['car_id']; ?>">

            <input type="hidden" name="pickupbranch" value="<?php echo $pbranch['branch_id']; ?>">
            <input type="hidden" name="dropoffbranch" value="<?php echo $dbranch['branch_id']; ?>">

            <input type="hidden" name="pickupDate" value="<?php echo $_POST['pickupDate']; ?>">
            <input type="hidden" name="pickupTime" value="<?php echo $_POST['pickupTime']; ?>">

            <input type="hidden" name="dropoffDate" value="<?php echo $_POST['dropoffDate']; ?>">
            <input type="hidden" name="dropoffTime" value="<?php echo $_POST['dropoffTime']; ?>">

            <input type="hidden" name="licenseNumber" value="<?php echo $_POST['licenseNumber']; ?>">
            <input type="hidden" name="licenseExpiry" value="<?php echo $_POST['licenseExpiry']; ?>">

            <input type="hidden" name="price" value="<?php echo $totalPrice; ?>">

            <input type="hidden" name="additionalDriver"
                value="<?php echo isset($_POST['additionalDriver']) ? 'yes' : 'no'; ?>">

            <input type="hidden" name="childSeat"
                value="<?php echo isset($_POST['childSeat']) ? 'yes' : 'no'; ?>">

            <input type="hidden" name="specialRequests" value="<?php echo $_POST['specialRequests'];?>">
            <button type="submit">Confirm and Pay</button>

        </form>

    </section>

</main>
    <?php include("footer.php"); ?>

</body>

</html>