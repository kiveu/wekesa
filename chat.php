<?php

session_start();

include 'config/database.php';

if(isset($_POST['message'])){

$user = $_SESSION['user'];

$message = $_POST['message'];

$sql = "INSERT INTO chats(username,message)

VALUES

('$user','$message')";

mysqli_query($conn,$sql);

}

?>

<form method="POST">

<input type="text"
       name="message"
       placeholder="Type message">

<button type="submit">

Send

</button>

</form>

<hr>

<?php

$sql = "SELECT * FROM chats
ORDER BY id DESC";

$result = mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

echo "<p><b>".$row['username']."</b>: "
.$row['message']."</p>";

}

?>