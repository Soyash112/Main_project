// alert("JavaScript file connected successfully!");





function jsValidation() {

    let role = document.getElementById("role").value;
    let honorific = document.getElementById("firstName").value.trim();
    let firstName = document.getElementById("firstName1").value.trim();
    let lastName = document.getElementById("lastName").value.trim();
    let email = document.getElementById("email").value.trim();
    let username = document.getElementById("userName").value.trim();
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirmpassword").value;
    let firstLineAddesss = document.getElementById("firstaddress").value.trim();
    let secondLineAddesss = document.getElementById("secondaddress").value.trim();
    let userState = document.getElementById("state").value;
    let pincode = document.getElementById("pincode").value.trim();

    const nameRegex = /^[a-zA-Z]+(['-][a-zA-Z]+)*$/;
    const emailRegex = /^[a-z._A-Z0-9]+@[a-z]+\.[a-z]{2,}$/;
    const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
    const addressRegex = /^[a-zA-Z0-9\s.,'#-]+$/;
    const pincodeRegex = /^[1-9][0-9]{5}$/;

    let isValid = true;

    let roleError = document.getElementById("roleError");

    if (role == "") {
        roleError.innerHTML = "Please select your role";
        isValid = false;
    } else {
        roleError.innerHTML = "";
    }

    
    let honorificError = document.getElementById("honorificError");

    if (honorific == "") {
        honorificError.innerHTML = "Please enter honorific";
        isValid = false;
    } else {
        honorificError.innerHTML = "";
    }

    
    let firstNameError = document.getElementById("firstnameError");

    if (firstName == "") {
        firstNameError.innerHTML = "Please enter first name";
        isValid = false;
    }
    else if (!nameRegex.test(firstName)) {
        firstNameError.innerHTML = "Enter a valid first name";
        isValid = false;
    } else {
        firstNameError.innerHTML = "";
    }

   
    let lastNameError = document.getElementById("lastnameError");

    if (lastName == "") {
        lastNameError.innerHTML = "Please enter last name";
        isValid = false;
    }
    else if (!nameRegex.test(lastName)) {
        lastNameError.innerHTML = "Enter a valid last name";
        isValid = false;
    } else {
        lastNameError.innerHTML = "";
    }

    
    let emailError = document.getElementById("emailError");

    if (email == "") {
        emailError.innerHTML = "Please enter email";
        isValid = false;
    }
    else if (!emailRegex.test(email)) {
        emailError.innerHTML = "Enter a valid email";
        isValid = false;
    } else {
        emailError.innerHTML = "";
    }

   
    let usernameError = document.getElementById("usernameError");

    if (username == "") {
        usernameError.innerHTML = "Please enter username";
        isValid = false;
    }
    else if (!usernameRegex.test(username)) {
        usernameError.innerHTML = "Username must be 3-20 characters (letters, numbers and underscore)";
        isValid = false;
    } else {
        usernameError.innerHTML = "";
    }

   
    let passwordError = document.getElementById("passwordError");

    if (password == "") {
        passwordError.innerHTML = "Please enter password";
        isValid = false;
    }
    else if (password.length < 8) {
        passwordError.innerHTML = "Password must contain at least 8 characters";
        isValid = false;
    } else {
        passwordError.innerHTML = "";
    }

    
    let confirmPasswordError = document.getElementById("confirmPasswordError");

    if (confirmPassword == "") {
        confirmPasswordError.innerHTML = "Please confirm your password";
        isValid = false;
    }
    else if (password != confirmPassword) {
        confirmPasswordError.innerHTML = "Password does not match";
        isValid = false;
    } else {
        confirmPasswordError.innerHTML = "";
    }

   
    let firstAddressError = document.getElementById("firstaddressError");

    if (firstLineAddesss == "") {
        firstAddressError.innerHTML = "Please enter first line address";
        isValid = false;
    }
    else if (!addressRegex.test(firstLineAddesss)) {
        firstAddressError.innerHTML = "Enter a valid address";
        isValid = false;
    } else {
        firstAddressError.innerHTML = "";
    }

    
    let secondAddressError = document.getElementById("secondaddressError");

    if (secondLineAddesss == "") {
        secondAddressError.innerHTML = "Please enter second line address";
        isValid = false;
    }
    else if (!addressRegex.test(secondLineAddesss)) {
        secondAddressError.innerHTML = "Enter a valid address";
        isValid = false;
    } else {
        secondAddressError.innerHTML = "";
    }

   
    let stateError = document.getElementById("stateError");

    if (userState == "") {
        stateError.innerHTML = "Please select your state";
        isValid = false;
    } else {
        stateError.innerHTML = "";
    }

    
    let pincodeError = document.getElementById("pincodeError");

    if (pincode == "") {
        pincodeError.innerHTML = "Please enter pincode";
        isValid = false;
    }
    else if (!pincodeRegex.test(pincode)) {
        pincodeError.innerHTML = "Enter a valid 6 digit pincode";
        isValid = false;
    } else {
        pincodeError.innerHTML = "";
    }

    if (!isValid) {
        return false;
    } else {
        return true;
    }

}



function loginValidation() {

    let username = document.getElementById("userName").value.trim();
    let password = document.getElementById("password").value;

    const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;

    let isValid = true;

    
    let usernameError = document.getElementById("usernameError");

    if (username == "") {
        usernameError.innerHTML = "Please enter username";
        isValid = false;
    }
    else if (!usernameRegex.test(username)) {
        usernameError.innerHTML = "Username must be 3-20 characters";
        isValid = false;
    } else {
        usernameError.innerHTML = "";
    }

  
    let passwordError = document.getElementById("passwordError");

    if (password == "") {
        passwordError.innerHTML = "Please enter password";
        isValid = false;
    } else {
        passwordError.innerHTML = "";
    }

    if (!isValid) {
        return false;
    } else {
        return true;
    }
}







let updateButtons = document.querySelectorAll('.updateBtn');

let modal = document.getElementById('updateModal');

let closeModal = document.getElementById('closeModal');

updateButtons.forEach(function(button) {

    button.addEventListener('click', function() {

        document.getElementById('product_id').value = this.dataset.id;

        document.getElementById('product_name').value = this.dataset.name;

        document.getElementById('product_price').value = this.dataset.price;

        document.getElementById('product_stocks').value = this.dataset.stocks;

        document.getElementById('product_status').value = this.dataset.status;

        modal.style.display = 'flex';

    });

});

closeModal.addEventListener('click', function() {

    modal.style.display = 'none';

});
