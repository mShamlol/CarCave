<?php session_start(); 
    if (isset($_SESSION["admin_id"])) {
        if ($_SESSION["role"] == "admin") {
            header("Location: admin-dashboard.php");
        } else {
            header("Location: employee-dashboard.php");
        }
        exit();
    }
?>
<?php 
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $username = $_POST["username"];
        $password = $_POST["password"];

        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :username");

        $stmt->execute([':username' => $username]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        if($admin && password_verify($password, $admin["password_hash"])){
            $_SESSION["admin_id"] = $admin["admin_id"];
            $_SESSION["name"] = $admin["username"];
            $_SESSION["role"] = $admin["role"];
            if ($admin["role"] == "admin") {
                header("Location: admin-dashboard.php");
            } else {
                header("Location: employee-dashboard.php");
            }
            exit();
        }else{
            echo"incorrect email or password";
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
    <main>
    <h1>Welcome back administrator</h1>
    <fieldset class="account-form">
        <legend>Login</legend>
        <form action="login.php" method="POST">
            <input type="text" placeholder="Username" name="username" required><br><br>
            <input type="password" placeholder="Password" name="password" required><br><br>
            <button type="submit">Login</button><br><br>
        </form>
    </fieldset>
    </main>
</body>
</html>