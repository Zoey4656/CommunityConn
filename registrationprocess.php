
<?php
// Zoya Mclean - 2300057
// UN1 - Wednesday 11 - 2pm

session_start();

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: registration.php");
    exit;
}

// Check for missing information
$missing = array();

if (empty(trim($_POST["fullname"] ?? ""))) {
    $missing[] = "Full Name";
}

if (empty($_POST["age"])) {
    $missing[] = "Age";
}

if (empty($_POST["gender"])) {
    $missing[] = "Gender";
}

if (empty(trim($_POST["email"] ?? ""))) {
    $missing[] = "Email Address";
}

if (empty(trim($_POST["phone"] ?? ""))) {
    $missing[] = "Phone Number";
}

if (empty($_POST["parish"])) {
    $missing[] = "Parish";
}

// Applicant's information
$fullname = trim($_POST["fullname"] ?? "");
$age = $_POST["age"] ?? "";
$gender = $_POST["gender"] ?? "";
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$parish = $_POST["parish"] ?? "";

// Additional validation
$errors = array();

// Validate email
if ($email != "" &&
    !filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $errors[] = "Please enter a valid email address.";
}

// Validate phone number
if ($phone != "" &&
    !preg_match("/^[0-9]{10}$/", $phone)) {

    $errors[] = "Phone number must contain 10 digits.";
}

// Validate age
if ($age != "" &&
    (!filter_var($age, FILTER_VALIDATE_INT) ||
     $age < 1 || $age > 120)) {

    $errors[] = "Please enter a valid age.";
}

// Validate gender
if ($gender != "" &&
    !in_array($gender, array("Male", "Female"))) {

    $errors[] = "Please select a valid gender.";
}

// Validate parish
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

if ($parish != "" && !in_array($parish, $parishes)) {

    $errors[] = "Please select a valid parish.";
}

// Add missing fields to error messages
foreach ($missing as $item) {

    $errors[] = "$item is required.";
}

// Return to registration form if errors exist
if (count($errors) > 0) {

    $_SESSION["formData"] = $_POST;
    $_SESSION["errors"] = $errors;

    header("Location: registration.php");
    exit;
}

// Associative array containing participant information
$applicationInformation = array(

    "Full Name" => $fullname,
    "Age" => $age,
    "Gender" => $gender,
    "Email Address" => $email,
    "Phone Number" => $phone,
    "Parish" => $parish

);

// Store information in session
$_SESSION["applicationInformation"] = $applicationInformation;

// Continue to Page 2
header("Location: preferences.php");
exit;

?>
