<?php
print_r($_POST);
include('conn.php');
$status = "pending";
$date = date("Y-m-d");
$q = "INSERT INTO `contact_data`(`name`, `email`, `message`, `status`, `cdate`) VALUES ('".$_POST['name']."' ,'".$_POST['email']."','".$_POST['message']."','".$status."' ,'".$date."')";

	$fire = mysqli_query($conn, $q);
	if($fire){
		echo "<script>alert('Successfuly requested to contact');</script>";
		echo "<script>window.location.href='index.php';</script>";
	}
?>