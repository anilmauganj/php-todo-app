<?php 
session_start();
include "db.php";

if(!isset($_GET['id'])) {
  $_SESSION['error'] = "Invalid Task";
  header("Location: index.php");
  exit;
}

$id = (int) $_GET['id'];

$result = mysqli_query($conn, "SELECT id, title FROM tasks WHERE id = $id ");
$task = mysqli_fetch_assoc($result);

if(!$task) {
  $_SESSION['error'] = "This task not found";
  header("Location: index.php");
  exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Task</h2>
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $task['id'];  ?>">
            <input type="text" name="title" value="<?php echo htmlspecialchars($task['title'])  ?>" placeholder="Enter your task">
            <input type="submit" name="update" class="button" value="Update Task">
        </form>

        <?php 
        if(isset($_SESSION['error'])) { ?>
          <p class="error">
            <?php echo $_SESSION['error'];  ?>
            <?php unset($_SESSION['error']);  ?>
          </p>

      <?php  } ?>
        <br/>
        <a href="index.php">Back Home</a>
    </div>
</body>
</html>