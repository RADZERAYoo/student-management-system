
<?php
require_once "includes/auth.php";
require_once "config/database.php";

// 1. Total registered students
$totalStudents = (int) $conn->query(
    "SELECT COUNT(*) FROM students"
)->fetchColumn();

// 2. Today's attendance statistics
$todayAttendance = [
    "Present" => 0,
    "Absent" => 0,
    "Late" => 0
];

$stmt = $conn->query("
    SELECT status, COUNT(*) AS total
    FROM attendance
    WHERE attendance_date = CURDATE()
    GROUP BY status
");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $todayAttendance[$row["status"]] = (int) $row["total"];
}

// 3. Students grouped by course
$courseLabels = [];
$courseCounts = [];

$stmt = $conn->query("
    SELECT course, COUNT(*) AS total
    FROM students
    GROUP BY course
    ORDER BY total DESC
");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $courseLabels[] = $row["course"];
    $courseCounts[] = (int) $row["total"];
}

// 4. Monthly registrations (last 6 months)
$monthlyLabels = [];
$monthlyCounts = [];
$monthlyData = [];

$stmt = $conn->prepare("
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key,
           COUNT(*) AS total
    FROM students
    WHERE created_at >= :start_date
    GROUP BY month_key
");

$startDate = date("Y-m-01", strtotime("-5 months"));

$stmt->execute([":start_date" => $startDate]);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $monthlyData[$row["month_key"]] = (int) $row["total"];
}

for ($i = 5; $i >= 0; $i--) {
    $monthDate = strtotime("-$i months");
    $monthKey = date("Y-m", $monthDate);

    $monthlyLabels[] = date("M Y", $monthDate);
    $monthlyCounts[] = $monthlyData[$monthKey] ?? 0;
}

// 5. Attendance trend (last 7 days)
$attendanceDates = [];
$presentCounts = [];
$absentCounts = [];
$lateCounts = [];
$attendanceData = [];

$stmt = $conn->query("
    SELECT attendance_date, status, COUNT(*) AS total
    FROM attendance
    WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
      AND attendance_date <= CURDATE()
    GROUP BY attendance_date, status
");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $dateKey = $row["attendance_date"];

    if (!isset($attendanceData[$dateKey])) {
        $attendanceData[$dateKey] = [
            "Present" => 0,
            "Absent" => 0,
            "Late" => 0
        ];
    }

    $attendanceData[$dateKey][$row["status"]] = (int) $row["total"];
}

for ($i = 6; $i >= 0; $i--) {
    $dateKey = date("Y-m-d", strtotime("-$i days"));

    $attendanceDates[] = date("D", strtotime($dateKey));
    $presentCounts[] = $attendanceData[$dateKey]["Present"] ?? 0;
    $absentCounts[] = $attendanceData[$dateKey]["Absent"] ?? 0;
    $lateCounts[] = $attendanceData[$dateKey]["Late"] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>Student Admin</h2>

        <nav>
            <a href="index.php">Dashboard</a>
            <a href="students.php">All Students</a>
            <a href="add_student.php">Add Student</a>
            <a href="attendance.php">Attendance</a>
            <a href="analytics.php" class="active">Analytics</a>
            <a href="logout.php">Logout</a>
            <a href="manage_admins.php">Manage Admins</a>
        </nav>
    </aside>

    <main class="main-content">

        <div class="topbar">
            <h2>Analytics Dashboard</h2>
            <span>Welcome, <?= htmlspecialchars($_SESSION["admin_username"]) ?></span>
        </div>

        <div class="welcome">
            <h1>Visual Reports & Statistics</h1>
            <p>Get an overview of student registrations and attendance.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats">

            <div class="stat-card">
                <h3>Total Students</h3>
                <h2><?= $totalStudents ?></h2>
            </div>

            <div class="stat-card">
                <h3>Present Today</h3>
                <h2><?= $todayAttendance["Present"] ?></h2>
            </div>

            <div class="stat-card">
                <h3>Absent Today</h3>
                <h2><?= $todayAttendance["Absent"] ?></h2>
            </div>

            <div class="stat-card">
                <h3>Late Today</h3>
                <h2><?= $todayAttendance["Late"] ?></h2>
            </div>

        </div>

        <!-- Charts -->
        <div class="analytics-grid">

            <section class="chart-card">
                <h3>Today's Attendance</h3>
                <canvas id="attendanceChart"></canvas>
            </section>

            <section class="chart-card">
                <h3>Students by Course</h3>
                <canvas id="courseChart"></canvas>
            </section>

            <section class="chart-card">
                <h3>Monthly Student Registrations</h3>
                <canvas id="monthlyChart"></canvas>
            </section>

            <section class="chart-card">
                <h3>Attendance – Last 7 Days</h3>
                <canvas id="attendanceTrendChart"></canvas>
            </section>

        </div>

    </main>
</div>

<script>
// Today's attendance pie chart
new Chart(document.getElementById("attendanceChart"), {
    type: "doughnut",
    data: {
        labels: ["Present", "Absent", "Late"],
        datasets: [{
            data: <?= json_encode(array_values($todayAttendance)) ?>,
            backgroundColor: ["#22c55e", "#ef4444", "#f59e0b"]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true
    }
});

// Students by course
new Chart(document.getElementById("courseChart"), {
    type: "bar",
    data: {
        labels: <?= json_encode($courseLabels) ?>,
        datasets: [{
            label: "Number of Students",
            data: <?= json_encode($courseCounts) ?>,
            backgroundColor: "#3b82f6"
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});

// Monthly registrations
new Chart(document.getElementById("monthlyChart"), {
    type: "line",
    data: {
        labels: <?= json_encode($monthlyLabels) ?>,
        datasets: [{
            label: "New Students",
            data: <?= json_encode($monthlyCounts) ?>,
            borderColor: "#8b5cf6",
            backgroundColor: "rgba(139, 92, 246, 0.15)",
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});

// Attendance over the last 7 days
new Chart(document.getElementById("attendanceTrendChart"), {
    type: "line",
    data: {
        labels: <?= json_encode($attendanceDates) ?>,
        datasets: [
            {
                label: "Present",
                data: <?= json_encode($presentCounts) ?>,
                borderColor: "#22c55e",
                tension: 0.3
            },
            {
                label: "Absent",
                data: <?= json_encode($absentCounts) ?>,
                borderColor: "#ef4444",
                tension: 0.3
            },
            {
                label: "Late",
                data: <?= json_encode($lateCounts) ?>,
                borderColor: "#f59e0b",
                tension: 0.3
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});
</script>

</body>
</html>
