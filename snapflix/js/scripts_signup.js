
document.getElementById('username').addEventListener('input', validateUsername);
document.getElementById('email').addEventListener('input', validateEmail);
document.getElementById('password').addEventListener('input', validatePassword);
document.getElementById('confirmPassword').addEventListener('input', validateConfirmPassword);

function validateUsername() {
    var username = document.getElementById('username').value;
    var errorField = document.getElementById('username-error');

    if (username === '') {
        errorField.textContent = 'Username is required.';
    } else {
        errorField.textContent = '';
    }
}

function validateEmail() {
    var email = document.getElementById('email').value;
    var errorField = document.getElementById('email-error');
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email === '') {
        errorField.textContent = 'Email is required.';
    } else if (!emailRegex.test(email)) {
        errorField.textContent = 'Enter a valid email address.';
    } else {
        errorField.textContent = '';
    }
}

function validatePassword() {
    var password = document.getElementById('password').value;
    var errorField = document.getElementById('password-error');
    var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+={}\[\]:;"'<>,.?/~`-]).{6,}$/;

    if (password === '') {
        errorField.textContent = 'Password is required.';
    }
    else if (password.length < 6) {
        errorField.textContent = 'Password must be at least 6 characters long.';
    } 
    else if (!passwordRegex.test(password)) {
        errorField.textContent = 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.';
    } 
    else {
        errorField.textContent = '';
    }
    if (password !== '') {
        validateConfirmPassword();
    }
}

function validateConfirmPassword() {
    var password = document.getElementById('password').value;
    var confirmPassword = document.getElementById('confirmPassword').value;
    var errorField = document.getElementById('confirmPassword-error');

    if (confirmPassword === '') {
        errorField.textContent = 'Confirm password is required.';
    } else if (password !== confirmPassword) {
        errorField.textContent = 'Passwords do not match.';
    } else {
        errorField.textContent = '';
    }
}

document.getElementById('signUpForm').addEventListener('submit', function(event) {
    validateUsername();
    validateEmail();
    validatePassword();
    validateConfirmPassword();

    if (document.querySelector('.error').textContent !== '') {
        event.preventDefault();
    }
    alert("You have successfully registered!")
});
