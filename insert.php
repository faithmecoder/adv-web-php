<?php

include("connect.php");

$name=mysqli_real_escape_string($conn,$_POST['name']);
$reg_no=mysqli_real_escape_string($conn,$_POST['reg_no']);
$course=mysqli_real_escape_string($conn,$_POST['course']);
$email=mysqli_real_escape_string($conn,$_POST['email']);
$phone=mysqli_real_escape_string($conn,$_POST['phone']);

$sql="INSERT INTO students(name,reg_no,course,email,phone)
VALUES('$name','$reg_no','$course','$email','$phone')";

echo $sql;
echo "<br><br>";

if(mysqli_query($conn,$sql)){
echo "Student Added Successfully";}
else{
echo "Error: ".mysqli_error($conn);
}

mysqli_close($conn);

?>