
<?php
session_start();

// Check that the confirmation button was clicked
if (!isset($_POST["confirm"]) ||
    !isset($_SESSION["applicationInformation"]) ||
    !isset($_SESSION["preferences"])) {

    header("Location: registration.php");
    exit;
}

$applicationInformation = $_SESSION["applicationInformation"];
$preferences = $_SESSION["preferences"];

// Registration details
$registration = array(
    $applicationInformation["Full Name"],
    $applicationInformation["Age"],
    $applicationInformation["Gender"],
    $applicationInformation["Email Address"],
    $applicationInformation["Phone Number"],
    $applicationInformation["Parish"],
    $preferences["activity"],
    $preferences["participation_date"],
    $preferences["skills"],
    $preferences["schedule"]
);

// Open CSV file
$file = fopen("registrations.csv", "a");

if ($file) {

    // Add headings if file is empty
    if (filesize("registrations.csv") == 0) {

        fputcsv($file, array(
            "Full Name",
            "Age",
            "Gender",
            "Email Address",
            "Phone Number",
            "Parish",
            "Community Activity",
            "Participation Date",
            "Skills/Interests",
            "Participation Schedule"
        ));
    }

    // Save participant information
    fputcsv($file, $registration);

    fclose($file);

    $_SESSION["saved"] = true;

    header("Location: success.php");
    exit;

} else {

    echo "Unable to save registration. Please try again.";
}
?>
