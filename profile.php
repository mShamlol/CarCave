<?php session_start(); 
    if (!isset($_SESSION["customer_id"])) {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("database.php");
    $pdo = connect();

    $sql = "SELECT * from customers WHERE customer_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_SESSION["customer_id"]]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$customer) {
    exit("Customer not found.");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - My Profile</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
    <?php include("header.php"); ?>
    <main>

        <h2>My Profile</h2>

        <section>
            <h3>Personal Information</h3>

            <p><b>First Name:</b> <?php echo $customer['first_name'];?></p>
            <p><b>Last Name:</b> <?php echo $customer['last_name'];?></p>
            <p><b>Date of Birth:</b> <?php echo $customer['date_of_birth'];?></p>
        </section>


        <section>
            <h3>Contact Information</h3>

            <p><b>Phone Number:</b> <?php echo $customer['phone'];?></p>
            <p><b>Email:</b> <?php echo $customer['email'];?></p>
            <p><b>Address:</b> <?php echo $customer['address'];?></p>
        </section>


        <section>
            <h3>Account Management</h3>
            <a href="edit-profile.php">Edit Profile</a>
            <br><br>
            <a href="reservations.php">View My Reservations</a>
        </section>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>