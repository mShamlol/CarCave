<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "admin") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    $sql = "SELECT * FROM customers ORDER BY first_name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(isset($_GET["Search"])){
        $sql = "SELECT * FROM customers WHERE first_name LIKE :search
                                        OR last_name LIKE :search
                                        OR email LIKE :search 
                                        ORDER BY first_name ASC";
        $stmt = $pdo->prepare($sql);
        $search = '%'.$_GET['search'].'%';
        $stmt->execute([':search' => $search]);
        $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Manage Customers</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
<?php include("staff-header.php"); ?>
<main>

    <h2>Manage Customers</h2>

    <section>
        <h3>Search Customers</h3>

        <form action="manage-customers.php" method="get">
            <label for="search">Search:</label>
            <input type="text" id="search" name="search" placeholder="Name or email">
            <input type="submit" value="Search" name="Search">
        </form>
    </section>
    <br>
    <section>
        <h3>Customer List</h3>

        <table border="1">

            <tr>
                <th>Customer ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
            <?php foreach($customers as $customer){ ?>
            <tr>
                <td><?php echo $customer['customer_id']; ?></td>
                <td><?php echo $customer['first_name']. " " . $customer['last_name']; ?></td>
                <td><?php echo $customer['email']; ?></td>
                <td><?php echo $customer['phone']; ?></td>
                <td> 
                    <a href="edit-customers.php?id=<?php echo (int)$customer['customer_id']; ?>">Edit</a> |
                    <a href="delete-customers.php?id=<?php echo (int)$customer['customer_id']; ?>"
                    onclick="return confirm('Are you sure you want to delete this customer?');">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </section>
</main>
<footer><p>&copy; 2026 Car Cave. All Rights Reserved.</p></footer>
</body>
</html>
