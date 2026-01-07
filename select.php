<?php
include("connection.php");
$query=mysqli_query($conn,"select * from idfishers");
?>
<table border="2">
    <tr>
        <th>id</th>
        <th>username</th>
        <th>password</th>
        <th colspan="2">action</th>
    </tr>
    <?php
    while($a=mysqli_fetch_array($query)){
        echo"<tr><td>".$a['id']."</td>";
        echo"<td>".$a['username']."</td>";
        echo"<td>".$a['password']."</td>";
        ?>
        
        <td><a href="delete.php?id=<?php echo $a['id']?>">Delete</a></td>
        <td><a href="update.php?id=<?php echo $a['id']?>">update</a></td></tr>
       
        <?php
    }
    ?>
</table>