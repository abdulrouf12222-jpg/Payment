<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Invoice</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>
    body {
        background: #f8f9fa;
    }
    .invoice-box {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 10px #ccc;
    }
    .remove-btn {
        color: red;
        cursor: pointer;
        font-weight: bold;
    }
</style>

</head>
<body>

<div class="container mt-4">
    <div class="invoice-box">

        <h2 class="text-center mb-4">🧾 Create Invoice</h2>

        <!-- CUSTOMER DETAILS -->
        <h5>Customer Details</h5>
        <div class="row mb-4">
            <div class="col-md-4">
                <label>Customer Name</label>
                <input type="text" class="form-control" id="cust_name">
            </div>
            <div class="col-md-4">
                <label>Email</label>
                <input type="email" class="form-control" id="cust_email">
            </div>
            <div class="col-md-4">
                <label>Phone</label>
                <input type="text" class="form-control" id="cust_phone">
            </div>
        </div>

        <!-- INVOICE TABLE -->
        <h5>Invoice Items</h5>
        <table class="table table-bordered" id="invoiceTable">
            <thead class="table-dark">
                <tr>
                    <th>Item Name</th>
                    <th width="120">Qty</th>
                    <th width="150">Price</th>
                    <th width="150">Total</th>
                    <th width="50">X</th>
                </tr>
            </thead>

            <tbody id="itemRows">
                <tr>
                    <td><input type="text" class="form-control item-name"></td>
                    <td><input type="number" class="form-control qty" value="1"></td>
                    <td><input type="number" class="form-control price"></td>
                    <td class="total">0</td>
                    <td><span class="remove-btn">X</span></td>
                </tr>
            </tbody>
        </table>

        <button class="btn btn-primary mb-3" id="addRow">➕ Add More Item</button>

        <!-- TOTAL SECTION -->
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <table class="table">
                    <tr>
                        <th>Subtotal</th>
                        <td id="subtotal">0</td>
                    </tr>
                    <tr>
                        <th>Tax (5%)</th>
                        <td id="tax">0</td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td id="total" class="fw-bold text-success">0</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- SAVE BUTTON -->
        <div class="text-center">
            <button class="btn btn-success btn-lg">💾 Save Invoice</button>
        </div>

    </div>
</div>

<script>
// ----------------------------
// CALCULATE TOTAL
// ----------------------------
function calculate() {
    let subtotal = 0;

    document.querySelectorAll("#invoiceTable tbody tr").forEach(row => {
        let qty = row.querySelector(".qty").value || 0;
        let price = row.querySelector(".price").value || 0;
        let total = qty * price;
        row.querySelector(".total").innerText = total;
        subtotal += total;
    });

    let tax = subtotal * 0.05;
    let final_total = subtotal + tax;

    document.getElementById("subtotal").innerText = subtotal;
    document.getElementById("tax").innerText = tax.toFixed(2);
    document.getElementById("total").innerText = final_total.toFixed(2);
}

// EVENT LISTENERS
document.addEventListener("input", calculate);

// ----------------------------
// ADD MORE ROWS
// ----------------------------
document.getElementById("addRow").addEventListener("click", function () {
    let tr = `
        <tr>
            <td><input type="text" class="form-control item-name"></td>
            <td><input type="number" class="form-control qty" value="1"></td>
            <td><input type="number" class="form-control price"></td>
            <td class="total">0</td>
            <td><span class="remove-btn">X</span></td>
        </tr>
    `;
    document.getElementById("itemRows").insertAdjacentHTML("beforeend", tr);
});

// ----------------------------
// DELETE ROW
// ----------------------------
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("remove-btn")) {
        e.target.closest("tr").remove();
        calculate();
    }
});
</script>

</body>
</html>
