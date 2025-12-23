<?php
require_once("../config/database.php");
require_once("../classes/user.php");

$db =(new database())->connecte();
$user =new users($db);
$user->id =$_GET["id"];
$data =$user->readOne();
if($_POST){
    $user->name =$_POST["name"];
    $user->email =$_POST["email"];
    $user->update();
    header( "location:index.php");
    exit();

}
?>
<form method="post">
    <input type="text" name="name" value="<?= $data['name']?>">
    <br>
    <input type="email" name="email" value="<?=$data['email']?>">
    <br>
    <button type="submit">edite</button>
</form>