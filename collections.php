<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>All Collections | FemmeFashion</title>

  <!-- Bootstrap & AOS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff8fb;
      color: #333;
      overflow-x: hidden;
      scroll-behavior: smooth;
      margin: 0;
      padding: 0;
    }

    /* ===== HEADER ===== */
    header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background: linear-gradient(135deg, #e75480, #ff9ab5);
      color: white;
      padding: 15px 50px;
      z-index: 1000;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      display: flex;
      align-items: center;
      justify-content: space-between;
      transition: all 0.3s ease-in-out;
    }

    .logo {
      font-size: 1.5rem;
      font-weight: 700;
      color: white;
    }

    .nav-links a {
      text-decoration: none;
      color: white;
      margin: 0 15px;
      font-weight: 500;
      transition: color 0.3s;
    }

    .nav-links a:hover {
      color: #ffe5ec;
    }

    .menu-toggle {
      display: none;
      cursor: pointer;
      font-size: 1.8rem;
      color: white;
    }

    @media (max-width: 768px) {
      .menu-toggle {
        display: block;
      }
      .nav-links {
        display: none;
        flex-direction: column;
        width: 100%;
        background: linear-gradient(135deg, #e75480, #ff9ab5);
        position: absolute;
        top: 70px;
        left: 0;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      }
      .nav-links a {
        margin: 10px 0;
        text-align: center;
      }
      .nav-links.active {
        display: flex;
      }
    }

    /* ===== MAIN CONTENT ===== */
    .product-grid {
      padding: 130px 25px 60px;
    }

    .collection-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .collection-card img {
      width: 100%;
      height: 320px;
      object-fit: cover;
      transition: transform 0.5s ease;
      cursor: pointer;
    }

    .collection-card:hover img {
      transform: scale(1.08);
    }

    .collection-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(231,84,128,0.25);
    }

    .card-body {
      text-align: center;
      padding: 20px;
    }

    .card-body h5 {
      color: #e75480;
      font-weight: 600;
      margin-bottom: 8px;
    }

    .card-body p {
      color: #555;
      font-weight: 500;
      font-size: 1rem;
    }

    /* ===== FOOTER ===== */
    footer {
      background: #e75480;
      color: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 50px;
      font-weight: 500;
      letter-spacing: 0.3px;
    }

    /* ===== RESPONSIVENESS ===== */
    @media (max-width: 991px) {
      .logo {
        font-size: 1.3rem;
      }
    }

    @media (max-width: 768px) {
      .collection-card img {
        height: 260px;
      }
      .card-body {
        padding: 15px;
      }
      .product-grid {
        padding-top: 120px;
      }
    }

    @media (max-width: 576px) {
      header {
        padding: 15px 20px;
      }
      .logo {
        font-size: 1.2rem;
      }
    }
  </style>
</head>

<body>
  <!-- HEADER -->
  <header data-aos="fade-down">
    <div class="menu-toggle" id="menu-toggle">☰</div>
    <div class="logo">👗 FemmeFashion</div>
    <nav class="nav-links" id="nav-links">
      <a href="index.php#home">Home</a>
      <a href="index.php#collections">Shop</a>
      <a href="index.php#about">About Us</a>
      <a href="index.php#contact">Contact</a>
    </nav>
  </header>

  <!-- COLLECTION GRID -->
  <section class="container product-grid">
    <div class="row justify-content-center g-4">

      <!-- CARD 1 -->
      <div class="col-lg-3 col-md-4 col-sm-6" data-aos="zoom-in">
        <div class="collection-card">
          <a href="https://images.unsplash.com/photo-1520975682320-0f3f1de2f27f?auto=format&fit=crop&w=800&q=80" download>
            <img src="https://images.unsplash.com/photo-1520975682320-0f3f1de2f27f?auto=format&fit=crop&w=800&q=80" alt="Dress">
          </a>
          <div class="card-body">
            <h5>Elegant Dress</h5>
            <p>₱1,200</p>
          </div>
        </div>
      </div>

      <!-- CARD 2 -->
      <div class="col-lg-3 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="150">
        <div class="collection-card">
          <a href="https://images.unsplash.com/photo-1600180758890-6f06a0d52499?auto=format&fit=crop&w=800&q=80" download>
            <img src="https://images.unsplash.com/photo-1600180758890-6f06a0d52499?auto=format&fit=crop&w=800&q=80" alt="Top">
          </a>
          <div class="card-body">
            <h5>Stylish Top</h5>
            <p>₱850</p>
          </div>
        </div>
      </div>

      <!-- CARD 3 -->
      <div class="col-lg-3 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="300">
        <div class="collection-card">
          <a href="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=800&q=80" download>
            <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=800&q=80" alt="Pants">
          </a>
          <div class="card-body">
            <h5>Trendy Pants</h5>
            <p>₱950</p>
          </div>
        </div>
      </div>

      <!-- CARD 4 -->
      <div class="col-lg-3 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="450">
        <div class="collection-card">
          <a href="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=800&q=80" download>
            <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=800&q=80" alt="Jacket">
          </a>
          <div class="card-body">
            <h5>Chic Jacket</h5>
            <p>₱1,450</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <p>&copy; 2025 FemmeFashion | All Rights Reserved 💖</p>
  </footer>

  <!-- SCRIPTS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });

    // Mobile menu toggle
    document.getElementById('menu-toggle').addEventListener('click', function() {
      document.getElementById('nav-links').classList.toggle('active');
    });
  </script>
</body>
</html>
