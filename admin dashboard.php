<?php include 'admin_navbar.php';?>
        <main class="main-content">
            <header class="dashboard-header">
                <h1>Menu Management</h1>
                <div class="header-actions">
                
                </div>
            </header>
            
            <div class="dashboard-section">
                <div class="menu-categories">
                <form action="" method="post">
<button type="submit" class="category-btn" name="all">All Items</button>
<button type="submit" class="category-btn" name="appetizers">Appetizers</button>
<button type="submit" class="category-btn" name="main">Main Courses</button>
<button type="submit" class="category-btn" name="desserts">Desserts</button>
<button type="submit" class="category-btn" name="beverages">Beverages</button>
</form>
                </div>
                
                <div class="menu-items-grid">


<?php 
$whrSQL = ''; 

if(isset($_POST['appetizers'])){ 
$whrSQL = "WHERE category='Appetizers'";
} 
elseif(isset($_POST['main'])){ 
$whrSQL = "WHERE category='Main Courses'";
} 
elseif(isset($_POST['desserts'])){ 
$whrSQL = "WHERE category='Desserts'";
} 
elseif(isset($_POST['beverages'])){ 
$whrSQL = "WHERE category='Beverages'";
} 
// If 'All Items' or no button pressed, show all
else {
$whrSQL = '';
}

$query = mysqli_query($conn, "SELECT * FROM product $whrSQL ORDER BY pid DESC");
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
              <option value="appetizer">Appetizer</option>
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
                        <option value="appetizer">Appetizer</option>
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