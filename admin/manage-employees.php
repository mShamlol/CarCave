<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "admin") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    $error = "";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];

        $sql = "SELECT admin_id FROM admins WHERE username = :username OR email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':email' => $email
        ]);

        if ($stmt->fetch()) {
            $error = "This username or email is already used.";
        } elseif (strlen($password) < 8) {
            $error = "Password must be 8 characters long at least";
        } else {
            $sql = "INSERT INTO admins (username, email, password_hash, role)
            VALUES (:username, :email, :password, 'employee')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT)
            ]);
            header("Location: manage-employees.php");
            exit();
        }
    }

    $sql = "SELECT * FROM admins WHERE role = 'employee' ORDER BY username ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Manage Employees</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
<?php include("staff-header.php"); ?>
<main>

    <h2>Manage Employees</h2>

    <section>
        <h3>Employee List</h3>

        <table border="1">
            <tr>
                <th>Employee ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            <?php foreach($employees as $employee){ ?>
            <tr>
                <td><?php echo $employee['admin_id']; ?></td>
                <td><?php echo $employee['username']; ?></td>
                <td><?php echo $employee['email']; ?></td>
                <td><?php echo $employee['created_at']; ?></td>
                <td>
                    <a href="edit-employees.php?id=<?php echo (int)$employee['admin_id']; ?>">Edit</a> |
                    <a href="delete-employees.php?id=<?php echo (int)$employee['admin_id']; ?>"
                    onclick="return confirm('Are you sure you want to delete this employee?');">Delete</a>
                </td>
                
            </tr>
            <?php } ?>
        </table>
    </section>

    <section>
        <h3>Add New Employee</h3>

        <?php if (!empty($error)): ?>
        <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="manage-employees.php" method="POST">

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <br><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <br><br>

            <input type="submit" value="Add Employee">

        </form>
    </section>
</main>
<footer>
    <p>&copy; 2026 Car Cave. All Rights Reserved.</p>
</footer>
</body>
</html>
