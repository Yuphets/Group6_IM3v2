<?php
include '../config.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM payrolls WHERE id = ?");
$stmt->execute([$id]);
$payroll = $stmt->fetch();
if (!$payroll) {
    header('Location: index.php');
    exit;
}

$employees = $pdo->query("SELECT id, first_name, last_name FROM employees ORDER BY first_name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee_id = $_POST['employee_id'];
    $start = $_POST['pay_period_start'];
    $end = $_POST['pay_period_end'];
    $hours = $_POST['hours_worked'];
    $deductions = $_POST['deductions'] ?? 0;
    $payment_date = $_POST['payment_date'] ?: null;
    $status = $_POST['status'];

    // Get employee hourly rate
    $stmt = $pdo->prepare("SELECT hourly_rate FROM employees WHERE id = ?");
    $stmt->execute([$employee_id]);
    $emp = $stmt->fetch();
    $hourly_rate = $emp['hourly_rate'];

    $gross = round($hours * $hourly_rate, 2);
    $net = round($gross - $deductions, 2);

    $update = $pdo->prepare("
        UPDATE payrolls SET 
        employee_id=?, pay_period_start=?, pay_period_end=?, hours_worked=?, 
        gross_pay=?, deductions=?, net_pay=?, payment_date=?, status=?
        WHERE id=?
    ");
    $update->execute([$employee_id, $start, $end, $hours, $gross, $deductions, $net, $payment_date, $status, $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Payroll</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Payroll Record</h2>
    <form method="post">
        <div class="mb-3">
            <label>Employee</label>
            <select name="employee_id" class="form-control" required>
                <option value="">Select Employee</option>
                <?php while($emp = $employees->fetch()): ?>
                <option value="<?= $emp['id'] ?>" <?= $emp['id'] == $payroll['employee_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Pay Period Start</label>
            <input type="date" name="pay_period_start" class="form-control" value="<?= $payroll['pay_period_start'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Pay Period End</label>
            <input type="date" name="pay_period_end" class="form-control" value="<?= $payroll['pay_period_end'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Hours Worked</label>
            <input type="number" step="0.01" name="hours_worked" class="form-control" value="<?= $payroll['hours_worked'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Deductions ($)</label>
            <input type="number" step="0.01" name="deductions" class="form-control" value="<?= $payroll['deductions'] ?>">
        </div>
        <div class="mb-3">
            <label>Payment Date</label>
            <input type="date" name="payment_date" class="form-control" value="<?= $payroll['payment_date'] ?>">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="pending" <?= $payroll['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="paid" <?= $payroll['status'] == 'paid' ? 'selected' : '' ?>>Paid</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>