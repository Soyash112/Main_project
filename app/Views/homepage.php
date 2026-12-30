
<!DOCTYPE html>
<html>
<head>
    <title>Product Management System</title>

    <link rel="stylesheet" href="<?= base_url('CSS/mainProject.css') ?>">
</head>

<body>

    <div class="navbar">

        <div class="logo">📦 ProductHub</div>

        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="login">Login</a>
            <a href="signup">Signup</a>
        </div>

    </div>


    <section class="hero" id="home">

        <div class="hero-content">

            <div class="tagline">
                SMART PRODUCT MANAGEMENT
            </div>

            <h1>
                Manage Your Products
                <span>Smarter & Faster</span>
            </h1>

            <p>
                Welcome to ProductHub, your all-in-one product
                management solution. Easily manage your products,
                organize categories, track inventory and monitor
                stock levels from one simple platform.

                Save time, stay organized and take control of
                your business operations.
            </p>

            <div class="buttons">

                <a href="signup" class="login">Get Started</a>

                <a href="login" class="signup">Login</a>

            </div>

        </div>


        <div class="hero-image">

            <div class="dashboard-top">

                <h3>Product Overview</h3>

                <span class="status">● Active</span>

            </div>


            <div class="stats">

                <div class="stat-box">

                    <small>Total Products</small>

                    <h2>248</h2>

                    <small>Available products</small>

                </div>

                <div class="stat-box">

                    <small>Categories</small>

                    <h2>12</h2>

                    <small>Product groups</small>

                </div>

            </div>


            <h3 style="font-size:16px;">Recent Products</h3>


            <div class="product-row">

                <div class="product-info">

                    <div class="product-icon">💻</div>

                    <div>
                        <strong>Laptop</strong>
                        <small>Electronics</small>
                    </div>

                </div>

                <span class="stock">In Stock</span>

            </div>


            <div class="product-row">

                <div class="product-info">

                    <div class="product-icon">🎧</div>

                    <div>
                        <strong>Headphones</strong>
                        <small>Accessories</small>
                    </div>

                </div>

                <span class="stock">In Stock</span>

            </div>


            <div class="product-row">

                <div class="product-info">

                    <div class="product-icon">⌚</div>

                    <div>
                        <strong>Smart Watch</strong>
                        <small>Electronics</small>
                    </div>

                </div>

                <span class="stock">In Stock</span>

            </div>

        </div>

    </section>


    <section class="features" id="features">

        <h2>Everything You Need to Manage Products</h2>

        <p>
            Simple tools to keep your product management organized.
        </p>


        <div class="feature-container">

            <div class="feature-box">

                <div class="feature-icon">📦</div>

                <h3>Product Management</h3>

                <p>
                    Add, update, view and manage all your
                    products easily from one place.
                </p>

            </div>


            <div class="feature-box">

                <div class="feature-icon">📊</div>

                <h3>Inventory Tracking</h3>

                <p>
                    Keep track of product quantities and
                    monitor available stock.
                </p>

            </div>


            <div class="feature-box">

                <div class="feature-icon">📁</div>

                <h3>Category Management</h3>

                <p>
                    Organize your products into different
                    categories for easy management.
                </p>

            </div>

        </div>

    </section>


    <div class="footer">

        © 2026 ProductHub. All Rights Reserved.

    </div>

</body>
</html>
