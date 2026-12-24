<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>

    <style>
        body {
            background-color: rgb(249, 250, 250);
            font-family: Arial, sans-serif;
        }

        .form {
            width: 400px;
            margin: 80px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        }

        .div1 {
            text-align: center;
        }

        h1 {
            color: #34495e;
        }

        label {
            color: #34495e;
            font-weight: bold;
        }

        input {
            width: 95%;
            padding: 10px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
        }

        input:focus {
            border-color: #3498db;
        }

        a {
            color: #3498db;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        button {
            width: 100%;
            padding: 11px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background-color: #217dbb;
        }
        .error {
            color: red;
            font-size: 13px;
            display: block;
        }
    </style>

    <script src="script.js"></script>
</head>

<body>
    <div class="div1">
        <form class="form" onsubmit="return loginValidation()" action="<?php echo base_url('login') ?>" method="POST">

            <h1>Create Account</h1>

            <a href="signup">Sign up</a>
            

            <br><br>

            <label for="userName">Username: </label>
            <input id="userName" type="text" name="username" autocomplete="username">
            <span class="error" id="usernameError"></span>

            <br><br>

            <label for="password">Password: </label>
            <input id="password" type="password" name="password" autocomplete="new-password">
            <span class="error" id="passwordError"></span>

            <br><br>


            
            <!-- <a href="updatepassword.php">Forget Password</a>

            <br><br> -->

            <button type="submit">Submit</button>

        </form>
    </div>
</body>
</html>
