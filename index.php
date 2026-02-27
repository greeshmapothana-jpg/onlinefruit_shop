<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FreshFolks - Home | Online Fruit Shop</title>
  <!-- Font Awesome 6 (free) for clean icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
    }

    body {
      background-color: #fef9f2;
      color: #1e2f23;
      line-height: 1.5;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* navigation bar */
    .navbar {
      background-color: #2e5c3e;
      padding: 1rem 5%;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 8px 15px rgba(0,40,10,0.1);
    }

    .logo a {
      font-size: 1.8rem;
      font-weight: 700;
      color: #f9e0b0;
      text-decoration: none;
      letter-spacing: 1px;
    }
    .logo span {
      color: #ffb347;
      font-size: 2rem;
    }

    .nav-links {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem 1.2rem;
    }
    .nav-links a {
      color: #f5f5dc;
      text-decoration: none;
      font-weight: 500;
      padding: 0.5rem 0.8rem;
      border-radius: 40px;
      transition: 0.2s;
      font-size: 1.1rem;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .nav-links a i {
      font-size: 1rem;
      color: #f9d56e;
    }
    .nav-links a:hover {
      background-color: #3f734f;
      color: #fff6d5;
    }

    /* main content area */
    .page-content {
      flex: 1;
      max-width: 1300px;
      width: 90%;
      margin: 2.5rem auto;
      background: white;
      border-radius: 40px 40px 20px 20px;
      box-shadow: 0 20px 35px rgba(60, 90, 50, 0.1);
      padding: 2.5rem 2rem;
    }

    /* page titles */
    h1 {
      font-size: 2.6rem;
      color: #1e4a2f;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 15px;
      border-left: 10px solid #f9b83c;
      padding-left: 1.5rem;
    }
    h1 i {
      color: #f9a11b;
      font-size: 2.4rem;
    }

    /* cards grid */
    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 2rem 1.5rem;
      margin-top: 2rem;
    }
    .fruit-card {
      background: #fcf9f2;
      border-radius: 35px;
      padding: 1.8rem 1rem 1.5rem;
      text-align: center;
      box-shadow: 0 6px 18px rgba(170, 200, 120, 0.2);
      transition: transform 0.15s, box-shadow 0.2s;
      border: 1px solid #e3ebd3;
    }
    .fruit-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 18px 30px rgba(110, 140, 80, 0.2);
      border-color: #c5d9a8;
    }
    .fruit-card i {
      font-size: 3.5rem;
      color: #f27f2c;
      background: #fef1da;
      padding: 1rem;
      border-radius: 60px;
    }
    .fruit-card h3 {
      font-size: 1.8rem;
      margin: 0.8rem 0 0.3rem;
      color: #254b2e;
    }
    .fruit-card p {
      color: #5e7464;
      font-size: 1.1rem;
    }
    .price-tag {
      font-weight: 700;
      font-size: 1.6rem;
      color: #bb6b2a;
      margin: 0.8rem 0 0.3rem;
    }

    .btn-add {
      background: #ffc26e;
      border: none;
      padding: 0.7rem 1.8rem;
      border-radius: 60px;
      font-weight: 600;
      font-size: 1.1rem;
      margin: 1rem 0 0.2rem;
      color: #2b482b;
      cursor: pointer;
      transition: 0.2s;
      border: 1px solid #ffb85b;
    }
    .btn-add i {
      background: transparent;
      font-size: 1rem;
      padding: 0;
      color: #3d5e3d;
    }
    .btn-add:hover {
      background: #fdb45e;
      color: #1f3b1f;
    }

    /* hero banner */
    .hero-banner {
      background: linear-gradient(125deg, #f5ffe0 0%, #f2d9b3 100%);
      border-radius: 40px;
      padding: 2.5rem 3rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 2rem;
    }
    .hero-text h2 {
      font-size: 2.8rem;
      color: #21452a;
    }
    .hero-text p {
      font-size: 1.3rem;
      max-width: 550px;
    }
    .hero-img {
      font-size: 7rem;
      filter: drop-shadow(8px 14px 10px #bb9d6e);
    }

    hr {
      border: 1px solid #d0e0c0;
      margin: 2rem 0;
    }

    /* footer */
    .footer {
      background: #1d3e2b;
      color: #e2e9d0;
      text-align: center;
      padding: 1.8rem;
      margin-top: 2rem;
      font-size: 1rem;
      border-top: 6px solid #ffb347;
    }
    .footer i {
      color: #fbc16a;
      margin: 0 5px;
    }
  </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar">
  <div class="logo">
    <a href="homepage.html"><span>🍒</span> FRESHFOLKS<span>🍇</span></a>
  </div>
  <div class="nav-links">
    <a href="homepage.html"><i class="fas fa-home"></i> Home</a>
    <a href="service%20space.html"><i class="fas fa-truck"></i> Service space</a>
    <a href="aboutuspages.html"><i class="fas fa-leaf"></i> About us</a>
    <a href="fruitspage.html"><i class="fas fa-apple-alt"></i> Fruits</a>
    <a href="contactus%20page.html"><i class="fas fa-envelope"></i> Contact</a>
  </div>
</nav>

<!-- Main Content -->
<div class="page-content">
  <h1><i class="fas fa-seedling"></i> FreshFolks – fruit happiness</h1>
  
  <div class="hero-banner">
    <div class="hero-text">
      <h2>Juicy, organic, <br> delivered today.</h2>
      <p><i class="fas fa-basket-shopping"></i> handpicked fruits from local farms, straight to your doorstep.</p>
      <p style="margin-top: 1rem;"><a href="fruitspage.html" style="background:#e07c2e; color:white; padding:0.9rem 2rem; border-radius:60px; text-decoration:none; display:inline-block;"><i class="fas fa-cart-plus"></i> Shop now</a></p>
    </div>
    <div class="hero-img">
      <i class="fas fa-apple-whole"></i> <i class="fas fa-lemon"></i> <i class="fas fa-watermelon"></i>
    </div>
  </div>

  <h2 style="margin: 2rem 0 1rem 0;">✨ today's favourites</h2>
  <div class="card-grid" style="grid-template-columns: repeat(3, 1fr);">
    <div class="fruit-card">
      <i class="fas fa-apple-whole"></i>
      <h3>Apple</h3>
      <p>royal gala</p>
      <div class="price-tag">$2.99/lb</div>
      <button class="btn-add"><i class="fas fa-plus-circle"></i> add</button>
    </div>
    <div class="fruit-card">
      <i class="fas fa-lemon"></i>
      <h3>Lemon</h3>
      <p>sicilian</p>
      <div class="price-tag">$1.80/lb</div>
      <button class="btn-add"><i class="fas fa-plus-circle"></i> add</button>
    </div>
    <div class="fruit-card">
      <i class="fas fa-apple-alt"></i>
      <h3>Orange</h3>
      <p>navel</p>
      <div class="price-tag">$3.20/lb</div>
      <button class="btn-add"><i class="fas fa-plus-circle"></i> add</button>
    </div>
  </div>
  
  <hr>
  <p style="text-align:center;"><i class="fas fa-star" style="color:goldenrod;"></i> free delivery on orders over $35 · 100% freshness guaranteed</p>
</div>

<!-- Footer -->
<footer class="footer">
  <p><i class="fas fa-copyright"></i> FreshFolks online fruit shop ·  <i class="fas fa-envelope-open-text"></i>  we deliver happiness <br> 
  <span style="letter-spacing: 2px;">🍎 🍊 🍇 🍒 🍑 🥝</span></p>
</footer>

</body>
</html>