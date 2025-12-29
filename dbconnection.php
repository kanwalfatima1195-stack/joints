<?php
$localhost ="localhost";
$username ="root";
$password ="";
$dbname ="register";

$connection = mysqli_connect($localhost, $username, $password, $dbname);
if($connection){
echo "<script>alert('Database connected successfully');</script>";
}
else{
    echo "<script>alert('Database not connected');</script>";
}


?>