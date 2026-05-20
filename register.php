<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connect.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (full_name, email, phone, password)
            VALUES ('$name', '$email', '$phone', '$password')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Registered Successfully'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Registration failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Drive Mate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow p-4" style="max-width:450px; width:100%; border-radius:20px;">
        <h2 class="text-center mb-4">Drive Mate Register</h2>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100">Register</button>

            <p class="text-center mt-3">
                Already have an account? <a href="login.php">Login</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>