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

/* ==========================
   SUMMARY REPORTS
========================== */

function getReport($conn, $sql) {
    $stmt = sqlsrv_query($conn, $sql);
    return sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
}

$daily = getReport($conn, "
    SELECT COUNT(*) AS orders, ISNULL(SUM(TOTAL),0) AS sales
    FROM ORDERS
    WHERE CAST(ORDERDATE AS DATE) = CAST(GETDATE() AS DATE)
");

$weekly = getReport($conn, "
    SELECT COUNT(*) AS orders, ISNULL(SUM(TOTAL),0) AS sales
    FROM ORDERS
    WHERE DATEPART(WEEK, ORDERDATE) = DATEPART(WEEK, GETDATE())
      AND YEAR(ORDERDATE) = YEAR(GETDATE())
");

$monthly = getReport($conn, "
    SELECT COUNT(*) AS orders, ISNULL(SUM(TOTAL),0) AS sales
    FROM ORDERS
    WHERE MONTH(ORDERDATE) = MONTH(GETDATE())
      AND YEAR(ORDERDATE) = YEAR(GETDATE())
");

/* ==========================
   FILTER BY DATE
========================== */
$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

$sql = "SELECT * FROM ORDERS WHERE 1=1";
$params = [];

if ($from && $to) {
    $sql .= " AND ORDERDATE BETWEEN ? AND ?";
    $params[] = $from;
    $params[] = $to;
}

$sql .= " ORDER BY ORDERDATE DESC";
$result = sqlsrv_query($conn, $sql, $params);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sales Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background-color:#f5f1ec; }
</style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#2f2a26;">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">Afterglow Café</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-2">

                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="orders.php">Orders</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="products.php">Products</a>
                </li>

                <!-- ✅ ACTIVE PAGE -->
                <li class="nav-item">
                    <a class="nav-link active" href="reports.php">Reports</a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<div class="container py-5">
<h2 class="mb-4">📊 Sales Reports</h2>

<!-- SUMMARY CARDS -->
<div class="row g-4 mb-4">

  <div class="col-md-4">
    <div class="card shadow-sm text-center">
      <div class="card-body">
        <h6>Daily Sales</h6>
        <h4>₱<?= number_format($daily['sales'],2) ?></h4>
        <small><?= $daily['orders'] ?> Transactions</small>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm text-center">
      <div class="card-body">
        <h6>Weekly Sales</h6>
        <h4>₱<?= number_format($weekly['sales'],2) ?></h4>
        <small><?= $weekly['orders'] ?> Transactions</small>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm text-center">
      <div class="card-body">
        <h6>Monthly Sales</h6>
        <h4>₱<?= number_format($monthly['sales'],2) ?></h4>
        <small><?= $monthly['orders'] ?> Transactions</small>
      </div>
    </div>
  </div>

</div>

<!-- FILTER -->
<form class="row g-3 mb-4">
  <div class="col-md-4">
    <input type="date" name="from" class="form-control" value="<?= $from ?>">
  </div>
  <div class="col-md-4">
    <input type="date" name="to" class="form-control" value="<?= $to ?>">
  </div>
  <div class="col-md-4">
    <button class="btn btn-dark w-100">Filter</button>
  </div>
</form>

<!-- TRANSACTIONS TABLE -->
<div class="card shadow-sm">
<div class="card-body">

<table class="table table-bordered table-striped">
<thead>
<tr>
  <th>Order ID</th>
  <th>Date</th>
  <th>Total</th>
  <th>Status</th>
</tr>
</thead>
<tbody>

<?php while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)): ?>
<tr>
  <td><?= $row['ORDERID'] ?></td>
  <td><?= $row['ORDERDATE']->format('Y-m-d H:i') ?></td>
  <td>₱<?= number_format($row['TOTAL'],2) ?></td>
  <td><?= $row['STATUS'] ?></td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

</div>
</div>

</div>

</body>
</html>