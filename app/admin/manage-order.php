<?php
require ('app/utils/connection.php');

if(!isset($_SESSION['admin']))
{
    header('location:app/auth/login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Orders</title>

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
      .addservicestext {
        font-size:15px;
        margin-top:15px;
        margin-bottom:15px;
      }
    </style>
  </head>

  <body>
    <div class="container">
     <?php require ('app/components/aside.php'); ?>
      <main>
        <h1 class="h1-admin">Orders</h1>
        <div class="reg-info ">
          <p class="label-reg main-label-reg grid-full-col">
            <span>Welcome! </span>view orders of our services.
          </p>

          <div class="fom"> 
            <?php require('app/components/pagination.php'); ?>
            <table class="table table-bordered table-hover small" id="myTable">
              <thead>
                <tr>
                  <th>Id</th>
                  <th>Booking Date-Time</th>
                  <th>Service Date</th>
                  <th>Booking Address</th>
                  <th>Customer</th>
                  <th>Service</th>
                  <th>Worker Id</th>
                  <th>Worker Name</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  $query1 = "SELECT * FROM customerordermaster";
                  $res = mysqli_query($con, $query1);
                  while ($row = mysqli_fetch_assoc($res)):
                ?>
                <tr>
                  <td><?php echo $row['Order_id'] ?></td>
                  <td><?php echo $row['Booking_datetime'] ?></td>
                  <td><?php echo $row['Service_datetime'] ?></td>
                  <td><?php echo $row['Booking_address'] ?></td>
                  <td>
                    <?php 
                      $cusid = $row['Cus_id'];
                      $query2 = "SELECT Email FROM customer WHERE Cus_id='$cusid'";
                      $result1 = mysqli_query($con, $query2);
                      $fetch_email = mysqli_fetch_array($result1);
                      echo $fetch_email['Email'];
                    ?>
                  </td>
                  <td>
                    <?php 
                      $serviceid = $row['Service_id'];
                      $query3 = "SELECT Name FROM services WHERE Service_id='$serviceid'";
                      $result2 = mysqli_query($con, $query3);
                      $fetch_name = mysqli_fetch_array($result2);
                      echo $fetch_name['Name'];
                    ?>
                  </td>
                  <td><?php echo $row['Worker_id']; ?></td>
                  <td>
                    <?php 
                      $workerid = $row['Worker_id'];
                      $query4 = "SELECT Name FROM Worker WHERE Worker_id='$workerid'";
                      $result3 = mysqli_query($con, $query4);
                      $fetch_wname = mysqli_fetch_array($result3);
                      echo $fetch_wname['Name'];
                    ?>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>