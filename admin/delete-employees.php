<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "admin") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    $sql = "DELETE FROM admins WHERE admin_id = :id AND role = 'employee';";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_GET['id']]);
    header("Location: manage-employees.php");
    exit();
?>
