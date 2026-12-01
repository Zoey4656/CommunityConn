
<?php
session_start();

if (!isset($_SESSION["admin"]) || $_SESSION["admin"] !== true) {
    header("Location: admin.php");
    exit();
}

function displayValue($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CommunityConnect Registrations</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>CommunityConnect Registrations</h1>

    <?php

    if (file_exists("registrations.csv")) {

        $file = fopen("registrations.csv", "r");

        if ($file) {

            echo "<table>";

            $rowNumber = 0;

            while (($row = fgetcsv($file)) !== false) {

                if ($rowNumber == 0) {
                    echo "<tr>";

                    foreach ($row as $heading) {
                        echo "<th>" .
                             displayValue($heading) .
                             "</th>";
                    }

                    echo "</tr>";

                } else {

                    echo "<tr>";

                    foreach ($row as $value) {
                        echo "<td>" .
                             displayValue($value) .
                             "</td>";
                    }

                    echo "</tr>";
                }

                $rowNumber++;
            }

            echo "</table>";

            fclose($file);
        }

    } else {

        echo "<p>No registrations have been saved yet.</p>";
    }

    ?>

    <br>

    <a href="adminlogout.php">Admin Logout</a>

</div>

</body>
</html>
