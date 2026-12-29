<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

$fullname    = htmlspecialchars(trim($_POST["fullname"] ?? ""));
$email       = htmlspecialchars(trim($_POST["email"] ?? ""));
$phone       = htmlspecialchars(trim($_POST["phone"] ?? ""));
$dob         = htmlspecialchars(trim($_POST["dob"] ?? ""));
$gender      = htmlspecialchars(trim($_POST["gender"] ?? "Not specified"));
$course      = htmlspecialchars(trim($_POST["course"] ?? ""));
$address     = htmlspecialchars(trim($_POST["address"] ?? ""));
$otherSkills = htmlspecialchars(trim($_POST["other_skills"] ?? ""));

// Combine checked skills + typed "Other skills"
$skillsArr = [];
if (isset($_POST["skills"]) && is_array($_POST["skills"])) {
    $skillsArr = array_map("htmlspecialchars", $_POST["skills"]);
}
if ($otherSkills !== "") {
    $skillsArr[] = $otherSkills;
}
$skillsList = !empty($skillsArr) ? implode(", ", $skillsArr) : "None";

$regId = "REG-" . strtoupper(substr(md5($email . time()), 0, 6));
date_default_timezone_set("Asia/Kolkata");
$submittedAt = date("d-m-Y h:i A");

// Save submission to JSON file
$file = "submissions.json";
$existing = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
$existing[] = [
    "regId"       => $regId,
    "fullname"    => $fullname,
    "email"       => $email,
    "phone"       => $phone,
    "dob"         => $dob,
    "gender"      => $gender,
    "course"      => $course,
    "skills"      => $skillsList,
    "address"     => $address !== "" ? $address : "N/A",
    "submittedAt" => $submittedAt
];
file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT));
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
    <div class="container">
        <div class="center-header">
            <span class="badge badge-success">Registration Successful</span>
            <h2>Application Summary</h2>
            <p class="subtitle">Registration ID: <strong style="color:#fbbf24;"><?php echo $regId; ?></strong></p>
        </div>

        <div class="table-wrap">
            <table class="result-table">
                <tr><th>Full Name</th><td><?php echo $fullname; ?></td></tr>
                <tr><th>Email Address</th><td><?php echo $email; ?></td></tr>
                <tr><th>Phone Number</th><td><?php echo $phone; ?></td></tr>
                <tr><th>Date of Birth</th><td><?php echo $dob; ?></td></tr>
                <tr><th>Gender</th><td><?php echo $gender; ?></td></tr>
                <tr><th>Department / Course</th><td><?php echo $course; ?></td></tr>
                <tr><th>Technical Skills</th><td><?php echo $skillsList; ?></td></tr>
                <tr><th>Address / Bio</th><td><?php echo $address !== "" ? nl2br($address) : "N/A"; ?></td></tr>
                <tr><th>Submitted On</th><td><?php echo $submittedAt; ?></td></tr>
            </table>
        </div>

        <div class="btn-group">
            <button onclick="window.print()" class="btn-submit">Print / Save PDF</button>
            <a href="index.html" class="btn-reset btn-link">Register Another</a>
        </div>
    </div>
</body>
</html>