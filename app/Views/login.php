<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">

    <title>Login</title>
</head>
<body>
<form action="<?= base_url('login') ?>" method="post">
        <label>Email</label>
        <input type="text", name="email" placeholder="Email address"><br><br>

        <label>Password</label>
        <input type="password", name="password" placeholder="Password"><br><br>

        <button type="submit">Login</button><br><br>

        <input type="checkbox", name="Reminder">Reminder Me:
        

    </form>
</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function() {


// Register success hone pe popup
    <?php if (session()->getFlashdata('popup_success')): ?>
        alert("<?= session()->getFlashdata('popup_success') ?>");
    <?php endif; ?>

// Already register hone pe ye popup    
    <?php if (session()->getFlashdata('popup_error')): ?>
        alert("<?= session()->getFlashdata('popup_error') ?>");
    <?php endif; ?>

});
</script>

<?php if ($msg = session()->getFlashdata('popup_success')): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    alert("<?= esc($msg) ?>");
});
</script>
<?php endif; ?>

