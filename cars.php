<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cars - Drive Mate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Drive Mate</a>
        <div>
            <a href="index.php" class="btn btn-outline-light me-2">Home</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h2 class="text-center mb-4">Available Cars</h2>

    <div class="row g-4">

        <!-- Database cars -->
        <?php
        $sql = "SELECT * FROM cars";
        $result = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_assoc($result)){
        ?>
        <div class="col-md-4">
            <div class="card shadow border-0 h-100">
                <img src="images/<?php echo $row['image']; ?>" class="card-img-top" style="height:220px; object-fit:cover;">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $row['car_name']; ?></h5>
                    <p class="card-text">
                        <?php echo $row['car_type']; ?> • <?php echo $row['fuel_type']; ?><br>
                        ₹<?php echo $row['price']; ?><br>
                        Rent: ₹<?php echo $row['rent_per_day']; ?>/day
                    </p>
                    <a href="buy.php" class="btn btn-primary w-100 mb-2">Buy Now</a>
                    <a href="rent.php" class="btn btn-dark w-100">Rent Now</a>
                </div>
            </div>
        </div>
        <?php } ?>

        <!-- Manual demo cars -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-100">
                <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1200&auto=format&fit=crop" class="card-img-top" style="height:220px;object-fit:cover;">
                <div class="card-body">
                    <h5 class="card-title">Hyundai Creta</h5>
                    <p class="card-text">SUV • Petrol<br>₹12,00,000<br>Rent: ₹2,500/day</p>
                    <a href="buy.php" class="btn btn-primary w-100 mb-2">Buy Now</a>
                    <a href="rent.php" class="btn btn-dark w-100">Rent Now</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0 h-100">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1200&auto=format&fit=crop" class="card-img-top" style="height:220px;object-fit:cover;">
                <div class="card-body">
                    <h5 class="card-title">Tata Nexon EV</h5>
                    <p class="card-text">Electric • SUV<br>₹15,00,000<br>Rent: ₹3,000/day</p>
                    <a href="buy.php" class="btn btn-primary w-100 mb-2">Buy Now</a>
                    <a href="rent.php" class="btn btn-dark w-100">Rent Now</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0 h-100">
                <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?q=80&w=1200&auto=format&fit=crop" class="card-img-top" style="height:220px;object-fit:cover;">
                <div class="card-body">
                    <h5 class="card-title">Maruti Swift</h5>
                    <p class="card-text">Hatchback • Petrol<br>₹7,00,000<br>Rent: ₹1,500/day</p>
                    <a href="buy.php" class="btn btn-primary w-100 mb-2">Buy Now</a>
                    <a href="rent.php" class="btn btn-dark w-100">Rent Now</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>