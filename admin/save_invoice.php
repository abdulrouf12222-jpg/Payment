<?php
$connection = new mysqli("localhost", "root", "", "ecomerc");

$cust_name = $_POST['cust_name'];
$cust_email = $_POST['cust_email'];
$cust_phone = $_POST['cust_phone'];

$tax_rate = $_POST['tax_rate'];
$amount_paid = $_POST['amount_paid'];

$item_name = $_POST['item_name'];
$qty = $_POST['qty'];
$price = $_POST['price'];

$subtotal = 0;
for ($i = 0; $i < count($item_name); $i++) {
    $subtotal += $qty[$i] * $price[$i];
}

$tax_amount = $subtotal * ($tax_rate / 100);
$total_amount = $subtotal + $tax_amount;
$amount_due = $total_amount - $amount_paid;

// Create invoice number
$invoice_no = "INV" . rand(1000, 9999);

// Insert invoice
$connection->query("INSERT INTO invoices (invoice_no, customer_name, customer_email, customer_phone, subtotal, tax_rate, tax_amount, total_amount, amount_paid, amount_due) 
VALUES ('$invoice_no', '$cust_name', '$cust_email', '$cust_phone', '$subtotal', '$tax_rate', '$tax_amount', '$total_amount', '$amount_paid', '$amount_due')");

$invoice_id = $connection->insert_id;

// Insert items
for ($i = 0; $i < count($item_name); $i++) {
    $itemTotal = $qty[$i] * $price[$i];
    $connection->query("INSERT INTO invoice_items (invoice_id, item_name, qty, price, total) 
    VALUES ('$invoice_id', '{$item_name[$i]}', '{$qty[$i]}', '{$price[$i]}', '$itemTotal')");
}

header("Location: invoice_list.php");
exit();
?>