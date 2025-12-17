<?php
$servername = "(localdb)\\MSSQLLocalDB";
$connect = [
    "database" => "DLSU",
    "UID" => "",
    "PWD" => ""
];
$conn = sqlsrv_connect($servername, $connect);
if ($conn === false) die("DB Error");

/* =====================
   TODAY'S SALES & TRANSACTIONS
===================== */
$salesSQL = "
SELECT 
    ISNULL(SUM(TOTAL),0) AS sales,
    COUNT(*) AS orders
FROM ORDERS
WHERE CAST(ORDERDATE AS DATE) = CAST(GETDATE() AS DATE)
";
$salesResult = sqlsrv_query($conn, $salesSQL);
$salesRow = sqlsrv_fetch_array($salesResult, SQLSRV_FETCH_ASSOC);

$todaySales  = $salesRow['sales'];
$todayOrders = $salesRow['orders'];

/* =====================
   TOP PRODUCT (TODAY)
===================== */
$topSQL = "
SELECT TOP 1 PRODUCTNAME, SUM(QTY) AS totalQty
FROM ORDER_ITEMS
WHERE CAST(ORDERDATE AS DATE) = CAST(GETDATE() AS DATE)
GROUP BY PRODUCTNAME
ORDER BY totalQty DESC
";
$topResult = sqlsrv_query($conn, $topSQL);
$topRow = sqlsrv_fetch_array($topResult, SQLSRV_FETCH_ASSOC);

$topProduct = $topRow ? $topRow['PRODUCTNAME'] : 'No Sales Yet';

/* =====================
   SALES SUMMARY (TODAY)
===================== */
$summarySQL = "
SELECT 
    COUNT(*) AS totalOrders,
    ISNULL(SUM(TOTAL),0) AS totalSales,
    ISNULL(AVG(TOTAL),0) AS avgSale
FROM ORDERS
WHERE CAST(ORDERDATE AS DATE) = CAST(GETDATE() AS DATE)
";
$summaryResult = sqlsrv_query($conn, $summarySQL);
$summary = sqlsrv_fetch_array($summaryResult, SQLSRV_FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Afterglow Café Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color:#f5f1ec;
}

/* Logo styling */
.navbar-logo {
    height: 35px;
    width: auto;
}

/* Carousel text */
.carousel-item h4 {
    font-weight: 600;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#2f2a26;">
    <div class="container-fluid">

        <!-- LOGO + BRAND -->
        <a class="navbar-brand d-flex align-items-center fw-bold" href="dashboard.php">
            <img src="uploads/logo.png" alt="Afterglow Café Logo" class="me-2 navbar-logo">
            <span class="d-none d-lg-inline">Afterglow Café</span>
        </a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link active" href="dashboard.php">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="orders.php">Orders</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="products.php">Products</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reports.php">Reports</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container py-4">
<h2 class="mb-4">Dashboard Overview</h2>

<!-- DAILY HIGHLIGHTS -->
<div class="card shadow-sm mb-5">
    <div class="card-body">
        <h5 class="mb-3">Daily Highlights</h5>

        <div id="dailyHighlights" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">

            <div class="carousel-indicators">
                <button type="button" data-bs-target="#dailyHighlights" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#dailyHighlights" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#dailyHighlights" data-bs-slide-to="2"></button>
            </div>

            <div class="carousel-inner text-center py-4">

                <!-- SLIDE 1 -->
                <div class="carousel-item active">
                    <h4>☕ Today at Afterglow Café</h4>
                    <p>Sales: <strong>₱<?= number_format($todaySales,2) ?></strong></p>
                    <p>Orders Processed: <strong><?= $todayOrders ?></strong></p>
                </div>

                <!-- SLIDE 2 -->
                <div class="carousel-item">
                    <h4>🥇 Top Product Today</h4>
                    <p class="fs-5"><strong><?= $topProduct ?></strong></p>
                    <p class="text-muted">Most ordered item today</p>
                </div>

                <!-- SLIDE 3 -->
                <div class="carousel-item">
                    <h4>💡 Sales Insight</h4>
                    <p>Average Sale Value</p>
                    <p class="fs-5">
                        <strong>₱<?= number_format($summary['avgSale'],2) ?></strong>
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- SALES SUMMARY -->
<div class="card shadow-sm p-4">
    <h5 class="mb-3">Sales Summary (Today)</h5>

    <div class="row text-center">
        <div class="col-md-4">
            <strong>Total Orders</strong>
            <p class="fs-5"><?= $summary['totalOrders'] ?></p>
        </div>

        <div class="col-md-4">
            <strong>Total Revenue</strong>
            <p class="fs-5">₱<?= number_format($summary['totalSales'],2) ?></p>
        </div>

        <div class="col-md-4">
            <strong>Average Sale</strong>
            <p class="fs-5">₱<?= number_format($summary['avgSale'],2) ?></p>
        </div>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
