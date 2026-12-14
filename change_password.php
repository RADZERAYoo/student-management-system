
<?php

require_once "includes/auth.php";
require_once "config/database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Fetch existing password
    $stmt = $conn->prepare(
        "SELECT password FROM admins WHERE id = :id"
    );

    $stmt->execute([
        ":id" => $_SESSION["admin_id"]
    ]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin) {

        $error = "Admin account not found.";

    } elseif (
        !password_verify($currentPassword, $admin["password"])
    ) {

        $error = "Your current password is incorrect.";

    } elseif (strlen($newPassword) < 8) {

        $error = "New password must contain at least 8 characters.";

    } elseif ($newPassword !== $confirmPassword) {

        $error = "New passwords do not match.";

    } elseif ($currentPassword === $newPassword) {

        $error = "New password must be different from your current password.";

    } else {

        try {

            // Securely hash new password
            $hashedPassword = password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            );

            // Update password in database
            $update = $conn->prepare(
                "UPDATE admins
                 SET password = :password
                 WHERE id = :id"
            );

            $update->execute([
                ":password" => $hashedPassword,
                ":id" => $_SESSION["admin_id"]
            ]);

            // Regenerate session ID
            session_regenerate_id(true);

            $success = "Password changed successfully!";

        } catch (PDOException $e) {

            $error = "Unable to change password. Please try again.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Change Password</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <h2>StudentMS</h2>

        <nav>
            <a href="index.php">Dashboard</a>
            <a href="students.php">All Students</a>
            <a href="add_student.php">Add Student</a>
            <a href="attendance.php">Attendance</a>
            <a href="analytics.php">Analytics</a>
            <a href="admin_profile.php">Admin Profile</a>
            <a href="change_password.php" class="active">Change Password</a>
            <a href="logout.php">Logout</a>
        </nav>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <h2>Change Password</h2>

            <span>
                Welcome,
                <?= htmlspecialchars($_SESSION["admin_username"]) ?>
            </span>

        </header>

        <div class="form-container">

            <h2>Update Your Password</h2>

            <?php if ($error): ?>

                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>

            <?php if ($success): ?>

                <p class="success">
                    <?= htmlspecialchars($success) ?>
                </p>

            <?php endif; ?>

            <form method="POST">

                <div class="form-group">

                    <label>Current Password *</label>

                    <input
                        type="password"
                        name="current_password"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>New Password *</label>

                    <input
                        type="password"
                        name="new_password"
                        minlength="8"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Confirm New Password *</label>

                    <input
                        type="password"
                        name="confirm_password"
                        minlength="8"
                        required
                    >

                </div>

                <button type="submit">
                    Change Password
                </button>

                <a href="index.php" class="btn">
                    Back to Dashboard
                </a>

            </form>

        </div>

    </main>

</div>

</body>

</html>
