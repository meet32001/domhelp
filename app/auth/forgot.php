<?php
require ('../../app/utils/connection.php');
if(!isset($_SESSION['username']))
{
    header('location:../../app/auth/login.php');
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require('../../app/utils/PHPMailer.php');
require('../../app/utils/Exception.php');
require('../../app/utils/SMTP.php');

if(isset($_POST['submit']))
{  
  $email=$_POST['email'];
  $_SESSION['email']=$_POST['email'];

  $pattern = "^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$^";  
  if (!preg_match ($pattern,$email) )
  {  
    $emailflag=0; 
  }
  else
  {  
    $emailflag=1; 
  } 

  if($emailflag==1)
  {
    $query = mysqli_query($con,"SELECT `Email` FROM `customer` where Email='$email'");
    $numrows = mysqli_num_rows($query);

    if($numrows!=0)
    {
      $otp = rand(100000, 999999);
      $mail = new PHPMailer(true);
      try 
      {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'domestichelp2022@gmail.com';
        $mail->Password   = 'xqmwtgwobchfdpkl';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->setFrom('domestichelp2022@gmail.com', '');
        $mail->addAddress($email);
        $mail->Subject = 'Reset password';
        $mail->Body    = $otp;
        $mail->MsgHTML = ($otp);
        $mail->send();
        $sql = "insert into otp(otp) value ($otp)";
        $run = mysqli_query($con,$sql);
        header("location:../../app/auth/resetpassword-otp.php");
      }  
      catch (Exception $e) 
      {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
      }  
    }
    else
    {
      echo "<script>alert('Email doesn't exist. Please register first!!')</script>";
    }
  }
  else
  {
    echo "<script>alert('please enter valid information')</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>forget password</title>
    <!-- GOOGLE FONTS -->

    <link
      href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- CSS  -->
    <link rel="stylesheet" href="../../public/css/general.css" />
    <link rel="stylesheet" href="../../public/css/queries.css" />
    <link rel="stylesheet" href="../../public/css/forgot.css" />

    <!-- ***** -->
  </head>
  <style>
    .h1-login{
      font-size: 5.2rem;
      line-height: 1.1;
      letter-spacing: -1px;
      text-transform: uppercase;
      color: #593000;
      font-weight: 800;
      margin-bottom:2.4rem;
    }

    .p-login span{
      color:#fb8500;
    }

    .p-login{
      font-size: 1.8rem;
      color: #7d4300;
      margin-bottom:2.4rem;
    }

    .main-p-login{
      margin-bottom:3.4rem;
    }

    .grid{
      gap:0;
    }

    .login-main {
      width: 60rem;
      margin: 7rem auto;
    }

    .login-img{
      padding:0 2.4rem;
    }

    .login-img img{
      width:100%;
      height:100%;
    }

    label ,input{
      display: block;
    }

    .big--btn{
      width:100%;
      text-align:center;
    }

    .login-pass{
      justify-content:space-between;
    }

    .login-pass a{
      font-size:1rem;
    }

    .login-info{
      display:flex;
      flex-direction:column;
      padding:0 3.2rem;
    }

    .text-input{
      font-size:1.6rem;
      border:none;
      border-bottom:1px solid #fb8500;
      margin-bottom:2.4rem;
    }

    .text-input:focus{
      outline:none;
    }

    .footer-main{
      margin: 0;
    }

    .login-btn{
      margin:2.4rem 0;
    }

  </style>

  <body class="container">
    <?php include '../components/navbar.php' ?>
    <main class="login-main">
        <div class="login-info-section">
            <form action="../../app/auth/forgot.php" method="post" class="login-info">
                <h1 class="h1-login">Forgot Password</h1>
                <label for="" class="p-login">Enter your email</label>
                <input type="text" required class="text-input" name="email"><br>
                <button type="submit" name="submit" class="big--btn login-btn">Enter</button><br>
            </form>
        </div>
    </main>
    <?php include '../components/footer.php' ?>
  </body>
</html>