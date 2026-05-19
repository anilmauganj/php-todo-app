<?php  
session_start();
include "db.php";

if(!isset($_GET['id'])) {
  header("Locstion: index.php");
  exit;
}

$id = (int) $_GET['id'];
mysqli_query($conn, "DELETE FROM tasks WHERE id = $id ");
$_SESSION['success'] = "Task deleted successfully";
header("Location: index.php");
exit;

?>