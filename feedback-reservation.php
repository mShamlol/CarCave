<?php session_start(); 
    if (!isset($_SESSION["customer_id"])) {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("database.php");
    $pdo = connect();

    $sql = "SELECT * from reservations WHERE reservation_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_GET["id"]]);
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$reservation) {
        exit("Reservation not found.");
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $sql = "INSERT INTO inquiries (customer_id, name, email, subject, rating, booking_number, message)
        VALUES (:customer, :name, :email, :subject, :rating, :booking, :message)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':customer' => $_SESSION['customer_id'],
            ':name' => $_SESSION['name'],
            ':email' => $_SESSION['email'],
            ':subject' => $_POST['subject'],
            ':rating' => $_POST['rating'],
            ':booking' => $reservation['booking_number'],
            ':message' => $_POST['message']
        ]);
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
        <h2>Reservation feedback</h2>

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
                    <h3>Reservation details</h3>

                    <p>Booking Number: <?php echo $reservation['booking_number']?></p>
                    <p>Car: <?php echo $car['brand'] . ' ' . $car['model'];?></p>
                    <p>Pick-up: <?php echo $pbranch['branch_name']?></p>
                    <p>Drop-off: <?php echo $dbranch['branch_name']?></p>
                    <p>Pick-up: <?php echo $reservation['pickup_datetime']?></p>
                    <p>Drop-off: <?php echo $reservation['dropoff_datetime']?></p>
                    <p>Status: <?php echo $reservation['status']?></p>
                    <p>Total: $<?php echo $reservation['total_price']?></p>
                    <?php if($reservation['status'] == "pending" || $reservation['status'] == "confirmed"){ ?>
                    <p><a href="cancel-reservation.php?id=<?php echo (int)$reservation['reservation_id']; ?>"
                    onclick="return confirm('Are you sure you want to cancel this reservation?');">Cancel reservation</a></p>
                    <?php } ?>
                </section>
                <section>
                    <form action="" method="post">

                <p>
                    <label for="rating">Rating:</label><br>
                    <select id="rating" name="rating" required>
                        <option value="">Select a rating</option>
                        <option value="1">1 - Poor</option>
                        <option value="2">2 - Fair</option>
                        <option value="3">3 - Good</option>
                        <option value="4">4 - Very Good</option>
                        <option value="5">5 - Excellent</option>
                    </select>
                </p>
               
                <p>
                    <label for="subject">Subject:</label><br>
                    <select id="subject" name="subject" required>
                        <option value="">Select a subject</option>
                        <option value="general">General Inquiry</option>
                        <option value="reservation">Reservation Inquiry</option>
                        <option value="payment">Payment Issue</option>
                        <option value="delivery">Delivery Inquiry</option>
                        <option value="complaint">Complaint</option>
                        <option value="other">Other</option>
                    </select>
                </p>

                <p>
                    <label for="message">Details (optional): </label><br>
                    <textarea id="message" name="message"
                              rows="6" cols="40" ></textarea>
                </p>

                <button type="submit">Send Message</button>
                </form>
                <?php 
                    if($_SERVER["REQUEST_METHOD"] == "POST"){
                        echo "<p> Thanks for your feedback we will respond soon! </p>";
                    }
                ?>
                </section>

    </main>
    <?php include("footer.php"); ?>
</body>
</html>