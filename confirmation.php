
<?php
session_start();

// Check if both forms have been completed
if (!isset($_SESSION["applicationInformation"]) ||
    !isset($_SESSION["preferences"])) {

    header("Location: registration.php");
    exit;
}

// Retrieve session information
$applicationInformation = $_SESSION["applicationInformation"];
$preferences = $_SESSION["preferences"];

// Combine information from both pages
$registration = array(
    "Full Name" => $applicationInformation["Full Name"],
    "Age" => $applicationInformation["Age"],
    "Gender" => $applicationInformation["Gender"],
    "Email Address" => $applicationInformation["Email Address"],
    "Phone Number" => $applicationInformation["Phone Number"],
    "Parish" => $applicationInformation["Parish"],
    "Community Activity" => $preferences["activity"],
    "Participation Date" => $preferences["participation_date"],
    "Skills/Interests" => $preferences["skills"],
    "Participation Schedule" => $preferences["schedule"]
);

// Display values safely
function displayValue($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration Confirmation</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Registration Confirmation</h1>

    <p>
        Please review your information before confirming
        your registration.
    </p>

    <table>
        <tr>
            <th>Information</th>
            <th>Details</th>
        </tr>

        <?php
        foreach ($registration as $field => $value) {

            echo "<tr>";
            echo "<td>" . displayValue($field) . "</td>";
            echo "<td>" . displayValue($value) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <form action="save.php" method="POST">
        <input type="submit"
               name="confirm"
               value="Confirm Registration">
    </form>

    <p>
        <a href="preferences.php">Back to Preferences</a>
    </p>

</div>

</body>
</html>
