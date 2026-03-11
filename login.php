<?php
session_start();

$username="admin";
$password="1234";

if(isset($_POST['login'])){

$user=$_POST['username'];
$pass=$_POST['password'];

if($user==$username && $pass==$password){

$_SESSION['admin']="yes";
header("location:dashboard.php");

}else{

echo "Login Failed";

}

}
?>

<h2>Amma Shop Login</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username">

<br><br>

<input type="password" name="password" placeholder="Password">

<br><br>

<button name="login">Login</button>

</form>