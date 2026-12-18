<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "employee") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    $sql = "SELECT * FROM inquiries WHERE inquiry_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_GET["id"]]);
    $inquiry = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$inquiry) {
        exit("Inquiry not found.");
    }

    if(isset($_POST["respond"])){
        $sql = "UPDATE inquiries
        SET response = :response, status = 'resolved', handled_by = :admin, responded_at = NOW()
        WHERE inquiry_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':response' => $_POST["response"],
            ':admin' => $_SESSION["admin_id"],
            ':id' => $_GET["id"]
        ]);
        header("Location: manage-inquiries.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Inquiry Details</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
<?php include("staff-header.php"); ?>
<main>

    <h2>Inquiry Details</h2>

    <section>
        <h3>Customer Message</h3>

        <p>Name: <?php echo $inquiry['name']; ?></p>
        <p>Email: <?php echo $inquiry['email']; ?></p>
        <p>Phone: <?php echo $inquiry['phone'] ?: '-'; ?></p>
        <p>Subject: <?php echo $inquiry['subject']; ?></p>
        <p>Rating: <?php echo $inquiry['rating'] ?? '-'; ?></p>
        <p>Booking Number: <?php echo $inquiry['booking_number'] ?: '-'; ?></p>
        <p>Date: <?php echo $inquiry['created_at']; ?></p>
        <p>Status: <?php echo $inquiry['status']; ?></p>
        <p>Message: <?php echo $inquiry['message'] ?: '-'; ?></p>
    </section>

    <section>
        <h3>Response</h3>

        <form action="view-inquiry.php?id=<?php echo (int)$inquiry['inquiry_id']; ?>" method="POST">
            <label for="response">Your response:</label>
            <br>
            <textarea id="response" name="response" rows="6" cols="40" required><?php echo $inquiry['response']; ?></textarea>
            <br><br>
            <button type="submit" name="respond" value="1">Send Response & Mark Resolved</button>
            <a href="manage-inquiries.php">Back</a>
        </form>
    </section>
</main>
<footer><p>&copy; 2026 Car Cave. All Rights Reserved.</p></footer>
</body>
</html>
