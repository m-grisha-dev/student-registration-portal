<?php
// Store form values and validation messages.
$errors = [];
$values = [
    "full_name" => "",
    "dob" => "",
    "gender" => "",
    "email" => "",
    "phone" => "",
    "address" => "",
    "course" => "",
    "qualification" => "",
    "guardian" => ""
];

$submitted = false;

// Process the form when the Submit button is clicked.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? "");
    }

    // Server-side validation.
    if ($values["full_name"] === "") {
        $errors[] = "Please enter your full name.";
    }

    if ($values["dob"] === "") {
        $errors[] = "Please select your date of birth.";
    }

    if ($values["gender"] === "") {
        $errors[] = "Please select your gender.";
    }

    if (!filter_var($values["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (!preg_match("/^[0-9]{10}$/", $values["phone"])) {
        $errors[] = "Please enter a valid 10-digit phone number.";
    }

    if ($values["address"] === "") {
        $errors[] = "Please enter your address.";
    }

    $allowed_courses = ["Computer Science", "Information Science", "Electronics", "Mechanical", "Civil", "Other"];
    if (!in_array($values["course"], $allowed_courses, true)) {
        $errors[] = "Please select a valid course.";
    }

    if ($values["qualification"] === "") {
        $errors[] = "Please enter your previous qualification.";
    }

    if ($values["guardian"] === "") {
        $errors[] = "Please enter your parent/guardian name.";
    }

    if (empty($errors)) {
        $submitted = true;
    }
}

// Escape text before displaying it in HTML.
function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Application Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">Apply<span>Now.</span></a>
    <span class="top-note">STUDENT APPLICATION PORTAL</span>
</header>

<main class="container">
<?php if ($submitted): ?>
    <section class="success-card">
        <div class="success-icon">✓</div>
        <p class="eyebrow">APPLICATION SUBMITTED</p>
        <h1>Thank you, <?php echo safe($values["full_name"]); ?>!</h1>
        <p class="success-message">Your application has been submitted successfully. Here is the information you provided.</p>

        <div class="application-heading">
            <div>
                <span>APPLICATION SUMMARY</span>
                <h2>Registration Details</h2>
            </div>
            <span class="status">SUCCESSFUL</span>
        </div>

        <div class="details-grid">
            <div class="detail"><small>Full name</small><strong><?php echo safe($values["full_name"]); ?></strong></div>
            <div class="detail"><small>Date of birth</small><strong><?php echo safe($values["dob"]); ?></strong></div>
            <div class="detail"><small>Gender</small><strong><?php echo safe($values["gender"]); ?></strong></div>
            <div class="detail"><small>Email address</small><strong><?php echo safe($values["email"]); ?></strong></div>
            <div class="detail"><small>Phone number</small><strong><?php echo safe($values["phone"]); ?></strong></div>
            <div class="detail"><small>Parent / Guardian</small><strong><?php echo safe($values["guardian"]); ?></strong></div>
            <div class="detail"><small>Course applied for</small><strong><?php echo safe($values["course"]); ?></strong></div>
            <div class="detail"><small>Previous qualification</small><strong><?php echo safe($values["qualification"]); ?></strong></div>
            <div class="detail full"><small>Address</small><strong><?php echo nl2br(safe($values["address"])); ?></strong></div>
        </div>

        <div class="success-actions">
            <button class="button primary" onclick="window.print()">Print application</button>
            <a class="button secondary" href="index.php">Submit another application</a>
        </div>
        <p class="privacy-note">Demo project: details are displayed for this submission and are not stored in a database.</p>
    </section>
<?php else: ?>
    <section class="form-intro">
        <p class="eyebrow">YOUR NEXT CHAPTER STARTS HERE</p>
        <h1>Student <span>Registration</span></h1>
        <p>Fill in the form below to submit your application. Please check your details before submitting.</p>
        <div class="steps"><span class="step-active">01 <small>YOUR DETAILS</small></span><i></i><span>02 <small>REVIEW</small></span><i></i><span>03 <small>SUBMITTED</small></span></div>
    </section>

    <section class="form-card">
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <strong>Please correct the following:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo safe($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="applicationForm" method="POST" action="index.php">
            <div class="form-section-title">
                <span>01</span>
                <div><h2>Personal information</h2><p>Tell us a little about yourself.</p></div>
            </div>

            <div class="form-grid">
                <div class="field full">
                    <label for="full_name">Full name <b>*</b></label>
                    <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" value="<?php echo safe($values["full_name"]); ?>" required>
                </div>
                <div class="field">
                    <label for="dob">Date of birth <b>*</b></label>
                    <input type="date" id="dob" name="dob" value="<?php echo safe($values["dob"]); ?>" required>
                </div>
                <div class="field">
                    <label for="gender">Gender <b>*</b></label>
                    <select id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <?php foreach (["Female", "Male", "Other", "Prefer not to say"] as $gender): ?>
                            <option value="<?php echo safe($gender); ?>" <?php echo $values["gender"] === $gender ? "selected" : ""; ?>><?php echo safe($gender); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="email">Email address <b>*</b></label>
                    <input type="email" id="email" name="email" placeholder="name@example.com" value="<?php echo safe($values["email"]); ?>" required>
                </div>
                <div class="field">
                    <label for="phone">Phone number <b>*</b></label>
                    <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" maxlength="10" value="<?php echo safe($values["phone"]); ?>" required>
                    <small>Enter 10 digits without spaces.</small>
                </div>
                <div class="field full">
                    <label for="address">Residential address <b>*</b></label>
                    <textarea id="address" name="address" rows="3" placeholder="Enter your complete address" required><?php echo safe($values["address"]); ?></textarea>
                </div>
            </div>

            <div class="form-section-title second-title">
                <span>02</span>
                <div><h2>Academic information</h2><p>Choose the course you are applying for.</p></div>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="course">Course applied for <b>*</b></label>
                    <select id="course" name="course" required>
                        <option value="">Select a course</option>
                        <?php foreach (["Computer Science", "Information Science", "Electronics", "Mechanical", "Civil", "Other"] as $course): ?>
                            <option value="<?php echo safe($course); ?>" <?php echo $values["course"] === $course ? "selected" : ""; ?>><?php echo safe($course); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="qualification">Previous qualification <b>*</b></label>
                    <select id="qualification" name="qualification" required>
                        <option value="">Select qualification</option>
                        <?php foreach (["Class 10", "Class 12 / PUC", "Diploma", "Bachelor's Degree", "Other"] as $qualification): ?>
                            <option value="<?php echo safe($qualification); ?>" <?php echo $values["qualification"] === $qualification ? "selected" : ""; ?>><?php echo safe($qualification); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field full">
                    <label for="guardian">Parent / Guardian name <b>*</b></label>
                    <input type="text" id="guardian" name="guardian" placeholder="Enter parent or guardian name" value="<?php echo safe($values["guardian"]); ?>" required>
                </div>
            </div>

            <p class="required-note"><b>*</b> Required fields</p>
            <div class="form-actions">
                <button type="reset" class="button secondary">Clear form</button>
                <button type="submit" class="button primary">Submit application <span>→</span></button>
            </div>
        </form>
    </section>
<?php endif; ?>
</main>

<footer><span>ApplyNow. · Student Registration Portal</span><span>HTML · CSS · JavaScript · jQuery · PHP</span></footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
</body>
</html>
