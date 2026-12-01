
<?php
session_start();

if (!isset($_SESSION["saved"])) {
    header("Location: registration.php");
    exit;
}

$fullname = $_SESSION["applicationInformation"]["Full Name"];

function displayValue($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Registration Successful!</h1>

    <p class="success">
        Thank you, <?php echo displayValue($fullname); ?>!
        Your CommunityConnect registration has been saved.
    </p>

    <p>
        We appreciate your interest in participating
        in community service activities.
    </p>


    <form action="logout.php" method="POST">
        <input type="submit" value="Finish Registration">
    </form>


</div>

</body>
</html>
