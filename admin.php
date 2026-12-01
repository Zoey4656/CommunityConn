
<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == "admin" && $password == "Admin123") {
        session_regenerate_id(true);
        $_SESSION["admin"] = true;
        header("Location: records.php");
        exit();
    } else {
        $error = "Incorrect username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Administrator Login</h1>

    <p style="color: red;"><?php echo $error; ?></p>

    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <br><br>
    <input type="submit" value="Login">    

</form>

    <br>

    <a href="index1.php">Back to Homepage</a>
</div>

</body>
</html>
