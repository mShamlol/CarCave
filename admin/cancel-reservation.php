<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "employee") {
        header("Location: login.php");
        exit();
    }
?>

<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();
    
    $sql = "UPDATE reservations SET status = 'cancelled' WHERE reservation_id = :id;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_GET['id']]);
    header("Location: manage-reservations.php");
    exit();
?>