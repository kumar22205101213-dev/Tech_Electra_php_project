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

<style>
/* ====== REGISTRATION FORM ONLY – NOTHING ELSE WILL CHANGE ====== */
.reg-form-only .container {
    max-width: 450px;
    margin: 60px auto;
    padding: 35px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.1);
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.reg-form-only h3 {
    text-align: center;
    margin-bottom: 30px;
    color: #222;
    font-size: 28px;
    font-weight: 600;
}

.reg-form-only form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.reg-form-only input[type="text"],
.reg-form-only input[type="email"],
.reg-form-only input[type="password"] {
    padding: 14px 16px;
    font-size: 16px;
    border: 1px solid #ced4da;
    border-radius: 8px;
    outline: none;
    transition: all 0.3s;
}

.reg-form-only input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15);
}

.reg-form-only button {
    padding: 14px;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    background: #10375c;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
}

.reg-form-only button:hover {
    background: #0b5ed7;
}

/* Success & Error Messages */
.reg-form-only p[style*="green"],
.reg-form-only .error {
    margin: 12px 0 0;
    padding: 10px;
    border-radius: 6px;
    text-align: center;
    font-size: 14px;
}

.reg-form-only p[style*="green"] {
    background: #d1e7dd;
    color: #0f5132;
    border: 1px solid #badbcc;
}

.reg-form-only .error {
    background: #f8d7da;
    color: #842029;
    border: 1px solid #f5c2c7;
}

</style>



    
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
    <!-- navbar -->
    

<!-- Add this wrapper around your registration form -->



<div class="reg-form-only">
    <div class="container">
        <h3>Registration</h3>
        
@if(session('success'))
<p style="color:green;">{{ session('success') }}</p>
@endif

<form action="/register-store" method="POST">
@csrf

<input type="text" name="name" placeholder="Name">
@error('name')<p class="error">{{ $message }}</p>@enderror

<input type="text" name="username" placeholder="Username">
@error('username')<p class="error">{{ $message }}</p>@enderror

<input type="email" name="email" placeholder="Email">
@error('email')<p class="error">{{ $message }}</p>@enderror

<input type="password" name="password" placeholder="Password">
@error('password')<p class="error">{{ $message }}</p>@enderror

<input type="text" name="phone" placeholder="Phone Number">
@error('phone')<p class="error">{{ $message }}</p>@enderror

<button type="submit">Register</button>
</form>
    </div>
</div>






    
    <!-- newslater -->
    <div class="container" id="newslater" style="margin-top: 100px;">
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
              <strong>Email:</strong> techelectra@.com <br>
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






    <a href="#" class="arrow"><i><img src="./images/arrow.png" alt=""></i></a>













    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>