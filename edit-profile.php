<?php session_start(); 
    if (!isset($_SESSION["customer_id"])) {
        header("Location: login.php");
        exit();
    }
?>
<?php
    include("database.php");
    $pdo = connect();

    $sql = "SELECT * FROM customers WHERE customer_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $_SESSION["customer_id"]]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$customer) {
        exit("Customer not found.");
    }

    function clean_data($data){
        $data = trim($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $errors = [];

    if(isset($_POST["update"])){

        $fname = clean_data($_POST["firstname"]);
        $lname = clean_data($_POST["lastname"]);
        $dob = $_POST["dob"];
        $phone = clean_data($_POST["phone"]);
        $email = clean_data($_POST["email"]);
        $gender = $_POST["gender"];
        $address = clean_data($_POST["address"]);

        if(empty($fname)){
            $errors[] = "First name is required";
        }else{
            if(!preg_match("/^[A-Za-z0-9]*$/", $fname)){
                $errors[] = "Only chracters and numbers allowed";
            }
        }

        if(empty($lname)){
            $errors[] = "Name is required";
        }else{
            if(!preg_match("/^[A-Za-z0-9]*$/", $lname)){
                $errors[] = "Only chracters and numbers allowed";
            }
        }

        if(empty($dob)){
            $errors[] = "Date of birth is required";
        }

        if(empty($phone)){
            $errors[] = "Phone number is required";
        }else{
            if(!preg_match('/^\+?[1-9]\d{6,14}$/', $phone)){
                $errors[] = "Invalid phone number";
            }
        } 

        if(empty($email)){
            $errors[] = "Email is required";
        }else{
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                $errors[] = "Invalid email";
            }
        } 

        if(empty($gender)){
            $errors[] = "Must choose";
        }

        if(empty($address)){
            $errors[] = "address is required";
        }else{
            if(!preg_match('/^[\p{L}\p{N}\s.,\-#\/\']{5,100}$/u', $address)){
                $errors[] = "Invalid address";
            }
        } 
        if(empty($errors)){
            $sql = "UPDATE customers SET 
            first_name = :fn, last_name = :ln, date_of_birth = :dob, phone = :phone, email = :email, gender = :gender, address = :address
                    WHERE customer_id = :id;";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':fn' => $fname,
                ':ln' => $lname,
                ':dob' => $dob,
                ':phone' => $phone,
                ':email' => $email,
                ':gender' => $gender,
                ':address' => $address,
                ':id' => $_SESSION["customer_id"]]);
            header("Location: profile.php");
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Cave - Edit My Profile</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
</head>
<body>
    <?php include("header.php"); ?>
    <main>
        <h2>Edit My Profile</h2>
        <?php if (!empty($errors)): ?>
            <section class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
        <fieldset>
            <legend>Update Your Information</legend>
            <form action="edit-profile.php" method="post">
                <table>
                    <tr>
                        <th>
                            <label for="firstname">First Name:</label>
                        </th>
                        <td>
                            <input type="text"
                                   id="firstname"
                                   name="firstname"
                                   value="<?php echo $customer['first_name'];?>"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <th>
                            <label for="lastname">Last Name:</label>
                        </th>
                        <td>
                            <input type="text"
                                   id="lastname"
                                   name="lastname"
                                   value="<?php echo $customer['last_name'];?>"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <th>
                            <label for="dob">Date of Birth:</label>
                        </th>
                        <td>
                            <input type="date"
                                   id="dob"
                                   name="dob"
                                   value="<?php echo $customer['date_of_birth'];?>"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <th>
                            <label for="phone">Phone Number:</label>
                        </th>
                        <td>
                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   value="<?php echo $customer['phone'];?>"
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
                                   value="<?php echo $customer['email'];?>"
                                   required>
                        </td>
                    </tr>

                    <tr>
                        <th>Gender:</th>
                        <td>
                            <input type="radio"
                                   id="male"
                                   name="gender"
                                   value="m">
                            <label for="male">Male</label>

                            <input type="radio"
                                   id="female"
                                   name="gender"
                                   value="f">
                            <label for="female">Female</label>
                        </td>
                    </tr>

                    <tr>
                        <th>
                            <label for="address">Address:</label>
                        </th>
                        <td>
                            <textarea id="address"
                                      name="address"
                                      rows="3"
                                      cols="25"
                                      required>
                                      <?php echo $customer['address']; ?>
                                    </textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <button type="submit" name="update" value="1">Save Changes</button>
                        </td>
                        <td>
                            <a href="profile.php">Cancel</a>
                        </td>
                    </tr>
                </table>
            </form>
        </fieldset>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>