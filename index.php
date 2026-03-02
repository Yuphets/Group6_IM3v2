<?php
// index.php - Home page
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payroll System - Home</title>
    <!-- Bootstrap (optional, for grid and components) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom futuristic CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container">
        <div class="card text-center">
            <h2>Welcome to Payroll Management System</h2>
            <p class="lead">Select a module to manage</p>
        </div>

        <div class="row g-4 mt-2">
            <!-- Departments Card -->
            <div class="col-md-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <i class="bi bi-building" style="font-size: 3rem; color: #3b82f6;"></i>
                        <h3 class="card-title mt-3">Departments</h3>
                        <p class="card-text">Manage company departments, add, edit, or remove.</p>
                        <a href="departments/" class="btn btn-primary">Go to Departments</a>
                    </div>
                </div>
            </div>

            <!-- Employees Card -->
            <div class="col-md-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <i class="bi bi-people" style="font-size: 3rem; color: #10b981;"></i>
                        <h3 class="card-title mt-3">Employees</h3>
                        <p class="card-text">Manage employee records, hourly rates, and details.</p>
                        <a href="employees/" class="btn btn-success">Go to Employees</a>
                    </div>
                </div>
            </div>

            <!-- Payrolls Card -->
            <div class="col-md-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <i class="bi bi-cash-stack" style="font-size: 3rem; color: #f59e0b;"></i>
                        <h3 class="card-title mt-3">Payrolls</h3>
                        <p class="card-text">Process payroll, view history, and manage payments.</p>
                        <a href="payrolls/" class="btn btn-warning text-dark">Go to Payrolls</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Icons (if not already in head) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Bootstrap JS (optional, for interactivity) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>