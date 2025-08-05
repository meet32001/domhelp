<?php
require ('../utils/connection.php');

if(!isset($_SESSION['username']))
{
    header('location:login.php');
}

$username=$_SESSION['username'];

if(isset($_POST['submit']))
{ 
  $oldp=md5($_POST['oldpassword']);
  $newp=md5($_POST['newpassword']);
  $cp=md5($_POST['cpassword']);

  // echo $oldp."<br>";
  // echo $newp."<br>";
  // echo $cp."<br>";

  $query = mysqli_query($con, "select * from customer where Email='$username'");
       
  while($row=mysqli_fetch_assoc($query))
  {
    $alreadypass= $row['Password'];
  }
  //echo $alreadypass;

  if ($alreadypass === $oldp) 
  {
    $confirmflag = 1;
  }
  else
  {
    $confirmflag = 0;
  }  

  if($confirmflag == 1)
  {
    if($oldp!=$newp)
    {
     if($newp==$cp)
     {
       $news = mysqli_query($con, "update customer set Password='$newp' where Email='$username'");
       
       header('location:user-profile.php');
      }
      else
      {
        $newconp="Enter same password to continue";
      }
    }
    else
    {
      $oldnewp="New password can't be same as old one";
    }
  }
  else
  {
    $notsame="Old password isn't right";
  }

}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Change password</title>
    <!-- GOOGLE FONTS -->

    <link
      href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- CSS  -->
    <link rel="stylesheet" href="../../public/css/forgot.css" />
    <link rel="stylesheet" href="../../public/css/general.css" />
    <link rel="stylesheet" href="../../public/css/queries.css" />

    <!-- ***** -->

    <style>

    /* .container{
      /* display: flex; */
      /* border: 10px solid black; */
      /* justify-content: center; */
      /* justify-items: center;  */
    
      

    h1{
      font-size: 5.2rem;
      line-height: 1.1;
      letter-spacing: -1px;
      text-transform: uppercase;
      /* text-shadow: 0 5px rgba(0, 0, 0, 0.2); */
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
      /* height:100vh; */
    }

    .login-img{
      padding:0 2.4rem;
    }

    .login-img img{
      width:100%;
      height:100%;
    }

    label ,input{
      font-size: 1.5rem;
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
    h4
    {
      color:red;
      margin-bottom:1rem;
    }

  </style>

  </head>
  <body>
    <?php include '../../app/components/login-navbar.php' ?>
    <main>
      <div class="login-main">
      <div class="login-info-section">
        
          <form action="" method="post" class="login-info">
          <h1>Reset Password</h1>
          <h4> <?php echo $notsame;?> </h4>
          <h4> <?php echo $oldnewp;?> </h4>
          <label for="">Enter your old password</label>
          <input class="text-input" type="password" required id="myoldp" name="oldpassword" /><br />
          <label for="">Enter your new password</label>
          <input class="text-input" type="password" required id="mynewp" name="newpassword" /><br />
          <label for="">Confirm your password</label>
          <input type="password" class="text-input" required id="myconfirmp" name="cpassword"><br>
          <h4> <?php echo $newconp;?> </h4>
          <div class="mb-3 inCont" style="display: flex;/* border: 1px solid black; *//* justify-content: center; *//* justify-items: center; */">
                    <input type="checkbox" onclick="myFunction()" style="height: 15;padding-left: 5px;px;margin-left: 5;width: 20px;margin-right: 5px;margin-top: 25px;">
                    <label for="examplecheckbox" style="font-size: 15px;color: #7d4300;margin-top: 25px;">Show password</label><br>
          </div> 
          <button type="submit" name="submit" class="big--btn login-btn">Enter</button><br>
          
        </form>
        </div>
      </div>
    </main>
    <?php include '../../app/components/footer.php' ?>
    <script>
  function myFunction() 
  {
    var x = document.getElementById("myoldp");
    var y = document.getElementById("mynewp");
    var z = document.getElementById("myconfirmp");
    if (x.type === "password") 
    {
      x.type = "text";
    }
    else
    {
      x.type = "password";
    }

    if (y.type === "password") 
    {
      y.type = "text";
    }
    else
    {
      y.type = "password";
    }

    if (z.type === "password") 
    {
      z.type = "text";
    }
    else
    {
      z.type = "password";
    }
  }
</script>
  </body>
</html>
