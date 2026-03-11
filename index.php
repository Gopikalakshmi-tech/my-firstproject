<?php
session_start();
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Amma Shop</title>
    <link rel="stylesheet" href="css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/script.js"></script>
</head>

<body>
    <div class="header">Amma Shop</div>

    <div class="container">

        <!-- Dashboard Cards -->
        <div class="card">
            <?php
            $cust = mysqli_query($conn, "SELECT count(*) as total FROM customers");
            $c = mysqli_fetch_assoc($cust);
            ?>
            <h3>Total Customers</h3>
            <p><?php echo $c['total']; ?></p>
        </div>

        <div class="card">
            <?php
            $due = mysqli_query($conn, "SELECT SUM(credit_amount)-SUM(payment_amount) as total_due FROM transactions");
            $d = mysqli_fetch_assoc($due);
            ?>
            <h3>Total Due</h3>
            <p>₹<?php echo $d['total_due']; ?></p>
        </div>

        <!-- Action Buttons -->
        <div class="card">
            <button onclick="showSection('addCustomer')">➕ Add Customer</button>
            <br><br>

            <button onclick="showSection('addItem')">📦 Add Item</button>
            <br><br>

            <button onclick="showSection('addTransaction')">💰 Add Transaction</button>
            <br><br>

            <button onclick="showSection('customersList'); loadCustomers();">👥 Customers</button>
            <br><br>

            <button onclick="showSection('itemsList'); loadItems();">📦 Items</button>
            <br><br>

            <button onclick="showSection('dueList'); loadDue();">📊 Due List</button>
        </div>

        <!-- Add Customer -->
        <div class="section" id="addCustomer" style="display:none;">
            <h2>Add Customer</h2>
            <form id="customerForm">
                <input type="text" name="name" placeholder="Customer Name" required>
                <input type="text" name="phone" placeholder="Phone Number" required>
                <button type="submit">Add Customer</button>
            </form>
            <div id="custMsg"></div>
        </div>

        <!-- Add Item -->
        <div class="section" id="addItem" style="display:none;">
            <h2>Add Item</h2>
            <form id="itemForm">
                <input type="text" name="name" placeholder="Item Name" required>
                <input type="number" name="price" placeholder="Price" required>
                <button type="submit">Add Item</button>
            </form>
            <div id="itemMsg"></div>
        </div>

        <!-- Add Transaction -->
        <div class="section" id="addTransaction" style="display:none;">
            <h2>Add Transaction</h2>
            <form id="transactionForm">
                <select name="customer" required>
                    <option value="">Select Customer</option>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM customers");
                    while ($r = mysqli_fetch_assoc($res)) {
                    ?>
                        <option value="<?php echo $r['id']; ?>">
                            <?php echo $r['name']; ?>
                        </option>
                    <?php } ?>
                </select>

                <input type="text" name="item" placeholder="Item Name" required>
                <input type="number" name="credit" placeholder="Credit Amount">
                <input type="number" name="payment" placeholder="Payment Amount">
                <button type="submit">Add Transaction</button>
            </form>
            <div id="transMsg"></div>
        </div>

        <!-- Customers Section -->
        <div class="section" id="customersList" style="display:none;">
            <h2>Customers</h2>
            <input type="text" id="searchCustomer" placeholder="Search Customer...">
            <br><br>
            <div id="customersTable"></div>
        </div>

        <!-- Items Section -->
        <div class="section" id="itemsList" style="display:none;">
            <h2>Items</h2>
            <div id="itemsTable"></div>
        </div>

        <!-- Due List Section -->
        <div class="section" id="dueList" style="display:none;">
            <h2>Due List</h2>
            <div id="dueTable"></div>
        </div>

    </div>

    <!-- Bottom Menu -->
    <div class="menu">
        <a href="index.php">🏠 Home</a>
        <a href="#" onclick="showSection('customersList'); loadCustomers();">👥 Customers</a>
        <a href="transactions.php">💰 Transactions</a>
        <a href="#" onclick="showSection('itemsList'); loadItems();">📦 Items</a>
        <a href="#" onclick="showSection('dueList'); loadDue();">📊 Due</a>
    </div>
</body>
</html>