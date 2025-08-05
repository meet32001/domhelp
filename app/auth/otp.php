<?php
require('../../app/utils/connection.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require('../../app/utils/PHPMailer.php');
require('../../app/utils/Exception.php');
require('../../app/utils/SMTP.php');

$name = $_SESSION['name'];
$address = $_SESSION['address'];
$email = $_SESSION['email'];
$pnum = $_SESSION['phonenumber'];
$password = md5($_SESSION['password']);
$cityid = $_SESSION['city'];

if (isset($_POST['resend'])) {
  header("location:otp.php");
  $otp = rand(100000, 999999);
  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'domestichelp2022@gmail.com';
    $mail->Password = 'xqmwtgwobchfdpkl';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;
    $mail->setFrom('domestichelp2022@gmail.com', '');
    $mail->addAddress($email);
    $mail->Subject = 'Otp';
    $mail->Body = $otp;
    $mail->MsgHTML = ($otp);
    $mail->send();
    $sql = "insert into otp(Otp) value ($otp)";
    $run = mysqli_query($con, $sql);
  } catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
  }
}

if (!empty($_POST['otppass'])) {
  $verify = $_POST['otppass'];
  $result = mysqli_query($con, "SELECT * FROM otp WHERE Otp='" . $_POST['otppass'] . "' ");
  $result2 = mysqli_query($con, "SELECT * FROM otp WHERE Datetime BETWEEN DATE_ADD(NOW(),INTERVAL -1 MINUTE) AND NOW() ");

  $stat = mysqli_num_rows($result);
  $stat2 = mysqli_num_rows($result2);

  if ($stat != 0) {
    if ($stat2 != 0) {
      $news = mysqli_query($con, "update otp set Exp=1 where Otp='" . $_POST['otppass'] . "'");

      $run = mysqli_query($con, "INSERT INTO `customer`(`Name`, `Address`, `Email`, `Password`, `Phonenumber`, `City_id`) VALUES ('$name','$address','$email','$password','$pnum','$cityid')");

      $rid1 = mysqli_query($con, "select Cus_id from customer where Email='" . $email . "' AND Password='" . $password . "'");
      $result = mysqli_fetch_array($rid1);

      $mrid = $result['Cus_id'];
      //echo $mrid;

      if ($mrid != null) {
        $_SESSION['cusid'] = $mrid;
        header('location:../user/booking.php');
      }
    } else {
      $news = mysqli_query($con, "update otp set Exp=1 where Otp='" . $_POST['otppass'] . "'");
      echo "timer out";
    }
  } else {
    $news = mysqli_query($con, "update otp set Exp=1 where Otp='" . $_POST['otppass'] . "'");
  }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa"
    crossorigin="anonymous"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js">
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="otpstyle.css">
  <title>Otp webpage</title>
</head>

<style>
  .notic {
    width: 7rem;
    height: 2.3rem;
    background-color: #e0313156;
    border: 1px solid #e03131;
    margin-top: 1rem;
    display: flex;
    justify-content: center;
    align-items: center;
    visibility: hidden;
  }

  body {
    background-color: white
  }

  .height-100 {
    height: 100vh
  }

  .card {
    width: 400px;
    border: none;
    height: 300px;
    box-shadow: 0px 5px 20px 0px #d2dae3;
    z-index: 1;
    display: flex;
    justify-content: center;
    align-items: center
  }

  .card h6 {
    margin-top: 20px;
    ;
    color: red;
    font-size: 20px
  }

  .inputs input {
    height: 40px
  }

  input[type=number]::-webkit-inner-spin-button,
  input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 0
  }

  .card-2 {
    background-color: #fff;
    padding: 10px;
    width: 350px;
    height: 100px;
    bottom: -50px;
    left: 20px;
    position: absolute;
    border-radius: 5px
  }

  .card-2 .content {
    margin-top: 50px
  }

  .card-2 .content button {
    color: red
  }

  .form-control:focus {
    box-shadow: none;
    border: 2px solid red
  }

  .validate {
    border-radius: 20px;
    height: 40px;
    background-color: red;
    border: 1px solid red;
    width: 140px
  }

  .pronotic {
    visibility: visible;
  }

  .reotp {
    border: none;
    background-color: white;
    cursor: pointer;
  }
</style>


<body>
  <div class="container height-100 d-flex justify-content-center align-items-center">
    <div class="position-relative">
      <div class="card p-2 text-center">
        <h6>Please enter the one time password <br> to verify your account</h6>
        <div>
          <span>A code has been sent to</span> <br>
          <?php echo "$email" ?>
        </div>
        <form action="" method="POST">
          <div id="otp" class="inputs d-flex flex-row justify-content-center mt-2">
            <input type="text" name="otppass" id="popotp" placeholder="Enter OTP">
          </div>
          <div class="mt-4">
            <button type="submit" id="otpsub" class="btn btn-danger px-4 validate">Submit</button>
          </div>
          <div class="contdown">
            <div class="btnGroup">
              <!-- <span class="Btn" id="verifiBtn"></span> -->
              <span class="timer"><span id="counter"></span></span>
            </div>
          </div>
          <!-- <div class="notic" id="notic">
          <span id="msg"></span>
        </div> -->
      </div>
      <div class="card-2">
        <div class="content d-flex justify-content-center align-items-center">
          <span>Didn't get the otp?</span>
          <button type="submit" name="resend" class="btn text-decoration-none ms-1">Resend</button>
          <!-- <button class=" btn text-decoration-none ms-1" name="resend">resend</button> -->
        </div>
      </div>
      </form>
    </div>

    <script>
      document.addEventListener("DOMContentLoaded", function (event) {
        function OTPInput() {
          const inputs = document.querySelectorAll('#otp > *[id]');
          for (let i = 0; i < inputs.length; i++) {
            inputs[i].addEventListener('keydown', function (event) {
              if (event.key === "Backspace") {
                inputs[i].value = '';
                if (i !== 0) inputs[i - 1].focus();
              }
              else {
                if (i === inputs.length - 1 && inputs[i].value !== '') {
                  return true;
                }
                else if (event.keyCode > 47 && event.keyCode < 58) {
                  inputs[i].value = event.key;
                  if (i !== inputs.length - 1) inputs[i + 1].focus();
                  event.preventDefault();
                }
                else if (event.keyCode > 64 && event.keyCode < 91) {
                  inputs[i].value = String.fromCharCode(event.keyCode);
                  if (i !== inputs.length - 1) inputs[i + 1].focus();
                  event.preventDefault();
                }
              }
            });
          }
        }
        OTPInput();
      });
    </script>
    <script>
      let x = "<?php echo "$inmsg" ?>";
      let promsg = document.getElementById("notic");
      console.log(x);
      if (x == 1) {
        console.log(x);
        promsg.classList.add("pronotic");
        document.getElementById("msg").innerHTML = "otp invalid";
      }
    </script>
    <script>
      function countdown() {
        var seconds = 59;
        function tick() {
          var counter = document.getElementById("counter");
          seconds--;
          counter.innerHTML =
            "0:" + (seconds < 10 ? "0" : "") + String(seconds);
          if (seconds > 0) {
            setTimeout(tick, 1000);
          }
          else {
            alert("faild");
            document.getElementById("counter").innerHTML = "time out";
          }
        }
        tick();
      }
      countdown();
    </script>
</body>

</html>