<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Eatery Guide</title>
  <link rel="stylesheet" href="pp.css" />
  <script defer src="script.js"></script>
</head>
<body>

  <header>
    <nav class="navbar">
      <div class="logo">Eatery Guide</div>
      <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#search">Search</a></li>
        <li><a href="#reviews">Reviews</a></li>
      </ul>
    </nav>
  </header>

  <section id="home" class="hero-section">
    <div class="hero-content">
      <h1>Find the Best Food Near You</h1>
      <p>Discover restaurants, read reviews, and get personalized recommendations.</p>
      <a href="#search" class="cta-btn">Start Exploring</a>
    </div>
  </section>

  <section id="features" class="features-section">
    <h2>Features</h2>
    <div class="features">
      <div class="feature-card">
        <h3>Location-Based</h3>
        <p>Get suggestions based on your current location.</p>
      </div>
      <div class="feature-card">
        <h3>Advanced Search</h3>
        <p>Filter by cuisine, price, rating, and dietary preferences.</p>
      </div>
      <div class="feature-card">
        <h3>Real Reviews</h3>
        <p>Read and submit honest reviews from the community.</p>
      </div>
    </div>
  </section>

  <section id="search" class="search-section">
    <h2>Search Restaurants</h2>
    <input type="text" id="searchInput" placeholder="Search by name, cuisine, or location...">
    <button onclick="handleSearch()">Search</button>
    <div id="searchResults" class="results"></div>
  </section>

  <section id="reviews" class="review-section">
    <h2>What People Say</h2>
    <div class="review">
      <p>“Amazing app! Helped me find vegan options nearby instantly.” – Sarah</p>
    </div>
    <div class="review">
      <p>“Clean UI and super fast. Highly recommend for foodies!” – Ali</p>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Eatery Guide | Developed by Mubashar & Team</p>
  </footer>

</body>
</html>
