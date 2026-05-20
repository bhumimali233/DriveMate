<?php
include '../db_connect.php';

if(isset($_POST['addcar'])){
    $car_name = $_POST['car_name'];
    $brand = $_POST['brand'];
    $model_year = $_POST['model_year'];
    $fuel_type = $_POST['fuel_type'];
    $price = $_POST['price'];
    $rent_per_day = $_POST['rent_per_day'];

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $image);

    $sql = "INSERT INTO cars(car_name, brand, model_year, fuel_type, price, rent_per_day, car_type, image)
            VALUES('$car_name','$brand','$model_year','$fuel_type','$price','$rent_per_day','SUV','$image')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Car Added Successfully'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Car</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">Drive Mate Admin</a>
        <a href="dashboard.php" class="btn btn-outline-light">Back Dashboard</a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow p-4">
                <h2 class="text-center mb-4">Add New Car</h2>

                <form method="POST" enctype="multipart/form-data">
                    <input type="text" name="car_name" class="form-control mb-3" placeholder="Car Name" required>
                    <input type="text" name="brand" class="form-control mb-3" placeholder="Brand" required>
                    <input type="number" name="model_year" class="form-control mb-3" placeholder="Model Year" required>

                    <select name="fuel_type" class="form-control mb-3">
                        <option>Petrol</option>
                        <option>Diesel</option>
                        <option>Electric</option>
                    </select>

                    <input type="number" name="price" class="form-control mb-3" placeholder="Price" required>
                    <input type="number" name="rent_per_day" class="form-control mb-3" placeholder="Rent Per Day" required>
                    <input type="file" name="image" class="form-control mb-3">

                    <button type="submit" name="addcar" class="btn btn-primary w-100">Add Car</button>
                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>