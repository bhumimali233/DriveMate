<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drive Mate - Car Sales & Rental System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="index.php">Drive Mate</a>

        <div>
            <a href="ai_recommend.php" class="btn btn-warning me-2">AI Recommend</a>
            <a href="login.php" class="btn btn-outline-light me-2">Login</a>
            <a href="register.php" class="btn btn-primary">Register</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="bg-dark text-white text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Welcome to Drive Mate</h1>
        <p class="lead mt-3">Smart Car Sales & Rental System with AI-Based Car Recommendation</p>
        <a href="cars.php" class="btn btn-lg btn-warning mt-3">Explore Cars</a>
    </div>
</section>

<!-- Features -->
<section class="container py-5">
    <h2 class="text-center mb-5">Our Services</h2>
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow h-100 border-0">
                <div class="card-body text-center">
                    <h4>Buy Cars</h4>
                    <p>Purchase new and used cars from trusted dealers with best prices.</p>
                    <a href="cars.php" class="btn btn-primary">View Cars</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 border-0">
                <div class="card-body text-center">
                    <h4>Rent Cars</h4>
                    <p>Rent cars for daily trips, family vacations, and business travel.</p>
                    <a href="rent.php" class="btn btn-dark">Book Rental</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 border-0">
                <div class="card-body text-center">
                    <h4>AI Recommendation</h4>
                    <p>Get car suggestions using AI based on your budget and preferences.</p>
                    <a href="ai_recommend.php" class="btn btn-warning">Try AI</a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">© 2026 Drive Mate | AI Powered Car Sales & Rental System</p>
</footer>

</body>
</html>