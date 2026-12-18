<?php session_start(); 
    if (isset($_SESSION["customer_id"])) {
        header("Location: index.php");
        exit();
    }
?>
<?php 
    include("database.php");
    $pdo = connect();
    function clean_data($data){
        $data = trim($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $errors = [];

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $fname = clean_data($_POST["firstname"]);
        $lname = clean_data($_POST["lastname"]);
        $phone = clean_data($_POST["phone"]);
        $email = clean_data($_POST["email"]);
        $gender = $_POST["gender"];
        $password = $_POST["password"];
        $passwordconfirm = $_POST["passwordconfirm"];
        $address = clean_data($_POST["address"]);
        $dobInput = $_POST["dob"];
        $dob = DateTimeImmutable::createFromFormat('!Y-m-d', $dobInput);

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

        if (empty($dobInput)) {
            $errors[] = "Date of birth is required.";
        } elseif (!$dob || $dob->format('Y-m-d') !== $dobInput) {
            $errors[] = "Invalid date of birth.";
        } else {
            $today = new DateTimeImmutable('today');
            $minimumDob = $today->modify('-18 years');

            if ($dob > $minimumDob) {
                $errors[] = "Must be 18 years old or older to register.";
            }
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

        if(empty($password)){
            $errors[] = "password is required";
        }else{
            if(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/D', $password)){
                $errors[] = "Invalid password must contain at least one lowercase, uppercase and special character.";
            }
        }

        if(empty($passwordconfirm)){
            $errors[] = "password confirmation is required";
        }

        if(empty($address)){
            $errors[] = "address is required";
        }else{
            if(!preg_match('/^[\p{L}\p{N}\s.,\-#\/\']{5,100}$/u', $address)){
                $errors[] = "Invalid address";
            }
        }        

        if ($password !== $passwordconfirm) {
            $errors[] = "Passwords do not match.";
        }
        
        if (!isset($_POST['terms'])){
            $errors[] = "Must agree to Terms & conditions.";
        }

        $sql = "SELECT customer_id FROM customers WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $errors[] =("This email is already registered.");
        }

        $sql = "SELECT customer_id FROM customers WHERE phone = :phone";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':phone' => $phone]);
        if ($stmt->fetch()) {
            $errors[] = ("This phone number is already registered.");
        }

        if (strlen($password) < 8){
            $errors[] =("Password must be 8 characters long at least");
        }

        if(empty($errors)){
            $sql = "INSERT INTO customers (first_name, last_name, date_of_birth, phone, email, gender, password_hash, address)
            VALUES (:fname, :lname, :dob, :phone, :email, :gender, :password, :address)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':fname' => $fname,
                ':lname' => $lname,
                ':dob' => $dob->format('Y-m-d'),
                ':phone' => $phone,
                ':email' => $email,
                ':gender' => $gender,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':address' => $address
            ]);
            header("Location: login.php");
            exit();
        }
        else{

        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sign up</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo.png">
    <script src="script.js" defer></script>
</head>
<body>
   <?php include("header.php"); ?>
    <main>
        <h1>Welcome to Car Cave</h1>
    <fieldset class="account-form">
        <legend>Sign up</legend>
        <form action="" method="post">
            <table>
                <tr>
                    <th>First Name: </th>
                    <td><input type="text" placeholder="First Name" name="firstname" required></td>
                </tr>
                <tr>
                    <th>Last Name: </th>
                    <td><input type="text" placeholder="Last Name" name="lastname" required></td>
                </tr>
                <tr>
                    <th>Date of birth: </th>
                    <td><input type="date" placeholder="Date of birth" name="dob" required></td>
                </tr>
                <tr>
                    <th>Phone Number: </th>
                    <td><input type="tel" placeholder="Phone Number" name="phone" required></td>
                </tr>
                <tr>
                    <th>Email address: </th>
                    <td><input type="email" placeholder="Email Address" name="email" required></td>
                </tr>
                <tr>
                    <th rowspan="2">Gender: </th>
                    <td><input type="radio" name="gender" value="male" required>Male</td>
                </tr>
                <tr>
                    <td><input type="radio" name="gender" value="female" required>Female</td>
                </tr>
                <tr>
                    <th rowspan="2">Password:</th>
                    <td>
                        <input type="password" placeholder="Password" name="password" id="password" required>
                        <button type="button" onclick="togglePassword('password')">👁</button><br>
                        <p id="strength"></p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="password" placeholder="Confirm Password" name="passwordconfirm" id="passwordconfirm" required>
                        <button type="button" onclick="togglePassword('passwordconfirm')">👁</button>
                    </td>
                </tr>
                <tr>
                    <th> Address: </th>
                    <td><input type="text" placeholder="Address" name="address" required></td>
                </tr>
                <tr>
                    <td><input type="checkbox" name="terms" required> Agree to Terms & Conditions </td>
                </tr>
                <tr>
                    <td><button type="submit">Sign up</button></td>
                </tr>
                <tr>
                    <td>Already have an account? <a href="login.php">Login</a></td>
                </tr>
            </table>
        </form>
    </fieldset>
    <section>
        <button id="suggestpass" onclick="generatePassword()">Suggest password?</button><br>
        <?php if (!empty($errors)): ?>
        <span class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </span>
    <?php endif; ?>
    </section>
    </main>
    <?php include("footer.php"); ?>
</body>
</html>