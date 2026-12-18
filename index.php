<?php 
    include("database.php");
    session_start();
    $pdo = connect();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Cave - Home</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <h1>Welcome to CAR CAVE</h1>
        <?php if (!isset($_SESSION['customer_id'])): ?>

        <nav>
            <a href="index.php">Home</a>
            <a href="cars.php">Cars</a>
            <a href="about.html">About Us</a>
            <a href="contact.php">Contact Us</a>
            <a href="login.php">Login</a>
            <a href="signup.php">Sign Up</a>
        </nav>

    <?php else: ?>

        <nav>
            <a href="index.php">Home</a>
            <a href="cars.php">Cars</a>
            <a href="about.html">About Us</a>
            <a href="contact.php">Contact Us</a>
            <a href="dashboard.php">My Account</a>
            <a href="logout.php">Logout</a>
        </nav>

    <?php endif; ?>
        <a href="cars.php" class="nav-button">Book Now</a>
    </header>
    <main>
        <section class="hero">
            <div>
            <h1>Find Your <br>Perfect Ride</h1>

            <p>
                Choose the car that fits your journey
                and book it with ease.
            </p>
            </div>

            <div class="image">
                <img
                    src="blackbmw.png"
                    alt="Luxury car ready for your next journey"
                >
                <div class="image-label">
                    <span>YOUR NEXT RIDE</span>
                    <strong>Drive in style.</strong>
                </div>
            </div>
            

            <a href="cars.php">Browse Available Cars</a>
        </section>

        <?php
            $stmt = $pdo->query("SELECT * FROM categories");
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);    
        ?>

        <section>
            <h2>Explore Our Fleet</h2>
        <article>
            <?php foreach ($categories as $category): ?>

                <div>
                    <h3>
                        <?php echo $category['category_name'];?>
                    </h3>

                    <a href="cars.php?category=<?php echo $category['category_id']; ?>">
                        Browse Cars
                    </a>
                </div>

            <?php endforeach; ?>
            </article>
        </section>

        <?php
            $sql = "SELECT car_id, brand, model, price_per_day,
                    image_path, transmission
                FROM cars
                WHERE status = 'available'
                ORDER BY car_id ASC
                LIMIT 3";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <section>
            <h2>Featured Cars</h2>

            <div class="car-container">

                <?php foreach ($cars as $car): ?>

                    <div class="featured-card">

                        <img
                            src="<?php echo $car['image_path'];?>"
                            alt="<?php echo $car['brand'] . ' ' . $car['model'];?>"
                        >

                        <h3> <?php echo $car['brand'] . ' ' . $car['model'];?> </h3>

                        <p>Transmission: <?php echo $car['transmission']; ?> </p>

                        <p>  $<?php echo $car['price_per_day']; ?> / day </p>

                        <a href="cars.php" class="nav-button">Book Now</a>
                    </div>

                <?php endforeach; ?>

            </div>
        </section>


        <section>
            <h2>Why Choose Car Cave?</h2>
            <ul>
            <li><strong>Wide Selection:</strong> Choose from economic,
                premium, super, and other vehicle categories.</li>
            <li><strong>Easy Booking:</strong> Browse available cars
                and submit your reservation online.</li>
            <li><strong>Flexible Options:</strong> Find vehicles for
                different travel needs and budgets.</li>
            <li><strong>Door Delivery:</strong> Request vehicle delivery
                to your chosen location where the service is available.</li>
            <li><strong>Customer Support:</strong> Contact our team
                for assistance with bookings and rental inquiries.</li>
            </ul>
        </section>


        <section>
            <h2>About Car Cave</h2>

            <p>
                Car Cave makes car rental simple,
                convenient and personalized.
            </p>

            <a href="about.html">Learn More</a>
        </section>
        </main>
    <?php include("footer.php"); ?>
</body>
</html>