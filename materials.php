<?php
session_start();
include 'includes/auth.php';
include 'includes/header.php';
include 'config/database.php';
?>

<div class="container">

    <div class="card">

        <h2>Upload Learning Material</h2>

        <form action="actions/upload_material.php"
              method="POST"
              enctype="multipart/form-data">

            <input type="text"
                   name="title"
                   placeholder="Material Title"
                   required>

            <input type="text"
                   name="course"
                   placeholder="Course Name"
                   required>

            <input type="file"
                   name="file"
                   required>

            <button type="submit">
                Upload Material
            </button>

        </form>

    </div>

    <div class="card">

        <h2>Available Materials</h2>

        <?php

        $sql = "SELECT * FROM materials ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_assoc($result)){

        ?>

        <div style="margin-bottom:20px;">

            <h3><?php echo $row['title']; ?></h3>

            <p>Course: <?php echo $row['course']; ?></p>

            <p>Uploaded By:
               <?php echo $row['uploaded_by']; ?>
            </p>

            <a href="uploads/<?php echo $row['filename']; ?>"
               download>

               <button>Download</button>

            </a>

        </div>

        <hr>

        <?php } ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>