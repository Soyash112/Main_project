
<!DOCTYPE html>
<html>
<head>
    <title>Orders - ProductHub</title>

    <link rel="stylesheet" href="<?php echo base_url('CSS/mainProject.css') ?>">
</head>

<body>

    <div class="navbar">

        <div class="logo">📦 ProductHub</div>

        <div class="welcome">
            <span>
                Welcome, <?php echo esc(session()->get('first_name') . ' ' . session()->get('last_name')) ?>
            </span>
        </div>

        <a href="<?php echo base_url('dashboard') ?>">Dashboard</a>
        <a href="<?php echo base_url('products') ?>">Products</a>
        <a href="<?php echo base_url('orders') ?>" class="active">Orders</a>
        <a href="<?php echo base_url('setting') ?>">Settings</a>
        <a href="<?php echo base_url('logout') ?>">Logout</a>

    </div>

    <div class="orders">

        <h2>Orders</h2>

        <div class="orders-table">

            <table>

                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Order ID</th>
                        <th>Product Name</th>
                        <th>GTIN</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total Amount</th>
                        <th>Customer Name</th>
                        <th>Customer Address</th>
                        <th>Order Status</th>
                        <th>Order Date</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($finalOrders as $order) { ?>

                        <tr>

                            <td><?php echo $sNo++ ?></td>

                            <td>#<?php echo esc($order['order_number'])?></td>
                            <td><?php echo esc($order['product_name']) ?></td>
                            <td><?php echo esc($order['gtin'])?></td>
                            <td><?php echo esc($order['quantity']) ?></td>
                            <td>₹<?php echo esc($order['price'] )?></td>
                            <td>₹<?php echo esc($order['amount'])?></td>
                            <td><?php echo esc($order['customer_name'])?></td>
                            <td><?php echo esc($order['customer_address']) ?></td>
                            <td><?php echo esc($order['order_status'])?></td>
                            <td><?php echo esc($order['order_date'])?></td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

            <div class="pagination">

                <?php if ($currentPage > 1) { ?>
                    <a href="<?php echo base_url('orders?page=' . ($currentPage - 1)) ?>">&laquo Previous</a>

                <?php } ?>

                <?php for ($i = max(1, $currentPage - 1); $i <= min($countOfPages, $currentPage + 1); $i++) { ?>

                    <a href="<?php echo base_url('orders?page=' . $i) ?>" class="<?php echo ($currentPage == $i) ? 'active' : '' ?>"> <?php echo $i ?></a>

                <?php } ?>

                <?php if ($currentPage < $countOfPages) { ?>

                    <a href="<?php echo base_url('orders?page=' . ($currentPage + 1)) ?>">Next &raquo</a>

                <?php } ?>

            </div>

        </div>

    </div>

    <div class="footer">
        © <?php echo date('Y') ?> ProductHub. All Rights Reserved.
    </div>

</body>
</html>
