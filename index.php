
<?php

require_once "includes/auth.php";
require_once "config/database.php";

// Count total students
$stmt = $conn->query("SELECT COUNT(*) AS total FROM students");
$totalStudents = $stmt->fetch()['total'];

// Count male students
$stmt = $conn->query(
    "SELECT COUNT(*) AS total FROM students WHERE gender = 'Male'"
);
$maleStudents = $stmt->fetch()['total'];

// Count female students
$stmt = $conn->query(
    "SELECT COUNT(*) AS total FROM students WHERE gender = 'Female'"
);
$femaleStudents = $stmt->fetch()['total'];

// Get recent students
$stmt = $conn->query(
    "SELECT * FROM students ORDER BY id DESC LIMIT 5"
);
$recentStudents = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->

    <aside class="sidebar">

        <h2>StudentMS</h2>

 <nav>
       <a href="index.php" class="active">Dashboard</a>
       <a href="students.php">All Students</a>
       <a href="add_student.php">Add Student</a>
       <a href="attendance.php">Attendance</a>
       <a href="logout.php">Logout</a>
       <a href="analytics.php">Analytics</a>
       <a href="admin_profile.php">Admin Profile</a>
       <a href="change_password.php">Change Password</a>
       <a href="manage_admins.php">Manage Admins</a>
 </nav>

    </aside>

    <!-- Main Content -->

    <main class="main-content">

        <header class="topbar">
            <h2>Dashboard</h2>

            <div>
                Welcome,
                <strong>
                    <?= htmlspecialchars($_SESSION['admin_username']) ?>
                </strong>
            </div>
        </header>

        <section class="welcome">
            <h1>Welcome to Student Management System</h1>
            <p>Manage your student records easily from one place.</p>
        </section>

        <!-- Statistics -->

        <section class="stats">

            <div class="stat-card">
                <h3>Total Students</h3>
                <p><?= $totalStudents ?></p>
            </div>

            <div class="stat-card">
                <h3>Male Students</h3>
                <p><?= $maleStudents ?></p>
            </div>

            <div class="stat-card">
                <h3>Female Students</h3>
                <p><?= $femaleStudents ?></p>
            </div>

        </section>

        <!-- Recent Students -->

        <section class="table-section">

            <div class="table-heading">
                <h2>Recently Added Students</h2>
                <a href="students.php">View All</a>
            </div>

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($recentStudents) > 0): ?>

                        <?php foreach ($recentStudents as $student): ?>

                            <tr>
                                <td><?= $student['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($student['name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($student['email']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($student['course']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4">
                                No students added yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </section>

    </main>

</div>

<script src="assets/js/script.js"></script>

</body>
</html>
