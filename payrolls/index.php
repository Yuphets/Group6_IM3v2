<?php
include '../config.php';
$stmt = $pdo->query("
    SELECT payrolls.*, employees.first_name, employees.last_name 
    FROM payrolls 
    JOIN employees ON payrolls.employee_id = employees.id 
    ORDER BY payrolls.pay_period_start DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payrolls</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../navbar.php'; ?>
<div class="container mt-4">
    <h2>Payroll Records</h2>
    <a href="create.php" class="btn btn-success mb-3">Add Payroll</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Employee</th>
                <th>Period</th>
                <th>Hours</th>
                <th>Gross</th>
                <th>Deductions</th>
                <th>Net</th>
                <th>Payment Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $stmt->fetch()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                <td><?= $row['pay_period_start'] . ' to ' . $row['pay_period_end'] ?></td>
                <td><?= $row['hours_worked'] ?></td>
                <td>$<?= number_format($row['gross_pay'], 2) ?></td>
                <td>$<?= number_format($row['deductions'], 2) ?></td>
                <td>$<?= number_format($row['net_pay'], 2) ?></td>
                <td><?= $row['payment_date'] ?? 'N/A' ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a href="../index.php" class="btn btn-secondary">Back to Home</a>
</div>
</body>
</html>