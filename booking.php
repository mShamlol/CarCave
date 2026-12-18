<?php session_start(); 
    if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
    }
?>
<?php
    include("database.php");
    $pdo = connect();

    $sql = "SELECT * FROM branches WHERE branch_id = :bid";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':bid' => $_GET['pickupbranch']]);
    $pbranch = $stmt->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT * FROM branches WHERE branch_id = :bid";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':bid' => $_GET['dropoffbranch']]);
    $dbranch = $stmt->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT cars.*, categories.category_name
                    FROM cars
                    JOIN categories
                    ON cars.category_id = categories.category_id 
                    WHERE cars.car_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_GET['id']]);
    $car = $stmt->fetch(PDO::FETCH_ASSOC);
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

        <section>

            <h2>Booking Details</h2>

            <p>
                Complete the information below to reserve your vehicle.
            </p>

        </section>


        <!-- Selected Car -->
        <section>

            <h2>Selected Car</h2>

            <h3><?php echo $car['brand'] . ' ' . $car['model'];?></h3>

            <p>Category: <?php echo $car['category_name'];?></p>
            <p>Transmission: <?php echo $car['transmission'];?></p>
            <p>Seats: <?php echo $car['seats'];?></p>
            <p>Price: $<?php echo $car['price_per_day'];?> per day</p>

        </section>

        <section>
            <h2>Rental Information</h2>

            <p>Pick-up location: <?php echo $pbranch['branch_name'];?></p>
            <p>Drop-off location: <?php echo $dbranch['branch_name'];?></p>
            <hr>
            <p>Pick-up: <?php echo $_GET['pickupDate']." ".$_GET['pickupTime'];?></p>
            <p>Drop-off: <?php echo $_GET['dropoffDate']." ".$_GET['dropoffTime'];?></p><br>
            <a href="cars.php">Modify</a>
        </section>

            <section>
                <form method ="post" action="checkout.php">

                <h2>Driver Information</h2>

                <label for="licenseNumber">Driver's License Number: </label>

                <input type="text" id="licenseNumber" name="licenseNumber" required>
                <br><br>
                <label for="licenseExpiry"> License Expiry Date: </label>
                <input type="date" id="licenseExpiry" name="licenseExpiry" required>
            </section>


            <!-- Additional Services -->
            <section>

                <h2>Additional Services</h2>

                <label>
                    <input type="checkbox" name="additionalDriver" value="yes">
                    Additional Driver + $650
                </label>
                <br><br>
                <label>
                    <input type="checkbox" name="childSeat" value="yes">
                    Child Seat + $50
                </label>
            </section>


            <!-- Special Requests -->
            <section>

                <h2>Special Requests</h2>

                <label for="specialRequests">
                    Additional Requests:
                </label>
                <br>
                <textarea
                    id="specialRequests"
                    name="specialRequests"
                    rows="5"
                    cols="40"
                    placeholder="Enter any special requests..."></textarea>
            </section>


            <!-- Continue -->
            <section>

                <a href="cars.php">Back to Cars</a>

                <br><br>

                <button type="submit" name="checkout" value="1"> Continue to Checkout </button>

            </section>

            <input type="hidden" name="id" value="<?php echo $car['car_id']; ?>">

            <input type="hidden" name="pickupbranch" value="<?php echo $pbranch['branch_id']; ?>">
            <input type="hidden" name="dropoffbranch" value="<?php echo $dbranch['branch_id']; ?>">

            <input type="hidden" name="pickupDate" value="<?php echo htmlspecialchars($_GET['pickupDate']); ?>">
            <input type="hidden" name="pickupTime" value="<?php echo htmlspecialchars($_GET['pickupTime']); ?>">

            <input type="hidden" name="dropoffDate" value="<?php echo htmlspecialchars($_GET['dropoffDate']); ?>">
            <input type="hidden" name="dropoffTime" value="<?php echo htmlspecialchars($_GET['dropoffTime']); ?>">
        </form>

    </main>


   <?php include("footer.php"); ?>

</body>

</html>