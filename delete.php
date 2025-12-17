<?php
$servername = "(localdb)\MSSQLLocalDB";
$connect = [
    "database" => "DLSU",
    "UID" => "",
    "PWD" => ""
];
$conn = sqlsrv_connect($servername, $connect);
$prodID = $_POST['PRODUCTID'];
$sql = "DELETE FROM PRODUCT1 WHERE PRODUCTID = '$prodID'";
sqlsrv_query($conn, $sql);
header("Location: products.php");
exit;
?>