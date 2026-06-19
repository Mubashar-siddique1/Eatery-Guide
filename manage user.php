






<?php





if (isset($_GET['appid'])) {
    $id = $_GET['appid'];
    $sta = "Approve";
  
    $update = mysqli_query($conn, "UPDATE user SET ustatus='$sta' WHERE uid='$id'");  
      if ($update) {
        echo "<script>alert('Updated successfully'); window.location.href='manage user.php';</script>";
    } else {
        echo "<script>alert('Error updating item');</script>";
 
}
}





if (isset($_GET['delid'])) {
    $id = $_GET['delid'];
    $delete = mysqli_query($conn, "DELETE FROM user WHERE uid='$id'");
    if ($delete) {
        echo "<script>alert('Order deleted successfully'); window.location.href='manage user.php';</script>";
    } else {
        echo "<script>alert('Error deleting item');</script>";
    }
}


?>
<?php include 'admin_navbar.php';?>
        <main class="main-content">
            <header class="dashboard-header">
                <h1>User Management</h1>
                <div class="header-actions">
                  
                </div>
            </header>
            




























            


   <table class="table table-bordered table-striped table-vcenter js-dataTable-full-pagination">
                                <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                     
                                        <th class="d-none d-sm-table-cell">First Name</th>
                                        <th class="d-none d-sm-table-cell">Last Name</th>
                                        <th class="d-none d-sm-table-cell">Email</th>
                                        <th class="d-none d-sm-table-cell">Food</th>
                                        <th class="d-none d-sm-table-cell">Status</th>
                                        <th class="d-none d-sm-table-cell">Regisration Date</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Action</th>
                                       </tr>
                                </thead>
                                <tbody>
                                    <?php
$sql="SELECT * from user";
$query =  mysqli_query($conn, $sql);
$cnt=1;
while($row=mysqli_fetch_assoc($query))

{               ?>
                                    <tr>
                                        <td class="text-center"><?php echo ($cnt);?></td>
                                        <td class="font-w600"><?php  echo ($row['f_name']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['l_name']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['email']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['food']);?></td>
                                     
                                     
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['ustatus']);?></td>
                                        
                                        <td class="d-none d-sm-table-cell">
                                            <span class=""><?php  echo ($row['uregistered_date']);?></span>
                                        </td>
                                        
                                         <td class="d-none d-sm-table-cell"><a href="manage user.php?appid=<?php echo ($row['uid']);?>"><i class="fa fa-edit" aria-hidden="true"></i></a> || <a href="manage user.php?delid=<?php echo ($row['uid']);?>" onclick="return confirm('Do you really want to Delete ?');"><i class="fa fa-trash fa-delete" aria-hidden="true"></i></a></td>
                                          </tr>
                                    <?php $cnt=$cnt+1;} ?> 
                                
                                
                                  
                                </tbody>
                            </table>