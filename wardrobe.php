<?php
session_start();
include "db/config.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user_id'];

if(isset($_POST['add']))
{
    $type = $_POST['type'];
    $color = $_POST['color'];
    $season = $_POST['season'];
    $occasion = $_POST['occasion'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "uploads/".$image
    );

    $stmt = $conn->prepare(
    "INSERT INTO wardrobe
    (user_id,image,type,color,season,occasion,description)
    VALUES(?,?,?,?,?,?,?)");

    $stmt->bind_param(
    "issssss",
    $user,
    $image,
    $type,
    $color,
    $season,
    $occasion,
    $description
    );

    $stmt->execute();
    
}

$result = $conn->query(
"SELECT * FROM wardrobe
 WHERE user_id=$user
 ORDER BY id DESC");
?>

<!DOCTYPE html>

<html>
<head>
    <title>Wardrobe | Virtual Closet</title>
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

<div class="page-container">

    <!-- LEFT SIDEBAR -->
    <div class="left-panel">

        <div class="form-card">

            <h2>Add Clothing Item</h2>

            <form method="POST" enctype="multipart/form-data">

                <input type="file" name="image" required>

                <input type="text" name="type"
                placeholder="Type (Shirt, Dress, Jeans)" required>

                <input type="text" name="color"
                placeholder="Color" required>

                <input type="text" name="season"
                placeholder="Season" required>

                <input type="text" name="occasion"
                placeholder="Occasion" required>

                <textarea name="description"
                placeholder="Description"></textarea>

                <button type="submit" name="add">
                    Add Clothing
                </button>

            </form>

        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="right-panel">

        <div class="wardrobe-top">

            <h2 class="section-title">
                My Wardrobe
            </h2>

            <input
            type="text"
            class="search-box"
            placeholder="Search clothes...">

        </div>

        <div class="wardrobe-grid">

            <?php while($row = $result->fetch_assoc()) { ?>

            <div class="wardrobe-card">

                <img
                src="uploads/<?= $row['image'] ?>"
                alt="Clothing">

                <h3><?= htmlspecialchars($row['type']) ?></h3>

                <p><b>Color:</b> <?= htmlspecialchars($row['color']) ?></p>

                <p><b>Season:</b> <?= htmlspecialchars($row['season']) ?></p>

                <p><b>Occasion:</b> <?= htmlspecialchars($row['occasion']) ?></p>

            </div>

            <?php } ?>

        </div>

    </div>

</div>