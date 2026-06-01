
<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}

include "db/config.php";

$user = $_SESSION['user_id'];

$file = "calendar_data/outfits.json";

$log = [];

if(file_exists($file))
{
    $log = json_decode(file_get_contents($file), true);

    if(!is_array($log))
    {
        $log = [];
    }
}

/* Delete Outfit */
if(isset($_POST['delete_date']))
{
    unset($log[$_POST['delete_date']]);

    file_put_contents(
        $file,
        json_encode($log, JSON_PRETTY_PRINT)
    );

    header("Location: calendar.php");
    exit;
}

$recommend = [];
$user = $_SESSION['user_id'];

/* Save Outfit */
if(isset($_POST['log_outfit']))
{
    $date = $_POST['date'];
    $outfit = $_POST['outfit'];

    if($date != "" && $outfit != "")
    {
        $log[$date] = [
            'desc' => $outfit
        ];

        file_put_contents(
            $file,
            json_encode($log, JSON_PRETTY_PRINT)
        );

        /* Recommendation Logic */
        $type = explode(' - ', $outfit)[0];

        $recQuery = $conn->query("
        SELECT image,type,color
        FROM wardrobe
        WHERE user_id = $user
        AND type != '$type'
        LIMIT 4
        ");

        while($row = $recQuery->fetch_assoc())
        {
            $recommend[] = $row;
        }
    }
}



/* Load Wardrobe Items */
$wardrobe = $conn->query(
"SELECT type,color FROM wardrobe WHERE user_id=$user"
);

/* Calendar Setup */
$month = date('m');
$year = date('Y');

$firstDayOfMonth = mktime(0,0,0,$month,1,$year);
$daysInMonth = date('t',$firstDayOfMonth);
$startDayOfWeek = date('w',$firstDayOfMonth);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Outfit Calendar</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

    .calendar-container{
    width:95%;
    max-width:1100px;
    margin:30px auto;

    background:rgba(92,64,51,0.25);

    backdrop-filter:blur(12px);
    -webkit-backdrop-filter:blur(12px);

    border:1px solid rgba(255,255,255,0.15);

    padding:25px;
    border-radius:20px;
}

    .calendar{
        width:100%;
        border-collapse:collapse;
    }

    .calendar th{
        background:#5C4033;
        color:white;
        padding:12px;
    }

    .calendar td{
        border:1px solid rgba(255,255,255,0.15);
        background:rgba(255,255,255,0.08);
        width:14%;
        height:120px;
        vertical-align:top;
        position:relative;
        padding:5px;
    }

    .outfit-box{
        background:#dbeafe;
        color:#1e3a8a;
        padding:5px;
        margin-top:5px;
        border-radius:6px;
        font-size:11px;
        font-weight:bold;
    }

    .delete-btn{
        border:none;
        background:none;
        cursor:pointer;
        font-size:12px;
    }

    .calendar-form{
        margin-bottom:20px;
    }

    .calendar-form input,
    .calendar-form select{
        padding:10px;
        margin-right:10px;
    }

    </style>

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

<div class="calendar-container">

<h2>📅 Outfit Calendar - <?= date('F Y') ?></h2>

<form method="POST" class="calendar-form">

    <input
    type="date"
    name="date"
    required>

    <select
    name="outfit"
    required>

        <option value="">
            Select Outfit
        </option>

        <?php while($item = $wardrobe->fetch_assoc()) { ?>

        <option
        value="<?= htmlspecialchars($item['type'].' - '.$item['color']) ?>">

        <?= htmlspecialchars($item['type'].' - '.$item['color']) ?>

        </option>

        <?php } ?>

    </select>

    <button
    type="submit"
    name="log_outfit">

    Log Outfit

    </button>

</form>

<?php if(!empty($recommend)){ ?>

<h3 style="margin:20px 0;color:white;">
    ✨ Recommended Clothes
</h3>

<div class="wardrobe-grid">

<?php foreach($recommend as $item){ ?>

<div class="wardrobe-card">

    <img
    src="uploads/<?= htmlspecialchars($item['image']) ?>"
    alt="Recommended">

    <h3><?= htmlspecialchars($item['type']) ?></h3>

    <p>
        <strong>Color:</strong>
        <?= htmlspecialchars($item['color']) ?>
    </p>

</div>

<?php } ?>

</div>
<?php } ?>

<table class="calendar">

<tr>
    <th>Sun</th>
    <th>Mon</th>
    <th>Tue</th>
    <th>Wed</th>
    <th>Thu</th>
    <th>Fri</th>
    <th>Sat</th>
</tr>

<?php

$dayCounter = 1;
$started = false;

for($row=0;$row<6;$row++)
{
    echo "<tr>";

    for($col=0;$col<7;$col++)
    {
        if(!$started && $col == $startDayOfWeek)
        {
            $started = true;
        }

        if($started && $dayCounter <= $daysInMonth)
        {
            $dateStr = sprintf(
                "%04d-%02d-%02d",
                $year,
                $month,
                $dayCounter
            );

            echo "<td>";

            echo "<strong>$dayCounter</strong>";

            if(isset($log[$dateStr]))
            {
                echo "<div class='outfit-box'>";

                echo htmlspecialchars(
                    $log[$dateStr]['desc']
                );

                echo "</div>";

                echo "<form method='POST'
                style='position:absolute;top:2px;right:2px;'>";

                echo "<input
                type='hidden'
                name='delete_date'
                value='$dateStr'>";

                echo "<button
                class='delete-btn'
                onclick='return confirm(\"Delete outfit?\")'>
                🗑️
                </button>";

                echo "</form>";
            }

            echo "</td>";

            $dayCounter++;
        }
        else
        {
            echo "<td></td>";
        }
    }

    echo "</tr>";

    if($dayCounter > $daysInMonth)
    {
        break;
    }
}
?>

</table>

</div>

</body>
</html>