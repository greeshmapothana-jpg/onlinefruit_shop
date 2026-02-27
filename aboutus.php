<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FreshFolks - About Us | Online Fruit Shop</title>
  <!-- Font Awesome 6 (free) -->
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

    .info-row {
      display: flex;
      flex-wrap: wrap;
      gap: 2.5rem;
      margin: 2rem 0;
    }
    .contact-details {
      flex: 1 1 260px;
      background: #f3f9ec;
      border-radius: 30px;
      padding: 2rem 1.8rem;
    }
    .contact-details i {
      color: #fa9527;
      width: 2.2rem;
      font-size: 1.8rem;
    }

    .story-block {
      background: #f5feee;
      border-radius: 28px;
      padding: 2rem 2.5rem;
      font-size: 1.2rem;
      margin: 2rem 0;
      border-left: 10px solid #e7b550;
    }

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
  <h1><i class="fas fa-hand-holding-heart"></i> about us</h1>
  
  <div class="story-block">
    <p><i class="fas fa-quote-left" style="color:#e6972e;"></i> Started in 2012 by two sisters with a tiny orchard, FreshFolks now supplies over 800 families every week. We believe that fruit should taste like fruit — sun‑kissed, crisp and fair.</p>
  </div>
  
  <div class="info-row">
    <div class="contact-details" style="background:#e2eed2;">
      <h3><i class="fas fa-tree"></i> our roots</h3>
      <p>We work directly with 15 family farms within 50 miles. no middlemen, less waste, more flavour.</p>
      <p><i class="fas fa-tractor"></i> ethical harvesting · plastic‑neutral packaging</p>
    </div>
    <div style="flex:2; padding:1rem 2rem;">
      <h3>🌱  what drives us</h3>
      <p>to make healthy eating easy, joyful and accessible to everyone. every dollar you spend supports local agriculture.</p>
      <p><i class="fas fa-people-group"></i> team of 22 fruit enthusiasts</p>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="footer">
  <p><i class="fas fa-copyright"></i> FreshFolks online fruit shop ·  <i class="fas fa-envelope-open-text"></i>  we deliver happiness <br> 
  <span style="letter-spacing: 2px;">🍎 🍊 🍇 🍒 🍑 🥝</span></p>
</footer>

</body>
</html>