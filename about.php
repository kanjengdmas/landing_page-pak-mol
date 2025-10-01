<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Infinix</title>
  <title>Ministore</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="author" content="">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- script
    ================================================== -->
    <script src="js/modernizr.js"></script>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hero {
      background: url('images/infinix-hero.jpg') center/cover no-repeat;
      height: 60vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
    }
    .timeline {
      position: relative;
      padding: 2rem 0;
    }
    .timeline::before {
      content: "";
      position: absolute;
      top: 0;
      bottom: 0;
      left: 50%;
      width: 4px;
      background: #0d6efd;
      transform: translateX(-50%);
    }
    .timeline-item {
      position: relative;
      margin: 2rem 0;
      width: 50%;
      padding: 1rem;
    }
    .timeline-item.left { left: 0; text-align: right; }
    .timeline-item.right { left: 50%; }
    .timeline-item::before {
      content: "";
      position: absolute;
      top: 20px;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: #0d6efd;
      border: 2px solid white;
    }
    .timeline-item.left::before { right: -10px; }
    .timeline-item.right::before { left: -10px; }
  </style>
</head>
<body>

<!-- Navbar -->
<header id="header" class="site-header header-scrolled position-fixed text-black bg-light">
      <nav id="header-nav" class="navbar navbar-expand-lg px-3 mb-3">
        <div class="container-fluid">
          <a class="navbar-brand" href="index.php">
           <h2>Infinix</h2>
          </a>
          <button class="navbar-toggler d-flex d-lg-none order-3 p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#bdNavbar" aria-controls="bdNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <svg class="navbar-icon">
              <use xlink:href="#navbar-icon"></use>
            </svg>
          </button>
          <div class="offcanvas offcanvas-end" tabindex="-1" id="bdNavbar" aria-labelledby="bdNavbarOffcanvasLabel">
            <div class="offcanvas-header px-4 pb-0">
              <a class="navbar-brand" href="index.html">
                <img src="images/main-logo.png" class="logo">
              </a>
              <button type="button" class="btn-close btn-close-black" data-bs-dismiss="offcanvas" aria-label="Close" data-bs-target="#bdNavbar"></button>
            </div>
            <div class="offcanvas-body">
              <ul id="navbar" class="navbar-nav text-uppercase align-items-center ms-auto">

                <li class="nav-item">
                  <a class="nav-link me-4 active" href="../index.php">Home</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-4" href="#company-services">Services</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-4" href="#mobile-products">Products</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-4" href="#smart-watches">Watches</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-4" href="#yearly-sale">Sale</a>
                </li>
                
                <li class="nav-item dropdown">
                  <a class="nav-link me-4 dropdown-toggle link-dark" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Pages</a>
                  <ul class="dropdown-menu">
                    <li>
                      <a href="about." class="dropdown-item">About</a>
                    </li>
                    <li>
                      <a href="blog.html" class="dropdown-item">Blog</a>
                    </li>

                      <a href="contact.html" class="dropdown-item">Contact</a>
                    </li>
                  </ul>
                </li>
                
              </ul>
            </div>
          </div>
        </div>
      </nav>
    </header>
   

<!-- Hero -->
<section class="hero">
  <div class="container">
    <h1 class="display-4 fw-bold">About Infinix</h1>
    <p class="lead">Innovating smartphones, laptops, and lifestyle technology worldwide.</p>
  </div>
</section>

<!-- About Section -->
<section class="py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">Who We Are</h2>
    <p class="lead">Infinix Mobility adalah brand teknologi global yang fokus pada smartphone, laptop, dan perangkat pintar dengan desain stylish dan performa tinggi untuk generasi muda. Didirikan pada tahun 2013, Infinix terus berkembang dengan misi menghadirkan teknologi mutakhir dengan harga terjangkau.</p>
  </div>
</section>



<!-- History Timeline -->
<section id="history" class="py-5">
  <div class="container">
    <h2 class="fw-bold text-center mb-5">Our Journey</h2>
    <div class="timeline">
      <div class="timeline-item left">
        <h5>2013</h5>
        <p>Infinix didirikan dan meluncurkan smartphone pertamanya.</p>
      </div>
      <div class="timeline-item right">
        <h5>2015</h5>
        <p>Memperkenalkan seri Note untuk pengguna produktif.</p>
      </div>
      <div class="timeline-item left">
        <h5>2019</h5>
        <p>Meluncurkan seri Zero dengan kamera flagship.</p>
      </div>
      <div class="timeline-item right">
        <h5>2021</h5>
        <p>Memperluas produk ke laptop dan aksesori pintar.</p>
      </div>
      <div class="timeline-item left">
        <h5>2024</h5>
        <p>Menjadi salah satu brand smartphone populer di Asia & Afrika.</p>
      </div>
    </div>
  </div>
</section>


<!-- Contact -->
<section id="contact" class="py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">Get in Touch</h2>
    <p class="mb-4">Have questions? Reach out to us anytime.</p>
    <a href="mailto:info@infinix.com" class="btn btn-primary btn-lg">Contact Us</a>
  </div>
</section>

<!-- Footer -->
<footer id="footer" class="overflow-hidden">
      <div class="container">
        <div class="row">
          <div class="footer-top-area">
            <div class="row d-flex flex-wrap justify-content-between">
              <div class="col-lg-3 col-sm-6 pb-3">
                <div class="footer-menu">
                  <h2>Infinix</h2>
                  <p>Infinix akan salalu berkembang dan maju, jangan lupa ikuti kami untuk menjadi bagian dari Infinix</p>
                  <div class="social-links">
                    <ul class="d-flex list-unstyled">
                      <li>
                        <a href="#">
                          <svg class="facebook">
                            <use xlink:href="#facebook" />
                          </svg>
                        </a>
                      </li>
                      <li>
                        <a href="#">
                          <svg class="instagram">
                            <use xlink:href="#instagram" />
                          </svg>
                        </a>
                      </li>
                      <li>
                        <a href="#">
                          <svg class="twitter">
                            <use xlink:href="#twitter" />
                          </svg>
                        </a>
                      </li>
                      <li>
                        <a href="#">
                          <svg class="linkedin">
                            <use xlink:href="#linkedin" />
                          </svg>
                        </a>
                      </li>
                      <li>
                        <a href="#">
                          <svg class="youtube">
                            <use xlink:href="#youtube" />
                          </svg>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-lg-2 col-sm-6 pb-3">
                <div class="footer-menu text-uppercase">
                  <h5 class="widget-title pb-2">Quick Links</h5>
                  <ul class="menu-list list-unstyled text-uppercase">
                    <li class="menu-item pb-2">
                      <a href="#">Home</a>
                    </li>
                    <li class="menu-item pb-2">
                      <a href="#">About</a>
                    </li>
                    <li class="menu-item pb-2">
                      <a href="#">Shop</a>
                    </li>
                    <li class="menu-item pb-2">
                      <a href="#">Blogs</a>
                    </li>
                    <li class="menu-item pb-2">
                      <a href="#">Contact</a>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="col-lg-3 col-sm-6 pb-3">
                <div class="footer-menu text-uppercase">
                  <h5 class="widget-title pb-2">Bantuan & informasi bantuan</h5>
                  <ul class="menu-list list-unstyled">
                    <li class="menu-item pb-2">
                      <a href="#">Lacak Pesanan Anda</a>
                    </li>
                    <li class="menu-item pb-2">
                      <a href="#">Kebijakan Pengembalian Barang</a>
                    </li>
                    <li class="menu-item pb-2">
                      <a href="#">Pengiriman + Penyerahan Barang</a>
                    </li>
                    <li class="menu-item pb-2">
                      <a href="#">Kontak kami</a>
                    </li>
                    <li class="menu-item pb-2">
                      <a href="#">Pertanyaan</a>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="col-lg-3 col-sm-6 pb-3">
                <div class="footer-menu contact-item">
                  <h5 class="widget-title text-uppercase pb-2">Kontak Kami</h5>
                  <p>Apa Ada Pendapat Atau Saran? <a href="mailto:">infinix.@id.gmail.com</a>
                  </p>
                  <p>Butuh Bantuan? Bisa hubungi. <a href="">+62-7896-2323</a>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <hr>
    </footer>
<script src="js/jquery-1.11.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="js/plugins.js"></script>
    <script type="text/javascript" src="js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
