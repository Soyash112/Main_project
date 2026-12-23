<?php if (isset($validation)): ?>
    <?= $validation->listErrors() ?>
<?php endif; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Signup Page</title>

    <style>
        body {
            background-color: #feffff;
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
        .warning{
            color: red;
        }
        #state {
           width: 250px;
           padding: 12px;
           border: 1px solid #ccc;
           border-radius: 6px;
           background-color: #ffffff;
           color: #34495e;
           font-size: 14px;
           outline: none;
           cursor: pointer;
        }                   

        #state:focus {
           border-color: #3498db;
           box-shadow: 0px 0px 5px rgba(52, 152, 219, 0.3);
        }                   

        #state option {
           padding: 10px;
           background-color: white;
           color: #34495e;
        }                   
        
    </style>

    <!-- <script src="script.js"></script> -->
    </head>

    <body>
    <div>
        <form class="form" action="<?php echo base_url('signup') ?>" method="POST">

            <div class="div1">

            <h1>Create Account</h1>

            </div>

            <br><br>

            <div class="div2">

            <label for="role">Join As</label>
            <select id="role" name="role" required>
            <option value="" disabled selected>Select Role</option>
            <option value="1">Admin</option>
            <option value="2">Client</option>
            </select>

            <?php if (isset($validation)) { ?>
             <p><?= $validation->getError('role'); ?></p>
            <?php }  ?>


            <br><br>



            <span class="warning">*</span>
            <label for="firstName">Name</label><br>
            <input id="firstName" name="honorific" type="text" placeholder="Mr./Mrs./Ms." autocomplete="off">&nbsp&nbsp
            <input id="firstName1" name="firstname" type="text" placeholder="firstName" autocomplete="given-name">&nbsp&nbsp
            <input id="lastName" name="lastname" type="text" placeholder="lastName" autocomplete="family-name">

            <?php if(isset($validation)){?>
            <p class="error"><?= $validation->getError('honorific'); ?></p>
            <p class="error"><?= $validation->getError('firstname'); ?></p>
            <p class="error"><?= $validation->getError('lastName'); ?></p>
                <?php } ?>


            <br><br>



            <span class="warning">*</span>
            <label for="email">Email:</label><br>
            <input id ="email" name="email" placeholder="example@gmail.com" autocomplete="email-address">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp

            <?php if (isset($validation)) { ?>
             <p><?= $validation->getError('email'); ?></p>
            <?php }  ?>



            <span class="warning">*</span>
            <label for="userName">Username: </label>
            <input id="userName" type="text" name="username" autocomplete="username" placeholder="abc@123">
            
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('username'); ?></p>
            <?php }  ?>



            <br><br>



            <span class="warning">*</span>
            <label for="password">Password: </label>
            <input id="password" type="password" name="password" autocomplete="new-password">
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('password'); ?></p>
            <?php }  ?>


            <br><br>


            <span class="warning">*</span>
            <label for="confirmpassword">Confirm Password: </label>
            <input id="confirmpassword" type="password" name="confirmPassword" autocomplete="new-password">
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('confirmpassword'); ?></p>
            <?php }  ?>


            <br><br>


            <span class="warning">*</span>
            <label for="firstaddress"> First Line Address </label>
            <input id ="firstaddress"  name="firstLineAddress" type="text" ><br>
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('firstLineAddress'); ?></p>
            <?php }  ?>


            <br><br>

            
            <span class="warning">*</span>
            <label for="secondaddress"> Second Line Address(city) </label>
            <input id ="secondaddress"  name="secondLineAddress" type="text" ><br>
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('secondLineAddress'); ?></p>
            <?php }  ?>
            
             
            <br><br>

            <?php $states = ['Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Jammu and Kashmir', 'Ladakh', 'Lakshadweep', 'Puducherry']; ?>

            <span class="warning">*</span>
            <label for="state"> State: </label>
            <select id ="state" name="state" type="text" required>
            <option value="" disabled selected>Select State</option>
            <?php foreach($states as $state){ ?>
            <option value="<?php echo $state ?>"><?php echo $state ?></option>
            <?php } ?>
            </select>


            <br><br>


            <span class="warning">*</span>
            <label for="pincode"> Pincode </label>
            <input id="pincode" type="text" name="pincode" pattern="[1-9][0-9]{5}" maxlength="6" required>
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('pincode'); ?></p>
            <?php }  ?>


            <br><br>



            <p>Already have a account 
            <a href="login">Login</a>
            </p>
















            <button type="submit">Submit</button>

        </div>
    </form>
    </div>
</body>
</html>
