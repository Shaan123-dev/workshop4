<?php
$name = $email = "";
$nameErr = $emailErr = $passwordErr = $confirmErr = $fileErr = "";
$successMsg = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

   

    // Name
    if (empty($_POST["name"])) {
        $nameErr = "Name is required.";
    } else {
        $name = trim($_POST["name"]);
    }

    // Email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required.";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format.";
        }
    }

    // Password
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required.";
    } else {
        $password = $_POST["password"];

        if (strlen($password) < 6) {
            $passwordErr = "Password must be at least 6 characters long.";
        } elseif (!preg_match("/[!@#$%^&*(),.?\":{}|<>]/", $password)) {
            $passwordErr = "Password must contain at least one special character.";
        }
    }

    // Confirm password
    if (empty($_POST["confirm_password"])) {
        $confirmErr = "Please confirm your password.";
    } else {
        if ($_POST["password"] !== $_POST["confirm_password"]) {
            $confirmErr = "Passwords do not match.";
        }
    }

    // If no validation errors:
    if ($nameErr === "" && $emailErr === "" && $passwordErr === "" && $confirmErr === "") {

        

        $file = "users.json";

        if (!file_exists($file)) {
            $fileErr = "Error: users.json file not found.";
        } else {
            $jsonData = file_get_contents($file);

            if ($jsonData === false) {
                $fileErr = "Error reading users.json file.";
            } else {
                $users = json_decode($jsonData, true);

                if (!is_array($users)) {
                    $users = [];
                }

               
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

              
                $newUser = [
                    "name" => $name,
                    "email" => $email,
                    "password" => $hashedPassword
                ];

                
                $users[] = $newUser;

                

                $jsonOutput = json_encode($users, JSON_PRETTY_PRINT);

                if (file_put_contents($file, $jsonOutput) === false) {
                    $fileErr = "Error writing to users.json file.";
                } else {
                    $successMsg = "Registration successful!";
                    // Clear form values
                    $name = $email = "";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <?php if ($successMsg): ?>
        <div class="success"><?php echo $successMsg; ?></div>
    <?php endif; ?>

    <?php if ($fileErr): ?>
        <div class="error"><?php echo $fileErr; ?></div>
    <?php endif; ?>

    <h2>User Registration</h2>

    <form action="" method="POST">

        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <span class="error"><?php echo $nameErr; ?></span>

        <label>Email:</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <span class="error"><?php echo $emailErr; ?></span>

        <label>Password:</label>
        <input type="password" name="password">
        <span class="error"><?php echo $passwordErr; ?></span>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">
        <span class="error"><?php echo $confirmErr; ?></span>

        <button type="submit">Register</button>

    </form>
</div>

</body>
</html>
