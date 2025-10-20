<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FemmeFashion | Online Boutique</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff;
      color: #333;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    /* HEADER */
    header {
      background: rgba(255, 255, 255, 0.95);
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 50px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      z-index: 999;
      transition: all 0.3s ease;
    }

    header .logo {
      font-size: 1.8rem;
      font-weight: 700;
      color: #e75480;
    }

    .nav-links {
      display: flex;
      gap: 20px;
    }

    .nav-links a {
      text-decoration: none;
      color: #e75480;
      font-weight: 500;
      transition: 0.3s;
    }

    .nav-links a:hover {
      color: #c7446e;
      text-decoration: underline;
    }

    .menu-toggle {
      display: none;
      font-size: 1.8rem;
      color: #e75480;
      cursor: pointer;
    }

    @media (max-width: 991px) {
      header {
        flex-wrap: wrap;
        justify-content: space-between;
        padding: 10px 25px;
      }

      .nav-links {
        flex-direction: column;
        width: 100%;
        text-align: center;
        background: #fff;
        display: none;
        border-top: 1px solid #eee;
        padding: 10px 0;
      }

      .nav-links.show {
        display: flex;
      }

      .menu-toggle {
        display: block;
      }

      .logo {
        flex: 1;
      }
    }

    /* HERO SECTION */
    .hero {
      height: 100vh;
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.3)),
                  url('https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=1920&q=80') 
                  center/cover no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      padding-top: 80px;
      color: #fff;
      text-align: center;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
    }

    .hero p {
      color: #f0f0f0;
      max-width: 700px;
      margin: 20px auto;
    }

    .hero .btn-light {
      background: #fff;
      color: #111;
      border: none;
      transition: all 0.3s ease;
    }

    .hero .btn-light:hover {
      background: #e75480;
      color: #fff;
      transform: scale(1.05);
    }

    /* SECTION TITLE */
    .section-title {
      text-align: center;
      margin-top: 100px;
      font-weight: 700;
      color: #e75480;
      letter-spacing: 1px;
    }

    /* PRODUCT SECTION */
    #products {
      background: #fef6f9;
      padding: 80px 0;
      border-radius: 30px;
      box-shadow: inset 0 0 30px rgba(231, 84, 128, 0.05);
    }

    .product-card {
      background: #fff;
      border: none;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: all 0.4s ease;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .product-card img {
      width: 100%;
      height: 350px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .product-card:hover img {
      transform: scale(1.07);
    }

    .product-card .card-body {
      padding: 20px;
      text-align: center;
      flex-grow: 1;
    }

    .product-card .card-title {
      font-weight: 600;
      color: #333;
      margin-bottom: 5px;
    }

    .product-card .card-text {
      color: #e75480;
      font-weight: 600;
      font-size: 1.1rem;
    }

    .product-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(231, 84, 128, 0.2);
    }

    @media (max-width: 768px) {
      .product-card img {
        height: 280px;
      }
      .product-card .card-body {
        padding: 15px;
      }
    }

    /* COLLECTION BANNER */
    #collection-banner {
      padding: 70px 0;
    }

    .collection-gradient {
      background: linear-gradient(
                    rgba(231, 84, 128, 0.7), 
                    rgba(255, 182, 193, 0.7)
                  ),
                  url('https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=1920&q=80');
      background-size: cover;
      background-position: center;
      color: #fff;
      height: 500px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      border-radius: 0 0 50px 50px;
    }

    .collection-gradient h2 {
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 15px;
    }

    .collection-gradient p {
      font-size: 1.1rem;
      max-width: 500px;
      margin: 0 auto 25px;
      color: #fefefe;
    }

    .collection-gradient .btn {
      background-color: #fff;
      color: #e75480;
      border-radius: 30px;
      padding: 10px 25px;
      transition: 0.3s;
      font-weight: 600;
    }

    .collection-gradient .btn:hover {
      background-color: #e75480;
      color: #fff;
      transform: scale(1.05);
    }

    /* FOOTER */
    footer {
      background-color: #e75480;
      color: #fff;
      text-align: center;
      padding: 25px 10px;
      margin-top: 50px;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>

  <!-- HEADER -->
  <header data-aos="fade-down">
    <div class="menu-toggle" id="menu-toggle">☰</div>
    <div class="logo">👗 FemmeFashion</div>
    <nav class="nav-links" id="nav-links">
      <a href="#home">Home</a>
      <a href="#products">Shop</a>
      <a href="#about">About Us</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <!-- HERO -->
  <section id="home" class="hero d-flex align-items-center">
    <div class="container" data-aos="fade-up">
      <p class="subtitle mb-2">CASUAL & EVERYDAY</p>
      <h1>Effortlessly Blend Comfort & Style!</h1>
      <p>Discover our chic collection of pants, dresses, and tops that blend elegance and everyday comfort for every woman.</p>
      <a href="#products" class="btn btn-light btn-lg rounded-pill px-4 py-2">SHOP NOW</a>
    </div>
  </section>

  <!-- PRODUCTS -->
  <section id="products" class="container-fluid">
    <h2 class="section-title" data-aos="fade-up">Our Featured Products</h2>
    <div class="container mt-5">
      <div class="row justify-content-center g-4">
        <div class="col-lg-3 col-md-4 col-sm-6" data-aos="zoom-in">
          <div class="product-card">
            <img src="https://images.unsplash.com/photo-1520975682320-0f3f1de2f27f?auto=format&fit=crop&w=800&q=80" alt="Dress">
            <div class="card-body">
              <h5 class="card-title">Elegant Dress</h5>
              <p class="card-text">₱1,200</p>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="150">
          <div class="product-card">
            <img src="https://images.unsplash.com/photo-1600180758890-6f06a0d52499?auto=format&fit=crop&w=800&q=80" alt="Top">
            <div class="card-body">
              <h5 class="card-title">Stylish Top</h5>
              <p class="card-text">₱850</p>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="300">
          <div class="product-card">
            <img src="assets/img/bb.jpg" alt="Pants">
            <div class="card-body">
              <h5 class="card-title">Trendy Pants</h5>
              <p class="card-text">₱950</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- COLLECTION BANNER WITH GRADIENT BACKGROUND -->
  <section id="collection-banner" class="py-5">
    <div class="collection-gradient" data-aos="fade-up">
      <div class="container">
        <h2>Explore Our New Collection!</h2>
        <p>Step into elegance and elevate your wardrobe with timeless dresses, chic tops, and stylish pants designed to make every day beautiful.</p>
        <a href="collections.php" class="btn">VIEW COLLECTION</a>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <p>&copy; 2025 FemmeFashion | Designed with 💖</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });
    const toggle = document.getElementById('menu-toggle');
    const nav = document.getElementById('nav-links');
    toggle.addEventListener('click', () => nav.classList.toggle('show'));
  </script>
</body>
</html>
