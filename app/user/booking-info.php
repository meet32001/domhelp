<?php
require('../../app/utils/connection.php');

if(!isset($_SESSION['username']))
{
    header('location:../../app/auth/login.php');
}

$cid=$_SESSION['cusid'];
$sid=$_GET['sid'];
$wid=$_GET['wid'];

if(isset($_POST['submit']))
{
  if (!empty($_POST['address']) && !empty($_POST['date']) && !empty($_POST['time']))
  {
    $add=$_POST['address'];
    if (strtotime($_POST['date']) < time()) 
    {
      $dateflag=0;
    }
    else
    {
      $dateflag=1;
      $i=strtotime($_POST['date']." ".$_POST['time']);
      $dm=date('Y/m/d h:i:s',$i);
    }

    if ($dateflag == 1)
    {
      $query = mysqli_query($con, " INSERT INTO `customerordermaster`(`Booking_datetime`, `Service_datetime`, `Booking_address`, `Cus_id`, `Service_id`, `Worker_id`) VALUES (NOW(),'$dm','$add','$cid','$sid','$wid')");

      if($query)
      {
        $_SESSION['oid']=mysqli_insert_id($con); 
        $_SESSION['sid']=$sid;
        header('location:payment.php');
      }
      else
      {
        echo "<script>alert('Service is not booked.Try again')</script>";
      }
    }
    else
    {
      echo "<script>alert('please enter proper date')</script>";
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
    <title>Booking Details</title>

    <!-- GOOGLE FONTS -->
    <link
      href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- CSS -->
    <link rel="stylesheet" href="../../public/css/general.css" />
    <link rel="stylesheet" href="../../public/css/register.css" />
  </head>
  <body>
    <?php include '../components/login-navbar.php' ?>
    <main class="main-reg grid grid--2--cols">
      <div class="reg-info">
        <form action="" method="post" class="form-reg grid grid--2--cols">
          <h1 class="h1-reg grid-full-col">booking</h1>
          <p class="label-reg main-label-reg grid-full-col">
            <span>Welcome ! </span>please enter details for services.
          </p>

          <div class="grid-full-col">
            <label for="" class="label-reg">Address</label>
            <textarea
              class="text-input"
              name="address"
              cols="8"
              rows="4"
              placeholder="place where the worker should arrive."
            ></textarea>
          </div>

          <div>
            <label for="" class="label-reg">Date</label>
            <input type="date" class="text-input" name="date" />
          </div>
          <div>
            <label for="" class="label-reg">Time</label>
            <input type="time" class="text-input" name="time" />
          </div>

          <div class="grid-full-col">
            <button type="submit" name="submit" class="big--btn reg-btn">Book</button>
          </div>
        
        </form>
      </div>

      <div class="reg-img">
        <img src="../../public/images/login.jpg" alt="register image" />
      </div>

    </main>
    <?php include '../components/footer.php' ?>
  </body>
</html>