
<!DOCTYPE html>
<html>
<head>
    <title>Signup Page</title>

    <style>
        body {
            background-color: #e0e9eb;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .form {
            width: 700px;
            margin: 40px auto;
            padding: 25px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        }

        .div1 {
            text-align: center;
            color: #34495e;
        }

        label {
            font-weight: bold;
            color: #34495e;
        }

        input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
        }
        select{
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
        }

        input:focus {
            border-color: #3498db;
        }

        button {
            padding: 10px 25px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background-color: #157cc0;
        }
    </style>

    <script src="script.js"></script>
    </head>

    <body>
    <div>
        <form class="form" action="signup" method="POST">

            <div class="div1">

            <h1>Create Account</h1>

            </div>

            <br><br>

            <div class="div2">

            <label for="role">Join As</label>
            <select id="role" name="role" required>
            <option value="" disabled selected>Select Role</option>
            <option value="admin">Admin</option>
            <option value="client">Client</option>
            </select>

            <?php if (isset($validation)) { ?>
             <p><?= $validation->getError('role'); ?></p>
            <?php }  ?>

            <br><br>

            <label for="firstName">Name</label><br>
            <input id="firstName" name="honorific" type="text" placeholder="Mr./Mrs./Ms." autocomplete="off">&nbsp&nbsp
            <input id="firstName1" name="firstname1" type="text" placeholder="firstName" autocomplete="given-name">&nbsp&nbsp
            <input id="lastName" name="lastName" type="text" placeholder="lastName" autocomplete="family-name">

            <br><br>

            <label for="email">Email:</label><br>
            <input id ="email" name="email" placeholder="example@gmail.com" autocomplete="email-address">

            <?php if (isset($validation)) { ?>
             <p><?= $validation->getError('email'); ?></p>
            <?php }  ?>

            <label for="userName">Username: </label>
            <input id="userName" type="text" name="username" autocomplete="username" placeholder="abc@123">
            
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('username'); ?></p>
            <?php }  ?>

            <br><br>

            <label for="password">Password: </label>
            <input id="password" type="password" name="password" autocomplete="new-password">
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('password'); ?></p>
            <?php }  ?>

            <br><br>

            <br><br>

            <button type="submit">Submit</button>

        </div>
    </form>
    </div>
</body>
</html>
