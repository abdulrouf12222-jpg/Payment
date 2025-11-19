<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$cart = $_SESSION['cart'];
$grand_total = 0;

foreach ($cart as $item) {
    $grand_total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h3 class="mb-4">Checkout</h3>

<form action="pay.php" method="POST">

<div class="row">

    <!-- Billing Details -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-primary text-white">Billing Details</div>
            <div class="card-body">

                    <input type="hidden" name="amount" value="<?php echo $grand_total; ?>">

                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Phone *</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Address *</label>
                        <input type="text" name="address" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>City *</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>State *</label>
                        <input type="text" name="state" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Pincode *</label>
                        <input type="number" name="pincode" class="form-control" required>
                    </div>

                    <div class="form-group mt-3">
                        <label>Payment Method *</label><br>

                        <label><input type="radio" name="payment" value="online" required> Online Payment</label><br>

                        <label><input type="radio" name="payment" value="cod" required> Cash on Delivery</label><br>

                        
                    </div>

                    <button class="btn btn-success btn-lg mt-3" type="submit">Proceed</button>

            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-dark text-white">Order Summary</div>
            <div class="card-body">

                <?php foreach ($cart as $item): ?>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <div>
                        <strong><?php echo $item['title']; ?></strong><br>
                        Qty: <?php echo $item['quantity']; ?>
                    </div>
                    <div>₹<?php echo $item['price'] * $item['quantity']; ?></div>
                </div>
                <?php endforeach; ?>

                <h4 class="text-right">Total: ₹<?php echo $grand_total; ?></h4>

            </div>
        </div>
    </div>

</div>
</form>

</div>

</body>
</html>
