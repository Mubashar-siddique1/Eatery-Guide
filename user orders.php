<?php
include 'userheader.php';



if (isset($_POST['order'])) {
    $pid = $_POST['id'];
    $name = $_POST['name'];
    $quan = $_POST['quan'];
    $price = $_POST['price'];
    $total = $quan*$price;

    $insert = mysqli_query($conn, "insert into orderd(rsid, pid, uid, quantity, amount) values('$rsid', '$pid', '$uid', '$quan', '$total')");  
      if ($insert) {
        echo "<script>alert('Item Order successfully'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('Error Order item');</script>";
    }




}
if (isset($_GET['delid'])) {
    $id = $_GET['delid'];
    $delete = mysqli_query($conn, "DELETE FROM orderd WHERE ordid='$id'");
    if ($delete) {
        echo "<script>alert('Order deleted successfully'); window.location.href='user orders.php';</script>";
    } else {
        echo "<script>alert('Error deleting item');</script>";
    }
}


?>

        
        <main class="main-content">
            <header class="dashboard-header">
                <h1>Orders Management</h1>
                <div class="header-actions">
                  
                </div>
            </header>
         
            
            



    
       
            


   <table class="table table-bordered table-striped table-vcenter js-dataTable-full-pagination">
                                <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                        <th>Restaurant Name</th>
                                        <th class="d-none d-sm-table-cell">Prodcut Name</th>
                                        <th class="d-none d-sm-table-cell">User Name</th>
                                        <th class="d-none d-sm-table-cell">Quantity</th>
                                        <th class="d-none d-sm-table-cell">Total Amount</th>
                                        <th class="d-none d-sm-table-cell">Status</th>
                                        <th class="d-none d-sm-table-cell">Order Date</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Action</th>
                                       </tr>
                                </thead>
                                <tbody>
                                    <?php
$sql="SELECT * from orderd as ord join restaurant as rst on ord.rsid=rst.rsid join product as p on ord.pid=p.pid join user as us on ord.uid=us.uid where ord.uid='$uid'";
$query =  mysqli_query($conn, $sql);
$cnt=1;
while($row=mysqli_fetch_assoc($query))

{               ?>
                                    <tr>
                                        <td class="text-center"><?php echo ($cnt);?></td>
                                        <td class="font-w600"><?php  echo ($row['res_name']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['pname']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['f_name']." " .$row['l_name']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['quantity']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['amount']);?></td>
                                     
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['ordstatus']);?></td>
                                        
                                        <td class="d-none d-sm-table-cell">
                                            <span class=""><?php  echo ($row['order_date']);?></span>
                                        </td>
                                        
                                         <td class="d-none d-sm-table-cell">
                                             
                                         <?php if($row['ordstatus']=='Pending'){ ?>
                                          <a href="user orders.php?delid=<?php echo ($row['ordid']);?>" onclick="return confirm('Do you really want to Delete ?');"><i class="fa fa-trash fa-delete" aria-hidden="true"></i></a>
                                         <?php } else{  ?>
                                            <a href="user_reviews.php?appid=<?php echo ($row['ordid'])?> & rsid=<?php echo $row['rsid']; ?>">
  <i class="fa fa-edit" aria-hidden="true"></i> Reviews
</a>

                                                                     <?php          }       ?>
                                         </td>
                                          </tr>
                                    <?php $cnt=$cnt+1;} ?> 
                                
                                
                                  
                                </tbody>
                            </table>