<?php
$servername = "(localdb)\\MSSQLLocalDB";
$connect = [
    "database" => "DLSU",
    "UID" => "",
    "PWD" => ""
];
$conn = sqlsrv_connect($servername, $connect);

/* READ POST ARRAYS */
$names = $_POST['ORDER_NAME'];
$qtys  = $_POST['ORDER_QTY'];
$subs  = $_POST['ORDER_SUBTOTAL'];
$CASH  = $_POST['CASH'];

$TOTAL = array_sum($subs);
$totalQty = array_sum($qtys);
$CHANGE = $CASH - $TOTAL;

/* SAVE ORDER */
sqlsrv_query($conn,
"INSERT INTO ORDERS (PRODUCT, QUANTITY, TOTAL, STATUS, ORDERDATE)
 VALUES (?, ?, ?, ?, GETDATE())",
['Multiple Items', $totalQty, $TOTAL, 'Completed']
);

/* GET ORDER ID */
$idRow = sqlsrv_fetch_array(sqlsrv_query($conn,"SELECT SCOPE_IDENTITY() AS ID"),SQLSRV_FETCH_ASSOC);
$orderID = $idRow['ID'];

/* SAVE ITEMS */
for($i=0;$i<count($names);$i++){
    sqlsrv_query($conn,
    "INSERT INTO ORDER_RECEIPT (ORDERID, PRODUCTNAME, QUANTITY, SUBTOTAL)
     VALUES (?, ?, ?, ?)",
    [$orderID, $names[$i], $qtys[$i], $subs[$i]]
    );
}

/* POST TO RECEIPT */
echo "<form id='r' method='post' action='receipt.php'>";
for($i=0;$i<count($names);$i++){
    echo "<input type='hidden' name='ORDER_NAME[]' value='{$names[$i]}'>";
    echo "<input type='hidden' name='ORDER_QTY[]' value='{$qtys[$i]}'>";
    echo "<input type='hidden' name='ORDER_SUBTOTAL[]' value='{$subs[$i]}'>";
}
echo "
<input type='hidden' name='TOTAL' value='$TOTAL'>
<input type='hidden' name='CASH' value='$CASH'>
<input type='hidden' name='CHANGE' value='$CHANGE'>
</form>
<script>document.getElementById('r').submit();</script>";
exit;