
<?php

require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/super_admin.php";

$error = "";
$success = "";

$adminId = (int) $_SESSION["admin_id"];

// CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["csrf_token"];

$validRoles = ["admin", "super_admin"];

// Handle actions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($csrfToken, $_POST["csrf_token"])
    ) {
        $error = "Invalid request. Please refresh the page.";

    } else {

        $action = $_POST["action"] ?? "";

        try {

            // ADD ADMIN
            if ($action === "add") {

                $username = trim($_POST["username"] ?? "");
                $email = trim($_POST["email"] ?? "");
                $password = $_POST["password"] ?? "";
                $role = $_POST["role"] ?? "admin";

                if ($username === "" || $email === "" || $password === "") {
                    $error = "Please fill in all required fields.";

                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = "Enter a valid email address.";

                } elseif (strlen($password) < 8) {
                    $error = "Password must contain at least 8 characters.";

                } elseif (!in_array($role, $validRoles, true)) {
                    $error = "Invalid administrator role.";

                } else {

                    $hashedPassword = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $stmt = $conn->prepare(
                        "INSERT INTO admins (username, email, password, role)
                         VALUES (:username, :email, :password, :role)"
                    );

                    $stmt->execute([
                        ":username" => $username,
                        ":email" => $email,
                        ":password" => $hashedPassword,
                        ":role" => $role
                    ]);

                    $success = "Administrator created successfully!";
                }
            }

            // UPDATE ADMIN
            elseif ($action === "update") {

                $editId = (int) ($_POST["admin_id"] ?? 0);
                $username = trim($_POST["username"] ?? "");
                $email = trim($_POST["email"] ?? "");
                $password = $_POST["password"] ?? "";
                $role = $_POST["role"] ?? "";

                if ($editId <= 0 || $username === "" || $email === "") {
                    $error = "Please enter valid administrator details.";

                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = "Enter a valid email address.";

                } elseif (!in_array($role, $validRoles, true)) {
                    $error = "Invalid administrator role.";

                } elseif ($password !== "" && strlen($password) < 8) {
                    $error = "Password must contain at least 8 characters.";

                } elseif ($editId === $adminId) {
                    $error = "You cannot change your own role here. You can update your profile separately.";

                } else {

                    $conn->beginTransaction();

                    $check = $conn->prepare(
                        "SELECT role FROM admins WHERE id = :id FOR UPDATE"
                    );

                    $check->execute([":id" => $editId]);
                    $oldRole = $check->fetchColumn();

                    if ($oldRole === false) {
                        throw new Exception("Administrator not found.");
                    }

                    // Prevent removing the last super admin
                    if (
                        $oldRole === "super_admin" &&
                        $role !== "super_admin"
                    ) {

                        $count = (int) $conn->query(
                            "SELECT COUNT(*) FROM admins
                             WHERE role = 'super_admin'"
                        )->fetchColumn();

                        if ($count <= 1) {
                            throw new Exception(
                                "You cannot demote the last Super Admin."
                            );
                        }
                    }

                    if ($password !== "") {

                        $hashedPassword = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        $stmt = $conn->prepare(
                            "UPDATE admins
                             SET username = :username,
                                 email = :email,
                                 password = :password,
                                 role = :role
                             WHERE id = :id"
                        );

                        $stmt->execute([
                            ":username" => $username,
                            ":email" => $email,
                            ":password" => $hashedPassword,
                            ":role" => $role,
                            ":id" => $editId
                        ]);

                    } else {

                        $stmt = $conn->prepare(
                            "UPDATE admins
                             SET username = :username,
                                 email = :email,
                                 role = :role
                             WHERE id = :id"
                        );

                        $stmt->execute([
                            ":username" => $username,
                            ":email" => $email,
                            ":role" => $role,
                            ":id" => $editId
                        ]);
                    }

                    $conn->commit();

                    $success = "Administrator updated successfully!";
                }
            }

            // DELETE ADMIN
            elseif ($action === "delete") {

                $deleteId = (int) ($_POST["admin_id"] ?? 0);

                if ($deleteId <= 0) {
                    $error = "Invalid administrator.";

                } elseif ($deleteId === $adminId) {
                    $error = "You cannot delete your own account.";

                } else {

                    $conn->beginTransaction();

                    $check = $conn->prepare(
                        "SELECT role FROM admins WHERE id = :id FOR UPDATE"
                    );

                    $check->execute([":id" => $deleteId]);
                    $deleteRole = $check->fetchColumn();

                    if ($deleteRole === false) {
                        throw new Exception("Administrator not found.");
                    }

                    if ($deleteRole === "super_admin") {

                        $count = (int) $conn->query(
                            "SELECT COUNT(*) FROM admins
                             WHERE role = 'super_admin'"
                        )->fetchColumn();

                        if ($count <= 1) {
                            throw new Exception(
                                "You cannot delete the last Super Admin."
                            );
                        }
                    }

                    $stmt = $conn->prepare(
                        "DELETE FROM admins WHERE id = :id"
                    );

                    $stmt->execute([":id" => $deleteId]);

                    $conn->commit();

                    $success = "Administrator deleted successfully!";
                }
            }

            else {
                $error = "Invalid action.";
            }

            if ($conn->inTransaction()) {
                $conn->commit();
            }

        } catch (Exception $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            if ($e instanceof PDOException && $e->getCode() == "23000") {
                $error = "This username or email is already registered.";
            } else {
                $error = $e->getMessage();
            }
        }
    }
}

// Fetch admin for editing
$editAdmin = null;

if (isset($_GET["edit"])) {

    $editId = (int) $_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT id, username, email, role, created_at
         FROM admins WHERE id = :id"
    );

    $stmt->execute([":id" => $editId]);
    $editAdmin = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch all admins
$stmt = $conn->query(
    "SELECT id, username, email, role, created_at
     FROM admins
     ORDER BY id DESC"
);

$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Administrators</title>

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
            <a href="admin_profile.php">Admin Profile</a>
            <a href="change_password.php">Change Password</a>
            <a href="manage_admins.php" class="active">Manage Admins</a>
            <a href="logout.php">Logout</a>
        </nav>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <h2>Administrator Management</h2>
            <span>Welcome, <?= htmlspecialchars($_SESSION["admin_username"]) ?></span>
        </header>

        <div class="welcome">
            <h1>Manage Administrators</h1>
            <p>Create accounts and assign administrator permissions.</p>
        </div>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>


        <!-- ADD / EDIT FORM -->

        <section class="form-container">

            <?php if ($editAdmin): ?>

                <h2>Edit Administrator</h2>

                <form method="POST">

                    <input type="hidden" name="csrf_token"
                           value="<?= htmlspecialchars($csrfToken) ?>">

                    <input type="hidden" name="action" value="update">

                    <input type="hidden" name="admin_id"
                           value="<?= (int) $editAdmin["id"] ?>">

                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" name="username"
                               value="<?= htmlspecialchars($editAdmin["username"]) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email"
                               value="<?= htmlspecialchars($editAdmin["email"] ?? "") ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="password" minlength="8"
                               placeholder="Leave blank to keep current password">
                    </div>

                    <div class="form-group">
                        <label>Administrator Role *</label>
                        <select name="role" required>
                            <option value="admin"
                                <?= $editAdmin["role"] === "admin" ? "selected" : "" ?>>
                                Admin
                            </option>

                            <option value="super_admin"
                                <?= $editAdmin["role"] === "super_admin" ? "selected" : "" ?>>
                                Super Admin
                            </option>
                        </select>
                    </div>

                    <button type="submit">Save Changes</button>

                    <a href="manage_admins.php" class="btn">Cancel</a>

                </form>

            <?php else: ?>

                <h2>Add New Administrator</h2>

                <form method="POST">

                    <input type="hidden" name="csrf_token"
                           value="<?= htmlspecialchars($csrfToken) ?>">

                    <input type="hidden" name="action" value="add">

                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" name="username" required>
                    </div>

                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password"
                               minlength="8" required>
                    </div>

                    <div class="form-group">
                        <label>Administrator Role *</label>
                        <select name="role" required>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>

                    <button type="submit">Create Administrator</button>

                </form>

            <?php endif; ?>

        </section>


        <!-- ADMIN TABLE -->

        <section class="table-section">

            <div class="table-heading">
                <h2>Registered Administrators</h2>
                <span>Total: <?= count($admins) ?></span>
            </div>

            <div style="overflow-x:auto;">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($admins as $admin): ?>

                        <tr>

                            <td><?= (int) $admin["id"] ?></td>

                            <td>
                                <?= htmlspecialchars($admin["username"]) ?>

                                <?php if ((int) $admin["id"] === $adminId): ?>
                                    <strong>(You)</strong>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($admin["email"] ?? "Not added") ?>
                            </td>

                            <td>
                                <span class="role-badge <?= $admin["role"] === "super_admin" ? "super-role" : "admin-role" ?>">
                                    <?= $admin["role"] === "super_admin" ? "Super Admin" : "Admin" ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars($admin["created_at"]) ?>
                            </td>

                            <td>

                                <?php if ((int) $admin["id"] !== $adminId): ?>

                                    <a class="btn"
                                       href="manage_admins.php?edit=<?= (int) $admin["id"] ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Delete this administrator account?');">

                                        <input type="hidden" name="csrf_token"
                                               value="<?= htmlspecialchars($csrfToken) ?>">

                                        <input type="hidden" name="action"
                                               value="delete">

                                        <input type="hidden" name="admin_id"
                                               value="<?= (int) $admin["id"] ?>">

                                        <button type="submit" class="btn-danger">
                                            Delete
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span>Own Account</span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
