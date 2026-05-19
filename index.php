<?php 
session_start();


include "db.php";
$result = mysqli_query($conn, "SELECT * FROM tasks ORDER BY id DESC");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Todo App</h2>
        <form action="add.php" method="POST">
            <input type="text" name="title" placeholder="Enter your task ">
            <input class="button" type="submit" name="add" value="Add Task">
        </form>

        <!-- Display Success Message -->
       <?php if(isset($_SESSION['success'])) { ?>
          <p class="success">
            <?php 
            echo $_SESSION['success'];  
            unset($_SESSION['success']);
            ?>
          </p>
       <?php  } ?>

       <!-- Display Error Message -->

       <?php if(isset($_SESSION['error'])) { ?>
        <p class="error">
         <?php echo $_SESSION['error'];  ?>
         <?php unset($_SESSION['error']);  ?>
        </p>

    <?php   }  ?>

        <ul>
            <?php if(mysqli_num_rows($result) > 0) { ?>
            <?php while($row = mysqli_fetch_assoc($result)) {?>

            <li>
               <span class="<?php echo $row['status'] == 1 ? 'completed' : '';  ?>">
                  <?php echo htmlspecialchars($row['title']);  ?>
               </span>

               <div>
                  <a href="complete.php?id=<?php echo $row['id'];  ?>">
                    <?php echo $row['status'] == 1 ? 'Undo' : 'Done';  ?>
                  </a>

                  <a href="edit.php?id=<?php echo $row['id'];  ?>">Edit</a>
                  <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Do you want to delete?')">Delete</a>
               </div>
            </li>

          <?php  }  ?>
           <?php } else { ?> 
              <p class="empty">No task found. Add you first Task.</p>
           <?php } ?>
        </ul>
    </div>
</body>
</html>