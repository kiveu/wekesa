<?php

include 'config/database.php';

$sql = "SELECT * FROM exams";

$result = mysqli_query($conn,$sql);

?>

<form>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<h3><?php echo $row['question']; ?></h3>

<input type="radio"
       name="answer<?php echo $row['id']; ?>">
<?php echo $row['option1']; ?>

<br>

<input type="radio"
       name="answer<?php echo $row['id']; ?>">
<?php echo $row['option2']; ?>

<br>

<input type="radio"
       name="answer<?php echo $row['id']; ?>">
<?php echo $row['option3']; ?>

<br>

<input type="radio"
       name="answer<?php echo $row['id']; ?>">
<?php echo $row['option4']; ?>

<hr>

<?php } ?>

<button type="submit">

Submit Exam

</button>

</form>