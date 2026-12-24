
<!DOCTYPE html>
<html>
<head>
    <title>Signup Page</title>

    
        <link rel="stylesheet" href="<?= base_url('CSS/signup.css') ?>">
    
     <script src="script.js"></script>
    </head>

    <body>
    <div>
        <form class="form" onsubmit="return jsValidation()" action="<?php echo base_url('signup') ?>" method="POST">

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

            <span class="error" id="roleError"></span>
            <?php if (isset($validation)) { ?>
             <p><?= $validation->getError('role'); ?></p>
            <?php }  ?>


            <br><br>


            <label>Name</label><br>

            <input id="firstName" name="honorific" type="text"
                placeholder="Mr./Mrs./Ms." autocomplete="off">

            <span class="error" id="honorificError"></span>
            <?php if (isset($validation)) { ?>
                <p><?= $validation->getError('honorific'); ?></p>
            <?php } ?>

            <input id="firstName1" name="firstname" type="text"
                placeholder="Firstname" autocomplete="given-name">

            <span class="error" id="firstnameError"></span>
            <?php if (isset($validation)) { ?>
                <p><?= $validation->getError('firstname'); ?></p>
            <?php } ?>

            <input id="lastName" name="lastname" type="text"
                placeholder="Lastname" autocomplete="family-name">

            <span class="error" id="lastnameError"></span>
            <?php if (isset($validation)) { ?>
                <p><?= $validation->getError('lastname'); ?></p>
            <?php } ?>


            <br><br>



            <span class="warning">*</span>
            <label for="email">Email:</label><br>
            <input id ="email" name="email" placeholder="example@gmail.com" autocomplete="email-address">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp

            <span class="error" id="emailError"></span>
            <?php if (isset($validation)) { ?>
             <p><?= $validation->getError('email'); ?></p>
            <?php }  ?>



            <span class="warning">*</span>
            <label for="userName">Username: </label>
            <input id="userName" type="text" name="username" autocomplete="username" placeholder="abc@123">
            
            <span class="error" id="usernameError"></span>
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('username'); ?></p>
            <?php }  ?>



            <br><br>



            <span class="warning">*</span>
            <label for="password">Password: </label>
            <input id="password" type="password" name="password" autocomplete="new-password">
            

            <span class="error" id="passwordError"></span>
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('password'); ?></p>
            <?php }  ?>


            <br><br>


            <span class="warning">*</span>
            <label for="confirmpassword">Confirm Password: </label>
            <input id="confirmpassword" type="password" name="confirmPassword" autocomplete="new-password">
            
            <span class="error" id="confirmPasswordError"></span>
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('confirmPassword'); ?></p>
            <?php }  ?>


            <br><br>


            <span class="warning">*</span>
            <label for="firstaddress"> First Line Address </label>
            <input id ="firstaddress"  name="firstLineAddress" type="text" ><br>
            
            <span class="error" id="firstaddressError"></span>
            <?php if (isset($validation)) { ?>
            <p><?= $validation->getError('firstLineAddress'); ?></p>
            <?php }  ?>


            <br><br>

            
            <span class="warning">*</span>
            <label for="secondaddress"> Second Line Address(city) </label>
            <input id ="secondaddress"  name="secondLineAddress" type="text" ><br>
            
            <span class="error" id="secondaddressError"></span>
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
            <span class="error" id="stateError"></span>


            <br><br>

            <span class="error" id="pincodeError"></span>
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
