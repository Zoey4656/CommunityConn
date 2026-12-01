
<?php
// Zoya Mclean - 2300057
// UN1 - Wednesday 11 - 2pm

session_start();

// Check if registration information exists
if (!isset($_SESSION["applicationInformation"])) {
    header("Location: registration.php");
    exit;
}

// Retrieve participant information
$applicationInformation = $_SESSION["applicationInformation"];

$fullname = $applicationInformation["Full Name"];

// Available community activities
$activities = array(
    "Community Clean-Up",
    "Food Drive",
    "Tree Planting",
    "Youth Mentorship",
    "Charity Fundraiser"
);

// Default values
$activity = "";
$participation_date = "";
$skills = "";
$schedule = "";
$message = "";

// Retrieve saved activity cookie
$savedActivity = "";

if (isset($_COOKIE["preferredActivity"])) {
    $savedActivity = $_COOKIE["preferredActivity"];
}

// Retrieve previously entered preferences
if (isset($_SESSION["preferences"])) {

    $preferences = $_SESSION["preferences"];

    $activity = $preferences["activity"] ?? "";
    $participation_date = $preferences["participation_date"] ?? "";
    $skills = $preferences["skills"] ?? "";
    $schedule = $preferences["schedule"] ?? "";
}

// Use remembered activity if no activity was selected
if ($activity == "" && in_array($savedActivity, $activities)) {
    $activity = $savedActivity;
}

// Clear saved preference
if (isset($_POST["clearPreference"])) {

    unset($_SESSION["preferences"]["activity"]);

    setcookie("preferredActivity", "", time() - 3600, "/");

    $activity = "";
    $savedActivity = "";

    $message = "Your saved activity preference has been cleared.";
}

// Process preferences form
if (isset($_POST["continue"])) {

    $activity = $_POST["activity"] ?? "";
    $participation_date = $_POST["participation_date"] ?? "";
    $skills = trim($_POST["skills"] ?? "");
    $schedule = $_POST["schedule"] ?? "";

    $errors = array();

    // Check required fields
    if ($activity == "") {
        $errors[] = "Community Activity is required.";
    }

    if ($participation_date == "") {
        $errors[] = "Participation Date is required.";
    }

    if ($skills == "") {
        $errors[] = "Skills/Interests are required.";
    }

    if ($schedule == "") {
        $errors[] = "Participation Schedule is required.";
    }

    // Validate selected activity
    if ($activity != "" && !in_array($activity, $activities)) {
        $errors[] = "Please select a valid activity.";
    }

    // Validate schedule
    $schedules = array(
        "Weekdays",
        "Weekends",
        "No Preference"
    );

    if ($schedule != "" && !in_array($schedule, $schedules)) {
        $errors[] = "Please select a valid schedule.";
    }

    // Validate date
    if ($participation_date != "") {

        $date = DateTime::createFromFormat(
            "!Y-m-d", $participation_date
        );

        if (!$date ||
            $date->format("Y-m-d") != $participation_date ||
            $participation_date < date("Y-m-d")) {

            $errors[] = "Please select a valid current or future date.";
        }
    }

    // Save preferences if valid
    if (count($errors) == 0) {

        $_SESSION["preferences"] = array(
            "activity" => $activity,
            "participation_date" => $participation_date,
            "skills" => $skills,
            "schedule" => $schedule
        );

        // Remember activity for 30 days
        if (isset($_POST["remember"])) {

            setcookie(
                "preferredActivity",
                $activity,
                time() + (86400 * 30),
                "/"
            );
        }

        header("Location: confirmation.php");
        exit;

    } else {

        $message = implode(" ", $errors);
    }
}

// Display values safely
function displayValue($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CommunityConnect Preferences</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>CommunityConnect Preferences</h1>

    <h2>Welcome, <?php echo displayValue($fullname); ?>!</h2>

    <p>
        Please select your preferred community activity
        and participation details.
    </p>

    <?php

    if ($savedActivity != "") {

        echo "<p class='success'>
              Your previously selected activity was:
              " . displayValue($savedActivity) . "
              </p>";
    }

    if ($message != "") {

        echo "<p class='error'>" .
             displayValue($message) .
             "</p>";
    }

    ?>

    <form action="preferences.php" method="POST">

        <h2>Activity Information</h2>

        <label>Community Activity</label>
        <select name="activity" required>

            <option value="">Select Activity</option>

            <?php
            foreach ($activities as $a) {

                $selected = "";

                if ($activity == $a) {
                    $selected = "selected";
                }

                echo "<option value='" .
                     displayValue($a) .
                     "' $selected>" .
                     displayValue($a) .
                     "</option>";
            }
            ?>

        </select>

        <label>Preferred Participation Date</label>
        <input type="date" name="participation_date"
               min="<?php echo date('Y-m-d'); ?>"
               value="<?php echo displayValue($participation_date); ?>"
               required>

        <label>Skills/Interests</label>
        <textarea name="skills" rows="4"
                  placeholder="Enter your skills or interests"
                  required><?php echo displayValue($skills); ?></textarea>

        <h2>Participation Preferences</h2>

        <label>Preferred Participation Schedule</label>

        <select name="schedule" required>

            <option value="">Select Preference</option>

            <option value="Weekdays"
                <?php if ($schedule == "Weekdays") echo "selected"; ?>>
                Weekdays
            </option>

            <option value="Weekends"
                <?php if ($schedule == "Weekends") echo "selected"; ?>>
                Weekends
            </option>

            <option value="No Preference"
                <?php if ($schedule == "No Preference") echo "selected"; ?>>
                No Preference
            </option>

        </select>

        <br><br>

        <input type="checkbox" name="remember" value="yes">
        Remember my preferred activity for future visits

        <br><br>

        <input type="submit"
               name="continue"
               value="Continue to Confirmation">

    </form>

    <form action="preferences.php" method="POST">

        <input type="submit"
               name="clearPreference"
               value="Clear Saved Preference"
               formnovalidate>

    </form>

    <br>

    <a href="registration.php">Back to Registration</a>

</div>

</body>
</html>
