<?php
session_start();
include "db/config.php";

$error = "";

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if($row = $result->fetch_assoc())
    {
        if(password_verify($password, $row['password']))
        {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            header("Location: home.php");
            exit;
        }
        else
        {
            $error = "Incorrect password!";
        }
    }
    else
    {
        $error = "Email not found!";
    }
}
?>

<!DOCTYPE html>

<html>
<head>
    <title>Login | Virtual Closet</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h1>👗 Virtual Closet</h1>


<div>
    <a href="index.php">Home</a>
    <a href="register.php">Register</a>
</div>


</nav>

<div class="auth-box">


<h2>Welcome Back</h2>
<p>Login to manage your wardrobe and outfits.</p>

<?php if(!empty($error)){ ?>
    <div class="error-message">
        <?= $error ?>
    </div>
<?php } ?>

<form method="POST">

    <input
        type="email"
        name="email"
        placeholder="Enter Email"
        required>

    <input
        type="password"
        name="password"
        placeholder="Enter Password"
        required>

    <button type="submit" name="login">
        Login
    </button>

</form>

<p class="bottom-link">
    Don't have an account?
    <a href="register.php">Register</a>
</p>


</div>

</body>
</html>
