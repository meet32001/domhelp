<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>footer</title>

    <!-- CSS -->
    <link rel="stylesheet" href="public/css/footer.css">
</head>
<body>
<footer>
        <div class="footer-main grid grid--3--cols">
          <div class="flex flex-col-dir footer-con footer-about-us">
            <div>
              <h3>about us</h3>
            </div>
            <div>
              <p>
                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Harum
                possimus numquam voluptates quas sit reiciendis perferendis amet
                sunt est fugit magni totam, labore commodi. Nihil!
              </p>
            </div>
          </div>
          <div class="flex flex-col-dir footer-con">
            <div>
              <h3>stay connected</h3>
            </div>
            <div class="footer-container-btn">
              <p>subscribe for updates</p>
              <input
                class="footer-email"
                type="email"
                required
                placeholder="Enter your email here.."
              />
              <button class="footer-email-btn">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="h-6 w-6"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M14 5l7 7m0 0l-7 7m7-7H3"
                  />
                </svg>
              </button>
              <p>follow us</p>
              <a href="#"
                ><img
                  src="../../public/images/icons/icons8-facebook-f-24.svg"
                  alt="facebook"
                  class="footer-icons"
              /></a>
              <a href="#">
                <img
                  src="../../public/images/icons/icons8-twitter-24.svg"
                  alt="google"
                  class="footer-icons"
                />
              </a>
              <a href="#">
                <img
                  src="../../public/images/icons/icons8-google-24.svg"
                  alt="twitter"
                  class="footer-icons"
                />
              </a>
            </div>
          </div>
          <div class="flex flex-col-dir footer-con footer-nav">
            <div>
              <h3>navigation</h3>
            </div>
            <div class="footer-links flex flex-col-dir">
              <a href="#test">customer reviews</a>
              <a href="#pricing">pricing</a>
              <a href="#">privacy policy</a>
            </div>
          </div>
        </div>
      </footer>
</body>
</html>