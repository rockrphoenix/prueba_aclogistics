<div class="form-container">
    <div class="form-card">
        <h2>Reset Password</h2>

        <?php if (!empty($error)): ?>
            <div class="form-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="form-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="Enter your email" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Send Reset Link
            </button>
        </form>

        <div class="form-footer">
            <a href="login.php">Back to Login</a>
        </div>
    </div>
</div>
