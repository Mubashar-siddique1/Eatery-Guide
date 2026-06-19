<?php
include 'restaurant header.php';

if(isset($_POST['save'])){
$name = $_POST['name'];
$desc = $_POST['desc'];
$price = $_POST['price'];
$cat = $_POST['cat'];
$check = mysqli_query($conn, "select * from product where pname='$name' and rsid='$rstid'");
  if(mysqli_num_rows($check)>0){
    echo "<script>alert('Already Added this Item!!!!');</script>";
  }
  else{
    $img="";
    $server_folder="image/";
    $Server_path=$server_folder.basename($_FILES['Image']['name']);
    if (move_uploaded_file($_FILES["Image"]["tmp_name"], $Server_path)) {
      $img=$_FILES['Image']['name'];
$insert = mysqli_query($conn, "insert into product(rsid, pname, description, price, category, pimage) 
values('$rstid', '$name', '$desc', '$price', '$cat', '$img')");
if($insert){
    echo "<script>alert('Added Successfully');</script>";
  }
}}
}

if(isset($_POST['updatedesc'])){
  $desc = $_POST['desc'];
  $upd = mysqli_query($conn, "update restaurant set description='$desc' where rsid='$rstid'");
  if ($upd) {
    echo "<script>alert('updated successfully'); window.location.href=window.location.href;</script>";
} else {
    echo "<script>alert('Error updating item');</script>";
}
}


if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $price = $_POST['price'];
    $cat = $_POST['cat'];
    $server_folder = "image/";
    $img = "";

 
    if (!empty($_FILES['Image']['name'])) {
        $img = basename($_FILES['Image']['name']);
        $Server_path = $server_folder . $img;

        // Try to upload image
        if (move_uploaded_file($_FILES["Image"]["tmp_name"], $Server_path)) {
    $update = mysqli_query($conn, "UPDATE product SET pname='$name', description='$desc', price='$price', category='$cat', pimage='$img' WHERE pid='$id'");  
      if ($update) {
        echo "<script>alert('Item updated successfully'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('Error updating item');</script>";
    }

}
} else {
    $update1 = mysqli_query($conn, "
        UPDATE product 
        SET pname='$name', description='$desc', price='$price', category='$cat' 
        WHERE pid='$id'
    ");
    if ($update1) {
        echo "<script>alert('Item updated successfully'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('Error updating item');</script>";
    }
}
}





if (isset($_POST['delete'])) {
    $id = $_POST['delete_id'];
    $delete = mysqli_query($conn, "DELETE FROM product WHERE pid='$id'");
    if ($delete) {
        echo "<script>alert('Item deleted successfully'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('Error deleting item');</script>";
    }
}


?>

<main class="main-content">
            <header class="dashboard-header">
                <h1>Menu Management</h1>
                <div class="header-actions">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                        <i class="fas fa-plus"></i> Add Menu Item
                    </button>
                    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#myModaldescription">
                        <i class="fas fa-plus"></i> Add Description
                    </button>
                </div>
            </header>
            <div class="dashboard-section">
                <div class="menu-categories">
                <form action="" method="post">
<button type="submit" class="category-btn" name="all">All Items</button>
<button type="submit" class="category-btn" name="Appetizers">Appetizers</button>
<button type="submit" class="category-btn" name="main">Main Courses</button>
<button type="submit" class="category-btn" name="desserts">Desserts</button>
<button type="submit" class="category-btn" name="beverages">Beverages</button>
</form>
                </div>
                
                <div class="menu-items-grid">


<?php 
$whrSQL = "WHERE rsid=$rstid"; 

if(isset($_POST['Appetizers'])){ 
$whrSQL = "WHERE rsid='$rstid' and category='Appetizers'";
} 
elseif(isset($_POST['main'])){ 
$whrSQL = "WHERE rsid='$rstid' and  category='Main Courses'";
} 
elseif(isset($_POST['desserts'])){ 
$whrSQL = "WHERE rsid='$rstid' and  category='Desserts'";
} 
elseif(isset($_POST['beverages'])){ 
$whrSQL = "WHERE rsid='$rstid' and  category='Beverages'";
} 
// If 'All Items' or no button pressed, show all
else {
  $whrSQL = "WHERE rsid=$rstid"; 
}?>
                
                
<?php 
$query = mysqli_query($conn, "SELECT * FROM product $whrSQL");
while($row = mysqli_fetch_assoc($query)){ 
?>
    <div class="menu-item">
        <div class="item-image">
            <img src="image/<?php echo $row['pimage'];?>" alt="<?php echo $row['pname']; ?>">
        </div>
        <div class="item-details">
            <h3><?php echo $row['pname'];?></h3>
            <p class="description"><?php echo $row['description'];?></p>
            <p class="price">₨ <?php echo $row['price'];?></p>

            <div class="item-actions mt-2">
                <!-- Edit Button -->
                <button 
                    class="btn btn-warning btn-sm btn-edit"
                    data-bs-toggle="modal"
                    data-bs-target="#myModaledit"
                    data-id="<?php echo $row['pid']; ?>" 
                    data-name="<?php echo htmlspecialchars($row['pname']); ?>"
                    data-desc="<?php echo htmlspecialchars($row['description']); ?>"
                    data-price="<?php echo $row['price']; ?>"
                    data-cat="<?php echo $row['category']; ?>"
                    data-img ="<?php echo $row['pimage']; ?>"
                >
                    <i class="fas fa-edit"></i> Edit
                </button>

                <!-- Delete Button -->
                <form method="POST" action="" style="display:inline-block;">
                    <input type="hidden" name="delete_id" value="<?php echo $row['pid']; ?>">
                    <button type="submit" name="delete" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?');">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php } ?>
</div>



<!-- Edit Modal -->
<div class="modal fade" id="myModaledit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title">Edit Menu Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" name="id" id="itemId">

          <div class="mb-3">
            <label class="form-label">Item Name</label>
            <input type="text" class="form-control" name="name" id="itemName" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="desc" id="itemDescription" rows="3"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" class="form-control" name="price" id="itemPrice" min="0" step="0.01" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Category</label>
            <select class="form-control" name="cat" id="itemCategory" required>
              <option value="">Select Category</option>
              <option value="Appetizers">Appetizer</option>
              <option value="main">Main Course</option>
              <option value="dessert">Dessert</option>
              <option value="beverage">Beverage</option>
            </select>
          </div>
       
       <div class="mb-3">
       <div class="form-group">
                    <label for="itemImage">Item Image</label>
                    <input type="file" id="itemImage" name="Image"  class="form-control"  accept="image/*">
                    <img id="itemimge" src="" alt="Current Image" class="mt-2 border rounded" style="width:100px;height:100px;object-fit:cover;">

                </div>
       </div>
       </div>
        <div class="modal-footer ">
          <button type="submit" class="btn btn-primary" name="update">Update Item</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

    <!-- Add Menu Item Modal -->
  
    <div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title">Add New Menu Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" enctype="multipart/form-data">
        <div class="modal-body">
                <div class="form-group">
                    <label for="itemName">Item Name</label>
                    <input type="text" class="form-control" name="name" id="itemName" required>
                </div>
                
                <div class="form-group">
                    <label for="itemDescription">Description</label>
                    <textarea id="itemDescription" name="desc"  class="form-control"  rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="itemPrice">Price</label>
                    <input type="number" id="itemPrice" name="price"  class="form-control"  min="0" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label for="itemCategory">Category</label>
                    <select id="itemCategory" name="cat"  class="form-control"  required>
                        <option value="">Select Category</option>
                        <option value="Appetizers">Appetizer</option>
                        <option value="main">Main Course</option>
                        <option value="dessert">Dessert</option>
                        <option value="beverage">Beverage</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="itemImage">Item Image</label>
                    <input type="file" id="itemImage" name="Image"  class="form-control"  accept="image/*">
                </div>
                
</div>
                
                <button type="submit" class="btn btn-primary mt-3" name="save">Save Item</button>
            </form>
        </div>
    </div>
</div>
    <div class="modal fade" id="myModaldescription" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title">Add Description</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" enctype="multipart/form-data">
        <div class="modal-body">
                
                
                <div class="form-group">
                    <label for="itemDescription">Description</label>
                    <textarea id="itemDescription" name="desc"  class="form-control"  rows="3"></textarea>
                </div>
                
               
                
               
                
</div>
                
                <button type="submit" class="btn btn-primary mt-3" name="updatedesc">Update Description</button>
            </form>
        </div>
    </div>


<script>
document.addEventListener("DOMContentLoaded", function () {
  const editModal = document.getElementById("myModaledit");

  editModal.addEventListener("show.bs.modal", function (event) {
    const button = event.relatedTarget; // The button that triggered the modal

    // Get data from button
    const id = button.getAttribute("data-id");
    const name = button.getAttribute("data-name");
    const desc = button.getAttribute("data-desc");
    const price = button.getAttribute("data-price");
    const cat = button.getAttribute("data-cat");
    const imge = button.getAttribute("data-img");

    // Set modal fields
    document.getElementById("itemId").value = id;
    document.getElementById("itemName").value = name;
    document.getElementById("itemDescription").value = desc;
    document.getElementById("itemPrice").value = price;
    document.getElementById("itemCategory").value = cat;
    const imagePreview = document.getElementById("itemimge");
    imagePreview.src = "image/" + imge; // add folder path if images are stored in /image/
    imagePreview.style.width = "100px";
    imagePreview.style.height = "100px";
    imagePreview.style.objectFit = "cover"; 
});
});
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>