<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>

    <link rel="stylesheet" href="<?= base_url('CSS/mainProject.css') ?>">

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
