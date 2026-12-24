
<!DOCTYPE html>
<html>
<head>
    <title>Client Dashboard - ProductHub</title>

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
        .dashboard {
            padding: 50px 8%;
        }

        .dashboard h1 {
            color: #1d3557;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .dashboard > p {
            color: #7b8794;
            margin-bottom: 35px;
        }

        .stats {
            display: flex;
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-box {
            flex: 1;
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
            border: 1px solid #edf0f3;
        }

        .stat-box small {
            color: #7b8794;
            font-size: 14px;
        }

        .stat-box h2 {
            color: #2878b5;
            font-size: 32px;
            margin: 12px 0;
        }

        .stat-box p {
            color: #8994a1;
            font-size: 13px;
            margin: 0;
        }

        .footer {
            text-align: center;
            padding: 22px;
            color: #7b8794;
            font-size: 13px;
            margin-top: 50px;
        }

        

    </style>
</head>

<body>

    <div class="navbar">

        <div class="logo">📦 ProductHub</div>



    </div>


    <div class="dashboard">

        <h1>Welcome to Client Dashboard</h1>

        <p>Manage your products and orders from one place.</p>

        <div class="stats">

            <div class="stat-box">

                <small>Total Products</small>

                <h2><?php echo  $totalProducts ?></h2>

                <p>Available products in the system</p>

            </div>


            <div class="stat-box">

                <small>Total Orders</small>

                <h2><?php echo $totalOrders ?></h2>

                <p>Total orders in the system</p>

            </div>

        </div>

    </div>


    <div class="footer">

        © 2026 ProductHub. All Rights Reserved.

    </div>

</body>
</html>
