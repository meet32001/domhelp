<?php
require('app/utils/connection.php');

if (!isset($_SESSION['admin'])) {
  header('location:app/auth/login.php');
}

$image_id = $_SESSION['image_id'];

$query = mysqli_query($con, "select * from services");
$service_id = mysqli_real_escape_string($con, $_POST['service']);

if (isset($_POST['submit'])) {
  if (
    !empty($_POST['name']) &&
    !empty($_POST['address']) &&
    !empty($_POST['bio']) &&
    !empty($_POST['pnum']) &&
    !empty($_POST['exp']) &&
    isset($_POST['gender']) &&
    isset($_POST['service'])
  ) {
    if (!preg_match("/^[a-zA-z ]*$/", $_POST['name'])) {
      $nameflag = 0;
    } else {
      $nameflag = 1;
      $name = $_POST['name'];
    }

    if (!preg_match("/^[0-9]*$/", $_POST['pnum'])) {
      $pnumflag = 0;
    } else {
      $mobileno = strlen($_POST["pnum"]);
      if ($mobileno == 10) {
        $pnumflag = 1;
        $pnum = $_POST["pnum"];
      } else {
        $pnumflag = 0;
      }
    }

    $gender = ($_POST['gender'] == 'male') ? 'male' : 'female';
    $address = $_POST['address'];
    $exp = $_POST['exp'];
    $bio = $_POST['bio'];

    if ($nameflag == 1 && $pnumflag == 1) {
      $run = mysqli_query(
        $con,
        "INSERT INTO `Worker`(`Name`, `Experience`, `Gender`, `Address`, `Phonenumber`, `Service_id`, `Bio`,`image_id`) 
         VALUES ('$name','$exp','$gender','$address','$pnum','$service_id','$bio','$image_id')"
      );

      if ($run) {
        echo "<script>alert('Inserted')</script>";
        header('location:app/user/worker.php');
      } else {
        echo "<script>alert('Insertion failed')</script>";
      }
    } else {
      echo "<script>alert('please enter valid information')</script>";
    }
  } else {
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
    <title>Update worker</title>

    <!--matiriyal icon-->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    />

    <!--css style-->
    <link rel="stylesheet" href="public/css/general.css">
    <link rel="stylesheet" href="public/css/admin-manage-worker.css">
    <link rel="stylesheet" href="public/css/dashbord.css" />
  </head>
  <style>
  </style>
  <body>
    <div class="container">            
    <?php require('app/components/aside.php'); ?>
      <main>
      <h1>manage worker</h1>
      <section>
        
        <div class="reg-info ">
        <form action="app/admin/admin-update-worker.php" method="post" class="form-reg grid grid--2--cols">
                <h1 class="h1-reg grid-full-col">
                        register
                </h1>
                <p class="label-reg main-label-reg grid-full-col">
                        <span>Welcome ! </span>please register to enjoy our services.
                </p>

                <div class="image">
                  <a href="app/utils/image.php">Upload image</a>
                </div>
                <?php
                    $imagename = mysqli_query($con, "SELECT `image` FROM `images` WHERE `image_id`=$image_id");
                    $img = mysqli_fetch_array($imagename);
                    $finalimage = $img['image'];
                    echo "<img src='public/images/$finalimage' style='width:200px;height:200px;'>";
                  ?>
                <div>
                    <label for="" class="label-reg">Name</label>
                    <input name="name" type="text"  class="text-input" placeholder="Enter worker's name">
                </div>
                <div class="grid-full-col" >
                    <label for="" class="label-reg">Address</label>
                    <textarea class="text-input" name="address" placeholder="Enter worker's address" cols="8" rows="4"></textarea>
                </div>
                <div>
                    <label for="" class="label-reg">Phone No</label>
                    <input type="tel" class="text-input"  placeholder="9429476498" name="pnum" pattern="[0-9]{10}" maxlength="10" >
                </div>
                <div class="input-radio">
                    <label for="" class="label-reg">gender</label><br>
                    <div class="flex">
                    <input type="radio" name="gender" value="male">
                    <label for="">Male</label>
                    <input type="radio" name="gender" value="female">
                    <label for="">Female</label>
                    </div>
                </div>
                <div>
                    <label for="" class="label-reg">Experience</label>
                    <input name="exp" type="text"  placeholder="Enter worker's experience" class="text-input">
                </div>
               
                <div class="grid-full-col input-radio">
                  <label for="" class="label-reg">Service</label>
                    <select class="ser" name="service">
                      <?php while($row=mysqli_fetch_assoc($query)){?>
                      <option value="<?php echo $row["Service_id"];?>">
                        <?php echo $row["Name"];?>
                      </option>
                      <?php } ?>
                    </select>
                </div>
                <div class="grid-full-col" >
                    <label for="" class="label-reg">Bio</label>
                    <textarea class="text-input" name="bio" placeholder="Enter worker's bio" cols="8" rows="3"></textarea>
                </div>
                <div class="grid-full-col">
                  <div class="grid-full-col">
                    <button type="submit" name="submit" class="big--btn reg-btn">submit</button>
                  </div>
                </div>
            </form>
        </div>
      </section>
    </main>
  </body>
</html>