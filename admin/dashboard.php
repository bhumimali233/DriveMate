<?php
include '../db_connect.php';

$cars = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM cars"));
$bookings = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bookings"));
$users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$inquiries = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM inquiries"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Drive Mate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">Drive Mate Admin</a>
        <div>
            <a href="../index.php" class="btn btn-outline-light me-2">Back to Site</a>
            <a href="../logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h1 class="text-center mb-5">Admin Dashboard</h1>

    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="card shadow border-0 text-center p-4">
                <h1><?php echo $cars; ?></h1>
                <h4>Total Cars</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 text-center p-4">
                <h1><?php echo $bookings; ?></h1>
                <h4>Bookings</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 text-center p-4">
                <h1><?php echo $users; ?></h1>
                <h4>Users</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 text-center p-4">
                <h1><?php echo $inquiries; ?></h1>
                <h4>Inquiries</h4>
            </div>
        </div>

    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="add_cars.php" class="btn btn-primary w-100 p-4 fs-4">Add New Car</a>
        </div>

        <div class="col-md-4">
            <a href="bookings.php" class="btn btn-dark w-100 p-4 fs-4">Manage Bookings</a>
        </div>

        <div class="col-md-4">
            <a href="users.php" class="btn btn-success w-100 p-4 fs-4">View Users</a>
        </div>
    </div>
</div>

</body>
</html>