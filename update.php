<?php
session_start();

include "db.php";

if(isset($_POST['id']) && isset($_POST['title'])) {
  $id = (int) $_POST['id'];
  $title = mysqli_real_escape_string($conn, $_POST['title']);

  if($title == "" || empty($title)) {
    $_SESSION['error'] = "Task field is required.";
    header("Location: edit.php?id=$id");
    exit;
  }else {
    
    mysqli_query($conn, "UPDATE tasks SET title = '$title' WHERE id = $id ");

    $_SESSION['success'] = "Task updated successfully.";
  }

}

header("Location: index.php");
exit;

?>