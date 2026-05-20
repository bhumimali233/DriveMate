<?php
$result = "";
if(isset($_POST['submit'])) {
    $budget = $_POST['budget'];
    $type = $_POST['type'];
    $fuel = $_POST['fuel'];

    $url = "http://127.0.0.1:5000/recommend?budget=$budget&type=$type&fuel=$fuel";
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    $result = $data['recommended_car'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>AI Recommendation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="text-center">AI Car Recommendation</h2>

        <form method="POST">
            <input type="number" name="budget" class="form-control mb-3" placeholder="Enter Budget" required>

            <select name="type" class="form-control mb-3">
                <option>SUV</option>
                <option>Sedan</option>
                <option>Hatchback</option>
            </select>

            <select name="fuel" class="form-control mb-3">
                <option>Petrol</option>
                <option>Diesel</option>
                <option>Electric</option>
            </select>

            <button type="submit" name="submit" class="btn btn-primary w-100">
                Get Recommendation
            </button>
        </form>

        <?php if($result!=""){ ?>
            <div class="alert alert-success mt-4 text-center">
                Recommended Car: <strong><?php echo $result; ?></strong>
            </div>
        <?php } ?>
    </div>
</div>
</body>
</html>