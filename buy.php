<?php
include 'db_connect.php';

if(isset($_POST['buy_now'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $car = $_POST['car_name'];

    $sql = "INSERT INTO inquiries(name,email,phone,car_name)
            VALUES('$name','$email','$phone','$car')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Purchase inquiry submitted successfully! Our team will contact you.');</script>";
    } else {
        echo "<script>alert('Something went wrong');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Car - Drive Mate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Drive Mate</a>
        <div>
            <a href="cars.php" class="btn btn-outline-light me-2">Back to Cars</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow border-0 rounded-4 p-4">
                <h2 class="text-center mb-4">Buy Your Dream Car</h2>
                <p class="text-center text-muted">Fill your details and our sales team will contact you shortly.</p>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Car</label>
                        <select name="car_name" class="form-control" required>
                            <option>Hyundai Creta</option>
                            <option>Tata Nexon EV</option>
                            <option>Maruti Swift</option>
                        </select>
                    </div>

                    <button type="submit" name="buy_now" class="btn btn-success w-100">
                        Submit Purchase Inquiry
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>