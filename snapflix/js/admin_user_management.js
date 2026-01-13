document.getElementById('adminForm').addEventListener('submit', function(event) {
    var name = document.getElementById('adminName').value;
    var email = document.getElementById('email').value;
    var password = document.getElementById('password').value;
    var contactNo = document.getElementById('contactNo').value;
    var authority = document.getElementById('authority').value;

    var errorMessage = '';
    var pErrorMessage = '';
    var cErrorMessage = '';

    document.getElementById('error_message_password').textContent = '';
    document.getElementById('error_message_contact').textContent = '';
    document.getElementById('error_message').textContent = '';

    // Regular expression
    var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/;

    // Validate required fields
    if (name === '' || email === '' || password === '' || contactNo === ''||authority === '') {
        errorMessage = 'All fields are required.';
    } 
    // Validate password length
    else if (password.length < 6) {
        pErrorMessage = 'Password must be at least 6 characters long.';
    }
    // Validate password pattern
    else if (!passwordRegex.test(password)) {
        pErrorMessage = 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.';
    }
    else if (contactNo.length !== 10 || isNaN(contactNo)) {
        cErrorMessage = 'Contact number must be exactly 10 digits and numeric.';
    }

    // Display error message if validation fails
    if (errorMessage || pErrorMessage || cErrorMessage) {
        if (pErrorMessage) {
            document.getElementById('error_message_password').textContent = pErrorMessage;
        }
        if (cErrorMessage) {
            document.getElementById('error_message_contact').textContent = cErrorMessage;
        }
        if (errorMessage) {
            document.getElementById('error_message').textContent = errorMessage;
        }
        event.preventDefault();
    }
});
