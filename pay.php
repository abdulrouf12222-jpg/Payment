<?php
session_start();

require 'admin/database.php';  // DB connection

if (!isset($_POST['payment'])) {
    header("Location: checkout.php");
    exit();
}

$payment = $_POST['payment'];
$amount  = $_POST['amount'];
$name    = $_POST['name'];
$email   = $_POST['email'];
$phone   = $_POST['phone'];

// --------------------------------------------------------
// ✔ SAVE PAYMENT ENTRY IN TABLE
// --------------------------------------------------------
$payment_method = $payment == "cod" ? "Cash on Delivery" : "Razorpay";
$status = $payment == "cod" ? " COD" : " Online";

$sql = "INSERT INTO payments (name, email, phone, amount, payment_method, status)
        VALUES ('$name', '$email', '$phone', '$amount', '$payment_method', '$status')";

$conn->query($sql);

/* --------------------------------------------------------
   ✔ 1. CASH ON DELIVERY
---------------------------------------------------------*/
if ($payment == "cod") {

    // Clear cart
    $_SESSION['cart'] = [];

    echo "<h2 style='text-align:center'>✅ Order Placed Successfully (Cash on Delivery)</h2>";
    echo "<p style='text-align:center'>Your order will be delivered soon.</p>";
    echo "<p style='text-align:center'><a href='product.php'>Back to Shop</a></p>";
    exit();
}

/* --------------------------------------------------------
   ✔ 2. RAZORPAY ONLINE PAYMENT
---------------------------------------------------------*/
if ($payment == "online") {

    $keyId     = "rzp_test_RfaHueEI32cZZn";
    $keySecret = "0oXyIHyVq6JygaVHbkCeE4K6";

    ?>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        var options = {
            "key": "<?php echo $keyId; ?>",
            "amount": "<?php echo $amount * 100; ?>",
            "currency": "INR",
            "name": "My Shop",
            "description": "Product Purchase",

            "handler": function (response) {
                alert("Payment Successful!");
                window.location.href = "success.php";
            },

            "prefill": {
                "name": "<?php echo $name; ?>",
                "email": "<?php echo $email; ?>",
                "contact": "<?php echo $phone; ?>"
            },

            "theme": {
                "color": "#3399cc"
            }
        };

        var rzp1 = new Razorpay(options);
        rzp1.open();
    </script>

    <?php
    exit();
}
?>
