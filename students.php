
<?php

require_once "includes/auth.php";
require_once "config/database.php";

$search = trim($_GET['search'] ?? '');

if ($search !== '') {

    $sql = "SELECT * FROM students
            WHERE name LIKE :search
            OR email LIKE :search
            OR course LIKE :search
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute([':search' => "%$search%"]);

} else {

    $stmt = $conn->query(
        "SELECT * FROM students ORDER BY id DESC"
    );
}

$students = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Students</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <h2>StudentMS</h2>

        <nav>
            <a href="index.php">Dashboard</a>
            <a href="students.php" class="active">All Students</a>
            <a href="add_student.php">Add Student</a>
            <a href="logout.php">Logout</a>
            <a href="analytics.php">Analytics</a>
            <a href="admin_profile.php">Admin Profile</a>
            <a href="change_password.php">Change Password</a>
        </nav>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <h2>All Students</h2>
            <span>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
        </header>

        <section class="table-section">

            <div class="table-heading">
                <h2>Student Records</h2>

                <a href="add_student.php" class="btn">
                    + Add Student
                </a>
            </div>

            <?php if (isset($_GET['added'])): ?>
                <p class="success">Student added successfully!</p>
            <?php endif; ?>

            <?php if (isset($_GET['updated'])): ?>
                <p class="success">Student updated successfully!</p>
            <?php endif; ?>

            <?php if (isset($_GET['deleted'])): ?>
                <p class="success">Student deleted successfully!</p>
            <?php endif; ?>

            <form method="GET" style="margin-bottom:20px;">

                <input
                    type="text"
                    name="search"
                    placeholder="Search by name, email or course..."
                    value="<?= htmlspecialchars($search) ?>"
                    style="padding:12px; width:70%; max-width:400px;"
                >

                <button type="submit">Search</button>

                <a href="students.php" class="btn">Reset</a>

            </form>

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Gender</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($students) > 0): ?>

                        <?php foreach ($students as $student): ?>

                            <tr>

                                <td><?= $student['id'] ?></td>

                                <td><?= htmlspecialchars($student['name']) ?></td>

                                <td><?= htmlspecialchars($student['email']) ?></td>

                                <td><?= htmlspecialchars($student['phone']) ?></td>

                                <td><?= htmlspecialchars($student['course']) ?></td>

                                <td><?= htmlspecialchars($student['gender'] ?? '') ?></td>

                                <td>

                                    <td>

                                            <a
                                               href="student_profile.php?id=<?= $student['id'] ?>"
                                                   class="btn"
                                                   >View</a>

                                            <a
                                               href="edit_student.php?id=<?= $student['id'] ?>"
                                                   class="btn btn-edit"
                                                   >Edit</a>

                                    <form
                                        action="delete_student.php"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirmDelete();"
                                    >
                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= $student['id'] ?>"
                                        >

                                        <button type="submit" class="btn-delete">
                                            Delete
                                        </button>
                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">No students found.</td>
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
