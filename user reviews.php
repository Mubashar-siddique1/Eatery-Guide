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
    $delete = mysqli_query($conn, "DELETE FROM reviews WHERE review_id='$id'");
    if ($delete) {
        echo "<script>alert(' deleted successfully'); window.location.href='user reviews.php';</script>";
    } else {
        echo "<script>alert('Error deleting item');</script>";
    }
}


?>

        
        <main class="main-content">
            <header class="dashboard-header">
                <h1>Reviews Management</h1>
                <div class="header-actions">
                  
                </div>
            </header>
         
            
            



    
       
            


   <table class="table table-bordered table-striped table-vcenter js-dataTable-full-pagination">
                                <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                        <th>Restaurant Name</th>
                                        <th class="d-none d-sm-table-cell">Prodcut Name</th>
                                        <th class="d-none d-sm-table-cell">Rating</th>
                                        <th class="d-none d-sm-table-cell">Comments</th>
                                        <th class="d-none d-sm-table-cell">Post Date</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Action</th>
                                       </tr>
                                </thead>
                                <tbody>
                                    <?php
$sql="SELECT * from reviews as rw  join restaurant as rst on rw.rsid=rst.rsid join orders as ord on rw.ordid=ord.ordid where rw.uid=$uid";
$query =  mysqli_query($conn, $sql);
$cnt=1;
while($row=mysqli_fetch_assoc($query))

{               ?>
                                    <tr>
                                        <td class="text-center"><?php echo ($cnt);?></td>
                                        <td class="font-w600"><?php  echo ($row['res_name']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['ordid']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['rating']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['comment']);?></td>
                                     
                                        <td class="d-none d-sm-table-cell">
                                            <span class=""><?php  echo ($row['commented_at']);?></span>
                                        </td>
                                        
                                         <td class="d-none d-sm-table-cell">
                                             
                                        
                                          <a href="user reviews.php?delid=<?php echo ($row['review_id']);?>" onclick="return confirm('Do you really want to Delete ?');"><i class="fa fa-trash fa-delete" aria-hidden="true"></i></a>
                                

                                                                   
                                         </td>
                                          </tr>
                                    <?php $cnt=$cnt+1;} ?> 
                                
                                
                                  
                                </tbody>
                            </table>