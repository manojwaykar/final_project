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
			<h1>Gallery List</h1>
			<table class="table-bordered" cellpadding="10px" border="1" width="100%">
				<tr>
					<th>Sr. No</th>
					<th>Img</th>
					<th>Action</th>
				</tr>
			<?php
			$q = "SELECT * FROM `gallery_data`";
			$fire = mysqli_query($conn, $q);
			$i = 1;
			while ($row = mysqli_fetch_assoc($fire)) {
			?>
				<tr>
					<th><?=$i++;?></th>
					<th><img src="upload/<?=$row['gallery_img'];?>" height="100px"></th>
					<th>
						<a href="gallery_delete.php?id=<?=$row['gallery_id'];?>&&img=<?=$row['gallery_img'];?>"><button>Delete</button></a>
						<a href="gallery_edit.php?id=<?=$row['gallery_id'];?>"><button>Edit</button></a>
					</th>
				</tr>
			<?php
			}
			?>
			</table>
		</div>
	</div>
</div>
</div>
</div>
</div>
</div>
</div>