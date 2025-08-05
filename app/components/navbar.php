<!DOCTYPE html>
<html lang="en">

<head>
  <base href="/domhelp/">
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>navbar</title>

  <script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>

  <link rel="stylesheet" href="public/css/navbar.css">
  <link rel="stylesheet" href="public/css/queries.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
  <header class="main_header flex">
    <h1>DOMESTIC <span>HELP</span></h1>

    <nav class="header-links flex" id="myTopnav">
      <a href="#">Home</a>
      <a href="#services" target="_self">Services</a>
      <a href="#pricing" target="_self">Pricing</a>
      <a href="app/auth/login.php" target="_self">Login / Sing Up</a>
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