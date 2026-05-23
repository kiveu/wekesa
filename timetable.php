<?php

include 'config/database.php';

$sql = "SELECT * FROM timetable";

$result = mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

echo "<h2>".$row['course']."</h2>";
echo "<p>".$row['day_name']."</p>";
echo "<p>".$row['time_slot']."</p>";
echo "<p>".$row['lecturer']."</p>";
echo "<hr>";

}

?>