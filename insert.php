<?php

include("conn.php");

if(isset($_POST['register']))
{

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$play = $_POST['play'];

$sql = "INSERT INTO registration(fullname,username,password,email,phone,gender,play)
VALUES('$fullname','$username','$password','$email','$phone','$gender','$play')";

$result = mysqli_query($conn,$sql);

if($result)
{
echo "Registration Successful";
header('location:')
}
else
{
echo "Error: ".mysqli_error($conn);
}

}

?>