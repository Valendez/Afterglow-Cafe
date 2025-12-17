<?php 
$serverName = "(localdb)\MSSQLLocalDB"; 
$connectionOptions = [ 
  "Database" => "DLSU", 
  "Uid" => "", 
  "PWD" => "" 
]; 

$conn = sqlsrv_connect($serverName, $connectionOptions); 

if ($conn === false) { 
    echo 'Connection Failed';
    exit;
}

$USERNAME = $_POST['USERNAME'] ?? '';
$PASSWORD = $_POST['PASSWORD'] ?? '';

$sql2 = "SELECT * FROM ADMIN WHERE PASSWORD = '$PASSWORD'";
$sql3 = "SELECT * FROM ADMIN WHERE USERNAME = '$USERNAME'";

$result2 = sqlsrv_query($conn, $sql2);
$result3 = sqlsrv_query($conn, $sql3);

$row  = sqlsrv_fetch_array($result2);
$row3 = sqlsrv_fetch_array($result3);

if ($_POST) {
    if ($row === NULL || $row3 === NULL) {
        echo 'wrong';
    } else {
        header("location: dashboard.php");
        echo 'correct';
    }
}
?>