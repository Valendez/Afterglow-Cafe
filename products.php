<?php
$servername = "(localdb)\\MSSQLLocalDB";
$connect = [
    "database" => "DLSU",
    "UID" => "",
    "PWD" => ""
];

$conn = sqlsrv_connect($servername, $connect);
if ($conn === false) {
    die("Database connection failed");
}

/* =========================
   CATEGORY FILTER
========================= */
$selectedCategory = $_GET['category'] ?? 'ALL';

/* LOAD PRODUCTS BASED ON CATEGORY */
if ($selectedCategory === 'ALL') {
    $sql3 = "SELECT * FROM PRODUCT1";
    $result3 = sqlsrv_query($conn, $sql3);
} else {
    $sql3 = "SELECT * FROM PRODUCT1 WHERE CATEGORY = ?";
    $result3 = sqlsrv_query($conn, $sql3, [$selectedCategory]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Products</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f5f1ec;
}
.product-card img {
    height: 200px;
    object-fit: cover;
}
.action-bar form {
    display: inline-block;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#2f2a26;">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">Afterglow Café</a>

        <div class="collapse navbar-collapse show">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link active" href="products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="reports.php">Reports</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">

<!-- PAGE HEADER + FILTER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-semibold">All Products</h2>

    <div class="d-flex gap-2">

        <!-- CATEGORY DROPDOWN -->
        <form method="get">
            <select name="category" class="form-select" onchange="this.form.submit()">
                <option value="ALL" <?= $selectedCategory=='ALL'?'selected':'' ?>>All Categories</option>
                <option value="Appetizer" <?= $selectedCategory=='Appetizer'?'selected':'' ?>>Appetizers</option>
                <option value="Main Dish" <?= $selectedCategory=='Main Dish'?'selected':'' ?>>Main Dishes</option>
                <option value="Dessert" <?= $selectedCategory=='Dessert'?'selected':'' ?>>Desserts</option>
                <option value="Beverage" <?= $selectedCategory=='Beverage'?'selected':'' ?>>Beverages</option>
            </select>
        </form>

        <a href="products.html" class="btn btn-primary">
            + Add Product
        </a>
    </div>
</div>

<!-- PRODUCT GRID -->
<div class="row g-4">

<?php
while ($row3 = sqlsrv_fetch_array($result3, SQLSRV_FETCH_ASSOC)) {

    $data1 = $row3['PRODUCTID'];
    $data2 = $row3['PRODUCT'];
    $data3 = $row3['CATEGORY'];
    $data4 = $row3['PRICE'];
    $data6 = $row3['DESCRIPTION'];

    /* GET PRODUCT IMAGE */
    $sql55 = "SELECT FILEPATH FROM IMAGE1 WHERE PRODUCTID = ?";
    $imgResult = sqlsrv_query($conn, $sql55, [$data1]);
    $imgRow = sqlsrv_fetch_array($imgResult, SQLSRV_FETCH_ASSOC);

    $imgPath = $imgRow ? $imgRow['FILEPATH'] : "uploads/no-image.png";

    echo "
    <div class='col-md-6 col-lg-4'>
        <div class='card product-card shadow-sm h-100'>

            <img src='$imgPath' class='card-img-top'>

            <div class='card-body'>
                <h5 class='card-title'>$data2</h5>
                <p class='mb-1'><strong>Category:</strong> $data3</p>
                <p class='mb-1'><strong>Price:</strong> ₱$data4</p>
                <p class='text-muted small'>$data6</p>
            </div>

            <div class='card-footer bg-white d-flex justify-content-between action-bar'>
                <form action='edit.php' method='post'>
                    <button type='submit' name='PRODUCTID' value='$data1'
                        class='btn btn-outline-warning btn-sm'>Edit</button>
                </form>

                <form action='delete.php' method='post'
                      onsubmit=\"return confirm('Delete this product?')\">
                    <button type='submit' name='PRODUCTID' value='$data1'
                        class='btn btn-outline-danger btn-sm'>Remove</button>
                </form>
            </div>

        </div>
    </div>";
}
?>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>