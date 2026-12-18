<?php session_start(); 
    if (!isset($_SESSION["customer_id"])) {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("database.php");
    $pdo = connect();
    
    $sql = "UPDATE reservations SET status = 'cancelled' WHERE reservation_id = :id;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_GET['id']]);
    header("Location: reservations.php");
    exit();
?>