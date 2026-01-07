<?php
include("connection.php");
$id=$_GET['id'];
$update=mysqli_query($conn,"select * from idfishers where id='$id'");
while($q=mysqli_fetch_array($update)){
    ?>
    <form action="" method="POST">
        <input type="text" name="username" value="<?php echo $q['username']?>"><br>
        <input type="password" name="password" value="<?php echo $q['password']?>"><br>
        <button name="update">update</button>
    </form>
    <?php
}
if(isset($_POST['update'])){
    $a=$_POST['username'];
    $b=$_POST['password'];
    $query=mysqli_query($conn,"update idfishers set username='$a', password='$b' where id='$id'");
    header("location: select.php");
}
?>