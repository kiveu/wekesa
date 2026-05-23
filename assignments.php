<?php
include 'includes/auth.php';
?>

<?php
session_start();
include 'includes/auth.php';
include 'includes/header.php';
include 'includes/navbar.php';
include 'config/database.php';
?>

<div class="container">

    <div class="card">
        <h2>Assignments</h2>

        <form action="actions/add_assignment.php" method="POST">
            <input type="text" name="title" placeholder="Assignment Title" required>
            <textarea name="description" placeholder="Assignment Description"></textarea>
            <input type="date" name="due_date">

            <button type="submit">Add Assignment</button>
        </form>
    </div>

    <?php
    $sql = "SELECT * FROM assignments";
    $result = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($result)) {
    ?>

    <div class="card">
        <h3><?php echo $row['title']; ?></h3>
        <p><?php echo $row['description']; ?></p>
        <small>Due Date: <?php echo $row['due_date']; ?></small>
    </div>

    <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>