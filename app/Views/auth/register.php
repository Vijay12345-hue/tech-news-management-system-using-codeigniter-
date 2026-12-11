
<h2>Create Account</h2>

<?php if (session()->getFlashdata('errors')): ?>
    <ul>
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="<?= site_url('register') ?>" method="post">
    <?= csrf_field() ?>

    <label>Full Name</label><br>
    <input type="text" name="name" value="<?= esc(old('name')) ?>" required>

    <br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= esc(old('email')) ?>" required>

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>

    <br><br>

    <label>Confirm Password</label><br>
    <input type="password" name="confirm_password" required>

    <br><br>

    <button type="submit">Register</button>
</form>

<p>Already registered? <a href="<?= site_url('login') ?>">Login</a></p>
