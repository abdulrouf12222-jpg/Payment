<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "ecomerc");
if (!$con) die("Connection failed: " . mysqli_connect_error());

if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = session_id();
}
$session_id = $_SESSION['session_id'];

// Fetch cart items
$query = "SELECT c.product_id, p.title, p.price, c.quantity 
          FROM cart c 
          JOIN product p ON c.product_id = p.id 
          WHERE c.session_id='$session_id'";
$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Your cart is empty!'); window.location='product.php';</script>";
    exit;
}

// Calculate total
$total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $total += $row['price'] * $row['quantity'];
}
mysqli_data_seek($result, 0); // reset pointer

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $payment = mysqli_real_escape_string($con, $_POST['payment_method']);
    $total_amount = $_POST['total_amount'];

    // Insert order
    $order_sql = "INSERT INTO orders (session_id, name, address, phone, total_amount, payment_method, status)
                  VALUES ('$session_id', '$name', '$address', '$phone', '$total_amount', '$payment', 'Pending')";
    mysqli_query($con, $order_sql);
    $order_id = mysqli_insert_id($con);

    // Insert order items
    while ($item = mysqli_fetch_assoc($result)) {
        $pid = $item['product_id'];
        $qty = $item['quantity'];
        $price = $item['price'];
        mysqli_query($con, "INSERT INTO order_items (order_id, product_id, quantity, price) 
                            VALUES ('$order_id', '$pid', '$qty', '$price')");
    }

    // Clear cart
    mysqli_query($con, "DELETE FROM cart WHERE session_id='$session_id'");

    if ($payment === "COD") {
        echo "<script>alert('Order placed successfully with Cash on Delivery!'); window.location='thankyou.php';</script>";
    } else {
        // Redirect to Razorpay / Payment Page
        echo "<script>window.location='payment_gateway.php?order_id=$order_id';</script>";
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Place Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
.order-box {
  max-width: 700px; margin: 50px auto; background: white; padding: 25px;
  border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.btn-place { background: #28a745; color: white; border-radius: 30px; padding: 10px 20px; }
.btn-place:hover { background: #218838; }
</style>
</head>
<body>

<div class="order-box">
  <h3 class="text-center mb-4">🛒 Confirm Your Order</h3>
  
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Address</label>
      <textarea name="address" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Phone Number</label>
      <input type="text" name="phone" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Payment Method</label>
      <select name="payment_method" class="form-select" required>
        <option value="COD">Cash on Delivery</option>
        <option value="Online">Online Payment</option>
      </select>
    </div>

    <div class="text-end mb-3">
      <h5>Total Amount: <strong>$<?php echo number_format($total, 2); ?></strong></h5>
      <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
    </div>

    <div class="text-center">
      <button type="submit" class="btn btn-place">✅ Confirm Order</button>
    </div>
  </form>
</div>

</body>
</html>
