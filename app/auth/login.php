<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
require ('../utils/connection.php');

echo $_SESSION['errreg'];
$_SESSION['errreg']=" ";

if(isset($_POST['submit']))
{
  if (!empty($_POST['username']) && !empty($_POST['password'])) 
  {
    $email=$_POST['username'];
    $password=md5($_POST['password']);

    if($_POST['username'] == 'admin' && $_POST['password'] == 'admin')
    {
      $_SESSION['admin'] = $_POST['username'];
      header('location:../admin/dashbordindex.php');
    }
    else
    {
      $qury=mysqli_query($con,"SELECT `Cus_id`,`Email`, `Password` FROM `customer` WHERE Email='".$email."' AND  Password='".$password."'");
      $numrows = mysqli_num_rows($qury);
    
      if($numrows!=0)
      { 
        $result=mysqli_fetch_array($qury);
        $_SESSION['cusid']=$result['Cus_id'];
        $_SESSION['username'] = $email;
        header('location:../user/booking.php');
      }
      else
      {
        echo "<script>alert('invalid password or username')</script>";
      }
    }
  }
  else 
  {
    echo "<script>alert('please fill all fields')</script>";
  }
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>          
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>login/sign-up</title>

    <!-- GOOGLE FONTS -->

    <link
      href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- CSS  -->
    <link rel="stylesheet" href="public/css/login.css">
    <link rel="stylesheet" href="public/css/general.css">
    
    <!-- ***** -->
    
  </head>
  

  <!-- for overrideing the css -->
  <style>
    ...
  </style>

  <!-- ***** -->
  <body>
    <?php include '../components/navbar.php' ?>
    <main class="login-main grid grid--2--cols">
        <div class="login-img">
            <img src="../../public/images/login.jpg" alt="login image">
        </div>
        <div class="login-info-section">
            <form action="" method="post" class="login-info">
                <h1 class="h1-login">
                    login
                </h1>
                <p class="p-login main-p-login">
                    <span>Welcome back ! </span>please login to your account.
                </p>
                <label for="" class="p-login">UserName</label>
                <input type="text" class="text-input" onchange="emaildemo(document.form1.username)" name="username" placeholder="Enter your user name"><br>

                <label for="" class="p-login">Password</label>
                <input type="password" name="password" id="myInput" onchange="passdemo(document.form1.password)" class="text-input" placeholder="Enter your password"><br>

                <div class="login-pass flex flex-col-direction">
                  <div class="mb-3 inCont" style="display: flex;">
                    <input type="checkbox" onclick="myFunction()" style="height: 15;padding-left: 5px;px;margin-left: 5;width: 20px;margin-right: 5px;margin-top: 25px;">
                    <label for="examplecheckbox" style="font-size: 15px;color: #7d4300;margin-top: 25px;">Show password</label><br>
                  </div>
                  <a href="forgot.php"  style="height: 15;padding-left: 5px;px;margin-left: 5;margin-right: 5px;margin-top: 25px;" class="forget-password">Forget Password?</a>
                </div>
                <button type="submit" name="submit" class="big--btn login-btn">Log In</button><br>
                <span>New User?</span><a href="register.php">Sign Up</a>
            </form>
        </div>
    </main>
    <script>
      ...
    </script>
    <?php include '../components/footer.php' ?>
  </body>
</html>