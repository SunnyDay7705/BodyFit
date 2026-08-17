
<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <i class="fas fa-dumbbell"></i>
            <h1>BODY<strong>FIT</strong></h1>
            <p>Create a Member Account</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="fas fa-circle-exclamation"></i> <?= e($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><i class="fas fa-circle-check"></i> <?= e($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= url('auth/register') ?>">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="Juan Dela Cruz" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <div class="input-icon-right">
                    <input type="password" id="reg_password" name="password" class="form-control" placeholder="Min. 8 characters" required>
                    <i class="fas fa-eye toggle-password" data-target="reg_password"></i>
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-user-plus"></i> Register
            </button>
        </form>

        <p class="auth-footer-text">Already have an account? <a href="<?= url('auth/login') ?>">Login here</a></p>
    </div>
</div>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>