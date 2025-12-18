<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electronic Shop</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <!-- bootstrap links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- bootstrap links -->
    <!-- fonts links -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather&display=swap" rel="stylesheet">
    <!-- fonts links -->
</head>
<body>

    <!-- top navbar -->
   <div class="top-navbar">
    <p>WELCOME TO OUR SHOP</p>
    <div class="icons">
        @if(session('user'))
            <a href="/logout"><img src="./images/register.png" alt="" width="18px">Logout</a>
        @else
            <a href="login"><img src="./images/register.png" alt="" width="18px">Login</a>
            <a href="register"><img src="./images/register.png" alt="" width="18px">Register</a>
        @endif
    </div>
</div>

  <!-- top navbar -->

  <!-- navbar -->
  <nav class="navbar navbar-expand-lg" id="navbar">
      <div class="container-fluid">
        <a class="navbar-brand" href="index" id="logo"><span id="span1">Tech</span>Electra</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span><img src="./images/menu.png" alt="" width="30px"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="index">Home</a>
            </li>
            <li class="nav-item">
              <!-- <a class="nav-link" href="#product-cards">Product</a> -->
              <a class="nav-link" href="./product">Product</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Category
              </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdown" style="background-color: #10375c;">
                <li><a class="dropdown-item" href="#">Samrt Phone</a></li>         
                <li><a class="dropdown-item" href="#">Cameras</a></li>
                <li><a class="dropdown-item" href="#">Samrt Watch</a></li>
                <li><a class="dropdown-item" href="#">Headphone</a></li>
                <li><a class="dropdown-item" href="#">Laptop</a></li>
                <li><a class="dropdown-item" href="#">PC Moniter</a></li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="about">About</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="contact">Contact</a>
            </li>
          </ul>
          <form class="d-flex" id="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>

    <div style="color: beige;height: 10px;width: 100vh;"></div>


    <header>
        <h1>Laptop</h1>
      
    </header>

    <section class="product">
        <div class="image-container">
             <img src="./images/laptop2.png" alt="">
        </div>
        <div class="specifications">
            <h2>Specifications</h2>
            <ul>
                <li><strong>Processor:</strong> Apple M3 Chip (8-core CPU, 10-core GPU)</li>
        <li><strong>Display:</strong> 14.2-inch Liquid Retina XDR (3024×1964), 120Hz ProMotion, 1,600 nits peak brightness</li>
        <li><strong>RAM:</strong> 16GB Unified Memory (configurable up to 24GB)</li>
        <li><strong>Storage:</strong> 512GB SSD (upgradable to 1TB / 2TB)</li>
        <li><strong>Battery Life:</strong> Up to 22 hours video playback / 15+ hours web browsing</li>
        <li><strong>Audio:</strong> Six-speaker sound system with force-cancelling woofers, Spatial Audio, Dolby Atmos</li>
        <li><strong>Keyboard:</strong> Backlit Magic Keyboard with Touch ID</li>
        <li><strong>Ports:</strong> 3× Thunderbolt 4 (USB-C), HDMI, SDXC card slot, 3.5mm headphone jack, MagSafe 3</li>
        <li><strong>Connectivity:</strong> Wi-Fi 6E, Bluetooth 5.3</li>
        <li><strong>Webcam:</strong> 1080p FaceTime HD camera</li>
        <li><strong>Operating System:</strong> macOS Sonoma (latest updates included)</li>
        <li><strong>Weight:</strong> 1.61 kg (ultra-portable)</li>
        <li><strong>Colors:</strong> Space Black / Silver</li>
            <button class="buy-button" ><a href="checkout">Buy Now</a></button>
        </div>
    </section>

<!-- newslater -->
<div class="container" id="newslater">
  <h3 class="text-center">Subscribe To The Tech Electra Shop For Latest upload.</h3>
  <div class="input text-center">
    <input type="text" placeholder="Enter Your Email..">
    <button id="subscribe">SUBSCRIBE</button>
  </div>
</div>
<!-- newslater -->


       <!-- footer -->
    <footer id="footer">
        <div class="footer-top">
          <div class="container">
            <div class="row">
  
              <div class="col-lg-3 col-md-6 footer-contact">
                <h3>Tech Electra</h3>
                <p>
                  Ashuliya <br>
                  Dhaka <br>
                  Bangladesh <br>
                </p>
                <strong>Phone:</strong> +000000000000000 <br>
                <strong>Email:</strong> electronicshop@.com <br>
              </div>
  
              <div class="col-lg-3 col-md-6 footer-links">
                <h4>Usefull Links</h4>
               <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Services</a></li>
                <li><a href="#">Terms of service</a></li>
                <li><a href="#">Privacy policey</a></li>
               </ul>
              </div>
  
  
  
             
  
              <div class="col-lg-3 col-md-6 footer-links">
                <h4>Our Services</h4>
  
               <ul>
                <li><a href="#">Computer</a></li>
                <li><a href="#">Laptop</a></li>
                <li><a href="#">Mobile</a></li>
                <li><a href="#">Monitor</a></li>
                <li><a href="#">Camera</a></li>
               </ul>
              </div>
  
              <div class="col-lg-3 col-md-6 footer-links">
                <h4>Our Social Networks</h4>
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quia, quibusdam.</p>
  
                <div class="socail-links mt-3">
                  <a href="#"><i class="fa-brands fa-twitter"></i></a>
                  <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                  <a href="#"><i class="fa-brands fa-instagram"></i></a>
                  <a href="#"><i class="fa-brands fa-skype"></i></a>
                  <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                </div>
              
              </div>
  
            </div>
          </div>
        </div>
        <hr>
        <div class="container py-4">
          <div class="copyright">
            &copy; Copyright <strong><span>Tech Electra</span></strong>. All Rights Reserved
          </div>
          <div class="credits">
            Designed by <a href="#">DIU Student</a>
          </div>
        </div>
      </footer>
      <!-- footer -->
</body>
</html>

