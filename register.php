<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="card">
        <h2>Register</h2>

        <form action="actions/register_action.php" method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <select name="role">
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit">Register</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>