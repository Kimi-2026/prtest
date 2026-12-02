<!DOCTYPE html>
<html>
    <head>
        <title>Login Form</title>
    </head>

    <body>
        <h1>Login Form</h1>
        <?php if(session() -> getFlashdata('error')): ?>
            <p style="color: red;"><?php echo session() -> getFlashdata('error') ?></p>
        <?php endif; ?>

        <form action="<?= site_url('auth/login') ?>" method="post">
            <label>Username:</label>
            <input type="text" name="username" required><br><br>

            <label>Password:</label>
            <input type="password" name="password" required><br><br>

            <button type="submit">Login</button>
        </form>
    </body>
</html>