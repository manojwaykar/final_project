<?php 
    include('header.php'); 
    include('menu.php'); 
?> 
<div class="main-content"> 
<div class="page-content"> 
<div class="container-fluid"> 
<div class="row"> 
<div class="col"> 
<div class="h-100"> 
	<div class="row"> 
		<div class="col-12"> 
            <h1 class="text-center">Add New Services</h1> 
            <form action="gallery_add.php" method="post" enctype="multipart/form-data"> 
                <label>Gallery Img</label> 
                <input type="file" name="gallery_img" class="form-control" required><br> 
                <button type="submit" class="btn btn-primary">Add Gallery</button> 
            </form> 
        </div>
    </div>
</div>
</div>
</div>
</div>
</div>
</div>         

<?php 
include("conn.php");
if(isset($_FILES['gallery_img']['name'])){
$emp_photo11=$_FILES['gallery_img']['name'];
$expphoto=explode('.', $emp_photo11);
$photoexptype=$expphoto[count($expphoto)-1];
$date= time();
$rand = rand(10000,99999);
$encname= "gallery".$date.$rand;
$photoname = $encname.'.'.$photoexptype;
$photopath="upload/".$photoname;
move_uploaded_file($_FILES["gallery_img"]["tmp_name"], $photopath);
$q="INSERT INTO `gallery_data` (`gallery_img`) VALUES ('".$photoname."')";
$fire = mysqli_query($conn, $q);
	if ($fire) {
		echo "<script>alert('Successfuly Add New Gallery'); </script>";
		echo "<script>window.location.href='gallery_list.php';</script>";
	}
}
?>
