
<!DOCTYPE html>
<html>
<head>
    <title>Home Page</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #e0f2fe, #dbeafe, #ede9fe);
            overflow: hidden;
        }

        /* Background design */

        .product {
            position: absolute;
            background-color: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 55px;
            box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.05);
        }

        .product1 {
            width: 140px;
            height: 140px;
            top: 80px;
            left: 10%;
            transform: rotate(-10deg);
        }

        .product2 {
            width: 130px;
            height: 130px;
            top: 180px;
            right: 12%;
            transform: rotate(10deg);
        }

        .product3 {
            width: 120px;
            height: 120px;
            bottom: 100px;
            left: 18%;
            transform: rotate(8deg);
        }

        .product4 {
            width: 150px;
            height: 150px;
            bottom: 70px;
            right: 18%;
            transform: rotate(-8deg);
        }

        .product5 {
            width: 90px;
            height: 90px;
            top: 50%;
            left: 4%;
            font-size: 40px;
        }

        .product6 {
            width: 90px;
            height: 90px;
            top: 45%;
            right: 4%;
            font-size: 40px;
        }

        /* Main container */

        .container {
            width: 420px;
            margin: 110px auto;
            padding: 40px 35px;
            background-color: rgba(255, 255, 255, 0.95);
            text-align: center;
            border-radius: 15px;
            box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.12);
            position: relative;
            z-index: 2;
        }

        .logo {
            font-size: 45px;
            margin-bottom: 10px;
        }

        h1 {
            color: #263b55;
            margin-bottom: 10px;
        }

        p {
            color: #777;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2878b5;
        }

        .links {
            margin-top: 10px;
        }

        a {
            display: inline-block;
            text-decoration: none;
            padding: 12px 30px;
            margin: 5px;
            border-radius: 6px;
            color: white;
            background-color: #2878b5;
            transition: 0.3s;
        }

        a:hover {
            background-color: #185b8c;
            transform: translateY(-3px);
        }

        .signup {
            background-color: #28a078;
        }

        .signup:hover {
            background-color: #1c805e;
        }

        .footer {
            font-size: 12px;
            color: #999;
            margin-top: 25px;
        }

    </style>
</head>

<body>

    <!-- Product background items -->

    <div class="product product1">👟</div>
    <div class="product product2">⌚</div>
    <div class="product product3">🎧</div>
    <div class="product product4">👜</div>
    <div class="product product5">📱</div>
    <div class="product product6">🎁</div>

    <!-- Main content -->

    <div class="container">

        <div class="logo">🛍️</div>

        <h1>Welcome to Our Store</h1>

        <p>
            Discover amazing products and explore our collection.
            Login or create an account to get started.
        </p>

        <form>

        <input type="email" name="email" placeholder="Enter your email address" required >

        </form>

        <div class="links">

        <a href="login.php">Login</a>
        <a href="signup.php" class="signup">Signup</a>

        </div>

        <div class="footer"> Your Shopping Journey Starts Here! </div>

    </div>

</body>
</html>
