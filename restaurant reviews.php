
<?php


include 'restaurant header.php';
?>

<main class="main-content">
            <header class="dashboard-header">
                <h1>Reviews </h1>
                <div class="header-actions">
                  
                </div>
            </header>


<table class="table table-bordered table-striped table-vcenter">
                                <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                        <th>User Name</th>
                                        <th class="d-none d-sm-table-cell">Order Number</th>
                                        <th class="d-none d-sm-table-cell">Rating</th>
                                        <th class="d-none d-sm-table-cell">Comments</th>
                                        <th class="d-none d-sm-table-cell">Post Date</th>
                                         </tr>
                                </thead>
                                <tbody>
                                    <?php
$sql="SELECT * from reviews as rw  join user as us on rw.uid=us.uid join orders as ord on rw.ordid=ord.ordid where rw.rsid=$rstid";
$query =  mysqli_query($conn, $sql);
$cnt=1;
while($row=mysqli_fetch_assoc($query))

{               ?>
                                    <tr>
                                        <td class="text-center"><?php echo ($cnt);?></td>
                                        <td class="font-w600"><?php  echo ($row['f_name']." ". $row['l_name']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['ordid']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['rating']);?></td>
                                        <td class="d-none d-sm-table-cell"><?php  echo ($row['comment']);?></td>
                                     
                                        <td class="d-none d-sm-table-cell">
                                            <span class=""><?php  echo ($row['commented_at']);?></span>
                                        </td>
                                        
                                        
                                          </tr>
                                    <?php $cnt=$cnt+1;} ?> 
                                
                                
                                  
                                </tbody>
                            </table>