<!DOCTYPE html>
<html lang="en-us">

<head>

    <title>SparkleGem | Cosmetics & Jewellery</title>
    <meta charset="utf-8">
    <meta name="keywords" content="HTML5 Template" />
    <meta name="description" content="GeekBuzz, HTML5 Template" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />

    <!-- FavIcon Link -->
    <link rel="shortcut icon" href="assets/images/icons/favicon.png">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Aclonica&family=Pacifico&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS Link -->
    <link rel="stylesheet" type="text/css" href="./assets/css/bootstrap.min.css">

    <!-- Font Awesome CSS Link -->
    <link rel="stylesheet" type="text/css" href="./assets/css/font-awesome.css">

    <!-- Slick Slider CSS Link -->
    <link rel="stylesheet" type="text/css" href="./assets/css/slick-theme.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/slick.css">

    <!-- Wow Animation CSS Link -->
    <link rel="stylesheet" type="text/css" href="./assets/css/animate.css">

    <!-- Main Style CSS Link -->
    <link rel="stylesheet" type="text/css" href="./assets/css/style.css">

    <!-- Fancybox CSS Link -->
    <link rel="stylesheet" type="text/css" href="./assets/css/jquery.fancybox.min.css">
</head>

<body onLoad="initClock();">
    <!-- header -->
    <header class="site-header" id="masthead">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="site-branding">
                        <a href="index.html">
                            <img class="desktop-logo" style="height:110px!important" src="./assets/images/icons/logo.png" alt="logo">
                            <img class="mobile-logo" src="./assets/images/icons/mobile-logo.png" alt="mobile logo">

                        </a>
                    </div>
                </div>
                <div class="col-lg-8 pr-0">
                    <nav id="site-navigation" class="main-navigation">
                        <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
							<span></span>
							<span></span>
							<span></span>
						</button>
                        <div class="menu-menu-1-container">
                            <ul class="menu nav-menu" id="primary-menu">

                               <li class="menu-item"><a href="{{ route('home') }}">Home</a></li>
<li class="menu-item"><a href="{{ route('about') }}">About</a></li>
<li class="menu-item"><a href="{{ route('gallery') }}">Gallery</a></li>
<li class="menu-item"><a href="{{ route('service') }}">Services</a></li>
<li class="menu-item"><a href="{{ route('website.products') }}">Products</a></li>
<li class="menu-item"><a href="{{ route('contact') }}">Contact</a></li>
                                <li class="menu-item">   <div class="nav-item dropdown">
        <a href="#" class="nav-link mt-1 no-arrow" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-regular fa-circle-user"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <!-- Login Modal Trigger -->
            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></li>
            <!-- Sign Up Modal Trigger -->
            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#signupModal">Sign Up</a></li>
        </ul>
    </div></li>
                                <li class="menu-item"><a href="#" class="nav-item nav-link mt-1" data-bs-toggle="modal" data-bs-target="#myOrdersModal">
    <i class="fa-solid fa-cart-plus"></i>
</a></li>
                            </ul>
                        </div>
                    </nav>
                   
                </div>
            </div>
        </div>
    </header>
    <div class="modal fade" id="myOrdersModal" tabindex="-1" aria-labelledby="myOrdersModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content shadow-lg border-0" style="border-radius: 18px; background: #E6F0EF;">
      
      <!-- Modal Header -->
      <div class="modal-header border-0" style="background-color: #ba9c72; border-top-left-radius: 18px; border-top-right-radius: 18px; height: 70px;">
        <h5 class="modal-title text-white fw-bold" id="myOrdersModalLabel">
          <i class="bi bi-list-check me-2"></i> My Recent Orders
        </h5>
        <button type="button" class="btn-close custom-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body px-4 py-4">
        <div id="ordersTableContainer">
          
          <!-- Loading State -->
          <div id="ordersLoading" class="text-center py-5">
            <div class="spinner-border" role="status" style="color: #ba9c72;">
              <span class="visually-hidden">Loading Orders...</span>
            </div>
            <p class="mt-2 text-dark">Fetching your order history...</p>
          </div>

          <!-- Orders Table -->
          <table class="table table-hover table-striped d-none" id="ordersListTable">
            <thead style="background: #ba9c72; color: #000;">
              <tr>
                <th scope="col">Order ID</th>
                <th scope="col">Product Name</th>
                <th scope="col">Quantity</th>
                <th scope="col">Date</th>
                <th scope="col">Delivery Address</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody id="ordersTableBody"></tbody>
          </table>

          <!-- No Orders Message -->
          <div id="noOrdersMessage" class="alert text-center d-none" role="alert"
               style="background-color: #ba9c72; color: #000; border: none; border-radius: 10px;">
            <i class="bi bi-info-circle me-2"></i> You haven't placed any orders yet! Order now to get started.
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

    <!-- End header -->
     @yield('content')
     <!-- Footer -->
    <!-- Brands -->
    <div class="brands wow fadeInRightBig" id="brands">
        <div class="container">
            <div class="for-desk">

                <div class="row">
                    <div class="col-lg-3">
                        <a href="javascript:void(0)">
                            <div class="brand-img brand-hover" style="background-image: url(./assets/images/brands/brand-4.png);">

                            </div>
                            <div class="brand-img" style="background-image: url(./assets/images/brands/brand-4.png);">

                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3">
                        <a href="javascript:void(0)">
                            <div class="brand-img brand-hover" style="background-image: url(./assets/images/brands/brand-3.png);">

                            </div>
                            <div class="brand-img" style="background-image: url(./assets/images/brands/brand-3.png);">

                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3">
                        <a href="javascript:void(0)">
                            <div class="brand-img brand-hover" style="background-image: url(./assets/images/brands/brand-2.png);">

                            </div>
                            <div class="brand-img" style="background-image: url(./assets/images/brands/brand-2.png);">

                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3">
                        <a href="javascript:void(0)">
                            <div class="brand-img brand-hover" style="background-image: url(./assets/images/brands/brand-1.png);">

                            </div>
                            <div class="brand-img" style="background-image: url(./assets/images/brands/brand-1.png);">

                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="for-mobile">
                <div class="row">
                    <div class="col-lg-3">
                        <a href="javascript:void(0)">
                            <div class="brand-img" style="background-image: url(./assets/images/brands/brand-4.png);">

                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Brands -->
     <div class="container-fluid   footer pt-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                    <a href="index" class="d-inline-block mb-3 footer-img">
<img style="height:90px!important;margin-top:-30px !important" src="./assets/images/icons/logo.png" alt="">                    </a>
                    <p class="mb-0">Discover timeless beauty with our exclusive range of cosmetics and elegant jewellery.
                        Perfect blend of glamour and luxury.</p>
                </div>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.3s">
                    <h5 class=" mb-4" style="color:#ba9c72;" >Get In Touch</h5>
                    <p><i class="fa fa-map-marker-alt me-3"></i>Apwa Complex, Karachi.</p>
                    <p><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p>
                    <p style="font-size:small"><i class="fa fa-envelope me-3"></i>rimsha2409d@aptechgdn.net</p>
                    <div class="d-flex pt-2">
                        
                        <a class="btn footer-icon btn-square border-2 me-2" href="#!"><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn footer-icon btn-square border-2 me-2" href="#!"><i
                                class="fab fa-youtube"></i></a>
                        <a class="btn footer-icon btn-square border-2 me-2" href="#!"><i
                                class="fab fa-instagram"></i></a>
                        <a class="btn footer-icon btn-square  me-2" href="#!"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 wow fadeIn" style="color:#ba9c72;" data-wow-delay="0.5s">
                    <h5 class=" mb-4" >Popular Link</h5>
                    <a class="btn btn-link" href="/" style="color:#ba9c72;" >Home</a>
                     <a class="btn btn-link" href="/about" style="color:#ba9c72;" >About Us</a>
                    <a class="btn btn-link" href="/service" style="color:#ba9c72;" >Services</a>
                    <a class="btn btn-link" href="/project" style="color:#ba9c72;" >Products</a>
                    <a class="btn btn-link" href="/contact" style="color:#ba9c72;" >Contact Us</a>
                </div>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.7s">
                    <h5 class=" mb-4" style="color:#ba9c72;" >Our Services</h5>
                    <a class="btn btn-link" href="#1-day" style="color:#ba9c72;" >1-Day Delivery</a>
                    <a class="btn btn-link" href="#er" style="color:#ba9c72;" >Easy Replacement</a>
                    <a class="btn btn-link" href="#pp" style="color:#ba9c72;" >Premium Packaging</a>
                    <a class="btn btn-link" href="#eg" style="color:#ba9c72;" >Exchange Guarantee </a>
                </div>
            </div>
        </div>
      
    </div>
    <!-- Footer End -->
    </footer>
    <!-- Footer End -->
    <!-- Scroll To Top Start -->
    <a id="scrollToTop" class="scrolltop" title="Back To Top" style="display: block; text-align:center"><i style="margin-left:10px; text-align:center" class="fa fa-angle-up" aria-hidden="true"></i></a>
    <!-- Scroll To Top eND -->
<!-- ================= SIGN UP MODAL ================= -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content custom-modal">
      
      <div class="modal-header">
        <h5 class="modal-title" id="signupModalLabel">Create Account</h5>
        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
          <i class="fa-solid fa-circle-xmark"></i>
        </button>
      </div>

      <div class="modal-body">
        <form method="POST" action="{{ route('register.store') }}">
          @csrf


          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control custom-input" name="name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" class="form-control custom-input" name="email" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control custom-input" name="password" required>
          </div>

        <div class="mb-3">
  <label class="form-label">Gender</label>
  <div class="w-100">
    <select class="form-select custom-input w-100" name="gender" required>
      <option value="">Select gender</option>
      <option>Male</option>
      <option>Female</option>
      <option>Other</option>
    </select>
  </div>
</div>


          <button type="submit" class="btn btn-primary w-100 custom-btn">Sign Up</button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- ================= LOGIN MODAL ================= -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content custom-modal">
      
      <div class="modal-header">
        <h5 class="modal-title">Login</h5>
        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
          <i class="fa-solid fa-circle-xmark"></i>
        </button>
      </div>

      <div class="modal-body">
        <form method="POST" action="{{ route('login') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" class="form-control custom-input" name="email"  required>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control custom-input" name="password" required>
          </div>

          <button type="submit" class="btn btn-primary w-100 custom-btn">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
@if(session('success'))
<div id="successPopup" class="popup-overlay">
  <div class="popup-content">
      <h5>{{ session('success') }}</h5>
      <button class="btn btn-primary mt-2" onclick="closePopup()">OK</button>
  </div>
</div>
@endif

@if(session('error'))
<div id="errorPopup" class="popup-overlay">
  <div class="popup-content">
      <h5 style="color:red">{{ session('error') }}</h5>
      <button class="btn btn-danger mt-2" onclick="closePopup()">OK</button>
  </div>
</div>
@endif

    <!-- Jquery JS Link -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="./assets/js/jquery-3.5.1.min.js"></script>

    <!-- Fancybox JS Link -->
    <script src="./assets/js/jquery.fancybox.min.js"></script>

    <!-- Custom JS Link -->
    <script src="./assets/js/custom.js"></script>

    <!-- Bootstrap JS Link -->
    <script src="./assets/js/bootstrap.min.js"></script>

    <!-- Slick Slider JS Link -->
    <script src="./assets/js/slick.js"></script>

    <!-- Wow Animation JS Link -->
    <script src="./assets/js/wow.js"></script>

    <!-- CDN Anime JS Link -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/2.0.2/anime.min.js"></script>

    <!-- Anime JS Link -->
    <script src="./assets/js/anime.js"></script>
    @if(session('success'))
<div id="successPopup" class="popup-overlay">
  <div class="popup-content">
      <h5>{{ session('success') }}</h5>
      <!-- @if(session('name'))
          <p class="mt-2">Welcome, <strong>{{ session('name') }}</strong> 👋</p>
      @endif -->
      <button class="btn btn-primary mt-3" onclick="closePopup('success')">OK</button>
  </div>
</div>
@endif

<script>
    function closePopup(type = null) {
    if(type === 'success') {
        document.getElementById("successPopup").style.display = "none";
        // Redirect after closing success popup
        window.location.href = "/"; // yahan apni desired route laga do e.g. /dashboard
    }
    else if(type === 'error') {
        document.getElementById("errorPopup").style.display = "none";
    }
}
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("orderForm");
    const submitButton = document.getElementById("submitOrderBtn");
    const successMessageContainer = document.getElementById("successMessageContainer");
    const successText = document.getElementById("successText"); 
    const storeUrl = "{{ route('order.store') }}";

    // ========== Order Submit ==========
    if(submitButton && form) {
        submitButton.addEventListener("click", function () {
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }
            const formData = new FormData(form);
           fetch(storeUrl, {
    method: "POST",
    body: formData,
    headers: {
        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
        "Accept": "application/json"
    }
})
.then(res => res.json())
.then(data => {
    if(data.success){
        form.style.display = "none"; 
        successText.textContent = data.message;
        successMessageContainer.style.display = "block";

        // "Place Another Order" button create karo
        if(!document.getElementById("newOrderBtn")){
            const newOrderBtn = document.createElement("button");
            newOrderBtn.id = "newOrderBtn";
            newOrderBtn.className = "btn btn-primary mt-3";
            newOrderBtn.textContent = "Place Another Order";

            successMessageContainer.appendChild(newOrderBtn);

            newOrderBtn.addEventListener("click", function(){
                form.reset();
                form.style.display = "block"; 
                successMessageContainer.style.display = "none";
            });
        }
    }
})
.catch(err => console.error("Order Submit Error:", err));



        });
    }

    // ========== Fetch Orders ==========
    const ordersModalEl   = document.getElementById('myOrdersModal');
    const ordersTableBody = document.getElementById('ordersTableBody');
    const ordersLoading   = document.getElementById('ordersLoading');
    const ordersListTable = document.getElementById('ordersListTable');
    const noOrdersMessage = document.getElementById('noOrdersMessage');
    const fetchOrdersUrl  = "{{ route('orders.data') }}";

    if(ordersModalEl){
        ordersModalEl.addEventListener('show.bs.modal', function () {
            ordersTableBody.innerHTML = "";
            ordersListTable.classList.add("d-none");
            noOrdersMessage.classList.add("d-none");
            ordersLoading.classList.remove("d-none");

            fetch(fetchOrdersUrl, { headers: { "Accept": "application/json" } })
    .then(res => res.json())
    .then(data => {
        ordersLoading.classList.add("d-none");
        if(data.length > 0){
            ordersListTable.classList.remove("d-none");
            data.forEach((order, index) => {
                let row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${order.product_name}</td>
                        <td>${order.quantity}</td>
                        <td>${new Date(order.created_at).toLocaleDateString()}</td>
                        <td>${order.delivery_address}</td>
                        <td><span class="badge ${order.status === 'Pending' ? 'bg-warning text-dark' : 'bg-success'}">${order.status}</span></td>
                    </tr>`;
                ordersTableBody.insertAdjacentHTML("beforeend", row);
            });
        } else {
            noOrdersMessage.classList.remove("d-none");
            noOrdersMessage.textContent = "⚠️ No orders found. Please login to view your orders.";
        }
    })
    .catch(err => {
        console.error(err);
        ordersLoading.classList.add("d-none");
        noOrdersMessage.textContent = "⚠️ Failed to load orders.";
        noOrdersMessage.classList.remove("d-none");
    });

        });
    }
});


</script>
</body>

</html>