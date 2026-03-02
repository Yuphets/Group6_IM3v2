<?php
include '../config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Fetch the employee
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$employee = $stmt->fetch();

if (!$employee) {
    header('Location: index.php');
    exit;
}

// Fetch all departments for dropdown
$depts = $pdo->query("SELECT id, name FROM departments ORDER BY name");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $department_id = $_POST['department_id'];
    $hourly_rate = $_POST['hourly_rate'];
    $hire_date = $_POST['hire_date'];

    $update = $pdo->prepare("UPDATE employees SET first_name=?, last_name=?, email=?, department_id=?, hourly_rate=?, hire_date=? WHERE id=?");
    $update->execute([$first_name, $last_name, $email, $department_id, $hourly_rate, $hire_date, $id]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Employee</h2>
    <form method="post">
        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($employee['first_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($employee['last_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($employee['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Department</label>
            <select name="department_id" class="form-control" required>
                <option value="">Select Department</option>
                <?php while($dept = $depts->fetch()): ?>
                    <option value="<?= $dept['id'] ?>" <?= $dept['id'] == $employee['department_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($dept['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Hourly Rate ($)</label>
            <input type="number" step="0.01" name="hourly_rate" class="form-control" value="<?= htmlspecialchars($employee['hourly_rate']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Hire Date</label>
            <input type="date" name="hire_date" class="form-control" value="<?= htmlspecialchars($employee['hire_date']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>