
<?php

require_once "includes/auth.php";
require_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: students.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: students.php");
    exit;
}

$stmt = $conn->prepare("DELETE FROM students WHERE id = :id");

$stmt->execute([':id' => $id]);

if ($stmt->rowCount() > 0) {
    header("Location: students.php?deleted=1");
} else {
    header("Location: students.php");
}

exit;

?>
