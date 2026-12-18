<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "employee") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $brand = $_POST["brand"];
        $model = $_POST["model"];
        $category = $_POST["category"];
        $price = $_POST["price"];
        $transmission = $_POST["transmission"];
        $fuel = $_POST["fuel"];
        $seats = $_POST["seats"];
        $sql = "UPDATE cars 
        SET brand = :brand, model =  :model, category_id = :category, price_per_day = :price, transmission =  :transmission, fuel_type =  :fuel, seats =  :seats 
        where car_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':brand' => $brand,
            ':model' => $model,
            ':category' => $category,
            ':price' => $price,
            ':transmission' => $transmission,
            ':fuel' => $fuel,
            ':seats' => $seats,
            ':id' => $_POST["car_id"]
        ]);
        header("Location: manage-cars.php");
        exit();
    }

    $sql = "SELECT * FROM cars where car_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_GET['id']]);
    $car = $stmt->fetch(PDO::FETCH_ASSOC);   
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
    <h2>Edit Cars</h2>
    <section>
        <h3>Edit Car</h3>

        <form action="edit-cars.php" method="POST">

            <label for="brand">Brand:</label>
            <input type="text" id="brand" name="brand" value="<?php echo $car['brand'];?>" required>
            <br><br>

            <label for="model">Model:</label>
            <input type="text" id="model" name="model" value="<?php echo $car['model'];?>" required>
            <br><br>

            <label for="category">Category:</label>

            <select id="category" name="category" value="<?php echo $car['category_id'];?>" required>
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
            <input type="number" id="price" name="price" value="<?php echo $car['price_per_day'];?>" required>
            <br><br>

            <label for="transmission">Transmission:</label>

            <select id="transmission" name="transmission" value="<?php echo $car['transmission'];?>" required>
                <option value="automatic">Automatic</option>
                <option value="manual">Manual</option>
            </select>

            <br><br>

            <label for="fuel">Fuel Type:</label>

            <select id="fuel" name="fuel" value="<?php echo $car['fuel_type'];?>" required>
                <option value="petrol">Petrol</option>
                <option value="diesel">Diesel</option>
                <option value="electric">Electric</option>
                <option value="hybrid">Hybrid</option>
            </select>

            <br><br>

            <label for="seats">Number of Seats:</label>
            <input type="number" id="seats" name="seats" value="<?php echo $car['seats'];?>" required>
            <br><br>

            <input type="hidden" name="car_id" value="<?php echo (int)$car['car_id']; ?>">

            <input type="submit" value="Edit Car">

        </form>
    </section>
</main>
<footer>
    <p>&copy; 2026 Car Cave. All Rights Reserved.</p>
</footer>
</body>
</html>