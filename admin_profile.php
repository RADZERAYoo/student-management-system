
<?php

require_once "includes/auth.php";
require_once "config/database.php";

$error = "";
$success = "";

$adminId = $_SESSION["admin_id"];

// Fetch current admin details
$stmt = $conn->prepare(
    "SELECT id, username, email, created_at
     FROM admins
     WHERE id = :id"
);

$stmt->execute([":id" => $adminId]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    die("Admin account not found.");
}

// Update profile
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($username === "" || $email === "") {
        $error = "Please fill in all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } else {

        try {

            $update = $conn->prepare(
                "UPDATE admins
                 SET username = :username, email = :email
                 WHERE id = :id"
            );

            $update->execute([
                ":username" => $username,
                ":email" => $email,
                ":id" => $adminId
            ]);

            // Update session username
            $_SESSION["admin_username"] = $username;

            $success = "Profile updated successfully!";

            // Refresh displayed details
            $stmt->execute([":id" => $adminId]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            if ($e->getCode() == "23000") {
                $error = "This username is already taken.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Profile</title>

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
            <a href="admin_profile.php" class="active">Admin Profile</a>
            <a href="change_password.php">Change Password</a>
            <a href="logout.php">Logout</a>
        </nav>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <h2>Admin Profile</h2>

            <span>
                Welcome,
                <?= htmlspecialchars($_SESSION["admin_username"]) ?>
            </span>
        </header>

        <div class="form-container">

            <h2>Manage Your Profile</h2>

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

                    <label>Admin ID</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($admin["id"]) ?>"
                        disabled
                    >

                </div>

                <div class="form-group">

                    <label>Username *</label>

                    <input
                        type="text"
                        name="username"
                        value="<?= htmlspecialchars($admin["username"]) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Email Address *</label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($admin["email"] ?? "") ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Account Created</label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($admin["created_at"]) ?>"
                        disabled
                    >

                </div>

                <button type="submit">
                    Update Profile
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
