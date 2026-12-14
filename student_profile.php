
<?php

require_once "includes/auth.php";
require_once "config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: students.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT * FROM students WHERE id = :id"
);

$stmt->execute([':id' => $id]);

$student = $stmt->fetch();

if (!$student) {
    header("Location: students.php");
    exit;
}

// Get attendance statistics

$stmt = $conn->prepare("
    SELECT
        COUNT(*) AS total_days,
        SUM(status = 'Present') AS present_days,
        SUM(status = 'Absent') AS absent_days,
        SUM(status = 'Late') AS late_days
    FROM attendance
    WHERE student_id = :id
");

$stmt->execute([':id' => $id]);

$attendance = $stmt->fetch();

$totalDays = (int)$attendance['total_days'];
$presentDays = (int)$attendance['present_days'];
$absentDays = (int)$attendance['absent_days'];
$lateDays = (int)$attendance['late_days'];

$percentage = $totalDays > 0
    ? round(($presentDays / $totalDays) * 100, 2)
    : 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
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
            <a href="logout.php">Logout</a>
        </nav>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <h2>Student Profile</h2>
            <span>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
        </header>

        <section class="form-container">

            <h2>
                <?= htmlspecialchars($student['name']) ?>
            </h2>

            <div class="profile-details">

                <p><strong>Student ID:</strong>
                    <?= htmlspecialchars($student['student_code'] ?? 'Not assigned') ?>
                </p>

                <p><strong>Name:</strong>
                    <?= htmlspecialchars($student['name']) ?>
                </p>

                <p><strong>Email:</strong>
                    <?= htmlspecialchars($student['email']) ?>
                </p>

                <p><strong>Phone:</strong>
                    <?= htmlspecialchars($student['phone']) ?>
                </p>

                <p><strong>Course:</strong>
                    <?= htmlspecialchars($student['course']) ?>
                </p>

                <p><strong>Gender:</strong>
                    <?= htmlspecialchars($student['gender']) ?>
                </p>

                <p><strong>Address:</strong>
                    <?= nl2br(htmlspecialchars($student['address'] ?? 'Not provided')) ?>
                </p>

                <p><strong>Registered On:</strong>
                    <?= htmlspecialchars($student['created_at']) ?>
                </p>

            </div>

        </section>

        <section class="stats">

            <div class="stat-card">
                <h3>Total Attendance Records</h3>
                <p><?= $totalDays ?></p>
            </div>

            <div class="stat-card">
                <h3>Present Days</h3>
                <p><?= $presentDays ?></p>
            </div>

            <div class="stat-card">
                <h3>Absent Days</h3>
                <p><?= $absentDays ?></p>
            </div>

            <div class="stat-card">
                <h3>Attendance Percentage</h3>
                <p><?= $percentage ?>%</p>
            </div>

        </section>

        <a href="students.php" class="btn">Back to Students</a>

        <a href="attendance.php" class="btn">Manage Attendance</a>

    </main>

</div>

</body>
</html>
