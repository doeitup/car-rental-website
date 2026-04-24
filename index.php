<?php
// index.php — Home Page v2
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DriveElite — Premium Car Rentals</title>
  <link rel="stylesheet" href="style.css"/>
</head>
<body>



<!-- TOAST CONTAINER -->
<div class="toast-container" id="toastContainer"></div>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-inner">
    <a href="index.php" class="nav-logo">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M8 6h8l2 4H6L8 6z"/>
        <rect x="2" y="10" width="20" height="6" rx="2"/>
        <circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>
      </svg>
      DriveElite
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php" class="active">Home</a></li>
      <li><a href="#cars">Fleet</a></li>
      <?php if (!empty($_SESSION['user_id'])): ?>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="logout.php" class="btn-nav">Logout</a></li>
      <?php else: ?>
        <li><a href="login.html">Login</a></li>
        <li><a href="register.html" class="btn-nav">Get Started</a></li>
      <?php endif; ?>
    </ul>
    <div class="hamburger" id="hamburger" onclick="toggleNav()">
      <span></span><span></span><span></span>
    </div>
  </div>
</nav>

<!-- HERO -->

<section class="hero">

  <!-- 🎥 Background Video -->
  <video autoplay muted playsinline class="hero-video">
    <source src="car2.mp4" type="video/mp4">
  </video>

  <div class="hero-overlay"></div>
  <div class="hero-grid-lines"></div>


  <div class="container">
    <div class="hero-content">
      <div class="hero-eyebrow">Premium Fleet Available Now</div>
      <h1 class="hero-title">Drive the Car<br><span>You Deserve</span></h1>
      <p class="hero-desc">Curated luxury, sports, and SUV vehicles with transparent pricing. Indian and international models available.</p>
      <div class="hero-actions">
        <a href="#cars" class="btn btn-primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
          </svg>
          Browse Fleet
        </a>
        <?php if (empty($_SESSION['user_id'])): ?>
          <a href="register.html" class="btn btn-outline">Create Account</a>
        <?php else: ?>
          <a href="dashboard.php" class="btn btn-outline">My Bookings</a>
        <?php endif; ?>
      </div>

      <!-- Quick search widget -->
      <div class="hero-search">
        <div>
          <label class="form-label">Pick-up Date</label>
          <input type="date" class="form-control" id="heroStart" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+1 day')) ?>"/>
        </div>
        <div>
          <label class="form-label">Return Date</label>
          <input type="date" class="form-control" id="heroEnd" min="<?= date('Y-m-d', strtotime('+2 day')) ?>" value="<?= date('Y-m-d', strtotime('+7 day')) ?>"/>
        </div>
        <div>
          <label class="form-label">Category</label>
          <select class="form-control" id="heroCategory">
            <option value="">All Types</option>
            <option>SUV</option><option>Sedan</option><option>Sports</option>
            <option>Luxury</option><option>Hatchback</option><option>Off-Road</option>
          </select>
        </div>
        <button class="btn btn-primary" onclick="heroSearch()">Search</button>
      </div>

      <div class="hero-stats">
        <div><div class="stat-num">15+</div><div class="stat-label">Cars Available</div></div>
        <div><div class="stat-num">10K+</div><div class="stat-label">Happy Clients</div></div>
        <div><div class="stat-num">4.9★</div><div class="stat-label">Average Rating</div></div>
      </div>
    </div>
  </div>
</section>

<!-- CARS SECTION -->
<section class="cars-section" id="cars">
  <div class="container">
    <h2 class="section-title">Our Fleet</h2>
    <p class="section-sub">Filter by category, origin or search by name</p>

    <!-- Filter Bar -->
    <div class="filter-bar">
      <button class="filter-btn active" onclick="filterCars('all', this)">All</button>
      <button class="filter-btn" onclick="filterCars('Indian', this)">🇮🇳 Indian</button>
      <button class="filter-btn" onclick="filterCars('International', this)">🌍 International</button>
      <button class="filter-btn" onclick="filterCars('SUV', this)">SUV</button>
      <button class="filter-btn" onclick="filterCars('Sports', this)">Sports</button>
      <button class="filter-btn" onclick="filterCars('Luxury', this)">Luxury</button>
      <button class="filter-btn" onclick="filterCars('Sedan', this)">Sedan</button>
      <button class="filter-btn" onclick="filterCars('Electric', this)">⚡ Electric</button>
      <div class="search-bar">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
        </svg>
        <input type="text" placeholder="Search cars…" oninput="searchCars(this.value)" />
      </div>
    </div>

    <div class="cars-grid" id="carsGrid">
      <?php
        $cars = $conn->query("SELECT * FROM cars ORDER BY origin DESC, price_per_day ASC");
        while ($car = $cars->fetch_assoc()):
          $isIndian = $car['origin'] === 'Indian';
      ?>
      <div class="car-card"
           data-origin="<?= htmlspecialchars($car['origin']) ?>"
           data-category="<?= htmlspecialchars($car['category']) ?>"
           data-fuel="<?= htmlspecialchars($car['fuel_type']) ?>"
           data-name="<?= strtolower(htmlspecialchars($car['brand'] . ' ' . $car['name'])) ?>">
        <div class="car-img-wrap">
          <img src="<?= htmlspecialchars($car['image']) ?>"
               alt="<?= htmlspecialchars($car['brand'].' '.$car['name']) ?>"
               loading="lazy"
               onerror="this.src='https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&q=80'"/>
          <span class="car-category-tag badge <?= $isIndian ? 'badge-india' : 'badge-gold' ?>">
            <?= $isIndian ? '🇮🇳 ' : '' ?><?= htmlspecialchars($car['category']) ?>
          </span>
        </div>
        <div class="car-body">
          <div class="car-name"><?= htmlspecialchars($car['name']) ?></div>
          <div class="car-brand"><?= htmlspecialchars($car['brand']) ?></div>
          <div class="car-specs">
            <div class="spec-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
              </svg>
              <?= (int)$car['seats'] ?> Seats
            </div>
            <div class="spec-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
              </svg>
              <?= htmlspecialchars($car['transmission']) ?>
            </div>
            <div class="spec-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3h18v13H3zM8 21h8M12 16v5"/>
              </svg>
              <?= htmlspecialchars($car['fuel_type']) ?>
            </div>
          </div>
          <div class="car-footer">
            <div class="car-price">
              <span class="price-amount">$<?= number_format($car['price_per_day'], 0) ?></span>
              <span class="price-unit"> / day</span>
            </div>
            <?php if (!empty($_SESSION['user_id'])): ?>
              <a href="booking.php?car_id=<?= (int)$car['id'] ?>" class="btn btn-primary btn-sm">Rent Now</a>
            <?php else: ?>
              <a href="login.html" class="btn btn-outline btn-sm" onclick="showToast('Please login to rent a car', 'info')">Rent Now</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>

    <div id="noResults" style="display:none; text-align:center; padding:48px; color:var(--muted);">
      <p style="font-size:2rem; margin-bottom:12px;">🔍</p>
      <p>No cars match your filter. Try a different category.</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <p>&copy; <?= date('Y') ?> <span>DriveElite</span>. All rights reserved.</p>
  </div>
</footer>

<script>
function toggleNav() {
  document.getElementById('navLinks').classList.toggle('open');
}

// Filter by category / origin / fuel
function filterCars(val, btn) {
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const cards = document.querySelectorAll('#carsGrid .car-card');
  let visible = 0;
  cards.forEach(c => {
    const match = val === 'all'
      || c.dataset.origin === val
      || c.dataset.category === val
      || c.dataset.fuel === val;
    c.classList.toggle('hidden', !match);
    if (match) visible++;
  });
  document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
}

// Search by name / brand
function searchCars(q) {
  q = q.toLowerCase().trim();
  const cards = document.querySelectorAll('#carsGrid .car-card');
  let visible = 0;
  cards.forEach(c => {
    const match = !q || c.dataset.name.includes(q);
    c.classList.toggle('hidden', !match);
    if (match) visible++;
  });
  document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
}

// Hero search scroll
function heroSearch() {
  const cat = document.getElementById('heroCategory').value;
  document.querySelector('#cars').scrollIntoView({ behavior: 'smooth' });
  if (cat) {
    setTimeout(() => {
      const btn = [...document.querySelectorAll('.filter-btn')].find(b => b.textContent.trim() === cat);
      if (btn) btn.click();
    }, 500);
  }
}

// Toast notification
function showToast(msg, type = 'success') {
  const tc = document.getElementById('toastContainer');
  const t = document.createElement('div');
  const icon = type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️';
  t.className = `toast ${type}`;
  t.innerHTML = `<span>${icon}</span><span>${msg}</span>`;
  tc.appendChild(t);
  setTimeout(() => t.remove(), 3500);
}

// Smooth scroll anchors
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const t = document.querySelector(a.getAttribute('href'));
    if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth' }); }
  });
});

// Animate navbar on scroll
window.addEventListener('scroll', () => {
  document.querySelector('.navbar').style.boxShadow =
    window.scrollY > 40 ? '0 4px 24px rgba(0,0,0,0.5)' : 'none';
});
</script>
</body>
</html>