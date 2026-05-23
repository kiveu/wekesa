<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="card">
        <h2>Login</h2>

        <form action="actions/login_action.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>