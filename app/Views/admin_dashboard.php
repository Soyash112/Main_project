<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - ProductHub</title>

    <link rel="stylesheet" href="<?php echo base_url('css/style.css') ?>">
</head>

<body>

    <div class="navbar">

        <div class="logo">📦 ProductHub</div>

        <div class="welcome">
            <span>
                Welcome, <?php echo esc(session()->get('first_name') . ' ' . session()->get('last_name')) ?>
            </span>
        </div>

        <a href="<?php echo base_url('adminProduct') ?>">Products</a>
        <a href="<?php echo base_url('adminOrder') ?>">Orders</a>
        <a href="<?php echo base_url('client') ?>">Clients</a>
        <a href="<?php echo base_url('adminSetting') ?>">Settings</a>
        <a href="<?php echo base_url('') ?>">Logout</a>

    </div>


    <div class="dashboard">

        <h1>Welcome to Admin Dashboard</h1>

        <p>Manage your products, orders and clients from one place.</p>


        <div class="stats">

            <div class="stat-box">

                <small>Total Products</small>

                <h2><?php echo esc($totalProductCount ?? 0) ?></h2>

                <p>Products available in the system</p>

            </div>


            <div class="stat-box">

                <small>Total Orders</small>

                <h2><?php echo esc($totalOrderCount ?? 0) ?></h2>

                <p>Total orders in the system</p>

            </div>


            <div class="stat-box">

                <small>Total Clients</small>

                <h2><?php echo  esc($totalClient ?? 0) ?></h2>

                <p>Registered clients in the system</p>

            </div>

        </div>


        <div class="top-products">

            <h2>Top Clients</h2>

            <table>

                <thead>

                    <tr>
                        <th>Client Name</th>
                        <th>Email</th>
                        <th>Total Orders</th>
                        <th>Total Products</th>
                        <th>Quantity Sold</th>
                        <th>Cancelled Orders</th>
                        <th>Total Sales</th>
                    </tr>

                </thead>

                <tbody>

                        <?php foreach ($topClient as $clients) { ?>
                            <tr>
                                <td><?php echo esc($clients['full_name']) ?></td>
                                <td><?php echo esc($clients['email']) ?></td>
                                <td><?php echo esc($clients['total_orders']) ?></td>
                                <td><?php echo esc($clients['total_products']) ?></td>
                                <td><?php echo esc($clients['total_quantity_sold']) ?></td>
                                <td><?php echo esc($clients['cancelled_orders']) ?></td>
                                <td>₹<?php echo esc($clients['total_sales']) ?></td>
                            </tr>
                        <?php } ?>

                </tbody>

            </table>

        </div>

    </div>


    <div class="footer">

        © <?= date('Y') ?> ProductHub. All Rights Reserved.

    </div>

</body>
</html>



























