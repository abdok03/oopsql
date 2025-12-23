<?php
require_once("../config/database.php");
require_once("../classes/user.php");
$db=(new database())->connecte();
$user=new users($db);
$resulte=$user->read();
?>
<h2> user list</h2>
<a href="create.php">+ add user</a>
<table border="1" cellpadding="10">
<tr>
    <th>id</th> <th>name</th> <th>email</th> <th>action</th>
</tr>
<?php
while($row= $resulte->fetch(PDO::FETCH_ASSOC)):?>
<tr>
    <td><?=$row['id']?></td>
    <td><?=$row['name']?></td>
    <td><?=$row['email']?></td>
    <td>
        <a href="edite.php?id=<?=$row['id']?>" >edite</a>
        <a href="delete.php?id=<?=$row['id']?>"onclick="return confirm('Delete user?')">Delete</a>
    </td>
</tr> 
<?php endwhile;?>
</table>