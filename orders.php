<?php
$servername = "(localdb)\\MSSQLLocalDB";
$connect = [
    "database" => "DLSU",
    "UID" => "",
    "PWD" => ""
];
$conn = sqlsrv_connect($servername, $connect);

/* LOAD PRODUCTS */
$sql = "SELECT PRODUCT, PRICE FROM PRODUCT1";
$result = sqlsrv_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">



<div class="container py-5">
<h2>Ordering & Billing</h2>

<form action="processorder.php" method="post">

<select id="product" class="form-select mb-3">
<?php
while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    echo "<option data-price='{$row['PRICE']}'>{$row['PRODUCT']}</option>";
}
?>
</select>

<div class="input-group mb-3">
    <button type="button" class="btn btn-outline-secondary" onclick="changeQty(-1)">−</button>
    <input type="text" id="qty" class="form-control text-center" value="1" readonly>
    <button type="button" class="btn btn-outline-secondary" onclick="changeQty(1)">+</button>
</div>

<button type="button" class="btn btn-primary w-100 mb-3" onclick="addItem()">Add to Cart</button>

<table class="table table-bordered">
<thead>
<tr>
<th>Product</th><th>Qty</th><th>Subtotal</th><th></th>
</tr>
</thead>
<tbody id="cart"></tbody>
</table>

<h5>Total: ₱<span id="total">0</span></h5>

<div id="hiddenInputs"></div>

<input type="number" name="CASH" class="form-control my-3" placeholder="Cash Given" required>

<button class="btn btn-success w-100">Submit Order</button>

</form>
</div>

<script>
let cart = [];
let total = 0;

function changeQty(n){
    let q = document.getElementById("qty");
    let v = parseInt(q.value) + n;
    if(v < 1) v = 1;
    q.value = v;
}

function addItem(){
    let sel = document.getElementById("product");
    let price = parseFloat(sel.selectedOptions[0].dataset.price);
    let name = sel.value;
    let qty = parseInt(document.getElementById("qty").value);
    let subtotal = price * qty;

    cart.push({name, qty, subtotal});
    total += subtotal;
    render();
}

function removeItem(i){
    total -= cart[i].subtotal;
    cart.splice(i,1);
    render();
}

function render(){
    let html = "";
    let hidden = "";
    cart.forEach((item,i)=>{
        html += `
        <tr>
            <td>${item.name}</td>
            <td>${item.qty}</td>
            <td>₱${item.subtotal}</td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${i})">X</button></td>
        </tr>`;
        hidden += `
        <input type="hidden" name="ORDER_NAME[]" value="${item.name}">
        <input type="hidden" name="ORDER_QTY[]" value="${item.qty}">
        <input type="hidden" name="ORDER_SUBTOTAL[]" value="${item.subtotal}">
        `;
    });
    document.getElementById("cart").innerHTML = html;
    document.getElementById("total").innerText = total;
    document.getElementById("hiddenInputs").innerHTML = hidden;
}
</script>

</body>
</html>