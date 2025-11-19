<?php
include_once('admin/database.php');
include('header.php');

// Check if product ID is provided
if (!isset($_GET['id'])) {
    echo "<p style='text-align:center; margin-top:50px;'>Invalid Product ID.</p>";
    include('foot.php');
    exit;
}

$product_id = intval($_GET['id']);

// Fetch product info securely
$product_query = mysqli_prepare($connection, "SELECT * FROM product WHERE id = ?");
mysqli_stmt_bind_param($product_query, 'i', $product_id);
mysqli_stmt_execute($product_query);
$product_result = mysqli_stmt_get_result($product_query);
$product = mysqli_fetch_assoc($product_result);

if (!$product) {
    echo "<p style='text-align:center; margin-top:50px;'>Product not found.</p>";
    include('foot.php');
    exit;
}
?>

<!-- Product Profile Section -->
<div class="container" style="margin-top:100px; text-align:center;">
    <div style="border:1px solid #ddd; border-radius:10px; padding:20px; display:inline-block; background:#fff; max-width:500px;">
        <img src="admin/img/<?php echo htmlspecialchars($product['image']); ?>" 
             alt="<?php echo htmlspecialchars($product['title']); ?>" 
             width="250" height="250" 
             style="border-radius:10px; object-fit:cover; border:3px solid #f0f0f0;">
        <h3 style="margin-top:15px;"><?php echo htmlspecialchars($product['title']); ?></h3>
        <p style="color:green; font-weight:bold; font-size:18px;">₹<?php echo htmlspecialchars($product['price']); ?></p>
        <?php if (!empty($product['description'])) { ?>
            <p style="color:#555; margin-top:10px;"><?php echo htmlspecialchars($product['description']); ?></p>
        <?php } ?>
    </div>
</div>

<?php include('foot.php'); ?>
