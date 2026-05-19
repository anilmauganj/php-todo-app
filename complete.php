<?php  
session_start();
include "db.php";

if(isset($_GET['id'])) {
  $id = (int) $_GET['id'];

  //current status
  $result = mysqli_query($conn, "SELECT status FROM tasks WHERE id = $id ");
  $task = mysqli_fetch_assoc($result);

   $newStatus =  $task['status'] == 1 ? 0 : 1;

   //update new status
   mysqli_query($conn, "UPDATE tasks SET status = $newStatus WHERE id= $id ");
   $_SESSION['success'] = "Task status changed successfully"; 
}

header("Location: index.php");
exit;

?>