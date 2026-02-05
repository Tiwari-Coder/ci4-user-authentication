<?php
// echo '<pre>';
// print_r(session()->get());
// die;
?>






<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>

<body>

<div class="dashboard">

<h2>User Authentication System</h2>
<p class="subtitle">CodeIgniter 4 Based Secure Login System</p>

<div class="cards">

<!-- CURRENT FEATURES -->

<div class="card">
<h4>🔹 User Registration</h4>
<p>Users can create accounts with proper input validation. Passwords are securely stored using PHP password hashing.</p>
</div>

<div class="card">
<h4>🔹 Secure Login</h4>
<p>Login system validates credentials and creates sessions for authenticated users.</p>
</div>

<div class="card">
<h4>🔹 Remember Me</h4>
<p>Optional persistent login implemented using cookies to keep users logged in after browser restart.</p>
</div>

<div class="card">
<h4>🔹 Session Management</h4>
<p>Session regeneration after login and session destroy on logout to prevent session hijacking.</p>
</div>

<div class="card">
<h4>🔹 Auth Filter</h4>
<p>Protected dashboard routes using CodeIgniter Filters to block unauthorized access.</p>
</div>

<div class="card">
<h4>🔹 CSRF Protection</h4>
<p>All forms are protected using CSRF tokens to prevent cross-site request forgery attacks.</p>
</div>

<div class="card">
<h4>🔹 Input Validation</h4>
<p>Email normalization, trimming and server-side validation applied on all forms.</p>
</div>

<div class="card">
<h4>🔹 Rate Limiting</h4>
<p>Login attempts are limited to prevent brute-force attacks.</p>
</div>

<!-- PLANNED IMPROVEMENTS -->

<div class="card">
<h4>🚀 Account Locking (Planned)</h4>
<p>User accounts will be temporarily locked after multiple failed login attempts.</p>
</div>

<div class="card">
<h4>🚀 Forgot Password (Planned)</h4>
<p>Password reset functionality using secure token-based email verification.</p>
</div>

<div class="card">
<h4>🚀 Email Verification (Planned)</h4>
<p>New users will verify email before activating their account.</p>
</div>

<div class="card">
<h4>🚀 Login Activity Logging (Planned)</h4>
<p>Login attempts will be stored with IP address and status for audit tracking.</p>
</div>

<div class="card">
<h4>🚀 Role Based Access (Planned)</h4>
<p>Admin and user roles with protected routes.</p>
</div>

<div class="card">
<h4>🚀 UI Enhancements (Planned)</h4>
<p>Improved responsive UI and inline validation messages.</p>
</div>

</div>

<a href="<?= base_url('logout') ?>" class="logout">Logout</a>

</div>

</body>
</html>




<script>
document.addEventListener('DOMContentLoaded', function() {

    <?php if (session()->getFlashdata('popup_success')): ?>
        alert("<?= session()->getFlashdata('popup_success') ?>");
    <?php endif; ?>

});
</script>
