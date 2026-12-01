
<?php
// Zoya Mclean - 2300057
// UN1 - Wednesday 11 - 2pm

session_start();

// Default values
$fullname = "";
$age = "";
$gender = "";
$email = "";
$phone = "";
$parish = "";

$errors = array();


if (isset($_SESSION["formData"])) {

    $formData = $_SESSION["formData"];

    $fullname = $formData["fullname"] ?? "";
    $age = $formData["age"] ?? "";
    $gender = $formData["gender"] ?? "";
    $email = $formData["email"] ?? "";
    $phone = $formData["phone"] ?? "";
    $parish = $formData["parish"] ?? "";

    unset($_SESSION["formData"]);
}


if (isset($_SESSION["errors"])) {

    $errors = $_SESSION["errors"];

    unset($_SESSION["errors"]);
}

// Display entered information safely
function displayValue($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

// Available parishes
$parishes = array(
    "Kingston",
    "St. Andrew",
    "St. Catherine",
    "Clarendon",
    "Manchester",
    "St. Elizabeth",
    "Westmoreland",
    "Hanover",
    "St. James",
    "Trelawny",
    "St. Ann",
    "St. Mary",
    "Portland",
    "St. Thomas"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CommunityConnect Registration</title>

    <link rel="stylesheet" href="style.css">
        
</head>

<body>

<div class="container">

    <h1>CommunityConnect Registration</h1>

    <p>
        Please enter your personal information
        to begin your community service registration.
    </p>

    <?php
    // Display validation errors
    if (count($errors) > 0) {

        echo "<p class='error'>
              Please correct the following errors:
              </p>";

        echo "<ul>";

        foreach ($errors as $error) {

            echo "<li class='error'>" .
                 displayValue($error) .
                 "</li>";
        }

        echo "</ul>";
    }
    ?>

    <form action="registrationprocess.php" method="POST">

        <h2>Participant Information</h2>

        <label>Full Name</label>
        <input type="text" name="fullname"
               placeholder="Full Name"
               value="<?php echo displayValue($fullname); ?>"
               required>

        <label>Age</label>
        <input type="number" name="age"
               min="1" max="120"
               value="<?php echo displayValue($age); ?>"
               required>

        <label>Gender</label>
        <input type="radio" name="gender" value="Male"
               <?php if ($gender == "Male") echo "checked"; ?>
               required> Male

        <input type="radio" name="gender" value="Female"
               <?php if ($gender == "Female") echo "checked"; ?>
               required> Female

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="johnbrown@gmail.com"
               value="<?php echo displayValue($email); ?>"
               required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               placeholder="8761234567"
               value="<?php echo displayValue($phone); ?>"
               required>

        <label>Parish</label>
        <select name="parish" required>
            <option value="">Select Parish</option>

            <?php
            foreach ($parishes as $p) {

                $selected = "";

                if ($parish == $p) {
                    $selected = "selected";
                }

                echo "<option value='" .
                     displayValue($p) .
                     "' $selected>" .
                     displayValue($p) .
                     "</option>";
            }
            ?>
        </select>

        <br><br>

        <input type="submit" value="Continue to Preferences">

    </form>

</div>

</body>
</html>
