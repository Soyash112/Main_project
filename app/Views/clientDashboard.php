
<!DOCTYPE html>
<html>
<head>
    <title>Client Dashboard - ProductHub</title>

    <link rel="stylesheet" href="<?= base_url('CSS/clientDashboard.css') ?>">
</head>

<body>

    <div class="navbar">

        <div class="logo">📦 ProductHub</div>
        <div class="welcome">
            <span>
            Welcome, <?php echo esc(session()->get('first_name') . ' ' . session()->get('last_name'));?>
            </span>
            
        </div>
        
        <a href="<?php echo base_url('products') ?>">Products</a>
        <a href="<?php echo base_url('orders') ?>">Orders</a>
        <a href="<?php echo base_url('setting') ?>">Settings</a>
        <a href="<?php echo base_url('logout'); ?>">Logout</a>
        


    </div>


    <div class="dashboard">

        <h1>Welcome to Client Dashboard</h1>

        <p>Manage your products and orders from one place.</p>

        <div class="stats">

            <div class="stat-box">

                <small>Total Products</small>

                <h2><?php echo  esc($countOfProducts) ?></h2>

                <p>Available products in the system</p>

            </div>


            <div class="stat-box">

                <small>Total Orders</small>

                <h2><?php echo esc($totalOrders) ?></h2>

                <p>Total orders in the system</p>

            </div>

        </div>


<div class="top-products">

    <h2>Top 5 Selling Products</h2>

    <table>

        <thead>
            <tr>
            
                <th>Product Name</th>
                <th>GTIN</th>
                <th>Price</th>
                <th>Total Orders</th>
                <th>Available Stock</th>
                
            </tr>
        </thead>

        <tbody>

            <?php foreach ($topProducts as $product){ ?>

                <tr>
            
                    <td><?php echo esc($product['product_name']) ?></td>
                    <td><?php echo esc($product['gtin']) ?></td>
                    <td>₹<?php echo esc($product['price']) ?></td>
                    <td><?php echo esc($product['total_orders']) ?></td>
                    <td><?php echo esc(($product['available_stock'] == 0 || $product['available_stock'] == null) ?'Out of Stock' :$product['available_stock']) ?></td>
                    
                    
                    
                </tr>

            <?php } ?>

        </tbody>

    </table>

</div>


    </div>


    <div class="footer">

        © <?php echo date('Y') ?> ProductHub. All Rights Reserved.

    </div>

</body>
</html>
