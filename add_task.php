<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$user_id = $_SESSION['user_id'];
$tasks = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id=$user_id");
?>
<a href="logout.php">Logout</a>

<h2>Your Tasks</h2>
<a href="add_task.php">Add Task</a>
<ul>
<?php while($t = mysqli_fetch_assoc($tasks)){ ?>
    <li>
        <?php echo $t['task']; ?>
        <?php if(!$t['is_done']){ ?>
            <a href="complete_task.php?id=<?php echo $t['id']; ?>">Complete</a>
        <?php } ?>
        <a href="delete_task.php?id=<?php echo $t['id']; ?>">Delete</a>
    </li>
<?php } ?>
</ul>
