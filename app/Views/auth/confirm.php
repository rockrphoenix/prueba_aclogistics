<div class="form-container">
    <div class="form-card">
        <h2>Email Confirmation</h2>

        <?php if (!empty($error)): ?>
            <div class="form-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="form-success"><?= $success ?></div>
        <?php endif; ?>

        <div class="form-footer">
            <a href="login.php">Back to Login</a>
        </div>
    </div>
</div>
