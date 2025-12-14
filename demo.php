<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rent By Categories</title>
  <!-- Bootstrap CSS link -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .category-card {
      text-align: center;
      border-radius: 10px;
      overflow: hidden;
    }
    .category-card img {
      width: 100%;
      height: auto;
    }
    .category-card .btn {
      margin-top: 15px;
    }
  </style>
</head>
<body>

  <div class="container my-5">
    <h2 class="text-center mb-4">Rent By Categories</h2>
    <div class="row text-center">
      <div class="col-md-3 mb-4">
        <div class="card category-card">
          <img src="https://via.placeholder.com/300x200?text=Cruisers" class="card-img-top" alt="Cruisers">
          <div class="card-body">
            <h5 class="card-title">Cruisers</h5>
            <a href="#" class="btn btn-primary">Enquire Now</a>
          </div>
        </div>
      </div>
      
      <div class="col-md-3 mb-4">
        <div class="card category-card">
          <img src="https://via.placeholder.com/300x200?text=Sportbikes" class="card-img-top" alt="Sportbikes">
          <div class="card-body">
            <h5 class="card-title">Sportbikes</h5>
            <a href="#" class="btn btn-primary">Enquire Now</a>
          </div>
        </div>
      </div>
      
      <div class="col-md-3 mb-4">
        <div class="card category-card">
          <img src="https://via.placeholder.com/300x200?text=Scooters" class="card-img-top" alt="Scooters">
          <div class="card-body">
            <h5 class="card-title">Scooters</h5>
            <a href="#" class="btn btn-primary">Enquire Now</a>
          </div>
        </div>
      </div>
      
      <div class="col-md-3 mb-4">
        <div class="card category-card">
          <img src="https://via.placeholder.com/300x200?text=Mopeds" class="card-img-top" alt="Mopeds">
          <div class="card-body">
            <h5 class="card-title">Mopeds</h5>
            <a href="#" class="btn btn-primary">Enquire Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS link -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
