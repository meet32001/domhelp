<?php
require('../../app/utils/connection.php');

if(!isset($_SESSION['username']))
{
    header('location:../../app/auth/login.php');
}

$query2 = mysqli_query($con, "select * from Worker where Status=0");
?>

<!DOCTYPE html>
<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="author" content="colorlib.com" />

    <!-- GOOGLE FONTS -->
    <link
      href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- CSS -->
    <link rel="stylesheet" href="../../public/css/general.css" />
    <link href="../../public/css/searching.css" rel="stylesheet" />
    <link href="../../public/css/searching-2.css" rel="stylesheet" />
    <?php require('../utils/pagination.php')?>
  </head>
  <style>
    .input-field {
      font-size: 25px;
    }
    figure {
      height: 100%;
      width: 100%;
    }
  </style>
  <body>
    <?php include '../components/login-navbar.php' ?>
    <div class="container">
      <div class="s003"></div>

      <section class="filter-area">
        <div class="filter-area-grid grid grid--3--cols">
          <?php 
            while($row2=mysqli_fetch_assoc($query2)):
              $wid=$row2['Worker_id'];
              $wname=$row2['Name'];
              $wexp=$row2['Experience'];
              $wgender=$row2['Gender'];
              $sid=$row2['Service_id'];
              $wbio=$row2['Bio']; 
              $iid=$row2['image_id']; 

              $query1 = mysqli_query($con, "select * from images where image_id='$iid'");
              while($row1=mysqli_fetch_assoc($query1)) {
                $image=$row1['image'];
              }

              $query3 = mysqli_query($con, "select * from services where Service_id='$sid'");
              while($row3=mysqli_fetch_assoc($query3)) {
                $sname=$row3['Name'];
                $scost=$row3['cost'];
              }
          ?>
          <figure class="fig-container flex flex-col-dir">
            <div class="profile flex">
              <img class="fig-img" src="../../public/project_photos/<?php echo $image; ?>" alt="profile img"/>
              <div>
                <p class="fig-name">Name: <?php echo $wname ?></p><br />
                <p class="fig-name">Experience: <?php echo $wexp ?></p><br />
                <p class="fig-name">Gender: <?php echo $wgender ?></p><br />
                <p>Service: <?php echo $sname ?></p><br />
                <p>Cost: <?php echo $scost ?></p>
              </div>
            </div>

            <div class="worker-info">
              <p>Bio: <?php echo $wbio ?></p>
            </div>
            <a class="big--btn hire-btn" href="../booking/booking-info.php?sid=<?php echo $sid;?>&wid=<?php echo $wid;?>">book</a>
          </figure>
          <?php endwhile;?>
        </div>
      </section>
    </div>
    <?php include '../components/footer.php' ?>
    <script src="../../public/js/extention/choices.js"></script>
    <script>
      const choices = new Choices("[data-trigger]", {
        searchEnabled: false,
        itemSelectText: "",
      });
    </script>
  </body>
</html>