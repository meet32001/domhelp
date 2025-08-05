<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Bootstrap -->

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.5/dist/umd/popper.min.js"
    integrity="sha384-Xe+8cL9oJa6tN/veChSP7q+mnSPaj5Bcu9mPX5F5xIGE0DVittaqT5lorf0EI7Vk"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.min.js"
    integrity="sha384-kjU+l4N0Yf4ZOJErLsIcvOU2qSb74wXpOhqTvwVx3OElZRweTnQ6d31fXEoRD1Jy"
    crossorigin="anonymous"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous" />

  <!--css-->
  <link rel="stylesheet" href="public/css/general.css" />
  <link rel="stylesheet" type="text/css" href="public/css/style.css" />
  <link rel="stylesheet" href="public/css/queries.css">

  <!-- GOOGLE FONTS -->

  <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- font awesome -->
  <script src="https://kit.fontawesome.com/5913d667b8.js" crossorigin="anonymous"></script>
  <script src="https://unpkg.com/phosphor-icons"></script>

  <!-- infile css for overriding bootsrap -->

  <title>worker</title>
</head>

<style>
  #pricing {
    padding: 100px;
    text-align: center;
  }

  .price-main-h {
    font-size: 4.4rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #7d4300;
  }

  .price-sub-h {
    font-size: 2rem;
    font-weight: 500;
    text-transform: capitalize;
    color: #fb8500;
  }

  .card-title {
    font-size: 2.4rem;
    text-transform: uppercase;
    font-weight: 500;
  }

  .price-amount {
    margin-bottom: 2.4rem;
  }

  .card-text {
    font-size: 1.4rem;
  }

  .card-title-gap {
    gap: 0.5rem;
  }

  .price-card {
    padding: 1.6rem;
    border: 1px solid #7d4300;
  }

  .price-btn {
    padding: 0.8rem 2.4rem;
    width: 100%;
  }

  .pricing_row_col {
    padding: 2rem;
  }

  .price-ul {
    list-style: none;
    /* align-items:start; */
    gap: 1rem;
    margin-bottom: 1.4rem;
  }
</style>

<body>
  <?php include 'app/components/navbar.php' ?>

  <div class="container_">
    <section class="grid grid--2--cols main--section">
      <div class="flex flex-col-dir main--text">
        <h1 class="main-heading">
          hire the best <br /><span>domestic helper</span> <br />and relax!
        </h1>
        <p class="main-brief">
          Domestic help offers the services of professionally trained helpers
          for your households.
        </p>
        <div class="btn-gap flex">
          <a href="app/auth/login.php"><button class="big--btn--primary big--btn" type="button">
              book now
            </button></a>
          <a href="#howitworks"><button class="big--btn" type="button">learn more</button></a>
        </div>
      </div>
      <div class="main--img">
        <img class="main-worker" src="public/images/worker__1_-removebg-preview.png" alt="worker" />
      </div>
    </section>
    <section class="grid grid--2--cols total-num">
      <div class="total-icon flex">
        <div>
          <svg xmlns="http://www.w3.org/2000/svg" class="icons icon-loyal" viewBox="0 0 20 20" fill="currentColor">
            <path
              d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
          </svg>
        </div>
        <p><span> 10000+</span> customers</p>
      </div>

      <div class="total-something flex">
        <div>
          <svg xmlns="http://www.w3.org/2000/svg" class="icons icon-loyal" viewBox="0 0 20 20" fill="currentColor">
            <path
              d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
          </svg>
        </div>

        <p><span> 300+</span> workers</p>
      </div>
    </section>

    <!-- pricing-section -->
    <!-- Pricing -->

    <section id="pricing">
      <p class="price-main-h">A Plan for Every Customers Needs</p>
      <p class="price-sub-h">
        Simple and affordable price plans for your house.
      </p>

      <div class="row">
        <div class="pricing_row_col col-lg-4 col-md-6 col-12">
          <div class="price-card card">
            <div class="card-body">
              <div class="flex flex-col-dir card-title-gap">
                <h3 class="card-title">basic</h3>
                <h2 class="price-amount">$10 / mon</h2>
              </div>
              <ul class="price-ul flex flex-col-dir">
                <li>
                  <p class="card-text">5 Matches Per Day</p>
                </li>
                <li>
                  <p class="card-text">10 Messages Per Day</p>
                </li>
                <li>
                  <p class="card-text">Unlimited App Usage</p>
                </li>
              </ul>
              <button type="button" name="button" class="big--btn price-btn">Sign Up</button>
            </div>
          </div>
        </div>

        <div class="pricing_row_col col-lg-4 col-md-6 col-12">
          <div class="price-card card">
            <div class="card-body">
              <div class="flex flex-col-dir card-title-gap">
                <h3 class="card-title">advance</h3>
                <h2 class="price-amount">$49 / mo</h2>
              </div>
              <ul class="price-ul flex flex-col-dir">
                <li>
                  <p class="card-text">5 Matches Per Day</p>
                </li>
                <li>
                  <p class="card-text">10 Messages Per Day</p>
                </li>
                <li>
                  <p class="card-text">Unlimited App Usage</p>
                </li>
              </ul>
              <button type="button" name="button" class="big--btn price-btn">Sign Up</button>
            </div>
          </div>
        </div>

        <div class="pricing_row_col col-lg-4 col-12">
          <div class="price-card card">
            <div class="card-body">
              <div class="flex flex-col-dir card-title-gap">
                <h3 class="card-title">premium</h3>
                <h2 class="price-amount">$99 / mo</h2>
              </div>
              <ul class="price-ul flex flex-col-dir">
                <li>
                  <p class="card-text">5 Matches Per Day</p>
                </li>
                <li>
                  <p class="card-text">10 Messages Per Day</p>
                </li>
                <li>
                  <p class="card-text">Unlimited App Usage</p>
                </li>
              </ul>
              <button type="button" name="button" class="big--btn price-btn">Sign Up</button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section-services" id="services">
      <p class="services-heading">Services</p>
      <div class="div-services grid grid--3--cols">
        <figure class="services">
          <img src="public/images/cook.jpg" alt="Chair" />
          <div class="service-name flex">
            <span>cook</span>
            <a href="app/user/booking.php" class="big--btn service-btn">BOOK</a>
          </div>
        </figure>

        <figure class="services">
          <img src="public/images/maid.jpg" alt="Chair" />
          <div class="service-name flex">
            <span>maid</span>
            <a href="app/user/booking.php" class="big--btn service-btn">BOOK</a>
          </div>
        </figure>

        <figure class="services">
          <img src="public/images/homemaking.png" alt="Chair" />
          <div class="service-name flex">
            <span>elder care</span>
            <a href="app/user/booking.php" class="big--btn service-btn">BOOK</a>
          </div>
        </figure>
      </div>
    </section>


    <!-- ************** -->
    <section id="howitworks">
      <!--HOW IT WORKS-->
      <div class="steps-container flex flex-col-dir">
        <div class="steps-heading">
          <p>how it works ?</p>
        </div>
        <div class="steps-cards flex">
          <div class="grid grid--3--rows steps step-1">
            <h1 class="step-heading-primary">1</h1>
            <h2 class="step-heading-secondary">booking</h2>
            <p class="step-brif">
              Lorem ipsum dolor sit, amet consectetur adipisicing elit.
              Voluptas et porro atque qui asperiores perferendis!
            </p>
          </div>
          <div class="grid grid--3--rows steps step-2">
            <h1 class="step-heading-primary">2</h1>
            <h2 class="step-heading-secondary">cleaning</h2>
            <p class="step-brif">
              Lorem ipsum dolor sit, amet consectetur adipisicing elit.
              Voluptas et porro atque qui asperiores perferendis!
            </p>
          </div>
          <div class="grid grid--3--rows steps step-3">
            <h1 class="step-heading-primary">3</h1>
            <h2 class="step-heading-secondary">confirmation</h2>
            <p class="step-brif">
              Lorem ipsum dolor sit, amet consectetur adipisicing elit.
              Voluptas et porro atque qui asperiores perferendis!
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- bootstrap for testimonials -->
    <section class="testimonials" id="test">
      <div class="testimonials-center flex flex-col-dir">
        <div class="testimonials-heading">
          <p>what our clients say</p>
        </div>
        <div class="quote">
          <p><i class="ph-quotes-fill"></i></p>
        </div>
      </div>
      <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="comments">
              <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi
                error voluptatem nulla necessitatibus voluptates soluta optio
                repellendus vero illum. Doloremque.
              </p>
              <p class="comments comment-author">Meet</p>
            </div>
          </div>
          <div class="carousel-item">
            <div class="comments">
              <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi
                error voluptatem nulla necessitatibus voluptates soluta optio
                repellendus vero illum. Doloremque.
              </p>
              <p class="comments comment-author">Neel</p>
            </div>
          </div>
          <div class="carousel-item">
            <div class="comments">
              <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi
                error voluptatem nulla necessitatibus voluptates soluta optio
                repellendus vero illum. Doloremque.
              </p>
              <p class="comments comment-author">Honey</p>
            </div>
          </div>
          <div class="carousel-item">
            <div class="comments">
              <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi
                error voluptatem nulla necessitatibus voluptates soluta optio
                repellendus vero illum. Doloremque.
              </p>
              <p class="comments comment-author">Richa</p>
            </div>
          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <div>
      <hr class="horizontal-rule" />
    </div>

    <section>
      <div class="hire-section flex flex-col-dir">
        <div>
          <p class="hire-p">hire the right worker for your home</p>
        </div>
        <div>
          <a href="app/auth/login.php" class="big--btn">book now</a>
          <a href="#howitworks" class="big--btn">learn more</a>
        </div>
      </div>
    </section>
  </div>
  <!--container-->
  <?php include 'app/components/footer.php' ?>
</body>

</html>