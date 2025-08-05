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
    .main_height{
      overflow:hidden;
      height:100vh;
    }

    .user-history{
      overflow: scroll;
      padding: 2.5rem;
    }

    th{
      font-size:1.8rem;
      font-weight:bold;
    }

    td{
      font-size:1.5rem;
    }
  </style>

  <body>
    <?php include '../components/login-navbar.php' ?>
    <main class="grid grid--2--cols main_height">
      <aside>
        <div class="user-details">
          <h1 class="h1-heading">profile</h1>
          <div class="div-user-img">
            <img src="../../public/login.jpg" alt="user profile image" />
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
          <div class="div-table">
          <?php require('../utils/pagination.php')?>
          <table class="table table-bordered table-hover small" id="myTable">
                <thead>
                  <tr>
                  <th>Booking Date-Time</th>
                  <th>Service Date-Time</th>
                  <th>Booking Address</th>
                  <th>Service</th>
                  <th>Worker Name</th>
                  <th>Experience</th>
                  <th>Gender</th>
                  <th>Bio</th>
                  <th>Image</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    $query1 = "SELECT * FROM customerordermaster where Cus_id='$id'";
                    $res = mysqli_query($con,$query1);
                    while($row=mysqli_fetch_assoc($res)):
                  ?>
                  <tr>
                    <td><?php echo $row['Booking_datetime'] ?></td>
                    <td><?php echo $row['Service_datetime'] ?></td>
                    <td><?php echo $row['Booking_address'] ?></td>
                    <td>
                        <?php 
                            $serviceid= $row['Service_id'];
                            $query3 = "SELECT Name FROM services where Service_id='$serviceid'";
                            $result2 = mysqli_query($con,$query3);
                            $fetch_name = mysqli_fetch_array($result2);
                            $service_name = $fetch_name['Name'];
                            echo $service_name;
                        ?>
                    </td>
                    <td>
                        <?php 
                            $workerid= $row['Worker_id'];
                            $query4 = "SELECT * FROM Worker where Worker_id='$workerid'";
                            $result3= mysqli_query($con,$query4);
                            $fetch_wname = mysqli_fetch_array($result3);
                            $worker_name = $fetch_wname['Name'];
                            $worker_exp = $fetch_wname['Experience'];
                            $worker_gender = $fetch_wname['Gender'];
                            $worker_bio = $fetch_wname['Bio'];
                            $worker_iid = $fetch_wname['image_id'];
                            echo $worker_name;
                        ?>
                    </td>
                    <td><?php echo $worker_exp; ?> </td>
                    <td><?php echo $worker_gender; ?> </td>
                    <td><?php echo $worker_bio; ?> </td>
                    <td>
                      <?php 
                        $queryimage = "SELECT * FROM images where image_id='$worker_iid'";
                        $resimage = mysqli_query($con,$queryimage);
                        while($rowimage=mysqli_fetch_assoc($resimage)) {
                          $finalimage=$rowimage['image'];
                        }
                        echo "<img src = ../../public/project_photos/".$finalimage." style = 'width:100px;height:100px;border-radius:20px;'>";
                      ?> 
                    </td>
                  </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
          </div>
        </section>
      </div>
    </main>
    <?php include '../components/footer.php' ?>
  </body>
</html>