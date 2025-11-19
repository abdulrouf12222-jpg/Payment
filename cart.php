<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "ecomerc");

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if ($action == "add" && $id) {
    // Fetch product
    $sql = $con->prepare("SELECT * FROM product WHERE id = ?");
    $sql->bind_param("i", $id);
    $sql->execute();
    $product = $sql->get_result()->fetch_assoc();

    if ($product) {
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = [
                "id" => $product['id'],
                "title" => $product['title'],
                "price" => $product['price'],
                "image" => $product['image'],
                "quantity" => 1
            ];
        } else {
            $_SESSION['cart'][$id]["quantity"]++;
        }
    }

    header("Location: cart.php");
    exit();
}

if ($action == "update" && $id) {
    $qty = $_POST['quantity'] ?? 1;
    $_SESSION['cart'][$id]["quantity"] = $qty;
    header("Location: cart.php");
    exit();
}

if ($action == "remove" && $id) {
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

$cart = $_SESSION['cart'];
?>
<!DOCTYPE html>
<html>
<head>
   <title>Shopping Cart</title>
   <link rel="stylesheet" href="css/bootstrap.css">
</head>

<body class="bg-light">
<div class="container mt-5">
   <h3 class="mb-4">🛒 Your Shopping Cart</h3>

   <?php if (empty($cart)) { ?>
       <div class="alert alert-info">Your cart is empty!</div>
   <?php } else { ?>

   <table class="table table-bordered">
      <thead>
         <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Action</th>
         </tr>
      </thead>

      <tbody>
         <?php
         $grand_total = 0;
         foreach ($cart as $item):
             $total = $item['price'] * $item['quantity'];
             $grand_total += $total;
         ?>
         <tr>
            <td width="100"><img src="admin/img/<?php echo $item['image']; ?>" width="80"></td>
            <td><?php echo $item['title']; ?></td>
            <td>₹<?php echo $item['price']; ?></td>

            <td width="120">
               <form method="post" action="cart.php?action=update&id=<?php echo $item['id']; ?>">
                  <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" class="form-control" min="1">
                  <button class="btn btn-sm btn-primary mt-1">Update</button>
               </form>
            </td>

            <td>₹<?php echo $total; ?></td>
            <td>
               <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm">
                  Remove
               </a>
            </td>
         </tr>
         <?php endforeach; ?>
      </tbody>

   </table>
   <a href="product.php" class="btn btn-secondary btn-lg mt-3 mr-2">← Return to Products</a>
   <div class="text-right">
      <h4>Grand Total: ₹<?php echo $grand_total; ?></h4>
      <a href="checkout.php" class="btn btn-success btn-lg mt-3">Proceed to Checkout</a>
   </div>

   <?php } ?>
</div>
</body>
</html>
