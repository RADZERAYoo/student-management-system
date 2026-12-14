
<?php

require_once "includes/auth.php";
require_once "config/database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $address = trim($_POST["address"] ?? "");

    if (
        $name === "" ||
        $email === "" ||
        $phone === "" ||
        $course === ""
    ) {
        $error = "Please fill in all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $error = "Please select a valid gender.";

    } else {

        
try {

    $sql = "INSERT INTO students
            (name, email, phone, course, gender, address)
            VALUES
            (:name, :email, :phone, :course, :gender, :address)";

    // Prepare the SQL query
    $stmt = $conn->prepare($sql);

    // Execute the query
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':course' => $course,
        ':gender' => $gender,
        ':address' => $address
    ]);

    // Get newly created student ID
    $newStudentId = $conn->lastInsertId();

    // Generate student code
    $studentCode = "STU" . str_pad($newStudentId, 4, "0", STR_PAD_LEFT);

    // Save student code
    $update = $conn->prepare(
        "UPDATE students SET student_code = :code WHERE id = :id"
    );

    $update->execute([
        ':code' => $studentCode,
        ':id' => $newStudentId
    ]);

    // Redirect after successful registration
    header("Location: students.php?added=1");
    exit;

} catch (PDOException $e) {

    if ($e->getCode() == 23000) {
        $error = "This email address is already registered.";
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
    <title>Add Student</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>StudentMS</h2>

        <nav>
            <a href="index.php">Dashboard</a>
            <a href="students.php">All Students</a>
            <a href="add_student.php" class="active">Add Student</a>
            <a href="logout.php">Logout</a>
            <a href="analytics.php">Analytics</a>
            <a href="admin_profile.php">Admin Profile</a>
            <a href="change_password.php">Change Password</a>
            <a href="manage_admins.php">Manage Admins</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <h2>Add New Student</h2>
            <span>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
        </header>

        <div class="form-container">

            <h2>Student Registration Form</h2>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" required
                    value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" required
                    value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Course *</label>
                    <select name="course" required>
                        <option value="">Select Course</option>
                        <option value="BCA">BCA</option>
                        <option value="BBA">BBA</option>
                        <option value="B.Tech">B.Tech</option>
                        <option value="MCA">MCA</option>
                        <option value="MBA">MBA</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" rows="4"></textarea>
                </div>

                <button type="submit">Save Student</button>

                <a href="students.php" class="btn">View Students</a>

            </form>

        </div>

    </main>

</div>

</body>
</html>
