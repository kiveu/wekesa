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
        <h2>Courses</h2>

        <form action="actions/add_course.php" method="POST">
            <input type="text" name="title" placeholder="Course Title" required>
            <textarea name="description" placeholder="Course Description"></textarea>
            <input type="text" name="instructor" placeholder="Instructor">

            <button type="submit">Add Course</button>
        </form>
    </div>

    <?php
    $sql = "SELECT * FROM courses";
    $result = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($result)) {
    ?>

    <div class="card">
        <h3><?php echo $row['title']; ?></h3>
        <p><?php echo $row['description']; ?></p>
        <small><?php echo $row['instructor']; ?></small>
    </div>

    <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>