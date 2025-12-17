<?php
$servername = "(localdb)\MSSQLLocalDB";
$connect = [
    "database" => "DLSU",
    "UID" => "",
    "PWD" => ""
];

$conn = sqlsrv_connect($servername, $connect);

/* READ POST DATA DIRECTLY */
$ACTION = $_POST['ACTION'] ?? 'load';
$PRODUCTID = $_POST['PRODUCTID'];

/* UPDATE PRODUCT */
if ($ACTION == "update") {

    $PRODUCT     = $_POST['PRODUCT'];
    $CATEGORY    = $_POST['CATEGORY'];
    $PRICE       = $_POST['PRICE'];
    $DESCRIPTION = $_POST['DESCRIPTION'];

    $sql = "
    UPDATE PRODUCT1
    SET PRODUCT = '$PRODUCT',
        CATEGORY = '$CATEGORY',
        PRICE = '$PRICE',
        DESCRIPTION = '$DESCRIPTION'
    WHERE PRODUCTID = '$PRODUCTID'
    ";

    sqlsrv_query($conn, $sql);

    header("Location: products.php");
    exit;
}

/* LOAD PRODUCT DATA */
$sql = "SELECT * FROM PRODUCT1 WHERE PRODUCTID = '$PRODUCTID'";
$result = sqlsrv_query($conn, $sql);
$row = sqlsrv_fetch_array($result);

$PRODUCT     = $row['PRODUCT'];
$CATEGORY    = $row['CATEGORY'];
$PRICE       = $row['PRICE'];
$DESCRIPTION = $row['DESCRIPTION'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f5f1ec;
}
</style>
</head>

<body>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">

      <div class="card shadow-sm">
        <div class="card-header text-center fw-semibold">
          Edit Product
        </div>

        <div class="card-body">

          <form method="post">

            <input type="hidden" name="ACTION" value="update">
            <input type="hidden" name="PRODUCTID" value="<?php echo $PRODUCTID; ?>">

            <div class="mb-3">
              <label class="form-label">Product</label>
              <input type="text" name="PRODUCT" class="form-control" value="<?php echo $PRODUCT; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Category</label>
              <input type="text" name="CATEGORY" class="form-control" value="<?php echo $CATEGORY; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Price</label>
              <input type="number" name="PRICE" class="form-control" value="<?php echo $PRICE; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <input type="text" name="DESCRIPTION" class="form-control" value="<?php echo $DESCRIPTION; ?>" required>
            </div>

            <div class="d-flex justify-content-between">
              <a href="products.php" class="btn btn-secondary">
                Cancel
              </a>

              <button type="submit" class="btn btn-primary">
                Save Changes
              </button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>