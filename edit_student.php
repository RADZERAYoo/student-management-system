
<?php

require_once "includes/auth.php";
require_once "config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: students.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);

$student = $stmt->fetch();

if (!$student) {
    header("Location: students.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address'] ?? '');

    if ($name === "" || $email === "" || $phone === "" || $course === "") {
        $error = "Please fill in all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";

    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $error = "Select a valid gender.";

    } else {

        try {

            $sql = "UPDATE students SET
                    name = :name,
                    email = :email,
                    phone = :phone,
                    course = :course,
                    gender = :gender,
                    address = :address
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone,
                ':course' => $course,
                ':gender' => $gender,
                ':address' => $address,
                ':id' => $id
            ]);

            header("Location: students.php?updated=1");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() == 23000) {
                $error = "This email is already used by another student.";
            } else {
                $error = "Unable to update student.";
            }
        }
    }

    $student = array_merge($student, [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'course' => $course,
        'gender' => $gender,
        'address' => $address
    ]);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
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
            <a href="logout.php">Logout</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <h2>Edit Student</h2>
        </header>

        <div class="form-container">

            <h2>Update Student Details</h2>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required
                    value="<?= htmlspecialchars($student['name']) ?>">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required
                    value="<?= htmlspecialchars($student['email']) ?>">
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone" required
                    value="<?= htmlspecialchars($student['phone']) ?>">
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <input type="text" name="course" required
                    value="<?= htmlspecialchars($student['course']) ?>">
                </div>

                <div class="form-group">
                    <label>Gender</label>

                    <select name="gender" required>
                        <option value="Male" <?= $student['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $student['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                        <option value="Other" <?= $student['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" rows="4"><?= htmlspecialchars($student['address'] ?? '') ?></textarea>
                </div>

                <button type="submit">Update Student</button>

                <a href="students.php" class="btn">Cancel</a>

            </form>

        </div>

    </main>

</div>

</body>
</html>
