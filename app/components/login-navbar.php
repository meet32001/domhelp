<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>navbar</title>

    <!-- font awsome -->
    <script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>
    <!-- *** -->

    <!-- CSS -->
    <link rel="stylesheet" href="../../public/css/navbar.css">
    <link rel="stylesheet" href="../../public/css/queries.css">

    <!-- Load an icon library to show a hamburger menu (bars) on small screens -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
  <header class="main_header flex">
      <h1>DOMESTIC <span>HELP</span></h1>

      <nav class="header-links flex" id="myTopnav">
        <a href="user-profile.php">Profile</a>
        <a href="booking.php" target="_self">Services</a>
        <a href="logout.php" target="_self">Logout</a>
        <a href="javascript:void(0);" class="icon" onclick="myFunction()">
          <i class="fa fa-bars"></i>
        </a>
        <label for="" id="icon">
          <i class="fas fa-bars"></i>
        </label>
      </nav>
    </header>
    <script>
      function myFunction() {
        var x = document.getElementById("myTopnav");
        if (x.className === "header-links") {
          x.className += " responsive";
        } else {
          x.className = "header-links";
        }
      }
    </script>
</body>
</html>