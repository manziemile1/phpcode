<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <h1>Insert data</h1>
        <input type="text" name="username" placeholder="Enter your username"><br><br>
        <input type="password" name="password" placeholder="Enter your password"><br><br>
        <button name="save">Signin</button>
    </form>
</body>
</html>
<?php
include("connection.php");
if(isset($_POST['save'])){
    $a=$_POST['username'];
    $b=$_POST['password'];
    $query=mysqli_query($conn,"INSERT INTO idfishers(id,username,password) VALUES('','$a','$b')");
    if($query==TRUE){
        echo"data inserted";
    }else{
        echo"data fails";
    }
}
?>