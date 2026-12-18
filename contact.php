<?php session_start();
    include("database.php");
    $pdo = connect();

    $success = "";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $sql = "INSERT INTO inquiries (customer_id, name, email, phone, subject, booking_number, message)
        VALUES (:customer, :name, :email, :phone, :subject, :booking, :message)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':customer' => $_SESSION['customer_id'] ?? null,
            ':name' => $_POST['name'],
            ':email' => $_POST['email'],
            ':phone' => $_POST['phone'],
            ':subject' => $_POST['subject'],
            ':booking' => $_POST['booking_number'],
            ':message' => $_POST['message']
        ]);
        $success = "Thanks for contacting us, we will respond soon!";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Car Cave</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
    <?php include("header.php"); ?>
    <main>
        <h2>Contact Us</h2>

        <p>
            Have a question about a vehicle, reservation, or our services?
            Send us a message and we will be happy to assist you.
        </p>

        <section>
            <h3>Get in Touch</h3>

            <p><strong>Email:</strong>
                <a href="mailto:support@carcave.example">
                    support@carcave.example
                </a>
            </p>

            <p><strong>Phone:</strong> +20 100 000 0000</p>

            <p><strong>Business Hours:</strong>
                Sunday - Thursday, 9:00 AM - 5:00 PM
            </p>

            <p>
                For questions about an existing reservation, please
                include your booking number in your message.
            </p>
        </section>

        <section>
            <h3>Send Us a Message</h3>

            <form action="" method="post">

                <p>
                    <label for="name">Full Name:</label><br>
                    <input type="text" id="name" name="name"
                           required>
                </p>

                <p>
                    <label for="email">Email Address:</label><br>
                    <input type="email" id="email" name="email"
                           required>
                </p>

                <p>
                    <label for="phone">Phone Number (Optional):</label><br>
                    <input type="tel" id="phone" name="phone">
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
                    <label for="booking-number">
                        Booking Number (Optional):
                    </label><br>
                    <input type="text" id="booking-number"
                           name="booking_number">
                </p>

                <p>
                    <label for="message">Your Message:</label><br>
                    <textarea id="message" name="message"
                              rows="6" cols="40" required></textarea>
                </p>

                <button type="submit">Send Message</button>
                <?php if (!empty($success)): ?>
                <p><?php echo $success; ?></p>
                <?php endif; ?>
            </form>
        </section>
        <p>
            <a href="cars.php">Browse Cars</a> |
            <a href="reservations.php">My Reservations</a>
        </p>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>