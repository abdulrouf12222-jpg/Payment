<?php include('header.php'); ?>

<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="page-wrapper">
            <div class="page-body">

                <div class="card">
                    <div class="card-block">
                        <h4 class="sub-title">Invoice List</h4>

                        <table class="table table-striped">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th>Invoice No</th>
                                    <th>Name</th>
                                    <th>Total Amount</th>
                                    <th>Amount Paid</th>
                                    <th>Amount Due</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $connection = new mysqli("localhost", "root", "", "ecomerc");
                                $result = $connection->query("SELECT * FROM invoices ORDER BY id DESC");
                                while ($row = $result->fetch_assoc()) {
                                    echo "
                                    <tr>
                                        <td>{$row['invoice_no']}</td>
                                        <td>{$row['customer_name']}</td>
                                        <td>₹{$row['total_amount']}</td>
                                        <td>₹{$row['amount_paid']}</td>
                                        <td>₹{$row['amount_due']}</td>
                                        <td>{$row['created_at']}</td>
                                        <td>
                                            <a href='view_invoice.php?id={$row['id']}' class='btn btn-info btn-sm'>View</a>
                                            <a href='delete_invoice.php?id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
                                        </td>
                                    </tr>
                                    ";
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
