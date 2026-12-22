
<!DOCTYPE html>
<html>
<head>
    <title>Product Management System</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f8fc;
            color: #263445;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #2463a5;
        }

        .nav-links a {
            text-decoration: none;
            color: #344054;
            margin-left: 25px;
            font-size: 15px;
        }

        .nav-links a:hover {
            color: #2878b5;
        }

        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 80px 8%;
            min-height: 550px;
            gap: 40px;
        }

        .hero-content {
            width: 50%;
        }

        .tagline {
            display: inline-block;
            background-color: #e1efff;
            color: #2463a5;
            padding: 9px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.2;
            margin: 10px 0 20px;
            color: #1d3557;
        }

        .hero h1 span {
            color: #2878b5;
        }

        .hero p {
            color: #68778a;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .buttons a {
            display: inline-block;
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            margin-right: 10px;
            transition: 0.3s;
        }

        .login {
            background-color: #2878b5;
            color: white;
        }

        .signup {
            background-color: white;
            color: #2878b5;
            border: 1px solid #2878b5;
        }

        .login:hover {
            background-color: #185b8c;
        }

        .signup:hover {
            background-color: #eaf4ff;
        }

        .hero-image {
            width: 45%;
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.08);
        }

        .dashboard-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .dashboard-top h3 {
            margin: 0;
            color: #263b55;
        }

        .status {
            background-color: #e5f7ed;
            color: #24945d;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .stats {
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
        }

        .stat-box {
            flex: 1;
            background-color: #f2f7fc;
            padding: 15px 10px;
            border-radius: 9px;
        }

        .stat-box h2 {
            margin: 8px 0;
            color: #2878b5;
            font-size: 23px;
        }

        .stat-box small {
            color: #7b8794;
        }

        .product-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 0;
            border-bottom: 1px solid #edf0f3;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-icon {
            width: 42px;
            height: 42px;
            background-color: #e8f1fc;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .product-info strong {
            font-size: 13px;
        }

        .product-info small {
            display: block;
            color: #8994a1;
            margin-top: 5px;
        }

        .stock {
            color: #219765;
            font-size: 12px;
            background-color: #e5f7ed;
            padding: 6px 9px;
            border-radius: 5px;
        }

        .features {
            padding: 60px 8%;
            background-color: white;
            text-align: center;
        }

        .features h2 {
            font-size: 32px;
            color: #1d3557;
            margin-bottom: 10px;
        }

        .features > p {
            color: #7b8794;
            margin-bottom: 40px;
        }

        .feature-container {
            display: flex;
            justify-content: center;
            gap: 25px;
        }

        .feature-box {
            flex: 1;
            padding: 30px 20px;
            border: 1px solid #edf0f3;
            border-radius: 12px;
            transition: 0.3s;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.07);
        }

        .feature-icon {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .feature-box h3 {
            color: #263b55;
        }

        .feature-box p {
            color: #7b8794;
            font-size: 14px;
            line-height: 1.7;
        }

        .footer {
            text-align: center;
            padding: 22px;
            color: #7b8794;
            font-size: 13px;
        }

    </style>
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
