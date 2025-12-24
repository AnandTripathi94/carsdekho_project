<?php
include 'includes/db.php';
$name=$_POST['name'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$address=$_POST['address'];
$cars=isset($_POST['cars']) ? implode(",",$_POST['cars']) : '';

mysqli_query($conn,"insert into inquiries(name,phone,email,address,cars) values('$name','$phone','$email','$address','$cars')");
header("location:index.php");
?>