<?php
$servername = "(localdb)\MSSQLLocalDB";
$connect = [
    "database" => "DLSU",
    "UID" => "",
    "PWD" => ""
];

$conn = sqlsrv_connect($servername, $connect);
$PRODUCT= $_POST['PRODUCT'];
$CATEGORY= $_POST['CATEGORY'];
$PRICE = $_POST ['PRICE'];
$DESCRIPTION= $_POST ['DESCRIPTION'];
$sql3 = "INSERT INTO PRODUCT1(PRODUCT,CATEGORY,PRICE,DESCRIPTION)VALUES('$PRODUCT','$CATEGORY','$PRICE ','$DESCRIPTION')";
$result = sqlsrv_query($conn,$sql3);
$destination = "uploads/";
$filename = basename($_FILES['idcard']['name']);
$finalfilepath = $destination .'/'. $filename;
$allowtypes = array('jpg','jpeg','png');
$filetype = pathinfo( $finalfilepath, PATHINFO_EXTENSION );

if(in_array(strtolower($filetype),$allowtypes)){
    $finalfolder=move_uploaded_file($_FILES['idcard']['tmp_name'], $finalfilepath);
    if($finalfolder){
        $sql85="SELECT MAX(PRODUCTID) AS PRODUCTID FROM PRODUCT1";
        $result2=sqlsrv_query($conn,$sql85);
        $resultarray=sqlsrv_fetch_array($result2);
        $menuid=$resultarray['PRODUCTID'];

        $sql2="INSERT INTO IMAGE1(FILENAME, FILEPATH, FILEDATE, PRODUCTID) VALUES('$filename', '$finalfilepath', GETDATE(), '$menuid')";
        $result3=sqlsrv_query($conn,$sql2);

    }
}
header("Location: products.html");
exit;
?>