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
    <title>dashbord</title>

    <!--matiriyal icon-->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    />

    <!--css style-->
    <link rel="stylesheet" href="../../public/css/general.css" />
    <link rel="stylesheet" href="../../public/css/dashbord.css" />

    <!-- GOOGLE FONTS -->
    <link
      href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <script src="../../public/js/jquery.js"></script>
  <script src="../../public/js/Chart.min.js"></script>
  <body>
    <div class="container">
      <?php require('../components/aside.php'); ?>
      <main>
        <h1 class="h1-admin">dashboard</h1>
        <section class="grid grid--4--cols">
          <div class="info-block">
            <h2>todays subscription</h2>
            <p>$7777</p>
          </div>
          <div class="info-block">
            <h2>unsubcribe</h2>
            <p>77</p>
          </div>
          <div class="info-block">
            <h2>todays </h2>
            <p>$7777</p>
          </div>
          <div class="info-block">
            <h2>todays subscription</h2>
            <p>$7777</p>
          </div>  
        </section>
      </main>
    </div>
  </body>

  <script>
      const menu = document.querySelector("#mobile-menu");
      const menuLinks = document.querySelector(".navbar__menu");
      const navLogo = document.querySelector("#navbar__logo");

      const mobileMenu = () => {
        menu.classList.toggle("is-active");
        menuLinks.classList.toggle("active");
      };

      menu.addEventListener("click", mobileMenu);

      const hideMobileMenu = () => {
        const menuBars = document.querySelector(".is-active");
        if (window.innerWidth <= 768 && menuBars) {
          menu.classList.toggle("is-active");
          menuLinks.classList.remove("active");
        }
      };

      menuLinks.addEventListener("click", hideMobileMenu);
      navLogo.addEventListener("click", hideMobileMenu);
  </script>
</html>