<?php
require ('app/utils/connection.php');

if(!isset($_SESSION['admin']))
{
    header('location:app/auth/login.php');
}

$chid=$_GET['id'];
//echo $chid;

$query = mysqli_query($con, "select * from services where Service_id='$chid'");

while($row=mysqli_fetch_assoc($query))
{
  $name= $row['Name'];
  $cost=$row['cost'];
}

if(isset($_POST['update']))
{
  if (!empty($_POST['name']) && !empty($_POST['cost']))
  {
    if (!preg_match ("/^[a-zA-z ]*$/",$_POST['name']))
    {
      $nameflag=0;
    }
    else
    {  
      $nameflag=1; 
      $name1=$_POST['name'];
    }   
    
    if (!preg_match ("/^[0-9]*$/",$_POST['cost']))
    {
      $costflag=0;
    }
    else
    {  
      $costflag=1; 
      $cost=$_POST['cost'];
    }  
    
    if ($nameflag == 1 && $costflag==1)
    {
      //echo "aa";
      $sql="UPDATE `services` SET `Name`='$name1',`cost`='$cost' where Service_id='$chid'";
      $query = mysqli_query($con,$sql);
      header('location:app/admin/manage-category.php');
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
    <title>Manage Service</title>

    <!--matiriyal icon-->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    />

    <!--css style-->
    <link rel="stylesheet" href="public/css/general.css">
    <link rel="stylesheet" href="public/css/admin-worker.css">
    <link rel="stylesheet" href="public/css/dashbord.css" />

    <style>
      label,.label-reg{
        font-size:1.8rem;
      }
      span{
        color:#ff9720;
        
      }
      .main-label-reg{
        margin-bottom:2.4rem;
        text-transform: uppercase;
        font-weight:600;
      }

      .form-format{
        display:flex;
        gap:1.2rem;
      }

      .reg-btn,input{
        width:100%;
      }

      .category-grid{
        grid-template-columns:30% 70%;
      }

      .fom{
        padding-right:10rem;
      }
      .addservicestext
      {
        font-size:15px;
        margin-top:15px;
        margin-bottom:15px;
      }
    </style>
  </head>

  <body>
    <div class="container">
     <?php require ('app/components/aside.php');?>
      <main>
        <h1 class="h1-admin">Manage Services</h1>
        <div class="reg-info ">
          <p class="label-reg main-label-reg grid-full-col">
            <span>Welcome! </span>please update services to enjoy our services.
          </p>
          <div class="category-grid grid">
            <form action="" method="post" class="form-reg">
                <div class="form-format">
                    <label for="" class="label-reg">Name</label>
                    <input name="name" type="text" value="<?php echo $name;?>" class="text-input">
                </div>
                <div class="form-format">
                    <label for="" class="label-reg">Cost</label>
                    <input name="cost" type="text" value="<?php echo $cost;?>" class="text-input">
                </div>
                <div class="grid-full-col">
                  <div class="grid-full-col">
                    <button type="submit" name="update" class="big--btn reg-btn">Update</button>
                  </div>
                  <div class="addservicestext">
                    <span>Want to add new services?</span><br>
                    <a href="app/admin/add-service.php">click here</a>
                  </div>
                </div>
            </form>
            
            <div class="fom"> 
            <?php require('app/utils/pagination.php')?>
              <table class="table table-bordered table-hover small" id="myTable">
                <thead>
                  <tr>
                  <th>Id</th>
                  <th>Name</th>
                  <th>Cost</th>
                  <th>Update</th>
                  <th>Delete</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    $sql = "SELECT * FROM services";
                    $res = mysqli_query($con,$sql);
                    while($row=mysqli_fetch_assoc($res)):
                      $serid=$row['Service_id'];
                  ?>
                  <tr>
                    <td><?php echo $row['Service_id'] ?></td>
                    <td><?php echo $row['Name'] ?></td>
                    <td><?php echo $row['cost'] ?></td>
                    <td><a name="edit" href="app/admin/manage-category.php?id=<?php echo $serid; ?>">Edit</a></td>
                    <td><a href="app/admin/category-delete.php?id=<?php echo $serid; ?>">Delete</a></td>
                  </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>