<<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "employee") {
        header("Location: login.php");
        exit();
    }
?>

<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();
    
    $sql = "UPDATE cars SET  status =  'inactive' where car_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_GET['id']]);
    header("Location: manage-cars.php");
    exit();
?>