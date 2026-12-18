<?php session_start(); 
    include("database.php");
    $pdo = connect();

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
<title>Car Cave - car details</title>
<link rel="stylesheet" href="style.css">
<link rel="icon" type="image/png" href="logo.png">
</head>
<body>
<?php include("header.php"); ?>
<main>
<section>
        <h2><?php echo $car['brand'] . ' ' . $car['model'];?></h2>

        <p><?php echo $car['category_name'];?></p>
        <p>Price: $<?php echo $car['price_per_day'];?> per day</p>
</section>
    <section>

        <h2>Vehicle Image</h2>

        <img    src="<?php echo $car['image_path'];?>"
                alt="<?php echo $car['brand'] . ' ' . $car['model'];?>">
    </section>
        <section>

        <h2>Vehicle Specifications</h2>

        <p>Brand: <?php echo $car['brand'];?></p>
        <p>Model: <?php echo $car['model'];?></p>
        <p>Category: <?php echo $car['category_name'];?></p>
        <p>Transmission: <?php echo $car['transmission'];?></p>
        <p>Fuel Type: <?php echo $car['fuel_type'];?></p>
        <p>Seats: <?php echo $car['seats'];?></p>

    </section>
    <section>
        <h2>Description</h2>

        <p><?php echo $car['description'];?></p>

    </section>
        <section>

        <h2>Features</h2>

        <ul>
            <li>Air Conditioning</li>
            <li>Bluetooth</li>
            <li>GPS Navigation</li>
            <li>Parking Sensors</li>
            <li>Leather Interior</li>
            <li>USB Connectivity</li>
        </ul>

    </section>
        <section>

        <h2>Rental Information</h2>
        <p>
            Customers must provide a valid driver's license
            and identification when renting a vehicle.
        </p>
    </section>
    <section>

        <a href="booking.php?<?php echo http_build_query([
                'id' => $_GET['id'],
                'pickupbranch' => $_GET['pickupbranch'],
                'dropoffbranch' => $_GET['dropoffbranch'],
                'pickupDate' => $_GET['pickupDate'],
                'pickupTime' => $_GET['pickupTime'],
                'dropoffDate' => $_GET['dropoffDate'],
                'dropoffTime' => $_GET['dropoffTime']]); ?>">Book This Car</a>

        <br><br>

        <a href="cars.php">Back to Available Cars</a>

    </section>
    </main>
<?php include("footer.php"); ?>
</body>
</html>