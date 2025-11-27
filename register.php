<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username,password) VALUES ('$username', '$password')";
    mysqli_query($conn, $sql);
    header("Location: login.php");

}
?>

<form method ="post">
    <input type = "text" name="username" placeholder="eg: Codebaba-Ezaz" required> <br>
    <input type="password" name="password" placeholder="Password" required> <br>
    <button type="submit">Register</button>
</form>