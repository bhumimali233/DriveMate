<?php
include 'db_connect.php';

if(isset($_POST['book'])){
    $user_id = 1;
    $car_id = 1;
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $location = $_POST['location'];

    $sql = "INSERT INTO bookings(user_id, car_id, booking_type, start_date, end_date, total_amount, booking_status)
            VALUES('$user_id','$car_id','rent','$start','$end','5000','Pending')";

    if(mysqli_query($conn, $sql)){
       echo "<script>alert('Booking Successful!'); window.location='my_bookings.php';</script>";
    } else {
        echo "<script>alert('Booking Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Car - Drive Mate</title>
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
            <div class="card shadow border-0 p-4 rounded-4">
                <h2 class="text-center mb-4">Book Your Car</h2>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Select Car</label>
                        <select class="form-control" name="car_id">
                            <option value="1">Hyundai Creta</option>
                            <option value="2">Tata Nexon EV</option>
                            <option value="3">Maruti Swift</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pickup Location</label>
                        <input type="text" name="location" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Special Request</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>

                    <button type="submit" name="book" class="btn btn-primary w-100">
                        Confirm Booking
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>