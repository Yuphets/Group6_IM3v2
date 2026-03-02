<?php
include '../config.php';
// Fetch departments for dropdown
$depts = $pdo->query("SELECT id, name FROM departments ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $department_id = $_POST['department_id'];
    $hourly_rate = $_POST['hourly_rate'];
    $hire_date = $_POST['hire_date'];

    $stmt = $pdo->prepare("INSERT INTO employees (first_name, last_name, email, department_id, hourly_rate, hire_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$first_name, $last_name, $email, $department_id, $hourly_rate, $hire_date]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Add Employee</h2>
    <form method="post">
        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Department</label>
            <select name="department_id" class="form-control" required>
                <option value="">Select Department</option>
                <?php while($dept = $depts->fetch()): ?>
                <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Hourly Rate</label>
            <input type="number" step="0.01" name="hourly_rate" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Hire Date</label>
            <input type="date" name="hire_date" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>