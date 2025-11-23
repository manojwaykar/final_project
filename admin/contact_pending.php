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
            <h1>Contact Pending List</h1>
            <table class="table-bordered" cellpadding="10px" border="1" width="100%">
                <tr>
                    <th>Sr. No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Msg</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
           <?php
           $q="SELECT * FROM contact_data WHERE status='pending'";
           $fire=mysqli_query($conn,$q);
           $i=1;
           while($row=mysqli_fetch_assoc($fire)){
           ?>
                <tr>
                    <th><?=$i++;?></th>
                    <th><?=$row['name'];?></th>
                    <th><?=$row['email'];?></th>
                    <th><?=$row['message'];?></th>
                    <th><?=$row['cdate'];?></th>
                    <th>
                        <a href="contact_pending.php?confirmid=<?=$row['contact_id'];?>"><button>Confirm</button></a>
                        <a href="contact_pending.php?rejectmid=<?=$row['contact_id'];?>"><button>Reject</button></a>
                    </th>
                </tr>
           <?php
            }
           ?>
            </table>
        </div>
    </div> <!-- end row-->
</div> <!-- end .h-100-->
</div> <!-- end col -->
</div>
</div>
</div>
<?php
include('footer.php');
?>
<?php
if (isset($_REQUEST['confirmid'])) {
 $confirmid=$_REQUEST['confirmid'];
$q="UPDATE contact_data SET status='confirm' WHERE contact_id='".$confirmid."'";
$fire=mysqli_query($conn,$q);
if ($fire){
   echo "<script>alert('Successfuly Confirm');</script>";
        echo "<script>window.location.href='contact_pending.php'; </script>";
}
}

if (isset($_REQUEST['rejectmid'])) {
 $rejectmid=$_REQUEST['rejectmid'];
$q="UPDATE contact_data SET status='reject' WHERE contact_id='".$rejectmid."'";
$fire=mysqli_query($conn,$q);
if ($fire){
    echo "<script>alert('Successfuly Reject');</script>";
        echo "<script>window.location.href='contact_pending.php'; </script>";
}
}
?>