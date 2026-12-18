<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "employee") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    $sql = "SELECT * FROM cars ORDER BY car_id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(isset($_GET["Search"])){
        $sql = "SELECT * FROM cars 
            WHERE car_id LIKE :search or brand LIKE :search or model LIKE :search 
            ORDER BY car_id ASC";
        $stmt = $pdo->prepare($sql);
        $search = '%'.$_GET['carsearch'].'%';
        $stmt->execute([':search' => $search]);
        $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $brand = $_POST["brand"];
        $model = $_POST["model"];
        $category = $_POST["category"];
        $price = $_POST["price"];
        $transmission = $_POST["transmission"];
        $fuel = $_POST["fuel"];
        $seats = $_POST["seats"];
        $sql = "INSERT INTO cars (brand, model, category_id, price_per_day, transmission, fuel_type, seats)
        VALUES (:brand, :model, :category, :price, :transmission, :fuel, :seats)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':brand' => $brand,
            ':model' => $model,
            ':category' => $category,
            ':price' => $price,
            ':transmission' => $transmission,
            ':fuel' => $fuel,
            ':seats' => $seats
        ]);
        header("Location: manage-cars.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Manage Cars</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>

<body>
    
<?php include("staff-header.php"); ?>

<main>

    <h2>Manage Cars</h2>

    <section>
        <h3>Search cars</h3>

        <form action="manage-cars.php" method="get">
            <label for="carsearch">Name or ID:</label>
            <input type="text" id="carsearch" name="carsearch">
            <input type="submit" value="Search" name="Search">
        </form>
    </section>
    <br>
    <section>
        <h3>Current Fleet</h3>

        <table border="1">
            <tr>
                <th>Car ID</th>
                <th>Car</th>
                <th>Price/Day</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach($cars as $car){ ?>
            <tr>
                <td><?php echo $car['car_id']; ?></td>
                <td><?php echo $car['brand'] . ' ' . $car['model'];?></td>
                <td>$<?php echo $car['price_per_day']; ?></td>
                <td><?php echo $car['status']; ?></td>
                <td>
                    <a href="edit-cars.php?id=<?php echo (int)$car['car_id']; ?>">Edit</a> |
                    <a href="deactivate-cars.php?id=<?php echo (int)$car['car_id']; ?>"
                    onclick="return confirm('Are you sure you want to deactivate this car?');">deactivate</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </section>
    <hr>
    <section>
        <h3>Add New Car</h3>

        <form action="manage-cars.php" method="POST">

            <label for="brand">Brand:</label>
            <input type="text" id="brand" name="brand" required>
            <br><br>

            <label for="model">Model:</label>
            <input type="text" id="model" name="model" required>
            <br><br>

            <label for="category">Category:</label>

            <select id="category" name="category" required>
                <option value="">Select Category</option>
                <option value="1">Super Cars</option>
                <option value="2">Premium Cars</option>
                <option value="3">Economic Cars</option>
                <option value="4">SUVs & Crossovers</option>
                <option value="5">Minivans</option>
                <option value="6">Mini Cars</option>
                <option value="7">Accessible Cars</option>
            </select>

            <br><br>

            <label for="price">Price Per Day:</label>
            <input type="number" id="price" name="price" required>
            <br><br>

            <label for="transmission">Transmission:</label>

            <select id="transmission" name="transmission">
                <option value="automatic">Automatic</option>
                <option value="manual">Manual</option>
            </select>

            <br><br>

            <label for="fuel">Fuel Type:</label>

            <select id="fuel" name="fuel">
                <option value="petrol">Petrol</option>
                <option value="diesel">Diesel</option>
                <option value="electric">Electric</option>
                <option value="hybrid">Hybrid</option>
            </select>

            <br><br>

            <label for="seats">Number of Seats:</label>
            <input type="number" id="seats" name="seats" required>
            <br><br>

            <input type="submit" value="Add Car">

        </form>
    </section>
</main>
<footer>
    <p>&copy; 2026 Car Cave. All Rights Reserved.</p>
</footer>
</body>
</html>