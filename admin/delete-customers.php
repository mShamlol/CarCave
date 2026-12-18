<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "admin") {
        header("Location: login.php");
        exit();
    }
?>

<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();
    
    $sql = "DELETE FROM customers WHERE customer_id = :id;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_GET['id']]);
    header("Location: manage-customers.php");
    exit();
?>
