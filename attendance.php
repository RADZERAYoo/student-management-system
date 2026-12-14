
<?php

require_once "includes/auth.php";
require_once "config/database.php";

$today = date('Y-m-d');
$selectedDate = $_POST['attendance_date']
    ?? $_GET['date']
    ?? $today;

$message = "";
$error = "";

// Validate selected date
$dateObject = DateTime::createFromFormat('!Y-m-d', $selectedDate);

if (!$dateObject || $dateObject->format('Y-m-d') !== $selectedDate) {
    $selectedDate = $today;
    $error = "Invalid attendance date.";
}

// Fetch all students
$stmt = $conn->query(
    "SELECT id, student_code, name, course
     FROM students ORDER BY name ASC"
);

$students = $stmt->fetchAll();

// Save attendance
if ($_SERVER["REQUEST_METHOD"] === "POST" && !$error) {

    $statuses = $_POST['status'] ?? [];

    $validStatuses = ['Present', 'Absent', 'Late'];

    try {

        $conn->beginTransaction();

        $checkStudent = $conn->prepare(
            "SELECT id FROM students WHERE id = :id"
        );

        $saveAttendance = $conn->prepare("
            INSERT INTO attendance
            (student_id, attendance_date, status)
            VALUES (:student_id, :attendance_date, :status)

            ON DUPLICATE KEY UPDATE
            status = VALUES(status)
        ");

        foreach ($statuses as $studentId => $status) {

            $studentId = filter_var(
                $studentId,
                FILTER_VALIDATE_INT
            );

            if (!$studentId || !in_array($status, $validStatuses, true)) {
                throw new Exception("Invalid attendance information.");
            }

            $checkStudent->execute([':id' => $studentId]);

            if (!$checkStudent->fetch()) {
                throw new Exception("Student not found.");
            }

            $saveAttendance->execute([
                ':student_id' => $studentId,
                ':attendance_date' => $selectedDate,
                ':status' => $status
            ]);
        }

        $conn->commit();

        $message = "Attendance saved successfully!";

    } catch (Throwable $e) {

        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        $error = "Unable to save attendance. Please try again.";
    }
}

// Get existing attendance for selected date

$stmt = $conn->prepare("
    SELECT student_id, status
    FROM attendance
    WHERE attendance_date = :date
");

$stmt->execute([':date' => $selectedDate]);

$existingRecords = $stmt->fetchAll();

$attendanceMap = [];

foreach ($existingRecords as $record) {
    $attendanceMap[$record['student_id']] = $record['status'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Attendance Management</title>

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
            <a href="attendance.php" class="active">Attendance</a>
            <a href="logout.php">Logout</a>
            <a href="admin_profile.php">Admin Profile</a>
            <a href="change_password.php">Change Password</a>
        </nav>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <h2>Attendance Management</h2>

            <span>
                Welcome,
                <?= htmlspecialchars($_SESSION['admin_username']) ?>
            </span>

        </header>

        <section class="table-section">

            <h2>Student Attendance Register</h2>

            <?php if ($message): ?>
                <p class="success">
                    <?= htmlspecialchars($message) ?>
                </p>
            <?php endif; ?>

            <?php if ($error): ?>
                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <form method="GET" style="margin:20px 0;">

                <label>Select Attendance Date:</label>

                <input
                    type="date"
                    name="date"
                    value="<?= htmlspecialchars($selectedDate) ?>"
                    max="<?= $today ?>"
                    required
                >

                <button type="submit">Load Students</button>

            </form>

            <form method="POST">

                <input
                    type="hidden"
                    name="attendance_date"
                    value="<?= htmlspecialchars($selectedDate) ?>"
                >

                <table>

                    <thead>

                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Attendance Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (count($students) > 0): ?>

                            <?php foreach ($students as $student): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($student['student_code'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($student['name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($student['course']) ?>
                                    </td>

                                    <td>

                                        <select
                                            name="status[<?= $student['id'] ?>]"
                                            required
                                        >

                                            <option value="Present"
                                                <?= ($attendanceMap[$student['id']] ?? '') === 'Present' ? 'selected' : '' ?>>
                                                Present
                                            </option>

                                            <option value="Absent"
                                                <?= ($attendanceMap[$student['id']] ?? '') === 'Absent' ? 'selected' : '' ?>>
                                                Absent
                                            </option>

                                            <option value="Late"
                                                <?= ($attendanceMap[$student['id']] ?? '') === 'Late' ? 'selected' : '' ?>>
                                                Late
                                            </option>

                                        </select>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4">
                                    No students registered yet.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

                <?php if (count($students) > 0): ?>

                    <br>

                    <button type="submit">
                        Save Attendance
                    </button>

                <?php endif; ?>

            </form>

        </section>

    </main>

</div>

</body>
</html>
