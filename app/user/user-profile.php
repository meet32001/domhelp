<?php
require('../../app/utils/connection.php');

if(!isset($_SESSION['username']))
{
    header('location:../../app/auth/login.php');
}

$username=$_SESSION['username'];
$query = mysqli_query($con, "select * from customer where Email='$username'");
$numrows = mysqli_num_rows($query);
       
while($row=mysqli_fetch_assoc($query))
{
  $id= $row['Cus_id'];
  $name= $row['Name'];
  $address= $row['Address'] ;
  $pnum= $row['Phonenumber'] ;
  $cityid= $row['City_id'] ;
}
$cityquery = mysqli_query($con, "select Name, City_id from city where City_id='$cityid'");

if(isset($_POST['update']))
{
  if (!empty($_POST['name']) && !empty($_POST['address']) && !empty($_POST['pnum']))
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

    if ($nameflag == 1 && $pnumflag == 1)
    {
      $sql="update customer set Name='". $_POST['name'] ."', Address='". $_POST['address'] ."',Phonenumber='". $_POST['pnum'] ."',City_id='". $_POST['city'] ."' where Cus_id='$id'";
      $query = mysqli_query($con,$sql);
      header('location:../user/user-profile.php');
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
    <title>user profile</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../../public/css/general.css" />
    <link rel="stylesheet" href="../../public/css/user-profile.css" />
    <link rel="stylesheet" href="../../public/css/register.css" />
    <link rel="stylesheet" href="../../public/css/queries.css">
    <link rel="stylesheet" href="../../public/css/queries-user-profile.css">

    <!-- GOOGLE FONTS -->
    <link
      href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <style>
    .changepassword
    {
      height:15px;
      margin-right: 5px;
    }
  </style>

  <body>
    <?php include '../components/login-navbar.php' ?>
    <main class="grid grid--2--cols">
      <aside>
        <div class="user-details">
          <h1 class="h1-heading">profile</h1>
          <div class="div-user-img">
            <img src="../../public/chair-3.jpg" alt="user profile image" />
          </div>
          
          <div class="div-details">
            <div class="left">
              <label for="" class="details-name details-font">Name :</label>
            </div>
            <div>
              <p class="details-right details-font"><?php echo $name;?></p>
              <br />
            </div>
            <div class="left">
              <label for="" class="details-name details-font">Address :</label>
            </div>
            <div>
              <p class="details-right details-font"><?php echo $address;?></p>
            </div>
            <div class="left">
              <label class="details-name details-font">Phone No :</label>
            </div>
            <div>
              <p class="details-right details-font"><?php echo $pnum;?></p>
              <br />
            </div>
            <a href="../auth/changepassword.php" class="changepassword">Change Password</a>
          </div>
        </div>
      </aside>

      <div class="user-history">
        <header class="header-history flex">
          <a href="../user/user-history.php">History</a>
          <a href="../user/user-profile.php">Update</a>
        </header>
        <section>
          <div class="reg-info">
            <form action="../user/user-profile.php" method="post" class="form-reg grid grid--2--cols">
              <h1 class="h1-reg grid-full-col">update</h1>
              <p class="label-reg main-label-reg grid-full-col">
                <span>Update ! </span>please enter updated info.
              </p>
              <div>
                <label for="" class="label-reg">Name</label>
                <input
                  value="<?php echo $name;?>"
                  name="name"
                  type="text"
                  class="text-input"
                />
              </div>

              <div>
                <label class="label-reg">City</label>
                <select name="city">
                  <?php while($row=mysqli_fetch_assoc($cityquery)):?>
                  <option value="<?php echo $cityid;?>">
                    <?php echo $row["Name"];?>
                  </option>
                  <?php endwhile;?>
                </select>
              </div>

              <div class="grid-full-col">
                <label for="" class="label-reg">Address</label>
                <textarea
                  class="text-input"
                  name="address"
                  cols="8"
                  rows="4"
                ><?php echo $address;?></textarea>
              </div>
              <div>
                <label for="" class="label-reg">Phone No</label>
                <input
                  value="<?php echo $pnum;?>"
                  name="pnum"
                  type="tel"
                  class="text-input"
                  pattern="[0-9]{10}"
                  maxlength="10"
                />
              </div>
              <div class="grid-full-col">
                <button type="submit" name="update" class="big--btn reg-btn">Update</button>
              </div>
            </form>
          </div>
        </section>
      </div>
    </main>
    <?php include '../components/footer.php' ?>
  </body>
</html>