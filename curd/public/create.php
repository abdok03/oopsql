<?php
require_once("../config/database.php");
require_once("../classes/user.php");
$db=(new database())->connecte();
$user=new users($db);
if($_POST){
    $user->name=$_POST["name"];
    $user->email=$_POST["email"];
    if($user->create()){
    header("location:index.php");
    exit();
    }
}

?>
<form method="post">
    <input type="text" name="name" placeholder="Name" required>
    <br>
    <input type="email" name="email" placeholder="email" required>
    <br>
    <button type="submit">save</button>
</form>