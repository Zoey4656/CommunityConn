
<?php
session_start();

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Session Ended</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Thank You!</h1>

    <p>
        Your registration process is complete.
        Your session has now ended.
    </p>

    <p>
        Thank you for choosing CommunityConnect!
    </p>

    <a href="index1.php">Return to Homepage</a>

</div>

</body>
</html>
