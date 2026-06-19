<?php
$conn = mysqli_connect('localhost', 'root', '', 'eatery_guide');

if (isset($_POST['submit'])) {
    $resname = $_POST['resname'];
    $owname = $_POST['owname'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $food = $_POST['food'];

    // Check duplicate email
    $check = mysqli_query($conn, "SELECT * FROM restaurant WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Already Registered Against this Email!');</script>";
    } else {
        // Image upload section
        $img = "";
        $server_folder = "image/";
        $Server_path = $server_folder . basename($_FILES['Image']['name']);
        $file_size = $_FILES['Image']['size'];
        $file_tmp = $_FILES['Image']['tmp_name'];
        $file_type = strtolower(pathinfo($_FILES['Image']['name'], PATHINFO_EXTENSION));

        // ✅ Allowed file types
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        // ✅ Image validations
        if (!in_array($file_type, $allowed_types)) {
            echo "<script>alert('Only JPG, JPEG, PNG, or GIF images are allowed!');</script>";
        } elseif ($file_size > 2 * 1024 * 1024) { // 2 MB limit
            echo "<script>alert('Image size must be less than 2MB!');</script>";
        } else {
            if (move_uploaded_file($file_tmp, $Server_path)) {
                $img = $_FILES['Image']['name'];

                $insert = mysqli_query($conn, "INSERT INTO restaurant (res_name, owner_name, email, password, address, food, image)
                VALUES ('$resname', '$owname', '$email', '$password', '$address', '$food', '$img')");

                if ($insert) {
                    echo "<script>alert('Registered Successfully');</script>";
                } else {
                    echo "<script>alert('Database Error: Could not register!');</script>";
                }
            } else {
                echo "<script>alert('Error uploading image. Please try again.');</script>";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eatery Guide - Sign Up</title>
    <link rel="stylesheet" href="signup.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <div class="logo">
                <i class="fas fa-utensils logo-icon"></i>
                <h1>Eatery Guide</h1>
            </div>
            <p class="tagline">Join our community of food enthusiasts</p>
            <div class="animated-bars">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
            
        </div>
        <div class="right-panel">
            <div class="signup-container">
                <h2>Register Your Restaurant</h2>
                <p class="signup-subtitle">Join our platform to reach more customers and grow your business.</p>
                
               
                <form id="signupForm" enctype="multipart/form-data" action="" method="post">
                    <div class="name-fields">
                        <div class="input-group floating">
                            <input type="text" id="firstName" name="resname" required>
                            <label for="firstName">Restaurant Name</label>
                            <i class="fas fa-user icon"></i>
                        </div>
                    </div>
                    <div class="input-group floating">
                        <input type="text" id="Owner" name="owname" required>
                        <label for="text"> Owner Name</label>
                        <i class="fas fa-user icon"></i>
                    </div>
                    
                    <div class="input-group floating">
                        <input type="email" id="email" name="email" required>
                        <label for="email"> Business Email</label>
                        <i class="fas fa-envelope icon"></i>
                    </div>

                    <div class="input-group floating">
                        <input type="text" id="Adress" name="address" required>
                        <label for="text"> Restaurant Adress</label>
                        <i class="fas fa-envelope icon"></i>
                    </div>
                    
                    <div class="input-group floating">
                        <input type="password" id="password" name="password" required pattern=".{8,}">
                        <label for="password">Password (min 8 characters)</label>
                        <i class="fas fa-lock icon"></i>
                        <i class="fas fa-eye-slash toggle-password"></i>
                    </div>
                    
                    <div class="input-group floating">
                        <input type="file" id="" name="Image" required>
                        <label for="confirmPassword">Image</label>
                        <i class="fas fa-image icon"></i>
                        <div class="form-text">Only .jpg, .jpeg, .png max size 2mb</div>
                     </div>
                    
                    <div class="input-group floating">
                        <select id="foodPreference" name="food">
                            <option value="" disabled selected></option>
                            <option value="vegetarian">Vegetarian</option>
                            <option value="vegan">Vegan</option>
                            <option value="omnivore">Omnivore</option>
                            <option value="pescatarian">Pescatarian</option>
                            <option value="gluten-free">Gluten-Free</option>
                        </select>
                        <label for="foodPreference" class="select-label">Food Preference (Optional)</label>
                        <i class="fas fa-chevron-down select-icon"></i>
                    </div>
                    
                    <div class="terms">
                        <input type="checkbox" id="agreeTerms" required>
                        <label for="agreeTerms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
                    </div>
                    
                    <button type="submit" name="submit" class="signup-btn">
                        <span>Sign Up</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    
                    <div class="divider">
                        <span>or sign up with</span>
                    </div>
                    
                    <div class="social-signup">
                        <button type="button" class="social-btn google">
                            <i class="fab fa-google"></i>
                            <span>Google</span>
                        </button>
                        <button type="button" class="social-btn facebook">
                            <i class="fab fa-facebook-f"></i>
                            <span>Facebook</span>
                        </button>
                    </div>
                    
                    <p class="login-link">Already have an account? <a href="login.html">Log in</a></p>
                </form>
            </div>
        </div>
    </div>
    
    <div class="floating-food">
        <div class="food-icon burger"><i class="fas fa-hamburger"></i></div>
        <div class="food-icon pizza"><i class="fas fa-pizza-slice"></i></div>
        <div class="food-icon ice-cream"><i class="fas fa-ice-cream"></i></div>
        <div class="food-icon coffee"><i class="fas fa-coffee"></i></div>
        <div class="food-icon sushi"><i class="fas fa-fish"></i></div>
        <div class="food-icon salad"><i class="fas fa-leaf"></i></div>
    </div>
    


    <script>
document.getElementById('signupForm').addEventListener('submit', function(e) {
  const file = document.querySelector('input[name="Image"]').files[0];
  if (file && file.size > 2 * 1024 * 1024) {
    alert('Image size must be less than 2MB!');
    e.preventDefault();
  }
});
</script>

</body>
</html>