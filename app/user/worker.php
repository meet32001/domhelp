<?php
require('../../app/utils/connection.php');

if(!isset($_SESSION['admin']))
{
    header('location:../../app/auth/login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Worker</title>

    <!--matiriyal icon-->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    />

    <!--css style-->
    <link rel="stylesheet" href="../../public/css/general.css">
    <link rel="stylesheet" href="../../public/css/admin-worker.css">
    <link rel="stylesheet" href="../../public/css/dashbord.css" />
    <?php require('../../app/utils/pagination.php')?>
  </head>
  <style>
div.scrollmenu {
  background-color: #333;
  overflow: auto;
  white-space: nowrap;
}

div.scrollmenu a {
  display: inline-block;
  color: white;
  text-align: center;
  padding: 14px;
  text-decoration: none;
}

div.scrollmenu a:hover {
  background-color: #777;
} 

.fom{
        max-width:85%;
        padding:1.5rem;
        height:72rem;
        overflow:scroll;
      }

#myTable_wrapper{
  overflow:scroll;
}

main{
  /* height:100vh; */
}
</style>
  <body>
    <div class="container">
    <?php require ('../components/aside.php');?>
      <main>
      <h1 class="h1-admin">worker</h1>
      <section>
        <div class="fom">
          <table class="table table-bordered table-hover small" id="myTable">
            <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Experience</th>
                <th>Gender</th>
                <th>Address</th>
                <th>Status</th>
                <th>Phone number</th>
                <th>Service</th>
                <th>Bio</th>
                <th>Image</th>
                <th>Update</th>
                <th>Delete</th>
              </tr>
              </thead>
              <tbody>
                <tr>
                  <?php 
                    $sql = "SELECT * FROM Worker";
                    $query = mysqli_query($con,$sql);
                    while($row = mysqli_fetch_assoc($query))
                    { 
                      $id= $row['Worker_id']; 
                  ?>
                  <td> <?php echo $row['Worker_id'] ?></td>
                  <td> <?php echo $row['Name'] ?></td>
                  <td> <?php echo $row['Experience'] ?></td>
                  <td> <?php echo $row['Gender'] ?></td>
                  <td> <?php echo $row['Address'] ?></td>
                  <td>
                     <?php
                        if($row['Status']==0)
                        {
                          echo '<p><a href="../../app/admin/status.php?id='.$row['Worker_id'].'&status=1">Active</a></p>';
                        }
                        else
                        {
                          echo '<p><a href="../../app/admin/status.php?id='.$row['Worker_id'].'&status=0">Deactive</a></p>';
                        }
                     ?>
                  </td>
                  <td> <?php echo $row['Phonenumber'] ?></td>
                  <td> <?php 
                          $sev_id= $row['Service_id'];
                          $sql = "SELECT Name FROM services where Service_id='$sev_id'";
                          $res = mysqli_query($con,$sql);
                          $result = mysqli_fetch_array($res);
                          $service_name = $result['Name'];
                          echo $service_name; 
                        ?>
                  </td>
                  <td><?php echo $row['Bio'] ?></td>
                  <td><?php echo $row['image_id'] ?></td>
                  <td><a href="../../app/admin/manage-worker.php?id=<?php echo $id;?>">Edit</a></td>
                  <td><a href="../../app/admin/admin-delete-worker.php?id=<?php echo $id; ?>">Delete</a></td>
                </tr>
                <?php } ?>
              </tbody>
          </table>
        </div>
      </section>
      </main>
  </body>
</html>