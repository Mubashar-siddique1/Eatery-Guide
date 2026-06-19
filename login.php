<?php
$conn = mysqli_connect('localhost', 'root', '', 'eatery_guide');
if(isset($_POST['login'])){
$email = $_POST['email'];
$password = $_POST['password'];

        
        
        {
          $query="SELECT * FROM user WHERE email='$email' AND password='$password'";
          {
            $results=mysqli_query($conn,$query);
            if($results){
              if(mysqli_num_rows($results)>0){
                $row = mysqli_fetch_object($results);
                session_start();
                $_SESSION["uid"] = $row->uid;
                $_SESSION["fname"] = $row->f_name;
                $_SESSION["lname"] = $row->l_name;
                
                header('Location:user dashboard.php');
              }
       
        else{
          $query1="SELECT * FROM restaurant WHERE email='$email' AND password='$password'";
          {
            $results1=mysqli_query($conn,$query1);
            if($results1){
              if(mysqli_num_rows($results1)>0){

                $row = mysqli_fetch_object($results1);
                $status = $row->rsstatus;
                if($status=='Approve'){               
                  session_start();
                  $_SESSION["rstid"] = $row->rsid;
                  $_SESSION["rstname"] = $row->res_name;
                  header('Location:restaurant dashboard.php');
                }
                else{
                    echo "<script> alert('Account Status is $status '); </script>";
                }
               
              } else{
                $query2="SELECT * FROM admin WHERE admin_email='$email' AND admin_password='$password'";
                {
                  $results2=mysqli_query($conn,$query2);
                  if($results2){
                    if(mysqli_num_rows($results2)>0){
      
                      $row = mysqli_fetch_object($results2);
                     
                        session_start();
                        $_SESSION["adminid"] = $row->admin_id;
                        $_SESSION["adminname"] = $row->admin_name;
                        header('Location:admin dashboard.php');
                     
                    }else {
                      echo "<script> alert('Invalid User Details'); </script>";
                    }
                  }
                }// db error code
              }
          }

      }}}
    }}}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eatery Guide - Login</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <div class="logo">
                <i class="fas fa-utensils logo-icon"></i>
                <h1>Eatery Guide</h1>
            </div>
            <p class="tagline">Discover the best dining experiences around you</p>
            <div class="animated-bars">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
        </div>
        <div class="right-panel">
            <div class="login-container">
                <h2>Welcome Back!</h2>
                <p class="login-subtitle">Sign in to access your personalized dining recommendations</p>
                <form id="loginForm" action="" method="post">
               
                    <div class="input-group floating">
                        <input type="email" id="email" name="email" required>
                        <label for="email">Email</label>
                        <i class="fas fa-envelope icon"></i>
                    </div>
                    
                    <div class="input-group floating">
                        <input type="password" id="password" name="password" required>
                        <label for="password">Password</label>
                        <i class="fas fa-lock icon"></i>
                        <i class="fas fa-eye-slash toggle-password" onclick="togglePassword()"></i>
                    </div>
                   
                   
                    <div class="options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember">
                            <label for="remember">Remember me</label>
                        </div>
                        <a href="Forget.php" class="forgot-password">Forgot password?</a>
                    </div>
                    
                    <button type="submit" name="login" class="login-btn">
                        <span>Login</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    
                    <div class="divider">
                        <span>or continue with</span>
                    </div>
                    
                    <div class="social-login">
                        <button type="button" class="social-btn google">
                            <i class="fab fa-google"></i>
                        </button>
                        <button type="button" class="social-btn facebook">
                            <i class="fab fa-facebook-f"></i>
                        </button>
                        <button type="button" class="social-btn twitter">
                            <i class="fab fa-twitter"></i>
                        </button>
                    </div>
                    
                    <p class="signup-link">Don't have an account? </p><a class="signa" href="signup.php">Sign up User</a> or 
                    <a href="resturants register.php">Register Restaurant</a>
                </form>
            </div>
        </div>
    </div>
    
    <div class="floating-food">
        <div class="food-icon burger"><i class="fas fa-hamburger"></i></div>
        <div class="food-icon pizza"><i class="fas fa-pizza-slice"></i></div>
        <div class="food-icon ice-cream"><i class="fas fa-ice-cream"></i></div>
        <div class="food-icon coffee"><i class="fas fa-coffee"></i></div>
    </div>
    
    <script src=""></script>
</body>
</html>