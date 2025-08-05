<?php
require ('../utils/connection.php');

if(!isset($_SESSION['admin']))
{
    header('location:login.php');
}

$serquery = mysqli_query($con, "select * from services");

$id=$_GET['id'];
//echo $id;

$query = mysqli_query($con, "select * from Worker where Worker_id='$id'");
$numrows = mysqli_num_rows($query);
       
while($row=mysqli_fetch_assoc($query))
{
  $name= $row['Name'];
  $serviceid= $row['Service_id'] ;
  $exp= $row['Experience'] ;
  $gender= $row['Gender'];
  $status= $row['Status'] ;
  $address= $row['Address'] ;
  $pnum= $row['Phonenumber'] ;
  $bio= $row['Bio'] ;
  $image_id= $row['image_id'];
}

$sersql=mysqli_query($con,"select Name from services where Service_id='$serviceid'");
$result = mysqli_fetch_array($sersql);                    
$servicename = $result['Name'];

if(isset($_POST['update']))
  {
    $AA=$_GET['id'];
    echo $AA;
    //echo "aa";
    if (!empty($_POST['name']) && !empty($_POST['address']) && !empty($_POST['bio']) && !empty($_POST['pnum'])&& !empty($_POST['exp']) && isset($_POST['gender']) && isset($_POST['service']))
    {
      if (!preg_match ("/^[a-zA-z ]*$/",$_POST['name']))
      {
        $nameflag=0;
      }
      else
      {  
        $nameflag=1; 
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

      if ($_POST['gender']=='male')
      {
        $upgender='male';
      }
      else
      {  
        $upgender='female';
      }  

    if ($nameflag == 1 && $pnumflag == 1)
    {
      $sql="UPDATE `Worker` SET `Name`='". $_POST['name'] ."',`Experience`='". $_POST['exp'] ."',`Gender`='$upgender',`Address`='". $_POST['address'] ."',`Phonenumber`='". $_POST['pnum'] ."',`Bio`='".$_POST['bio']."',`image_id`='$image_id' where Worker_id='$AA'";
      $query = mysqli_query($con,$sql); 
      header('location:worker.php');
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
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>dashbord</title>

    <!--matiriyal icon-->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    />

    <!--css style-->
    <link rel="stylesheet" href="../../public/css/general.css">
    <link rel="stylesheet" href="../../public/css/admin-manage-worker.css">
    <link rel="stylesheet" href="../../public/css/dashbord.css" />
  </head>
  <style>
    .ser
    {
      margin-left:5px;
    }
    .image
    {
      font-size:18px;
    }
    .image-text
    {
      margin-right:5px;
      margin-top:5px;
      margin-bottom:5px;
      font-size:16px;
    }
    .image-text-update
    {
      margin-right:5px;
      margin-top:5px;
      margin-bottom:5px;
      font-size:16px;
      background-color:#EFFBFB;
    }
    .input-radio
    {
      font-size:15px;
    }
  </style>
  <body>
    <div class="container">
    <?php require ('../components/aside.php');?>
      <main>
      <h1>manage worker</h1>
      <section>
       
        <div class="reg-info ">
            <form action="" method="post" class="form-reg grid grid--2--cols">
                <h1 class="h1-reg grid-full-col">
                        register
                </h1>
                <p class="label-reg main-label-reg grid-full-col">
                        <span>Welcome ! </span>please register to enjoy our services.
                </p>
                <div>
                    <label for="" class="label-reg">Name</label>
                    <input name="name" type="text"  value="<?php echo $name;?>" class="text-input">
                </div>
                <div class="grid-full-col" >
                    <label for="" class="label-reg">Address</label>
                    <textarea class="text-input" name="address" cols="8" rows="4"><?php echo $address;?></textarea>
                </div>
                <div>
                    <label for="" class="label-reg">Phone No</label>
                    <input type="tel" class="text-input"  name="pnum" value="<?php echo $pnum;?>" pattern="[0-9]{10}" maxlength="10" >
                </div>
                <div class="input-radio">
                    <label for="" class="label-reg">Gender</label><br>
                    <div class="flex">
                    <input type="radio" name="gender" <?php if($gender == 'Male' || $gender == 'male') {echo "checked";}?> value="male">
                    <label for="">Male</label>
                    <input type="radio" name="gender" <?php if($gender == 'Female' || $gender == 'female'){echo "checked";} ?> value="female">
                    <label for="">Female</label>
                    </div>
                </div>
                <div>
                    <label for="" class="label-reg">Experience</label>
                    <input name="exp" type="text"  value="<?php echo $exp;?>" class="text-input">
                </div>
                
                <div class="grid-full-col input-radio">
                  <label for="" class="label-reg">Service</label>
                    <select class="ser" name="service">
                      <option value=""> <?php  echo $servicename;?> </option>
                    </select>
                </div>
                <div class="grid-full-col" >
                    <label for="" class="label-reg">Bio</label>
                    <textarea class="text-input" name="bio" cols="8" rows="3"><?php echo $bio;?></textarea>
                </div>
                <div class="grid-full-col">
                  <div class="grid-full-col">
                    <button type="submit" name="update" class="big--btn reg-btn">Update</button>
                  </div>
                <span>Want to register worker?</span><br><a href="admin-update-worker.php">click here</a> <!-- stays the same because it links to same directory -->
                </div>
            </form>
        </div>
      </section>
    </main>
  </body>
</html>
