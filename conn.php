<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "theater";

$conn = mysqli_connect($servername,$username,$password,$database);

if(!$conn)
{
    echo "Connection Failed: ";
}else{
    // echo "Connaction Successfully";
}

?>