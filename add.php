<?php
session_start();
include "db.php";

if(isset($_POST['add'])) {
  $title = mysqli_real_escape_string($conn, $_POST['title']); 

   if($title == "") {
    $_SESSION['error'] = "This field is required.";
   }else {
      $query = "INSERT INTO tasks (title) VALUES ('$title') ";
      mysqli_query($conn, $query);

      $_SESSION['success'] = "Task added successfully.";
   }



 
}

header("Location: index.php");
exit;

?>