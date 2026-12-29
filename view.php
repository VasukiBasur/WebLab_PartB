<?php
session_start();

// Set your private owner password here
$OWNER_PASSWORD = "myadmin123";
$loginError = "";

// Handle Logout
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: view.php");
    exit();
}

// Handle Login
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["password"])) {
    if ($_POST["password"] === $OWNER_PASSWORD) {
        $_SESSION["is_owner"] = true;
    } else {
        $loginError = "Incorrect password. Access denied.";
    }
}

$isLoggedIn = !empty($_SESSION["is_owner"]);
$file = "submissions.json";
$submissions = ($isLoggedIn && file_exists($file))
    ? json_decode(file_get_contents($file), true)
    : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard - Submissions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php if (!$isLoggedIn): ?>
        <!-- Owner Login Screen -->
        <div class="container" style="max-width: 420px;">
            <div class="center-header">
                <span class="badge">Owner Access Only</span>
                <h2>Admin Login</h2>
                <p class="subtitle">Enter your password to view submitted forms</p>
            </div>

            <?php if ($loginError): ?>
                <div class="error-box" style="display:block;"><?php echo $loginError; ?></div>
            <?php endif; ?>

            <form method="POST" action="view.php">
                <div class="form-group">
                    <label for="password">Owner Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn-submit">Unlock Dashboard</button>
                    <a href="index.html" class="btn-reset btn-link">Form</a>
                </div>
            </form>
        </div>

    <?php else: ?>
        <!-- Owner Submissions Table -->
        <div class="container wide-container">
            <div class="top-bar">
                <div>
                    <span class="badge badge-success">Owner Dashboard</span>
                    <h2>Submitted Registrations (<?php echo count($submissions); ?>)</h2>
                </div>
                <a href="view.php?logout=1" class="btn-danger btn-link">Logout</a>
            </div>

            <?php if (empty($submissions)): ?>
                <p class="subtitle" style="text-align:center; padding: 30px 0;">No submissions yet.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="result-table">
                        <tr>
                            <th>Reg ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course</th>
                            <th>Skills</th>
                            <th>Submitted On</th>
                        </tr>
                        <?php foreach (array_reverse($submissions) as $row): ?>
                            <tr>
                                <td><strong style="color:#fbbf24;"><?php echo $row["regId"]; ?></strong></td>
                                <td><?php echo $row["fullname"]; ?></td>
                                <td><?php echo $row["email"]; ?></td>
                                <td><?php echo $row["phone"]; ?></td>
                                <td><?php echo $row["course"]; ?></td>
                                <td><?php echo $row["skills"]; ?></td>
                                <td><?php echo $row["submittedAt"]; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>

            <div class="btn-group" style="max-width: 240px;">
                <a href="index.html" class="btn-reset btn-link">Back to Form</a>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>