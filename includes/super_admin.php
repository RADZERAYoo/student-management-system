
<?php

// This file must be included after database.php and auth.php.

$stmt = $conn->prepare(
    "SELECT role FROM admins WHERE id = :id"
);

$stmt->execute([
    ":id" => $_SESSION["admin_id"]
]);

$currentAdminRole = $stmt->fetchColumn();

if ($currentAdminRole !== "super_admin") {
    http_response_code(403);
    exit(
        "Access denied. Only Super Admins can manage administrator accounts."
    );
}
