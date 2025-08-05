<?php
require('app/utils/connection.php');
if (!isset($_SESSION['admin'])) {
    header('location:app/auth/login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage users</title>

    <!--matiriyal icon-->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    />

    <!--css style-->
    <link rel="stylesheet" href="public/css/general.css">
    <link rel="stylesheet" href="public/css/admin-worker.css">
    <link rel="stylesheet" href="public/css/dashbord.css" />
    <?php require('app/utils/pagination.php')?>

    <style>
      .fom {
        width: 90%;
      }

      #myTable_wrapper {
        overflow: scroll;
      }
    </style>
  </head>
  <body>
    <div class="container">
    <?php require('app/components/aside.php'); ?>
      <main>
        <h1 class="h1-admin">worker</h1>
        <section>
          <div class="fom">
            <table class="dataTable no-footer" id="myTable">
              <thead>
                <tr>
                  <th>id</th>
                  <th>Name</th>
                  <th>Address</th>
                  <th>Email</th>
                  <th>Password</th>
                  <th>Phone number</th>
                  <th>City</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $sql = "SELECT * FROM customer";
                $res = mysqli_query($con, $sql);
                while ($row = mysqli_fetch_assoc($res)):
                  $id = $row['Cus_id'];
                ?>
                <tr>
                  <td><?php echo $row['Cus_id'] ?></td>
                  <td><?php echo $row['Name'] ?></td>
                  <td><?php echo $row['Address'] ?></td>
                  <td><?php echo $row['Email'] ?></td>
                  <td><?php echo $row['Password'] ?></td>
                  <td><?php echo $row['Phonenumber'] ?></td>
                  <td>
                    <?php 
                      $city_id = $row['City_id'];
                      $sql1 = "SELECT Name FROM city WHERE City_id='$city_id'";
                      $res1 = mysqli_query($con, $sql1);
                      $result = mysqli_fetch_array($res1);
                      $city_name = $result['Name'];
                      echo $city_name; 
                    ?>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </section>
      </main>
  </body>
</html>