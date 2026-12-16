<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, "UTF-8");
}

$name = clean($_POST["name"] ?? "");
$email = clean($_POST["email"] ?? "");
$phone = clean($_POST["phone"] ?? "");
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$course = clean($_POST["course"] ?? "");
$address = clean($_POST["address"] ?? "");

if (
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $phone) ||
    $dob === "" ||
    $gender === "" ||
    $course === "" ||
    $address === ""
) {
    exit("Invalid information. Please go back and complete the form correctly.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <div class="logo">EDU<span>PORTAL</span></div>
    <nav>Registration Confirmation</nav>
</header>

<div class="success-container">

    <h1>✓ Registration Successful!</h1>

    <p>Thank you, <strong><?php echo $name; ?></strong>.</p>

    <p>Your registration form has been submitted successfully.</p>

    <hr>

    <h3>Submitted Student Details</h3>

    <p><strong>Name:</strong> <?php echo $name; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Mobile:</strong> <?php echo $phone; ?></p>
    <p><strong>Date of Birth:</strong> <?php echo $dob; ?></p>
    <p><strong>Gender:</strong> <?php echo $gender; ?></p>
    <p><strong>Course:</strong> <?php echo $course; ?></p>
    <p><strong>Address:</strong> <?php echo nl2br($address); ?></p>

    <a href="index.php">Back to Home</a>

</div>

<footer>
    <p>© 2026 EDU PORTAL | Student Registration System</p>
</footer>

</body>
</html>