

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">

<title>Register</title>
<style>
    #password-hint {
        color: red;
        font-size: 14px;
        margin-top: 5px;
    }
</style>
</head>
<body>
    
<form id="registerForm" method="post" action="<?= base_url('register') ?>">
    <?= csrf_field() ?>
    
    <label>Name</label><br>
    <input type="text" name="name" required placeholder="Full name"><br><br>
    
    <label>Email</label><br>
    <input type="email" name="email" required placeholder="Email address"><br><br>
    
    <label>Password</label><br>
    <input type="password" name="password" id="password" required placeholder="Password">
    <p id="password-hint"></p>

    <label>Confirm Password</label>
    <input type="password" name="confirm_password" id="confirm_password" required placeholder="Confirm password"><br><br>
    
    <button type="submit">Register</button>

    <p>
Already registered?
<a href="<?= base_url('login') ?>">Login here</a>
</p>

</form>
</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    const passwordInput = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const passwordHint = document.getElementById('password-hint');

    function validatePassword(val) {
        return val.length >= 6 && /[A-Za-z]/.test(val) && /\d/.test(val);
    }

    function passwordsMatch() {
        return passwordInput.value === confirmPassword.value;
    }

    // Live hint
    passwordInput.addEventListener('input', function() {
        if (!validatePassword(passwordInput.value)) {
            passwordHint.textContent = "At least 6 chars, 1 letter & 1 number required";
        } else {
            passwordHint.textContent = "";
        }
    });

    confirmPassword.addEventListener('input', function () {
        if (!passwordsMatch()) {
            passwordHint.textContent = "Passwords do not match";
        } else {
            passwordHint.textContent = "";
        }
    });

    // Block submit if invalid
    form.addEventListener('submit', function(e) {
        if (!validatePassword(passwordInput.value) || !passwordsMatch()) {
            e.preventDefault();
            alert("Please fix password errors");
        }
    });
});
</script>


