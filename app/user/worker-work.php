<?php
require('../../app/utils/connection.php');

if(!isset($_SESSION['username']))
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
    <title>worker profile</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../../public/css/general.css" />
    <link rel="stylesheet" href="../../public/css/user-history.css" />
    <link rel="stylesheet" href="../../public/css/user-profile.css" />

    <!-- GOOGLE FONTS -->
    <link
      href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>
    <?php include '../components/navbar.php' ?>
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
              <p class="details-right details-font">user name</p>
              <br />
            </div>
            <div class="left">
              <label for="" class="details-name details-font">Address :</label>
            </div>
            <div>
              <p class="details-right details-font">72,gurunagar soc..,surat</p>
            </div>
            <div class="left">
              <label class="details-name details-font">Phone No :</label>
            </div>
            <div>
              <p class="details-right details-font">8320759436</p>
              <br />
            </div>
          </div>
        </div>
      </aside>

      <div class="user-history">
        <header class="header-history flex">
          <a href="../worker/worker-work.php">work</a>
          <a href="../worker/worker-profile.php">history</a>
        </header>
        <section>
          <div class="div-table">
            <table>
              <tbody>
                <tr>
                  <th>id</th>
                  <th>client name</th>
                  <th>address</th>
                  <th>date from</th>
                  <th>date to</th>
                </tr>
                <tr>
                  <td>1</td>
                  <td>meet</td>
                  <td>72,gurunagar soc..,surat</td>
                  <td>12/12/2002</td>
                  <td>12/12/2002</td>
                </tr>
                <tr>
                  <td>1</td>
                  <td>meet</td>
                  <td>72,gurunagar soc..,surat</td>
                  <td>12/12/2002</td>
                  <td>12/12/2002</td>
                </tr>
                <tr>
                  <td>1</td>
                  <td>meet</td>
                  <td>72,gurunagar soc..,surat</td>
                  <td>12/12/2002</td>
                  <td>12/12/2002</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>
    </main>
    <?php include '../components/footer.php' ?>
  </body>
</html>