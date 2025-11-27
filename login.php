<?php
session_start();
include 'db.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql= "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($myconn, $sql);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
    }
    else{
        echo "Invalid username or passsword";
    }
    }
?>

<form method ="post">

<input type="text" name="username" placeholder="eg Ezaz" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button type="submit">Login</button>
</form>