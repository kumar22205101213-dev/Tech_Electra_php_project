<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Tech Electra</title>

    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0d2b52;
            --light: #f0f7ff;
        }
        .checkout-area {
            max-width: 1000px;
            margin: 80px auto 50px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }
        .checkout-title {
            background: var(--primary);
            color: white;
            padding: 35px;
            text-align: center;
            font-size: 34px;
            font-weight: 700;
            margin: 0;
        }
        .checkout-body {
            padding: 50px;
        }
        .form-box {
            background: var(--light);
            border: 3px solid var(--primary);
            border-radius: 18px;
            padding: 40px 30px 30px;
            margin-bottom: 35px;
            position: relative;
        }
        .form-box h2 {
            background: var(--primary);
            color: white;
            padding: 12px 35px;
            border-radius: 14px;
            font-size: 19px;
            font-weight: 700;
            position: absolute;
            top: -22px;
            left: 25px;
            box-shadow: 0 6px 15px rgba(13,43,82,0.4);
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 15px;
            color: #1e293b;
        }
        input, select, textarea {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #c8d3e8;
            border-radius: 12px;
            font-size: 15px;
            transition: 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(13,43,82,0.1);
        }
        .radio-item {
            display: flex;
            align-items: center;
            gap: 16px;
            background: white;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 15px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: 0.3s;
        }
        .radio-item:hover {
            border-color: var(--primary);
            background: #f8fbff;
        }
        .radio-item input[type="radio"] {
            width: 22px;
            height: 22px;
            accent-color: var(--primary);
        }
        .payment-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }
        .payment-badges span {
            padding: 10px 22px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
        }
        .terms-check {
            text-align: center;
            margin: 40px 0;
            font-size: 15.5px;
        }
        .place-order-btn {
            width: 100%;
            padding: 22px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 21px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }
        .place-order-btn:hover {
            background: #091d3a;
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(13,43,82,0.4);
        }

        /* Alert Styles */
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 600;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 600;
            border: 1px solid #f5c6cb;
        }
        .validation-errors {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        .validation-errors ul {
            margin: 0;
            padding-left: 20px;
        }

        @media (max-width: 768px) {
            .grid-2 { grid-template-columns: 1fr; }
            .checkout-body { padding: 30px 20px; }
            .checkout-area { margin: 20px auto; }
        }
    </style>
</head>
<body>

    <!-- TOP NAVBAR -->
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


    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg" id="navbar">
      <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('index') }}" id="logo"><span id="span1">Tech</span>Electra</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span><img src="{{ asset('images/menu.png') }}" alt="" width="30px"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link active" href="{{ url('index') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ url('product') }}">Product</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Category</a>
              <ul class="dropdown-menu" style="background-color: #10375c;">
                <li><a class="dropdown-item" href="#">Smart Phone</a></li>
                <li><a class="dropdown-item" href="#">Cameras</a></li>
                <li><a class="dropdown-item" href="#">Smart Watch</a></li>
                <li><a class="dropdown-item" href="#">Headphone</a></li>
                <li><a class="dropdown-item" href="#">Laptop</a></li>
                <li><a class="dropdown-item" href="#">PC Monitor</a></li>
              </ul>
            </li>
            <li class="nav-item"><a class="nav-link" href="{{ url('about') }}">About</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ url('contact') }}">Contact</a></li>
          </ul>
          <form class="d-flex" id="search">
            <input class="form-control me-2" type="search" placeholder="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>

    <!-- CHECKOUT FORM -->
    <div class="checkout-area">
        <h1 class="checkout-title">Checkout</h1>
        <div class="checkout-body">

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Message (from try-catch) -->
            @if(session('error'))
                <div class="alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="validation-errors">
                    <strong>Sorry! Please correct the following information:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Start -->
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <!-- Customer Info -->
                <div class="form-box">
                    <h2>1. Customer Information</h2>
                    <div class="grid-2">
                        <div>
                            <label>First Name *</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="First Name" required>
                        </div>
                        <div>
                            <label>Last Name *</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Last Name" required>
                        </div>
                    </div>

                    <label>Phone Number *</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="01xxxxxxxxx" required>

                    <label>Email (Optional)</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="example@gmail.com">

                    <label>Full Address *</label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="House no, Road, Area, Village" required>

                    <div class="grid-2">
                        <div>
                            <label>Upazila / Thana *</label>
                            <input type="text" name="upazila_thana" value="{{ old('upazila_thana') }}" placeholder="Mirpur, Savar, Tongi..." required>
                        </div>
                        <div>
                            <label>District *</label>
                            <select name="district" required>
    <option value="">Select District</option>
    <option {{ old('district') == 'Bagerhat' ? 'selected' : '' }}>Bagerhat</option>
    <option {{ old('district') == 'Bandarban' ? 'selected' : '' }}>Bandarban</option>
    <option {{ old('district') == 'Barguna' ? 'selected' : '' }}>Barguna</option>
    <option {{ old('district') == 'Barishal' ? 'selected' : '' }}>Barishal</option>
    <option {{ old('district') == 'Bhola' ? 'selected' : '' }}>Bhola</option>
    <option {{ old('district') == 'Bogra' ? 'selected' : '' }}>Bogra</option>
    <option {{ old('district') == 'Brahmanbaria' ? 'selected' : '' }}>Brahmanbaria</option>
    <option {{ old('district') == 'Chandpur' ? 'selected' : '' }}>Chandpur</option>
    <option {{ old('district') == 'Chapainawabganj' ? 'selected' : '' }}>Chapainawabganj</option>
    <option {{ old('district') == 'Chattogram' ? 'selected' : '' }}>Chattogram</option>
    <option {{ old('district') == 'Chuadanga' ? 'selected' : '' }}>Chuadanga</option>
    <option {{ old('district') == "Cox's Bazar" ? 'selected' : '' }}>Cox's Bazar</option>
    <option {{ old('district') == 'Cumilla' ? 'selected' : '' }}>Cumilla</option>
    <option {{ old('district') == 'Dhaka' ? 'selected' : '' }}>Dhaka</option>
    <option {{ old('district') == 'Dinajpur' ? 'selected' : '' }}>Dinajpur</option>
    <option {{ old('district') == 'Faridpur' ? 'selected' : '' }}>Faridpur</option>
    <option {{ old('district') == 'Feni' ? 'selected' : '' }}>Feni</option>
    <option {{ old('district') == 'Gaibandha' ? 'selected' : '' }}>Gaibandha</option>
    <option {{ old('district') == 'Gazipur' ? 'selected' : '' }}>Gazipur</option>
    <option {{ old('district') == 'Gopalganj' ? 'selected' : '' }}>Gopalganj</option>
    <option {{ old('district') == 'Habiganj' ? 'selected' : '' }}>Habiganj</option>
    <option {{ old('district') == 'Jamalpur' ? 'selected' : '' }}>Jamalpur</option>
    <option {{ old('district') == 'Jashore' ? 'selected' : '' }}>Jashore</option>
    <option {{ old('district') == 'Jhalokati' ? 'selected' : '' }}>Jhalokati</option>
    <option {{ old('district') == 'Jhenaidah' ? 'selected' : '' }}>Jhenaidah</option>
    <option {{ old('district') == 'Joypurhat' ? 'selected' : '' }}>Joypurhat</option>
    <option {{ old('district') == 'Khagrachhari' ? 'selected' : '' }}>Khagrachhari</option>
    <option {{ old('district') == 'Khulna' ? 'selected' : '' }}>Khulna</option>
    <option {{ old('district') == 'Kishoreganj' ? 'selected' : '' }}>Kishoreganj</option>
    <option {{ old('district') == 'Kurigram' ? 'selected' : '' }}>Kurigram</option>
    <option {{ old('district') == 'Kushtia' ? 'selected' : '' }}>Kushtia</option>
    <option {{ old('district') == 'Lakshmipur' ? 'selected' : '' }}>Lakshmipur</option>
    <option {{ old('district') == 'Lalmonirhat' ? 'selected' : '' }}>Lalmonirhat</option>
    <option {{ old('district') == 'Madaripur' ? 'selected' : '' }}>Madaripur</option>
    <option {{ old('district') == 'Magura' ? 'selected' : '' }}>Magura</option>
    <option {{ old('district') == 'Manikganj' ? 'selected' : '' }}>Manikganj</option>
    <option {{ old('district') == 'Meherpur' ? 'selected' : '' }}>Meherpur</option>
    <option {{ old('district') == 'Moulvibazar' ? 'selected' : '' }}>Moulvibazar</option>
    <option {{ old('district') == 'Munshiganj' ? 'selected' : '' }}>Munshiganj</option>
    <option {{ old('district') == 'Mymensingh' ? 'selected' : '' }}>Mymensingh</option>
    <option {{ old('district') == 'Naogaon' ? 'selected' : '' }}>Naogaon</option>
    <option {{ old('district') == 'Narail' ? 'selected' : '' }}>Narail</option>
    <option {{ old('district') == 'Narayanganj' ? 'selected' : '' }}>Narayanganj</option>
    <option {{ old('district') == 'Narsingdi' ? 'selected' : '' }}>Narsingdi</option>
    <option {{ old('district') == 'Natore' ? 'selected' : '' }}>Natore</option>
    <option {{ old('district') == 'Netrokona' ? 'selected' : '' }}>Netrokona</option>
    <option {{ old('district') == 'Nilphamari' ? 'selected' : '' }}>Nilphamari</option>
    <option {{ old('district') == 'Noakhali' ? 'selected' : '' }}>Noakhali</option>
    <option {{ old('district') == 'Pabna' ? 'selected' : '' }}>Pabna</option>
    <option {{ old('district') == 'Panchagarh' ? 'selected' : '' }}>Panchagarh</option>
    <option {{ old('district') == 'Patuakhali' ? 'selected' : '' }}>Patuakhali</option>
    <option {{ old('district') == 'Pirojpur' ? 'selected' : '' }}>Pirojpur</option>
    <option {{ old('district') == 'Rajbari' ? 'selected' : '' }}>Rajbari</option>
    <option {{ old('district') == 'Rajshahi' ? 'selected' : '' }}>Rajshahi</option>
    <option {{ old('district') == 'Rangamati' ? 'selected' : '' }}>Rangamati</option>
    <option {{ old('district') == 'Rangpur' ? 'selected' : '' }}>Rangpur</option>
    <option {{ old('district') == 'Satkhira' ? 'selected' : '' }}>Satkhira</option>
    <option {{ old('district') == 'Shariatpur' ? 'selected' : '' }}>Shariatpur</option>
    <option {{ old('district') == 'Sherpur' ? 'selected' : '' }}>Sherpur</option>
    <option {{ old('district') == 'Sirajganj' ? 'selected' : '' }}>Sirajganj</option>
    <option {{ old('district') == 'Sunamganj' ? 'selected' : '' }}>Sunamganj</option>
    <option {{ old('district') == 'Sylhet' ? 'selected' : '' }}>Sylhet</option>
    <option {{ old('district') == 'Tangail' ? 'selected' : '' }}>Tangail</option>
    <option {{ old('district') == 'Thakurgaon' ? 'selected' : '' }}>Thakurgaon</option>
</select>
                        </div>
                    </div>

                    <label>Order Note (Optional)</label>
                    <textarea name="order_note" rows="3" placeholder="Any special instruction...">{{ old('order_note') }}</textarea>
                </div>

                <!-- Payment Method -->
                <div class="form-box">
                    <h2>2. Payment Method</h2>
                    <label class="radio-item">
                        <input type="radio" name="payment" value="cod" {{ old('payment', 'cod') == 'cod' ? 'checked' : '' }}>
                        <div><strong>Cash on Delivery (COD)</strong><br><small>Pay when you receive the product</small></div>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="payment" value="online" {{ old('payment') == 'online' ? 'checked' : '' }}>
                        <div><strong>Online Payment</strong><br><small>bKash • Nagad • Rocket • Card</small></div>
                    </label>
                    <div class="payment-badges">
                        <span>COD</span><span>bKash</span><span>Nagad</span><span>Rocket</span><span>VISA</span><span>MasterCard</span>
                    </div>
                </div>

                <!-- Delivery Method -->
                <div class="form-box">
                    <h2>3. Delivery Method</h2>
                    <label class="radio-item">
                        <input type="radio" name="delivery" value="home" {{ old('delivery', 'home') == 'home' ? 'checked' : '' }}>
                        <div><strong>Home Delivery</strong> — ৳100 (2–5 days)</div>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="delivery" value="express" {{ old('delivery') == 'express' ? 'checked' : '' }}>
                        <div><strong>Express Delivery</strong> — ৳300 (Next day)</div>
                    </label>
                </div>

                <div class="terms-check">
                    <input type="checkbox" id="agree" name="agree" required {{ old('agree') ? 'checked' : '' }}>
                    <label for="agree">I agree to the <strong>Terms of Service</strong>, <strong>Privacy Policy</strong> & <strong>Return Policy</strong></label>
                </div>

                <button type="submit" class="place-order-btn">
                    Place Order Now
                </button>
            </form>
        </div>
    </div>

    <!-- FOOTER -->
    <footer id="footer">
        <div class="footer-top">
          <div class="container">
            <div class="row">
              <div class="col-lg-3 col-md-6 footer-contact">
                <h3>Tech Electra</h3>
                <p>Ashuliya <br>Dhaka <br>Bangladesh <br></p>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>