<?php
include("connection.php");
$id=$_GET['id'];
mysqli_query($conn,"delete from idfishers where id='$id'");
header("location: select.php");
?>