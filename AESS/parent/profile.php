
<?php
session_start();
require_once "../config/db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION["user_id"];
$userName = $_SESSION["full_name"] ?? "Parent";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Load existing profile
$stmt = $conn->prepare("
    SELECT profile_data
    FROM parent_profiles
    WHERE user_id = ?
");
$stmt->execute([$userId]);

$savedData = $stmt->fetchColumn();

$data = $savedData
    ? json_decode($savedData, true)
    : [];

if (!is_array($data)) {
    $data = [];
}

$success = "";
$error = "";

// Save profile
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $profileData = [];

    $arrayFields = [
        "marital_status",
        "education_level",
        "employment_type",
        "employment_status",
        "citizenship"
    ];

    foreach ($arrayFields as $field) {
        $profileData[$field] = $_POST[$field] ?? [];

        if (!is_array($profileData[$field])) {
            $profileData[$field] = [];
        }
    }

    $textFields = [
        "number_of_children",
        "home_phone",
        "office_phone",
        "mobile_phone",
        "email",
        "correspondence_address",
        "city",
        "postal_code",
        "state",
        "other_education",
        "field_of_study",
        "institution",
        "work",
        "employer_name",
        "employer_phone",
        "employer_address",
        "employer_city",
        "employer_postal_code",
        "employer_state",
        "income",
        "other_income",
        "job_search",
        "kin_mykad",
        "kin_passport",
        "kin_full_name",
        "other_citizenship",
        "kin_relationship",
        "kin_employment",
        "kin_income",
        "kin_permanent_address",
        "kin_postal_code",
        "kin_city",
        "kin_state",
        "kin_home_phone",
        "kin_office_phone",
        "kin_mobile_phone",
        "kin_email",
        "kin_correspondence_address"
    ];

    foreach ($textFields as $field) {
        $profileData[$field] = trim($_POST[$field] ?? "");
    }

    try {

        $jsonData = json_encode(
            $profileData,
            JSON_UNESCAPED_UNICODE
        );

        $stmt = $conn->prepare("
            INSERT INTO parent_profiles (user_id, profile_data)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE
                profile_data = VALUES(profile_data)
        ");

        $stmt->execute([$userId, $jsonData]);

        $data = $profileData;
        $success = "BPPOKU Profile saved successfully!";

    } catch (PDOException $ex) {
        $error = "Unable to save your profile. Please try again.";
    }
}

// Helpers for displaying saved values
function fieldValue($name, $data) {
    return e($data[$name] ?? "");
}

function isChecked($field, $option, $data) {
    return in_array(
        $option,
        $data[$field] ?? [],
        true
    ) ? "checked" : "";
}

function checkboxOption($field, $option, $data) {
    return '
        <label class="option">
            <input type="checkbox"
                   name="' . e($field) . '[]"
                   value="' . e($option) . '"
                   ' . isChecked($field, $option, $data) . '>
            <span>' . e($option) . '</span>
        </label>
    ';
}

function textInput($label, $name, $data, $type = "text") {
    return '
        <div class="form-field">
            <label for="' . e($name) . '">' . e($label) . '</label>
            <input
                type="' . e($type) . '"
                id="' . e($name) . '"
                name="' . e($name) . '"
                value="' . fieldValue($name, $data) . '"
            >
        </div>
    ';
}

function selectInput($label, $name, $options, $data) {
    $html = '
        <div class="form-field">
            <label for="' . e($name) . '">' . e($label) . '</label>
            <select id="' . e($name) . '" name="' . e($name) . '">
                <option value="">Please select</option>
    ';

    foreach ($options as $option) {
        $selected = (($data[$name] ?? "") === $option)
            ? "selected"
            : "";

        $html .= '<option value="' . e($option) . '" ' . $selected . '>'
            . e($option) .
            '</option>';
    }

    $html .= '
            </select>
        </div>
    ';

    return $html;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BPPOKU Profile | AESS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #dcf8fc;
            color: #333;
        }

        /* HEADER */
        .profile-header {
            height: 72px;
            background: #fffdf2;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .brand {
            font-size: 13px;
            font-weight: bold;
            line-height: 1.4;
            color: #3c3030;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 25px;
            font-size: 13px;
        }

        .header-right a {
            color: #7060a9;
            text-decoration: none;
        }

        /* LAYOUT */
        .profile-layout {
            display: flex;
            min-height: calc(100vh - 72px);
        }

        /* SIDEBAR */
        .sidebar {
            width: 190px;
            background: white;
            padding: 30px 15px;
            flex-shrink: 0;
        }

        .sidebar-title {
            font-size: 10px;
            letter-spacing: 1px;
            color: #888;
            margin-bottom: 25px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #444;
            font-size: 13px;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 8px;
        }

        .sidebar a.active {
            background: #f0eafb;
            color: #7562a7;
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 35px;
            min-width: 0;
        }

        .breadcrumb {
            font-size: 12px;
            color: #777;
            margin-bottom: 15px;
        }

        .page-title {
            font-size: 26px;
            margin: 0 0 25px;
        }

        /* FORM CONTAINER */
        .profile-container {
            max-width: 1100px;
            margin: auto;
        }

        /* STEP INDICATOR */
        .step-indicator {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            background: white;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .step-tab {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 13px;
            color: #999;
        }

        .step-number {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eeeaf7;
            color: #8275ad;
            font-size: 12px;
        }

        .step-tab.active {
            color: #7562a7;
            font-weight: bold;
        }

        .step-tab.active .step-number {
            background: #7562a7;
            color: white;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border-radius: 13px;
            padding: 30px;
            margin-bottom: 20px;
        }

        .step-content {
            display: none;
        }

        .step-content.active {
            display: block;
        }

        .form-card h2 {
            font-size: 21px;
            margin: 0 0 25px;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            margin: 22px 0 15px;
        }

        /* GRID */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-field {
            min-width: 0;
        }

        .form-field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-field input,
        .form-field select,
        .form-field textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #eee5ef;
            border-radius: 7px;
            background: #fffaff;
            font-size: 14px;
            outline: none;
        }

        .form-field input:focus,
        .form-field select:focus,
        .form-field textarea:focus {
            border-color: #8275ad;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        /* CHECKBOXES */
        .option-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .option {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            cursor: pointer;
            min-width: 0;
        }

        .option input {
            width: 17px;
            height: 17px;
            accent-color: #8275ad;
            flex-shrink: 0;
        }

        .option span {
            line-height: 1.4;
        }

        /* BUTTONS */
        .form-navigation {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 25px;
        }

        .nav-button {
            min-width: 110px;
            padding: 12px 23px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .back-button {
            background: #f4f1f8;
            color: #62547e;
        }

        .next-button,
        .save-button {
            background: #7058e8;
            color: white;
        }

        .nav-button:hover {
            opacity: 0.85;
        }

        /* MESSAGES */
        .message {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success {
            background: #e5f8ec;
            color: #287345;
        }

        .error {
            background: #ffe9e9;
            color: #a33;
        }

        /* MOBILE */
        @media (max-width: 768px) {

            .profile-header {
                height: 65px;
                padding: 0 15px;
            }

            .header-right {
                gap: 10px;
            }

            .profile-layout {
                display: block;
            }

            .sidebar {
                display: none;
            }

            .main {
                padding: 20px 13px 35px;
            }

            .page-title {
                font-size: 22px;
            }

            .form-card {
                padding: 20px 15px;
            }

            .step-indicator {
                padding: 12px 5px;
                gap: 3px;
            }

            .step-tab {
                flex-direction: column;
                gap: 5px;
                font-size: 10px;
                text-align: center;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .option-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px 8px;
            }

            .form-card h2 {
                font-size: 19px;
            }
        }

        @media (max-width: 380px) {
            .option-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header class="profile-header">

    <div class="brand">
        AUTISM EARLY SCREENING<br>
        SUPPORT SYSTEM
    </div>

    <div class="header-right">
        <span>Parent mode</span>
        <a href="home.php">Switch mode</a>
    </div>

</header>


<div class="profile-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <p class="sidebar-title">YOUR WORKSPACE</p>

        <a href="home.php">⌂ &nbsp; Home</a>

        <a href="childprofile.php">♙ &nbsp; Child Profile</a>

        <a href="profile.php" class="active">♧ &nbsp; Profile</a>

        <a href="parentdashboard.php">▤ &nbsp; Parent Dashboard</a>

        <a href="../auth/logout.php">↪ &nbsp; Log Out</a>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="breadcrumb">
            Home &nbsp; / &nbsp; Profile &nbsp; / &nbsp; BPPOKU Information
        </div>

        <div class="profile-container">

            <h1 class="page-title">BPPOKU Profile</h1>

            <?php if ($success): ?>
                <div class="message success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="message error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>


            <!-- STEP INDICATOR -->
            <div class="step-indicator">

                <div class="step-tab active" data-step="0">
                    <span class="step-number">1</span>
                    <span>Child Info</span>
                </div>

                <div class="step-tab" data-step="1">
                    <span class="step-number">2</span>
                    <span>Education</span>
                </div>

                <div class="step-tab" data-step="2">
                    <span class="step-number">3</span>
                    <span>Job</span>
                </div>

                <div class="step-tab" data-step="3">
                    <span class="step-number">4</span>
                    <span>Next of Kin</span>
                </div>

            </div>


            <form method="POST" action="profile.php" id="profileForm">

                <!-- STEP 1 -->
                <section class="step-content active">

                    <div class="form-card">

                        <h2>Child's Information</h2>

                        <p class="section-title">Marital Status</p>

                        <div class="option-grid">

                            <?php
                            $maritalOptions = [
                                "Not Married",
                                "Get Married",
                                "Divorced",
                                "Split",
                                "Widowed/Widower",
                                "No Information"
                            ];

                            foreach ($maritalOptions as $option) {
                                echo checkboxOption(
                                    "marital_status",
                                    $option,
                                    $data
                                );
                            }
                            ?>

                        </div>

                        <div class="form-grid" style="margin-top:25px;">

                            <?= textInput(
                                "Number Of Children",
                                "number_of_children",
                                $data,
                                "number"
                            ) ?>

                        </div>


                        <p class="section-title">Contact Information</p>

                        <div class="form-grid">

                            <?= textInput("Home Phone No", "home_phone", $data, "tel") ?>

                            <?= textInput("Office Phone No", "office_phone", $data, "tel") ?>

                            <?= textInput("Mobile Phone No", "mobile_phone", $data, "tel") ?>

                            <?= textInput("Email Address", "email", $data, "email") ?>

                        </div>


                        <p class="section-title">Address</p>

                        <div class="form-grid">

                            <?= textInput(
                                "Correspondence Address",
                                "correspondence_address",
                                $data
                            ) ?>

                            <?= textInput("City", "city", $data) ?>

                            <?= textInput("Postal Code", "postal_code", $data) ?>

                            <?= textInput("State", "state", $data) ?>

                        </div>

                    </div>

                </section>


                <!-- STEP 2 -->
                <section class="step-content">

                    <div class="form-card">

                        <h2>Education Information</h2>

                        <p class="section-title">Education Level</p>

                        <div class="option-grid">

                            <?php
                            $educationOptions = [
                                "Not going to school",
                                "Pre-School",
                                "Elementary School",
                                "Secondary School",
                                "Vocational / Technical College",
                                "Certificate",
                                "Diploma",
                                "Degree",
                                "Master",
                                "Doctor of Philosophy (Ph.D.)",
                                "Other"
                            ];

                            foreach ($educationOptions as $option) {
                                echo checkboxOption(
                                    "education_level",
                                    $option,
                                    $data
                                );
                            }
                            ?>

                        </div>

                        <div class="form-grid" style="margin-top:25px;">

                            <?= textInput(
                                "Other, specify",
                                "other_education",
                                $data
                            ) ?>

                            <?= textInput(
                                "Field of Study (Specify)",
                                "field_of_study",
                                $data
                            ) ?>

                            <?= textInput(
                                "Name of Institution",
                                "institution",
                                $data
                            ) ?>

                        </div>

                    </div>

                </section>


                <!-- STEP 3 -->
                <section class="step-content">

                    <div class="form-card">

                        <h2>Job Information</h2>

                        <p class="section-title">Employment Type</p>

                        <div class="option-grid">

                            <?php
                            $employmentTypeOptions = [
                                "Statutory Body",
                                "Private",
                                "Non-Government Organizations",
                                "Work Alone",
                                "Not Application"
                            ];

                            foreach ($employmentTypeOptions as $option) {
                                echo checkboxOption(
                                    "employment_type",
                                    $option,
                                    $data
                                );
                            }
                            ?>

                        </div>


                        <p class="section-title">Employment Status</p>

                        <div class="option-grid">

                            <?php
                            $employmentStatusOptions = [
                                "Doesn't work",
                                "Employ",
                                "Government Employees",
                                "Private Employees",
                                "Work Alone",
                                "Retired"
                            ];

                            foreach ($employmentStatusOptions as $option) {
                                echo checkboxOption(
                                    "employment_status",
                                    $option,
                                    $data
                                );
                            }
                            ?>

                        </div>


                        <p class="section-title">Work Information</p>

                        <div class="form-grid">

                            <?= textInput("Work", "work", $data) ?>

                            <?= textInput(
                                "Name of Employer",
                                "employer_name",
                                $data
                            ) ?>

                            <?= textInput(
                                "Employer's Phone Number",
                                "employer_phone",
                                $data,
                                "tel"
                            ) ?>

                            <?= textInput(
                                "Employer's Address",
                                "employer_address",
                                $data
                            ) ?>

                            <?= textInput(
                                "City",
                                "employer_city",
                                $data
                            ) ?>

                            <?= textInput(
                                "Postal Code",
                                "employer_postal_code",
                                $data
                            ) ?>

                            <?= textInput(
                                "State",
                                "employer_state",
                                $data
                            ) ?>

                            <?= selectInput(
                                "Income",
                                "income",
                                [
                                    "Below RM1,000",
                                    "RM1,000 - RM1,999",
                                    "RM2,000 - RM2,999",
                                    "RM3,000 - RM3,999",
                                    "RM4,000 - RM4,999",
                                    "RM5,000 and above"
                                ],
                                $data
                            ) ?>

                            <?= textInput(
                                "Other Sources of Income",
                                "other_income",
                                $data
                            ) ?>

                        </div>


                        <p class="section-title">
                            Do you need a job or are you looking for a job?
                        </p>

                        <div class="option-grid">

                            <?php
                            foreach (["Yes", "No"] as $option) {
                                $checked = (($data["job_search"] ?? "") === $option)
                                    ? "checked"
                                    : "";

                                echo '
                                    <label class="option">
                                        <input type="radio"
                                               name="job_search"
                                               value="' . e($option) . '"
                                               ' . $checked . '>
                                        <span>' . e($option) . '</span>
                                    </label>
                                ';
                            }
                            ?>

                        </div>

                    </div>

                </section>


                <!-- STEP 4 -->
                <section class="step-content">

                    <div class="form-card">

                        <h2>Next of Kin Information</h2>

                        <div class="form-grid">

                            <?= textInput(
                                "MyKad No.",
                                "kin_mykad",
                                $data
                            ) ?>

                            <?= textInput(
                                "No. Passport",
                                "kin_passport",
                                $data
                            ) ?>

                            <?= textInput(
                                "Full Name",
                                "kin_full_name",
                                $data
                            ) ?>

                        </div>


                        <p class="section-title">Citizenship</p>

                        <div class="option-grid">

                            <?php
                            foreach (["Malaysia", "Others"] as $option) {
                                echo checkboxOption(
                                    "citizenship",
                                    $option,
                                    $data
                                );
                            }
                            ?>

                        </div>

                        <div class="form-grid" style="margin-top:20px;">

                            <?= textInput(
                                "Others (Specify)",
                                "other_citizenship",
                                $data
                            ) ?>

                            <?= textInput(
                                "Relationship",
                                "kin_relationship",
                                $data
                            ) ?>

                            <?= textInput(
                                "Employment",
                                "kin_employment",
                                $data
                            ) ?>

                            <?= selectInput(
                                "Income",
                                "kin_income",
                                [
                                    "Below RM1,000",
                                    "RM1,000 - RM1,999",
                                    "RM2,000 - RM2,999",
                                    "RM3,000 - RM3,999",
                                    "RM4,000 - RM4,999",
                                    "RM5,000 and above"
                                ],
                                $data
                            ) ?>

                        </div>


                        <p class="section-title">Permanent Address</p>

                        <div class="form-grid">

                            <?= textInput(
                                "Permanent Address",
                                "kin_permanent_address",
                                $data
                            ) ?>

                            <?= textInput(
                                "Postal Code",
                                "kin_postal_code",
                                $data
                            ) ?>

                            <?= textInput(
                                "City",
                                "kin_city",
                                $data
                            ) ?>

                            <?= textInput(
                                "State",
                                "kin_state",
                                $data
                            ) ?>

                        </div>


                        <p class="section-title">Contact Information</p>

                        <div class="form-grid">

                            <?= textInput(
                                "Home Phone Number",
                                "kin_home_phone",
                                $data,
                                "tel"
                            ) ?>

                            <?= textInput(
                                "Office Tel No.",
                                "kin_office_phone",
                                $data,
                                "tel"
                            ) ?>

                            <?= textInput(
                                "Mobile Phone Number",
                                "kin_mobile_phone",
                                $data,
                                "tel"
                            ) ?>

                            <?= textInput(
                                "Email Address",
                                "kin_email",
                                $data,
                                "email"
                            ) ?>

                            <?= textInput(
                                "Correspondence Address",
                                "kin_correspondence_address",
                                $data
                            ) ?>

                        </div>

                    </div>

                </section>


                <!-- NAVIGATION BUTTONS -->
                <div class="form-navigation">

                    <button
                        type="button"
                        class="nav-button back-button"
                        id="backButton"
                        onclick="changeStep(-1)"
                        style="display:none;"
                    >
                        ← Back
                    </button>

                    <button
                        type="button"
                        class="nav-button next-button"
                        id="nextButton"
                        onclick="changeStep(1)"
                    >
                        NEXT →
                    </button>

                    <button
                        type="submit"
                        class="nav-button save-button"
                        id="saveButton"
                        style="display:none;"
                    >
                        DONE ✓
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>


<script>
    let currentStep = 0;

    const steps = document.querySelectorAll(".step-content");
    const tabs = document.querySelectorAll(".step-tab");

    const backButton = document.getElementById("backButton");
    const nextButton = document.getElementById("nextButton");
    const saveButton = document.getElementById("saveButton");

    function showStep(step) {

        steps.forEach((section, index) => {
            section.classList.toggle("active", index === step);
        });

        tabs.forEach((tab, index) => {
            tab.classList.toggle("active", index === step);
        });

        backButton.style.display =
            step === 0 ? "none" : "inline-block";

        nextButton.style.display =
            step === steps.length - 1 ? "none" : "inline-block";

        saveButton.style.display =
            step === steps.length - 1 ? "inline-block" : "none";

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    }

    function changeStep(direction) {

        const nextStep = currentStep + direction;

        if (nextStep < 0 || nextStep >= steps.length) {
            return;
        }

        currentStep = nextStep;
        showStep(currentStep);
    }

    showStep(currentStep);
</script>

</body>
</html>
