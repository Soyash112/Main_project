
<!DOCTYPE html>
<html>
<head>
    <title>Products - ProductHub</title>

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
        <a href="<?php echo base_url('products') ?>" class="active">Products</a>
        <a href="<?php echo base_url('orders') ?>">Orders</a>
        <a href="<?php echo base_url('setting') ?>">Settings</a>
        <a href="<?php echo base_url('logout') ?>">Logout</a>

    </div>


    
    <div class="products">

        <h1>Products Details</h1>

        <div class="products-table">

            <table>

                <thead>
                    <tr>
                        <th>S.no.</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Total Stocks</th>
                        <th>Status</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                </thead>

                <tbody>

                

                    <?php foreach ($allProducts as $product) { ?>

                        <tr>
                            <td><?php echo esc($serialNumber++) ?></td>

                            <td><?php echo esc($product['product_name']) ?></td>

                            <td>₹<?php echo esc($product['price'] )?></td>

                            <td>
                                <?php echo esc(($product['total_quantity'] == 0 || $product['total_quantity'] == null) ?'Out of Stock' :$product['total_quantity']) ?>
                            </td>

                            <td><?php echo esc($product['status']) ?></td>
                 
                            <td>
                                <button type="button"
                                class="updateBtn"
                                data-id="<?php echo  esc($product['id']) ?>"
                                data-name="<?php echo  esc($product['product_name']) ?>"
                                data-price="<?php echo  esc($product['price']) ?>"
                                data-stocks="<?php echo  esc($product['total_quantity']) ?>"
                                data-status="<?php echo  esc($product['status']) ?>">Update
                                </button>
                            </td>

                            <td>
                                <form action="<?php echo base_url('deleteDetails') ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this product?')">

                                <?php echo csrf_field() ?>

                                <input type="hidden" name="id" value="<?php echo esc($product['id']) ?>">

                                <button type="submit" class="deleteBtn">Delete</button>

                            </form>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

            <div class="pagination">
            
            <?php if($page >1 ){?>

                <a href="<?php echo base_url('products?page=' . ($page - 1))?>">&laquo Previous</a>

            <?php } ?>

            <?php for($i = max(1, $page -1); $i <= min($totalPages, $page+ 1); $i++) { ?>
                <a href="<?php echo base_url('products?page=' .$i)?>" class="<?= ($page == $i) ? 'active' : '' ?>"> <?php echo $i ?></a>
            <?php } ?>

            <?php if($page < $totalPages) { ?>
                <a href="<?php echo base_url('products?page=' . ($page + 1))?>">Next &raquo</a>
            <?php } ?>
 
            </div>
            

        </div>

    </div>

    <div class="footer">
    © <?php echo date('Y') ?> ProductHub. All Rights Reserved.
    </div>
    
    <div class="modal" id="updateModal">

    <div class="modal-content">

        <h2>Update Product</h2>

        <form action="<?php echo base_url('updateDetails') ?>" method="post">

            <?php echo csrf_field() ?>

            <input type="hidden" name="id" id="product_id">

            <label>Product Name</label>
            <input type="text" name="product_name" id="product_name" required>

            <label>Price</label>
            <input type="number" name="price" id="product_price" required>

            <label>Stocks</label>
            <input type="number" name="stocks" id="product_stocks" required>

            <label>Status</label>
            <input type="text" name="status" id="product_status" required>

            <button type="submit">Save Changes</button>

            <button type="button" id="closeModal">Cancel</button>

        </form>

    </div>

</div>
<script src="<?php echo base_url('JS/updateProduct.js') ?>"></script>
</body>
</html>
