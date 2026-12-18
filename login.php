<?php session_start(); 
    if (isset($_SESSION["customer_id"])) {
        header("Location: index.php");
        exit();
    }
?>
<?php 
    include("database.php");
    $pdo = connect();
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $email = filter_input(INPUT_POST,"email",FILTER_SANITIZE_EMAIL);
        $password = $_POST["password"];

        $stmt = $pdo->prepare("SELECT * FROM customers WHERE email = :email");

        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user && password_verify($password, $user["password_hash"])){
            session_start();
            $_SESSION["email"] = $email;
            $_SESSION["customer_id"] = $user["customer_id"];
            $_SESSION["name"] = $user["first_name"];
            header("Location: index.php");
            exit();
        }else{
            $error = "Incorrect email or password";
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
    <script src="script.js" defer></script>
</head>
<body>
    <?php include("header.php"); ?>
    <main>
    <h1>Welcome back to Car Cave</h1>
    <fieldset class="account-form">
        <legend>Login</legend>
        <form action="" method="post">
            <input type="email" placeholder="Email address" name="email" required><br><br>
            <input type="password" placeholder="Password" name="password" id="password"required>
            <button type="button" onclick="togglePassword('password')">👁</button><br><br>
            <button type="submit">Login</button><br><br>
            <p>Don't have an account?</p> <a href="signup.php">Sign up</a>
        </form>
    </fieldset>
    <?php if (!empty($error)): ?>
        <section class="error">
                <p><?php echo $error; ?></p>
        </section>
    <?php endif; ?>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>