
<!DOCTYPE html>
<html>
<head>
    <title>Products - ProductHub</title>

    <link rel="stylesheet" href="<?php echo base_url('CSS/product.css') ?>">
</head>

<body>

    
    <div class="navbar">

        <div class="logo">📦 ProductHub</div>

        <div class="welcome">
            <span>
                Welcome, <?php echo session()->get('first_name') . ' ' . session()->get('last_name') ?>
            </span>
        </div>

        <a href="<?php echo base_url('dashboard') ?>">Dashboard</a>    
        <a href="<?php echo base_url('logout') ?>">Logout</a>
        <a href="<?php echo base_url('products') ?>" class="active">Products</a>
        <a href="<?php echo base_url('orders') ?>">Orders</a>
        <a href="<?php echo base_url('setting') ?>">Settings</a>

    </div>


    
    <div class="products">

        <h1>Products Details</h1>

        <div class="products-table">

            <table>

                <thead>
                    <tr>
                        
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Total Quantity</th>
                        <th>Status</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($allProducts as $product) { ?>

                        <tr>

                            <td><?php echo $product['product_name'] ?></td>

                            <td>₹<?php echo $product['price'] ?></td>

                            <td>
                                <?php echo ($product['total_quantity'] == 0 || $product['total_quantity'] == null) ?'Out of Stock' :$product['total_quantity'] ?>
                            </td>

                            <td><?php echo $product['status'] ?></td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <div class="footer">
        © 2026 ProductHub. All Rights Reserved.
    </div>

</body>
</html>
