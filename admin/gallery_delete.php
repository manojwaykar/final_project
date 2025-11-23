<?php
include("conn.php");
$id=$_REQUEST['id'];
$img= $_REQUEST['img'];
$path='upload/'.$img;
unlink($path);
$q= "DELETE FROM `gallery_data` WHERE service_id='".$id."'";
$fire = mysqli_query($conn, $q);
if($fire){
	header('location:gallery_list.php');
}