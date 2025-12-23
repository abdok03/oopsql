<?php
require_once("../config/database.php");
require_once("../classes/user.php");
$db =(new database())->connecte();
$user =new users($db);
$user->id=$_GET["id"];
$user->delete();
header("location:index.php");
?>