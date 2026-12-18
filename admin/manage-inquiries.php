<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "employee") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    $sql = "SELECT * FROM inquiries ORDER BY status ASC, created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Manage Inquiries</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
<?php include("staff-header.php"); ?>
<main>

    <h2>Customer Inquiries & Feedback</h2>

    <section>
        <h3>All Inquiries</h3>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Name</th>
                <th>Subject</th>
                <th>Rating</th>
                <th>Booking Number</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach($inquiries as $inquiry){ ?>
            <tr>
                <td><?php echo $inquiry['inquiry_id']; ?></td>
                <td><?php echo $inquiry['created_at']; ?></td>
                <td><?php echo $inquiry['name']; ?></td>
                <td><?php echo $inquiry['subject']; ?></td>
                <td><?php echo $inquiry['rating'] ?? '-'; ?></td>
                <td><?php echo $inquiry['booking_number'] ?: '-'; ?></td>
                <td><?php echo $inquiry['status']; ?></td>
                <td>
                    <a href="view-inquiry.php?id=<?php echo (int)$inquiry['inquiry_id']; ?>">View & Respond</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </section>
</main>
<footer><p>&copy; 2026 Car Cave. All Rights Reserved.</p></footer>
</body>
</html>
