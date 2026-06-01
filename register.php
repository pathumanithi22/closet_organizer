<?php
include "db/config.php";

$message = "";

if(isset($_POST['register']))
{
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare(
        "SELECT id FROM users WHERE email=?"
    );

    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0)
    {
        $message = "Email already exists!";
    }
    else
    {
        $stmt = $conn->prepare(
        "INSERT INTO users(username,email,password)
         VALUES(?,?,?)");

        $stmt->bind_param(
        "sss",
        $username,
        $email,
        $password
        );

        if($stmt->execute())
        {
            header("Location: login.php");
            exit;
        }
        else
        {
            $message = "Registration failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Virtual Closet</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h1>👗 Virtual Closet</h1>

    <div>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
    </div>
</nav>

<div class="auth-box">

    <h2>Create Account</h2>

    <?php if(!empty($message)){ ?>
        <p style="color:red;text-align:center;">
            <?= $message ?>
        </p>
    <?php } ?>

    <form method="POST">

        <input
        type="text"
        name="username"
        placeholder="Username"
        required>

        <input
        type="email"
        name="email"
        placeholder="Email Address"
        required>

        <input
        type="password"
        name="password"
        placeholder="Password"
        required>

        <button type="submit" name="register">
            Register
        </button>

    </form>

    <br>

    <p style="text-align:center;">
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>