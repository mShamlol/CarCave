<?php session_start(); 
    if (!isset($_SESSION["admin_id"]) || $_SESSION["role"] != "admin") {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("/var/www/html/CarCave/database.php");
    $pdo = connect();

    $sql = "SELECT * FROM admins WHERE admin_id = :id AND role = 'employee'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_GET["id"]]);
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$employee) {
        exit("Employee not found.");
    }

    $error = "";

    if(isset($_POST["update"])){
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];

        $sql = "SELECT admin_id FROM admins
        WHERE (username = :username OR email = :email) AND admin_id != :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':id' => $_GET["id"]
        ]);

        if ($stmt->fetch()) {
            $error = "This username or email is already used.";
        } elseif (!empty($password) && strlen($password) < 8) {
            $error = "Password must be 8 characters long at least";
        } else {
            if (!empty($password)) {
                $sql = "UPDATE admins
                SET username = :username, email = :email, password_hash = :password
                WHERE admin_id = :id AND role = 'employee'";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':username' => $username,
                    ':email' => $email,
                    ':password' => password_hash($password, PASSWORD_DEFAULT),
                    ':id' => $_GET["id"]
                ]);
            } else {
                $sql = "UPDATE admins
                SET username = :username, email = :email
                WHERE admin_id = :id AND role = 'employee'";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':username' => $username,
                    ':email' => $email,
                    ':id' => $_GET["id"]
                ]);
            }
            header("Location: manage-employees.php");
            exit();
        }

        // if there was an error, keep what the admin typed in the form
        $employee['username'] = $username;
        $employee['email'] = $email;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Edit Employee</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
<?php include("staff-header.php"); ?>
<main>

    <h2>Edit Employee</h2>

    <?php if (!empty($error)): ?>
    <section class="error">
        <p><?php echo $error; ?></p>
    </section>
    <?php endif; ?>

    <fieldset>
        <legend>Update Information</legend>
        <form action="edit-employees.php?id=<?php echo (int)$employee['admin_id']; ?>" method="POST">
            <table>
                <tr>
                    <th>
                        <label for="username">Username:</label>
                    </th>
                    <td>
                        <input type="text"
                               id="username"
                               name="username"
                               value="<?php echo $employee['username']; ?>"
                               required>
                    </td>
                </tr>

                <tr>
                    <th>
                        <label for="email">Email Address:</label>
                    </th>
                    <td>
                        <input type="email"
                               id="email"
                               name="email"
                               value="<?php echo $employee['email']; ?>"
                               required>
                    </td>
                </tr>

                <tr>
                    <th>
                        <label for="password">New Password:</label>
                    </th>
                    <td>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Leave empty to keep current password">
                    </td>
                </tr>

                <tr>
                    <td>
                        <button type="submit" name="update" value="1">Save Changes</button>
                    </td>
                    <td>
                        <a href="manage-employees.php">Cancel</a>
                    </td>
                </tr>
            </table>
        </form>
    </fieldset>
</main>
<footer><p>&copy; 2026 Car Cave. All Rights Reserved.</p></footer>
</body>
</html>
