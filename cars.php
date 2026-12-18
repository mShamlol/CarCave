<?php session_start();
    include("database.php");
    $pdo = connect();
?>
<?php
    if(isset($_GET["search"])){
        $pbranch = $_GET["pickupbranch"];
        $dbranch = $_GET["dropoffbranch"];
        $pickup = $_GET["pickupDate"] . " " . $_GET["pickupTime"];
        $dropoff = $_GET["dropoffDate"] . " " . $_GET["dropoffTime"];


        $pickupDT = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $pickup);
        $dropoffDT = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $dropoff);

        if ($dropoffDT <= $pickupDT) {
            $error = "Drop-off must be later than pick-up.";
        }elseif ($pickupDT < new DateTimeImmutable()) {
            $error = "Pick-up date cannot be in the past.";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Car Cave - Browse Cars</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
   <?php include("header.php"); ?>
    <main>
        <section>

            <h2>Browse Available Cars</h2>

            <p>
                Search for the perfect car by selecting your
                rental location, dates, and times.
            </p>

        </section>

    <?php if (!empty($error)): ?>
        <section class="error">
                <p><?php echo $error; ?></p>
        </section>
    <?php endif; ?>

        <!-- Rental Search Form -->
        <section>

            <h2>Find a Car</h2>

            <form action="cars.php" method="get">

                <!-- Pick-up Location -->
                <label for="pickupbranch">
                    Pick-up branch:
                </label>

                <select
                    id="pickupbranch"
                    name="pickupbranch"
                    required
                >
                <option value="1">Cairo</option>
                <option value="2">Alexandria</option>
                <option value="3">Giza</option>
                </select>
                <br><br>


                <label for="dropoffbranch">
                    Drop-off branch:
                </label>

                <select
                    id="dropoffbranch"
                    name="dropoffbranch"
                    required
                >
                <option value="1">Cairo</option>
                <option value="2">Alexandria</option>
                <option value="3">Giza</option>
                </select>

                <br><br>


                <!-- Pick-up Date -->
                <label for="pickupDate">
                    Pick-up date:
                </label>

                <input
                    type="date"
                    id="pickupDate"
                    name="pickupDate"
                    min="<?php echo date('Y-m-d'); ?>"
                    required
                >

                <br><br>


                <!-- Drop-off Date -->
                <label for="dropoffDate">
                    Drop-off date:
                </label>

                <input
                    type="date"
                    id="dropoffDate"
                    name="dropoffDate"
                    required
                >

                <br><br>


                <!-- Pick-up Time -->
                <label for="pickupTime">
                    Pick-up time:
                </label>

                <input
                    type="time"
                    id="pickupTime"
                    name="pickupTime"
                    required
                >

                <br><br>


                <!-- Drop-off Time -->
                <label for="dropoffTime">
                    Drop-off time:
                </label>

                <input
                    type="time"
                    id="dropoffTime"
                    name="dropoffTime"
                    required
                >

                <br><br>


                <!-- Search Button -->
                <button type="submit" value="1" name="search">
                    Search Cars
                </button>

            </form>

        </section>

        <?php if(empty($error)){ ?> 

        <?php if (isset($_GET["search"])):?>

            <?php
            $sql = "SELECT cars.*, categories.category_name
                            FROM cars
                            JOIN categories
                            ON cars.category_id = categories.category_id
                            WHERE cars.status = 'available'
                            AND NOT EXISTS (
                                SELECT 1
                                FROM reservations
                                WHERE reservations.car_id = cars.car_id
                                AND reservations.status IN ('pending', 'confirmed')
                                AND reservations.pickup_datetime < :dropoff
                                AND reservations.dropoff_datetime > :pickup
                            )
                            ORDER BY cars.price_per_day ASC";

                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        ':pickup' => $pickup,
                        ':dropoff' => $dropoff]);

            $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $pickup2 = strtotime($_GET['pickupDate'] . ' ' . $_GET['pickupTime']);
            $dropoff2 = strtotime($_GET['dropoffDate'] . ' ' . $_GET['dropoffTime']);
            $totalDays = ceil(($dropoff2 - $pickup2) / 86400);?> 

        <!-- Available Cars -->
        <section class="cars-grid">

            <h2>Available Cars</h2>

            <?php if (empty($cars)):?>

            <p>No cars are available for your selected dates.</p>

            <?php else: ?>

            <?php foreach ($cars as $car){ 
                $basePrice = $car['price_per_day'] * $totalDays;?>
            <article class="car-card">
                <div class="car-info">

                    <h3><?php echo $car['brand'] . ' ' . $car['model'];?></h3>

                    <p>Category: <?php echo $car['category_name'];?></p>
                    <p>Transmission: <?php echo $car['transmission'];?></p>
                    <p>Seats: <?php echo $car['seats'];?></p>
                    <p>Fuel Type: <?php echo $car['fuel_type'];?></p>
                    <p>Price: $<?php echo $car['price_per_day'];?> per day</p>
                    <p>Duration of days picked: <?php echo $totalDays;?></p>
                    <p>Base cost: $<?php echo $basePrice;?> </p>

                    <a href="car-details.php?<?php echo http_build_query([
                            'id' => $car['car_id'],
                            'pickupbranch' => $pbranch,
                            'dropoffbranch' => $dbranch,
                            'pickupDate' => $_GET['pickupDate'],
                            'pickupTime' => $_GET['pickupTime'],
                            'dropoffDate' => $_GET['dropoffDate'],
                            'dropoffTime' => $_GET['dropoffTime']]);?>">View Details</a>

                </div>

                <img    src="<?php echo $car['image_path'];?>"
                        alt="<?php echo $car['brand'] . ' ' . $car['model'];?>">
            </article>
        <?php } ?>
        <?php endif; ?>
        </section>
        <?php endif; ?>
        <?php } ?>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>