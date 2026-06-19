






<?php





if (isset($_GET['appid'])) {
    $id = $_GET['appid'];
    $sta = "Approve";
  
    $update = mysqli_query($conn, "UPDATE restaurant SET rsstatus='$sta' WHERE rsid='$id'");  
      if ($update) {
        echo "<script>alert('Updated successfully'); window.location.href='manage restaurant.php';</script>";
    } else {
        echo "<script>alert('Error updating item');</script>";
 
}
}





if (isset($_GET['delid'])) {
    $id = $_GET['delid'];
    $delete = mysqli_query($conn, "DELETE FROM restaurant WHERE rsid='$id'");
    if ($delete) {
        echo "<script>alert('Order deleted successfully'); window.location.href='manage restaurant.php';</script>";
    } else {
        echo "<script>alert('Error deleting item');</script>";
    }
}


?>
<?php include 'admin_navbar.php';?>
        
        <main class="main-content">
            <header class="dashboard-header">
                <h1>Restaurant Management</h1>
                <div class="header-actions">
                  
                </div>
            </header>
            




























            


   <table class="table table-bordered table-striped table-vcenter js-dataTable-full-pagination">
                                <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                        <th>Restaurant Name</th>
                                        <th class="d-none d-sm-table-cell">Owner Name</th>
                                        <th class="d-none d-sm-table-cell">Email</th>
                                        <th class="d-none d-sm-table-cell">Address</th>
                                        <th class="d-none d-sm-table-cell">food</th>
                                        <th class="d-none d-sm-table-cell">Status</th>
                                        <th class="d-none d-sm-table-cell">Regisration Date</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Action</th>
                                       </tr>
                                </thead>
                                <tbody>
                                    <?php
$sql="SELECT * from restaurant where rsstatus='Pending'";
$query =  mysqli_query($conn, $sql);
$cnt=1;
while($row=mysqli_fetch_assoc($query))

{               ?>
                                    <tr>
                                        <td class="text-center"><?php echo ($cnt);?></td>
                                        <td class="font-w600"><?php  echo ($row['res_name']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['owner_name']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['email']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['address']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['food']);?></td>
                                     
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['rsstatus']);?></td>
                                        
                                        <td class="d-none d-sm-table-cell">
                                            <span class=""><?php  echo ($row['rsdate']);?></span>
                                        </td>
                                        
                                         <td class="d-none d-sm-table-cell"><a href="manage restaurant.php?appid=<?php echo ($row['rsid']);?>"><i class="fa fa-edit" aria-hidden="true"></i></a> || <a href="manage restaurant.php?delid=<?php echo ($row['rsid']);?>" onclick="return confirm('Do you really want to Delete ?');"><i class="fa fa-trash fa-delete" aria-hidden="true"></i></a></td>
                                          </tr>
                                    <?php $cnt=$cnt+1;} ?> 
                                
                                
                                  
                                </tbody>
                            </table>