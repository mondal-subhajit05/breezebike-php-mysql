<?php
session_start();
require_once("admin/config/db.php");

// Fetch cities from DB
$cities = [];
$sql = "SELECT id, city_name, city_image FROM cities ORDER BY city_name ASC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cities[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bike Rentals - City Selection</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    body {
      background: 
        linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
        url(https://wallpapercave.com/wp/wp2864230.jpg);
      background-size: cover;
      background-position: center;
    }

    main {
      flex: 1;
    }

    .search-box {
      max-width: 500px;
      margin: 20px auto;
    }

    .city-card {
      cursor: pointer;
      transition: transform 0.2s ease;
      position: relative;
    }

    .city-card:hover {
      transform: scale(1.05);
    }

    .city-image {
      height: 180px;
      object-fit: cover;
      border-radius: 6px;
    }

    .card-title {
      bottom: 0;
      background: rgba(0, 0, 0, 0.4);
      padding: 5px 0;
    }

    .text-highlight {
      text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
    }
  </style>
</head>
<body>

  <?php require("navbar.php"); ?>

  <main style="padding-top: 10px;">
    <div class="container">

      <p class="text-center pt-4 fs-4 fw-semibold">
        <span style="color: white;">Choose</span> 
        <span style="color: black;">Your</span> 
        <span style="color: white;">Dream</span> 
        <span style="color: #2BAA69;">Place</span>
      </p>

      <div class="search-box">
        <input type="text" id="searchInput" class="form-control" placeholder="Search city..." />
      </div>

      <div class="row mt-4" id="cityList">
        <?php if (count($cities) > 0): ?>
          <?php foreach ($cities as $city): 
            $imgPath = !empty($city['city_image']) 
              ? "admin/assets/images/cities/" . htmlspecialchars($city['city_image']) 
              : "https://via.placeholder.com/300x180?text=No+Image";
            $cityName = htmlspecialchars($city['city_name']);
            $encodedCity = urlencode($city['city_name']);
          ?>
            <div class="col-md-3 mb-4">
              <div 
                class="card city-card"
                onclick="window.location.href='card.php?city_id=<?= $city['id'] ?>&city=<?= $encodedCity ?>'">
                <img src="<?= $imgPath ?>" class="card-img-top city-image" alt="<?= $cityName ?>">
                <h4 class="card-title position-absolute text-white w-100 text-center mb-2"><?= $cityName ?></h4>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center text-white">No cities found.</p>
        <?php endif; ?>
      </div>

    </div>
  </main>

  <?php require("footer.php"); ?>

  <script>
    document.getElementById('searchInput').addEventListener('input', function () {
      const filter = this.value.toLowerCase();
      const cards = document.querySelectorAll('#cityList .card');
      cards.forEach(card => {
        const title = card.querySelector('.card-title').textContent.toLowerCase();
        card.parentElement.style.display = title.includes(filter) ? '' : 'none';
      });
    });
  </script>

</body>
</html>
