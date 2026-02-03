<?php
session_start();

// ===== DATABASE CONNECTION =====
$conn = new mysqli("localhost","root","","megamall");
if($conn->connect_error){ die("Connection failed: ".$conn->connect_error); }

// ===== ADMIN LOGIN =====
if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $res = $conn->query("SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    if($res->num_rows>0){ $_SESSION['admin']=$user; }
    else{ $error="Invalid Credentials"; }
}

// ===== ADMIN LOGOUT =====
if(isset($_GET['logout'])){
    session_destroy();
    header("Location:index.php");
}

// ===== ADD PRODUCT (ADMIN) =====
if(isset($_POST['add_product'])){
    $name=$_POST['name'];
    $price=$_POST['price'];
    $desc=$_POST['description'];
    $img=$_POST['image'];
    $conn->query("INSERT INTO products(name,price,description,image) VALUES('$name','$price','$desc','$img')");
    $msg="Product Added Successfully!";
}

// ===== ADD ORDER (CUSTOMER) =====
if(isset($_POST['add_order'])){
    $pid = $_POST['product_id'];
    $cname = $_POST['customer_name'];
    $cphone = $_POST['customer_phone'];
    $loc = $_POST['location'];
    $cod_tax = 20;
    $prod = $conn->query("SELECT * FROM products WHERE id=$pid")->fetch_assoc();
    $total = $prod['price'] + $cod_tax;
    $conn->query("INSERT INTO orders(product_id,customer_name,customer_phone,location,total_price,cod_tax)
                  VALUES('$pid','$cname','$cphone','$loc','$total','$cod_tax')");
    $msg2 = "Order Placed Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>MegaMall</title>
    <style>
        body{font-family:Arial;padding:20px;}
        input,select{padding:5px;margin:5px;}
        table{border-collapse:collapse;width:100%;margin-top:20px;}
        table,th,td{border:1px solid black;padding:8px;}
        th{background:#f2f2f2;}
        h2,h3{margin-top:30px;}
        .msg{color:green;}
        .error{color:red;}
    </style>
</head>
<body>

<!-- ===== CUSTOMER FACING PAGE ===== -->
<?php if(!isset($_GET['admin'])): ?>
<h2>MegaMall Customer Order</h2>
<?php if(isset($msg2)) echo "<p class='msg'>$msg2</p>"; ?>
<form method="post">
    Customer Name: <input type="text" name="customer_name" required><br>
    Customer Phone: <input type="text" name="customer_phone" placeholder="e.g 03xxxxxxxxx" required><br>
    Location: <input type="text" name="location" placeholder="City or Address" required><br>
    Product:
    <select name="product_id">
        <?php 
        $products = $conn->query("SELECT * FROM products");
        while($p=$products->fetch_assoc()){
            echo "<option value='".$p['id']."'>".$p['name']." - ".$p['price']." PKR</option>";
        }
        ?>
    </select><br>
    <input type="submit" name="add_order" value="Place Order">
</form>
<hr>
<a href="?admin=1">Admin Login</a>

<!-- ===== ADMIN PANEL ===== -->
<?php elseif(isset($_GET['admin'])): ?>

<?php if(!isset($_SESSION['admin'])): ?>
<h2>Admin Login</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<form method="post">
    Username: <input type="text" name="username" required>
    Password: <input type="password" name="password" required>
    <input type="submit" name="login" value="Login">
</form>

<?php else: ?>
<h2>Welcome <?php echo $_SESSION['admin']; ?> | <a href="index.php?logout=1">Logout</a></h2>

<!-- ADD PRODUCT -->
<h3>Add Product</h3>
<?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>
<form method="post">
    Name: <input type="text" name="name" required>
    Price: <input type="number" name="price" required>
    Description: <input type="text" name="description">
    Image: <input type="text" name="image" placeholder="Image filename">
    <input type="submit" name="add_product" value="Add Product">
</form>

<!-- VIEW PRODUCTS -->
<h3>Products</h3>
<?php
$products = $conn->query("SELECT * FROM products");
if($products->num_rows>0){
    echo "<table><tr><th>ID</th><th>Name</th><th>Price</th><th>Description</th><th>Image</th></tr>";
    while($row=$products->fetch_assoc()){
        echo "<tr>
        <td>".$row['id']."</td>
        <td>".$row['name']."</td>
        <td>".$row['price']."</td>
        <td>".$row['description']."</td>
        <td>".$row['image']."</td>
        </tr>";
    }
    echo "</table>";
}else{ echo "<p>No products added yet.</p>"; }
?>

<!-- VIEW ORDERS -->
<h3>Orders</h3>
<?php
$orders = $conn->query("SELECT o.*,p.name as product_name FROM orders o JOIN products p ON o.product_id=p.id");
if($orders->num_rows>0){
    echo "<table><tr>
    <th>ID</th><th>Customer</th><th>Phone</th><th>Location</th><th>Product</th><th>Total Price</th><th>COD Tax</th><th>Date</th>
    </tr>";
    while($o=$orders->fetch_assoc()){
        echo "<tr>
        <td>".$o['id']."</td>
        <td>".$o['customer_name']."</td>
        <td>".$o['customer_phone']."</td>
        <td>".$o['location']."</td>
        <td>".$o['product_name']."</td>
        <td>".$o['total_price']."</td>
        <td>".$o['cod_tax']."</td>
        <td>".$o['order_date']."</td>
        </tr>";
    }
    echo "</table>";
}else{ echo "<p>No orders yet.</p>"; }
?>

<?php endif; ?>

<?php endif; ?>

</body>
</html>