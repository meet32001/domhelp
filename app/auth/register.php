<?php
require('../../app/utils/connection.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require('../../app/utils/PHPMailer.php');
require('../../app/utils/Exception.php');
require('../../app/utils/SMTP.php');

$query = mysqli_query($con, "select * from city");
$cityid = mysqli_real_escape_string($con,$_POST['city']);

if(isset($_POST['submit']))
{
if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['address']) && !empty($_POST['pnum']) && !empty($_POST['password']) && !empty($_POST['confirmpassword'])&& !empty($_POST['checkbox']))
{
  if (!preg_match ("/^[a-zA-z]*$/",$_POST['name']))
  {
    $nameflag=0;
  }
  else
  {  
    $nameflag=1; 
  }    

  $pattern = "^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$^";  
  if (!preg_match ($pattern, $_POST['email']) )
  {  
    $emailflag=0; 
  }
  else
  {  
    $emailflag=1; 
  } 

  if (!preg_match ("/^[0-9]*$/", $_POST['pnum']))
  {
    $pnumflag = 0; 
  }
  else
  {  
    $mobileno = strlen($_POST["pnum"]);
    if ($mobileno == 10)
    {
      $pnumflag = 1;
    }
    else
    {
      $pnumflag = 0;
    }  
  }  

  if ($_POST["password"] === $_POST["confirmpassword"]) 
  {
    $confirmflag = 1;
  }
  else
  {
    $confirmflag = 0;
  }  

  // echo $nameflag;
  // echo $emailflag;
  // echo $pnumflag;
  // echo $confirmflag;
  
  if ($nameflag == 1 && $emailflag == 1 && $pnumflag == 1 && $confirmflag == 1)
  {
    $_SESSION['username'] = $_POST['email'];
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['address'] = $_POST['address'];
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['phonenumber'] = $_POST['pnum'];
    $_SESSION['password'] = $_POST['password'];
    $_SESSION['city'] = $cityid;

    $query = mysqli_query($con, "select * from customer where Email='" . $_POST['email'] . "'");
    $numrows = mysqli_num_rows($query);

    if ($numrows != 0)
    {
      $_SESSION['errreg']="you're already registered. Please login";
      header('location:login.php');
    } 
    else
    {
      $email = $_POST['email'];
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
        $mail->Subject = 'Otp';
        $mail->Body    =  $otp;
        $mail->MsgHTML = ($otp);
        $mail->send();
        $sql = "insert into otp(Otp) value ($otp)";
        $run = mysqli_query($con,$sql);
        header("location:otp.php");
      } 
      catch (Exception $e) 
      {
          echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
      }
    }
  }
  else
  {
    echo "<script>alert('please enter valid information')</script>";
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
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
    <!-- GOOGLE FONTS -->
    <link
      href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- CSS -->
    <link rel="stylesheet" href="../../public/css/general.css">
    <link rel="stylesheet" href="../../public/css/register.css">
</head>

<body>
    <?php include '../components/navbar.php' ?>
    <main class="main-reg grid grid--2--cols">
        
        <div class="reg-info ">
            <form action="register.php" method="post" class="form-reg grid grid--2--cols">
                <h1 class="h1-reg grid-full-col">
                        register
                </h1>
                <p class="label-reg main-label-reg grid-full-col">
                        <span>Welcome ! </span>please register to enjoy our services.
                </p>
                <div>
                    <label for="" class="label-reg">Name</label>
                    <input name="name" type="text" required class="text-input" placeholder="Enter your name">
                </div>
                <div>
                    <label for="" class="label-reg">Email</label>
                    <input name="email" type="email" required class="text-input" placeholder="Enter your email">
                </div>
                <div class="grid-full-col">
                    <label for="" class="label-reg">Address</label>
                    <textarea class="text-input" required name="address" cols="8" rows="4" placeholder="72,gurunagar soc,surat"></textarea>
                </div>
                
                <div>
                    <label class="label-reg">City</label>
                    <select name="city">
                      <?php while($row=mysqli_fetch_assoc($query)):?>
                      <option value="<?php echo $row["City_id"];?>">
                        <?php echo $row["Name"];?>
                      </option>
                      <?php endwhile;?>
                    </select>
                </div>

                <div>
                    <label for="" class="label-reg">Password</label>
                    <input type="password" class="text-input" id="myInput" required name="password" placeholder="**********">
                </div>
                <div>
                    <label for="" class="label-reg">Phone Number</label>
                    <input type="tel" class="text-input" required name="pnum" pattern="[0-9]{10}" maxlength="10" placeholder="9825478612">
                </div>
                <div>
                    <label for="" class="label-reg">Confirm Password</label>
                    <input type="password" class="text-input" required id="myInput1" name="confirmpassword" placeholder="**********">
                </div>
                <div class="mb-3 inCont" style="display: flex;">
                    <input type="checkbox" id="checkbox" required name="checkbox" value="accept" style="height: 15px; margin: 25px 5px 0 5px; width: 20px;">
                    <label for="examplecheckbox" style="font-size: 15px; color: #7d4300; margin-top: 25px;">Terms and condition</label><br>
                </div>
                <div class="mb-3 inCont" style="display: flex;">
                    <input type="checkbox" onclick="myFunction()" style="height: 15px; margin: 25px 5px 0 5px; width: 20px;">
                    <label for="examplecheckbox" style="font-size: 15px; color: #7d4300; margin-top: 25px;">Show password</label><br>
                </div>
                <div class="grid-full-col">
                    <button type="submit" name="submit" class="big--btn reg-btn">Submit</button>
                </div>
            </form>
        </div>
        <div class="reg-img" style="display:flex;">
            <img src="../../public/images/login.jpg" alt="register image">
        </div>
    </main>
    <?php include '../components/footer.php' ?>
    <script>
      function myFunction() {
        var x = document.getElementById("myInput");
        var y = document.getElementById("myInput1");
        x.type = x.type === "password" ? "text" : "password";
        y.type = y.type === "password" ? "text" : "password";
      }
    </script>
</body>
</html>