<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">

        <a href="<?= BASE_URL ?>landing.php" class="back-home">
            <i class="fas fa-arrow-left"></i> Back to home
        </a>

        <div class="auth-logo">
            <i class="fas fa-dumbbell"></i>
            <h1>BODY<strong>FIT</strong></h1>
            <p>Gym Membership Tracker</p>
        </div>

        <form method="POST" action="<?= url('auth/login') ?>">
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <div class="input-icon-right">
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    <i class="fas fa-eye toggle-password" data-target="password"></i>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-right-to-bracket"></i> Login
            </button>
        </form>

    </div>
</div>

<style>
.back-home {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: var(--text-muted, #6b7280);
    text-decoration: none;
    margin-bottom: 1.25rem;
    transition: color 0.15s;
}
.back-home:hover {
    color: #4ade80;
}
</style>

<script>
document.querySelectorAll('.toggle-password').forEach(function(icon) {
    icon.addEventListener('click', function() {
        const targetId = this.getAttribute('data-target');
        const input = document.getElementById(targetId);

        if (input.type === 'password') {
            input.type = 'text';
            this.classList.remove('fa-eye');
            this.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            this.classList.remove('fa-eye-slash');
            this.classList.add('fa-eye');
        }
    });
});
</script>

<?php if (!empty($suspendNote)): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Account Suspended',
    html: '<b>Reason:</b> <?= e($suspendNote) ?><br><br>Please contact the gym for assistance.',
    confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>