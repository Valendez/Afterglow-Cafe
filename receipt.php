<?php
$names = $_POST['ORDER_NAME'];
$qtys  = $_POST['ORDER_QTY'];
$subs  = $_POST['ORDER_SUBTOTAL'];
$TOTAL = $_POST['TOTAL'];
$CASH  = $_POST['CASH'];
$CHANGE= $_POST['CHANGE'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Receipt</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
<div class="card p-4 mx-auto" style="max-width:400px">
<h4 class="text-center">Receipt</h4>
<hr>

<?php
for($i=0;$i<count($names);$i++){
    echo "<p>{$names[$i]} x {$qtys[$i]} — ₱{$subs[$i]}</p>";
}
?>

<hr>
<p>Total: ₱<?=number_format($TOTAL,2)?></p>
<p>Cash: ₱<?=number_format($CASH,2)?></p>
<p>Change: ₱<?=number_format($CHANGE,2)?></p>

<a href="orders.php" class="btn btn-primary w-100 mt-3">New Order</a>
</div>
</div>

</body>
</html>