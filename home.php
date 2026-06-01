<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h1>👗 Virtual Closet</h1>

    <div>
        <a href="home.php">Home</a>
        <a href="wardrobe.php">Wardrobe</a>
        <a href="calendar.php">Calendar</a>
        <a href="stats.php">Stats</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="hero">
    <h2>Welcome to Your Virtual Closet</h2>
    <p>Manage your outfits and wardrobe here.</p>
</div>

</body>
</html>