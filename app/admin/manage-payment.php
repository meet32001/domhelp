<?php
require ('../utils/connection.php');

if(!isset($_SESSION['admin']))
{
    header('location:login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Payment</title>

    <!--matiriyal icon-->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    />

    <!--css style-->
    <link rel="stylesheet" href="../../public/css/general.css">
    <link rel="stylesheet" href="../../public/css/admin-worker.css">
    <link rel="stylesheet" href="../../public/css/dashbord.css" />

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
     <?php require ('../components/aside.php'); ?>
      <main>
        <h1 class="h1-admin">Payment</h1>
        <div class="reg-info ">
          <p class="label-reg main-label-reg grid-full-col">
            <span>Welcome! </span>view payments and final orders of our services.
          </p>
            
            <div class="fom"> 
            <?php require('../components/pagination.php'); ?>
              <table class="table table-bordered table-hover small" id="myTable">
                <thead>
                  <tr>
                  <th>Id</th>
                  <th>Order Id</th>
                  <th>Amount</th>
                  <th>Payment description</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    $query1 = "SELECT * FROM customerfinalorder";
                    $res = mysqli_query($con,$query1);
                    while($row=mysqli_fetch_assoc($res)):
                  ?>
                  <tr>
                    <td><?php echo $row['Finalorder_id'] ?></td>
                    <td><?php echo $row['Order_id'] ?></td>
                    <td><?php echo $row['Amount'] ?></td>
                    <td><?php echo $row['Paymentdesc'] ?></td>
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
