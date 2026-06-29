<?php
$username = "root";
$password = "";
$server = "localhost";
$db = "mobile_shop";
$conn = mysqli_connect($server,$username,$password,$db);
if($conn){
    echo"connection succefull";
}else{
    echo"no connection";
}


?>