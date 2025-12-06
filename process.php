<?php
// process.php
require_once 'db_config.php';

// Helper: escape output safely
function h($s){ 
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); 
}

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

// Collect and sanitize input
$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$course   = trim($_POST['course'] ?? '');
$comments = trim($_POST['comments'] ?? '');

// Server-side validation
$errors = [];
if ($fullname === '') $errors[] = 'Full Name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid Email Address is required.';

if ($errors) {
    // ❌ ERROR PAGE 
    echo "<!doctype html>
    <html>
    <head>
        <meta charset='utf-8'>
        <title>Validation Errors</title>
        <link rel='stylesheet' href='styles.css'>
    </head>
    <body>
        <main class='card'>
            <h1>Oops! Please Fix These Errors</h1>
            <p style='color:var(--text-muted); margin-bottom:10px;'>
                Some details were missing. Please check below:
            </p>
            <ul style='margin-left:20px; color:#ef4444;'>";
    
    foreach ($errors as $e) {
        echo "<li>" . h($e) . "</li>";
    }

    echo "</ul>
        <p style='margin-top:20px;'>
            <a href='index.html'>&larr; Back to Form</a>
        </p>
        </main>
    </body>
    </html>";
    exit;
}

// Connect to database (MySQLi)
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}

// Insert into database securely
$stmt = $mysqli->prepare("INSERT INTO registrations (fullname, email, phone, course, comments) VALUES (?, ?, ?, ?, ?)");

if (!$stmt) {
    die("Prepare failed: " . $mysqli->error);
}

$stmt->bind_param('sssss', $fullname, $email, $phone, $course, $comments);

if ($stmt->execute()) {

    $id = $stmt->insert_id;

    // 🎉 SUCCESS PAGE 
    echo "<!doctype html>
    <html>
    <head>
        <meta charset='utf-8'>
        <title>Registration Successful</title>
        <link rel='stylesheet' href='styles.css'>
    </head>

    <body>
        <main class='card'>
            <h1>Registration Successful 🎉</h1>
            <p style='color:var(--text-muted); margin-bottom:16px;'>
                Your details have been recorded. Here is what you submitted:
            </p>

            <dl class='result-box'>
                <dt>Full Name</dt>
                <dd>" . h($fullname) . "</dd>

                <dt>Email Address</dt>
                <dd>" . h($email) . "</dd>

                <dt>Phone Number</dt>
                <dd>" . h($phone) . "</dd>

                <dt>Course Selected</dt>
                <dd>" . h($course) . "</dd>

                <dt>Comments</dt>
                <dd>" . nl2br(h($comments)) . "</dd>
            </dl>

            <p style='margin-top:20px;'>
                <a href='index.html'>&larr; Register Another Person</a>
            </p>
        </main>
    </body>
    </html>";

} else {
    echo "Insert Failed: " . $stmt->error;
}

$stmt->close();
$mysqli->close();
?>
