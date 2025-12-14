<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BreezeBike</title>

  <!-- Bootstrap + FontAwesome + Google Fonts + Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />

  <style>
    
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #fbfbfbcc 0%, #f3f6f882 100%);
      color: #0f1720;
    }
    .card-img-container {
  width: 100%;
  height: 200px; /* Adjust as needed */
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease;
}

.card-img-container img {
  max-height: 100%;
  width: auto;
  object-fit: contain; /* Ensures image fits without cropping */
  transition: transform 0.3s ease;
}

/* Card hover effect */
.card.border-info.mb-3 {
  transition: box-shadow 0.3s ease;
  cursor: pointer;
}

.card.border-info.mb-3:hover {
  box-shadow: 0 8px 20px rgba(0, 123, 255, 0.5);
}

/* Image zoom on card hover */
.card.border-info.mb-3:hover .card-img-container img {
  transform: scale(1.1);
}

/* Button styling */
.card-body .btn-primary {
  background-color: #007bff;
  border: none;
  transition: background-color 0.3s ease, transform 0.2s ease;
}

.card-body .btn-primary:hover {
  background-color: #0056b3;
  transform: scale(1.05);
}
/* Flip class */
.flipped {
  transform: scaleX(-1);
  transition: transform 0.3s ease;
}

/* Add this to combine flipping and hover scaling */
.card.border-info.mb-3:hover .card-img-container img {
  transform: scale(1.1) scaleX(-1);
}

  </style>
</head>
<body>

  <?php require("navbar.php"); ?>

  <!-- HERO SECTION -->
  <header id="home" class="d-flex align-items-center justify-content-center text-center" 
    style="min-height:calc(100vh - 72px); background: linear-gradient(180deg, rgba(6,10,15,0.55), rgba(6,10,15,0.25)), url('image/background.jpg') center/cover no-repeat; color:#fff;">
    <div class="container py-5">
      <div class="mx-auto" style="max-width: 980px;">
        <h1 class="fw-bold" style="font-size: clamp(2.1rem, 4.2vw, 3.6rem); line-height: 1.05;">
          Explore the city — one ride at a time.
        </h1>
        <p class="lead mt-3 mb-4" style="color: rgba(255,255,255,0.95); font-size: clamp(1rem, 1.8vw, 1.125rem);">
          Affordable, well-maintained bikes with helmet protection and local route tips. Book in seconds — ride forever.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
          <a class="btn btn-lg btn-warning text-dark shadow-sm <?php 
          $bookLink = isset($_SESSION['name']) ? 'city.php' : 'profile.php?action=login';
          if (basename($_SERVER['PHP_SELF']) == 'city.php') {
            echo 'active';
          }
          ?>" href="<?php echo $bookLink; ?>">
          <i class="fa-solid fa-motorcycle me-2"></i> Book Your ride</a>

          <a href="#popular" class="btn btn-lg btn-outline-light">
            <i class="fa-solid fa-bicycle me-2"></i> See Popular Bikes
          </a>
        </div>
      </div>
    </div>
    <img src="hero-deco.png" alt="Decorative background" class="position-absolute" style="right: -12%; bottom: -8%; width: 40%; opacity: 0.12; transform: rotate(-10deg); filter: blur(6px); pointer-events: none;">
  </header>

  <!-- Divider -->
  <svg class="w-100" viewBox="0 0 1440 80" preserveAspectRatio="none">
    <path d="M0 20c200 60 400 40 720 20s520-40 720 0v40H0z" fill="#f3f6f8"></path>
  </svg>

  <!-- ABOUT SECTION -->
  <section id="about" class="py-5">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-lg-6">
          <!-- <span class="badge bg-warning text-dark px-3 py-2 fw-bold">About Us</span> -->
          <h2 class="mt-3 mb-3 fw-bold">We make city adventures effortless</h2>
          <p class="text-muted mb-3">We believe the best way to explore a city is on two wheels — fast, flexible, and eco-friendly.</p>
          <p class="text-muted mb-0">Whether you're a tourist, a student, or out for a weekend ride, our flexible rentals let you ride with ease and confidence.</p>
          <div class="mt-4">
            <a href="#why" class="btn btn-warning  me-2">Why choose us</a>
            <a class="btn btn-primary text-white"<?php
            $bookLink=isset($_SESSION['name'])?'city.php':'profile.php?action=login';
            if(basename($_SERVER['PHP_SELF'])=='city.php'){
              echo 'active';
            }
            ?> href="<?php echo $bookLink;?>">Book a bike</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card shadow-sm border-0 rounded-3">
            <img src="https://t4.ftcdn.net/jpg/02/14/74/61/240_F_214746128_31JkeaP6rU0NzzzdFC4khGkmqc8noe6h.jpg" class="card-img-top" alt="BreezeBike team and bikes" style="height:420px; object-fit: cover;">
            <div class="card-body text-center">
              <h5 class="fw-bold mb-0">CEO</h5>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CAROUSEL SECTION -->
  <section class="py-5 ">
    <div class="container">
      <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner" style="height: 400px; background-color: #000;">
          <div class="carousel-item active h-100">
            <img src="https://media.istockphoto.com/id/493791574/photo/motorcycle.jpg?s=612x612&w=0&k=20&c=LeBMuzwYBNvwARtkssRHJnADx0qc3bidY695IzhW8W8=" class="d-block mx-auto h-100" style="object-fit: contain;" alt="Motorbike ride in city">
            <div class="carousel-caption d-none d-md-block text-white">
              <h5 class="fw-bold">Explore the City on Two Wheels</h5>
              <p>Enjoy the freedom of traveling at your own pace with BreezeBike rentals.</p>
            </div>
          </div>
          <div class="carousel-item h-100">
            <img src="https://img.freepik.com/premium-photo/biker-couple-riding-down-road-sunset_53876-137805.jpg" class="d-block mx-auto h-100" style="object-fit: contain;" alt="Couple riding at sunset">
            <div class="carousel-caption d-none d-md-block text-white">
              <h5 class="fw-bold">Ride Your Way</h5>
              <p>Discover every corner with BreezeBike by your side.</p>
            </div>
          </div>
          <div class="carousel-item h-100">
            <img src="https://www.motorcyclenews.com/wp-images/58875/_riding_in_rain_1.jpg" class="d-block mx-auto h-100" style="object-fit: contain;" alt="Motorbike in rain">
            <div class="carousel-caption d-none d-md-block text-white">
              <h5 class="fw-bold">Eco-Friendly Travel</h5>
              <p>Join the green movement by choosing BreezeBike for your next ride.</p>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </section>

  <!-- POPULAR BIKES -->
<section id="popular" class="py-3">
  <div class="container">
    <h2 class="text-center mb-4">Popular Bikes</h2>
    <div class="row text-center">

      <!-- Card 1 -->
      <div class="col-md-3 mb-4">
        <div class="card border-info mb-3">
          <div class="card-img-container">
            <img src="https://www.royalenfield.com/content/dam/royal-enfield/india/motorcycles/continental-gt/new/colours/studio-shots/rocker-red/new/rocker_red_0000.png" class="card-img-top" alt="Royal Enfield">
          </div>
          <div class="card-body">
            <h5 class="card-title">Royal Enfield</h5>
            <a class="btn btn-primary"<?php $bookLink=isset($_SESSION['name'])?'city.php':'profile.php?action=login'; if (basename($_SERVER['PHP_SELF'])=='city.php'){ echo 'active';}?>href="<?php echo $bookLink?>">Enquire Now</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-3 mb-4">
        <div class="card border-info mb-3">
          <div class="card-img-container">
            <img src="https://imgd.aeplcdn.com/664x374/n/bw/models/colors/yamaha-select-model-metallic-red-1704802630538.png?q=80" class="card-img-top" alt="Sportbikes">
          </div>
          <div class="card-body">
            <h5 class="card-title">Sportbike</h5>
            <a class="btn btn-primary"<?php $bookLink=isset($_SESSION['name'])?'city.php':'profile.php?action=login'; if (basename($_SERVER['PHP_SELF'])=='city.php'){ echo 'active';}?>href="<?php echo $bookLink?>">Enquire Now</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-3 mb-4">
        <div class="card border-info mb-3">
          <div class="card-img-container">
            <img src="https://etimg.etb2bimg.com/photo/84752490.cms" class="card-img-top" alt="Scooty">
          </div>
          <div class="card-body">
            <h5 class="card-title">Scooty</h5>
            <a class="btn btn-primary"<?php $bookLink=isset($_SESSION['name'])?'city.php':'profile.php?action=login'; if (basename($_SERVER['PHP_SELF'])=='city.php'){ echo 'active';}?>href="<?php echo $bookLink?>">Enquire Now</a>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-3 mb-4">
        <div class="card border-info mb-3">
          <div class="card-img-container">
            <img src="https://cdn.bikedekho.com/processedimages/bajaj/2025-dominar-400/source/2025-dominar-4006867e3ab6f48f.jpg?imwidth=890&impolicy=resize" class="card-img-top" alt="Adventure Bike">
          </div>
          <div class="card-body">
            <h5 class="card-title">Adventure</h5>
            <a class="btn btn-primary"<?php $bookLink=isset($_SESSION['name'])?'city.php':'profile.php?action=login'; if (basename($_SERVER['PHP_SELF'])=='city.php'){ echo 'active';}?>href="<?php echo $bookLink?>">Enquire Now</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



  <!-- WHY CHOOSE US -->
  <section id="why" class="py-3">
    <div class="container">
      <div class="text-center mb-4">
        <h3 class="fw-bold">Why choose BreezeBike?</h3>
        <p class="text-muted mb-0">Safe rides, clear pricing, and local know-how — everything you need to explore confidently.</p>
      </div>
      <div class="row g-4 align-items-stretch">
        <div class="col-lg-6">
          <img src="https://www.shutterstock.com/image-vector/man-riding-on-fashion-motocross-600nw-2269001627.jpg" alt="Rider" class="img-fluid rounded-3 shadow-sm w-100 h-100" style="object-fit: cover;">
        </div>
        <div class="col-lg-6 d-flex align-items-center">
          <div class="d-flex flex-column gap-3 w-100">
            <!-- Feature Cards -->
            <div class="d-flex gap-3 p-3 rounded-3 bg-white shadow-sm">
              <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS01t5Jfpy5-MenBwF-qYcv9gm7CzvG0aFcrAakRxFYqZxAocx78BdnPxSa0bIalKpn0HQ&usqp=CAU" alt="Helmet Icon" style="width: 32px; height: 32px;">
              <div>
                <h6 class="mb-1 fw-bold text-warning">Free Helmet Protection</h6>
                <p class="mb-0">Every ride includes a helmet — safety is our priority.</p>
              </div>
            </div>
            <div class="d-flex gap-3 p-3 rounded-3 bg-white shadow-sm">
              <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdsLKk2c3LwLUIRDOwnGLa559ctmeIsaTybIlB-kjeiwPYRmECKRHJxxPVlR2m-S3X67I&usqp=CAU" alt="Assured Bikes Icon" style="width: 32px; height: 32px;">
              <div>
                <h6 class="mb-1 fw-bold text-warning">Assured Bikes</h6>
                <p class="mb-0">Top-tier bikes maintained for performance and reliability.</p>
              </div>
            </div>
            <div class="d-flex gap-3 p-3 rounded-3 bg-white shadow-sm">
              <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQAP0ojrNOoW1Pa2mLK1LraIEetpjSMkp_QPg&s" alt="Zero Undercut" style="width: 32px; height: 32px;">
              <div>
                <h6 class="mb-1 fw-bold text-warning">Zero Undercut Zone</h6>
                <p class="mb-0">Fair pricing, no surprises — ride stress-free.</p>
              </div>
            </div>
            <a class="btn btn-primary mt-2"<?php 
            $bookLink=isset($_SESSION['name'])?'city.php':'profile.php?action=login'; 
            if (basename($_SERVER['PHP_SELF'])=='city.php'){ 
              echo 'active';
              }
              ?> href="<?php echo $bookLink;?>">Find a bike near you</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- REVIEWS SECTION -->
  <section id="reviews" class="py-3">
    <div class="container">
      <div class="text-center mb-4">
        <h3 class="fw-bold">What riders say</h3>
        <p class="text-muted mb-0">Real reviews from real riders</p>
      </div>
      <div class="row g-4">
        <!-- Each Review Card -->
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow text-center p-4 h-100 d-flex flex-column">
            <h6 class="fw-bold text-warning">Neha S., Kolkata</h6>
            <p class="mt-3 flex-grow-1"><b>"Tourist-friendly and reliable."</b><br> The rental app made it so easy. GPS tracking and helmet included!</p>
            <div class="text-warning fs-5"><span>★★★★★</span><i class="bi bi-chat-quote-fill d-block mx-auto mt-2"></i></div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow text-center p-4 h-100 d-flex flex-column">
            <h6 class="fw-bold text-danger">Arjun P., Siliguri</h6>
            <p class="mt-3 flex-grow-1"><b>"Best rental service I've used."</b><br> The app is easy to use, prices are fair, and the bikes are in great condition.</p>
            <div class="text-danger fs-5"><span>★★★★★</span><i class="bi bi-chat-quote-fill d-block mx-auto mt-2"></i></div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow text-center p-4 h-100 d-flex flex-column">
            <h6 class="fw-bold text-warning">Ankit T., Sikkim</h6>
            <p class="mt-3 flex-grow-1"><b>"Perfect for tourists!"</b><br> I explored the city like a local. The integrated navigation was a game-changer.</p>
            <div class="text-warning fs-5"><span>★★★★★</span><i class="bi bi-chat-quote-fill d-block mx-auto mt-2"></i></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php require("footer.php"); ?>

  <!-- Bootstrap 4 (requires jQuery and Popper) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
</body>
</html>
