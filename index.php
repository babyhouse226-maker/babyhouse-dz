<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Baby House - Love & Care & Grow</title>
  <link rel="stylesheet" href="css.css" />
  <link rel="icon" type="image" href="babyhouse.jpg">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body>
 
<!--  NAVBAR -->
<nav class="navbar" id="navbar">
  <div class="nav-logo"> 
    <img src="babyhouse.jpg" alt="Baby House Logo" class="logo-img" />
  </div>
  <ul class="nav-links" id="navLinks">
    <li><a href="#home"     class="nav-link active">Home</a></li>
    <li><a href="#about"    class="nav-link">About</a></li>
    <li><a href="#products" class="nav-link">Products</a></li>
    <li><a href="#contact"  class="nav-link">Contact</a></li>
  </ul>
  <div class="nav-icons">
    <button class="icon-btn" id="searchToggle" title="Search">
      <i class="fas fa-search"></i>
    </button>
    <button class="icon-btn" id="wishlistBtn" title="Wishlist">
      <i class="fas fa-heart"></i>
      <span class="badge" id="wishBadge">0</span>
    </button>
    <button class="icon-btn" id="cartBtn" title="Cart">
      <i class="fas fa-shopping-cart"></i>
      <span class="badge" id="cartBadge">0</span>
    </button>
    <button class="icon-btn" id="accountBtn" title="Account">
      <i class="fas fa-user"></i>
    </button>
    <button class="hamburger" id="hamburger"><i class="fas fa-bars"></i></button>
  </div>
</nav>
 
<!-- Search Bar -->
<div class="search-bar" id="searchBar">
  <input type="text" id="searchInput" placeholder="Search for baby products..." />
  <button id="searchBtn"><i class="fas fa-search"></i></button>
  <button id="closeSearch"><i class="fas fa-times"></i></button>
</div>
 
<!-- HERO -->
<section class="hero" id="home">
  <div class="hero-bg">
    <img src="aminajpg.jpg" alt="Hero Background" class="hero-bg-img" />
    <div class="hero-overlay"></div>
  </div>
  <div class="hero-content">
    <h1 class="hero-title">Welcome To<br/><span>Baby House</span></h1>
    <p class="hero-sub">Love &amp; Care &amp; Grow</p>
    <p class="hero-desc">Make Your Baby Smile With Our Cute And Comfortable Products.</p>
    <div class="hero-btns">
      <button class="btn-primary" onclick="scrollToSection('products')">
        Shop Now <i class="fas fa-arrow-right"></i>
      </button>
      <button class="btn-outline" onclick="scrollToSection('about')">Learn More</button>
  </div>
</section>
 
<!-- CATEGORIES  -->
<section class="categories" id="categories">
  <h2 class="section-title">Shop By Category</h2>
  <div class="cat-grid">
    <div class="cat-card" onclick="filterProducts('clothes')">
      <div class="cat-icon">👗</div>
      <h3>Clothes</h3>
      <p>Comfy & Cute</p>
    </div>
    <div class="cat-card" onclick="filterProducts('shoes')">
      <div class="cat-icon">👟</div>
      <h3>Shoes</h3>
      <p>Tiny Steps</p>
    </div>
    <div class="cat-card" onclick="filterProducts('toys')">
      <div class="cat-icon">🧸</div>
      <h3>Toys</h3>
      <p>Fun & Learn</p>
    </div>
    <div class="cat-card" onclick="filterProducts('other')">
      <div class="cat-icon">🍼</div>
      <h3>Other</h3>
      <p>Essentials</p>
    </div>
  </div>
</section>
 
<!--  PRODUCTS  -->
<section class="products-section" id="products">
  <div class="products-header">
    <h2 class="section-title">Our Products</h2>
    <div class="filter-bar">
      <button class="filter-btn active" onclick="filterProducts('all')">All</button>
      <button class="filter-btn" onclick="filterProducts('clothes')">Clothes</button>
      <button class="filter-btn" onclick="filterProducts('shoes')">Shoes</button>
      <button class="filter-btn" onclick="filterProducts('toys')">Toys</button>
      <button class="filter-btn" onclick="filterProducts('other')">Other</button>
    </div>
  </div>
  <div class="products-grid" id="productsGrid"></div>
</section>
 
<!-- ABOUT -->
<section class="about-section" id="about">
  <div class="about-video-wrap">
    <video class="about-video" autoplay muted loop playsinline>
      <source src="bibi.mp4" type="video/mp4" />
    </video>
    <div class="about-video-badges">
      <div class="ab-badge"> Best Baby Store 2026</div>
      <div class="ab-badge"> 100% Safe Materials</div>
    </div>
  </div>
  <div class="about-text">
    <h2>About <span>Baby House</span></h2>
    <p>At Baby House, we treat every baby like our own. With love, care, and attention, we provide safe and comfortable clothes and toys. We aim to create a beautiful world for every child, full of happiness, warmth, and love.</p>
    <ul class="about-list">
      <li><i class="fas fa-check-circle"></i> Premium quality, safe for babies</li>
      <li><i class="fas fa-check-circle"></i> Fast & secure delivery</li>
      <li><i class="fas fa-check-circle"></i> 30-day return policy</li>
      <li><i class="fas fa-check-circle"></i> Expert customer support</li>
    </ul>
    <button class="btn-primary" onclick="scrollToSection('products')">Explore Products</button>
  </div>
</section>
 
<!-- TESTIMONIALS -->
<section class="testimonials">
  <h2 class="section-title">What Parents Say 💬</h2>
  <div class="testi-grid">
    <div class="testi-card">
      <div class="stars">★★★★★</div>
      <p>".تجربة شراء ناجحة، الملابس جميلة ومريحة لطفلي،وسأكرر الشراء بإذن الله"</p>
      <div class="testi-author"><span class="testi-avatar"></span> Sarah </div>
    </div>
    <div class="testi-card">
      <div class="stars">★★★★★</div>
      <p>"Honestly great products, very good quality and affordable prices. I’m 100% satisfied."</p>
      <div class="testi-author"><span class="testi-avatar"></span> Aya</div>
    </div>
    <div class="testi-card">
      <div class="stars">★★★★★</div>
      <p>".طفلي سعيد جداً بمنتجاتكم، وقد فاقت توقعاتي من حيث الجودة. شكراً لكم"</p>
      <div class="testi-author"><span class="testi-avatar"></span> معاذ ابراهيم</div>
    </div>
  </div>
</section>
 
<!--CONTACT  -->
<section class="contact-section" id="contact">
  <h2 class="section-title">Contact Us</h2>
  <div class="contact-wrapper">
    <div class="contact-info">
      <h3>Get In Touch </h3>
      <p><i class="fas fa-map-marker-alt"></i>Zougala District ,Miliana_Aïn Defla</p>
      <p><i class="fas fa-phone"></i> +213 663072494</p>
      <p><i class="fas fa-envelope"></i>babyhouse226@gmail.com</p>
      <div class="social-links">
        <a href="https://www.facebook.com/share/18Z8oAn1KN/"><i class="fab fa-facebook"></i></a>
        <a href="https://www.instagram.com/a_m_in_a337?utm_source=qr&igsh=MXVjdHF2dGZ3MWZlOA=="><i class="fab fa-instagram"></i></a>
        <a href="https://wa.me/qr/AKZ2PKLXR7DFA1"><i class="fab fa-whatsapp"></i></a>
      </div>
    </div>
    <form class="contact-form" onsubmit="handleContact(event)">
      <input type="text"  placeholder="Your Name"    required />
      <input type="email" placeholder="Your Email"   required />
      <textarea placeholder="Your Message" rows="4"  required></textarea>
      <button type="submit" class="btn-primary">
        Send Message <i class="fas fa-paper-plane"></i>
      </button>
    </form>
  </div>
</section>
 
<!-- FOOTER -->
<footer class="footer">
  <div class="footer-content">
    <div class="footer-brand">
      <img src="babyhouse.jpg" alt="Baby House" class="footer-logo-img" />
      <p>Love & Care & Grow</p>
    </div>
    <div class="footer-links">
      <h4>Quick Links</h4>
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#products">Products</a>
      <a href="#contact">Contact</a>
    </div>
    <div class="footer-links">
      <h4>Categories</h4>
      <a href="#">Clothes</a>
      <a href="#">Shoes</a>
      <a href="#">Toys</a>
      <a href="#">Other</a>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 Baby House. All rights reserved. Made with ❤️ for little ones.</p>
  </div>
</footer>
 
<!--  MODALS  -->
<!-- Cart -->
<div class="modal-overlay" id="cartModal">
  <div class="modal">
    <div class="modal-header">
      <h2><i class="fas fa-shopping-cart"></i> Shopping Cart</h2>
      <button class="modal-close" onclick="closeModal('cartModal')"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body" id="cartItems"></div>
    <div class="modal-footer">
      <div class="cart-total">Total: <span id="cartTotal">0</span> DA</div>
      <button class="btn-primary" onclick="checkout()">Checkout <i class="fas fa-credit-card"></i></button>
    </div>
  </div>
</div>
 
<!-- Wishlist -->
<div class="modal-overlay" id="wishlistModal">
  <div class="modal">
    <div class="modal-header">
      <h2><i class="fas fa-heart"></i> My Wishlist</h2>
      <button class="modal-close" onclick="closeModal('wishlistModal')"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body" id="wishlistItems"></div>
  </div>
</div>
 
<!-- Account -->
<div class="modal-overlay" id="accountModal">
  <div class="modal account-modal">
    <div class="modal-header">
      <h2><i class="fas fa-user"></i> My Account</h2>
      <button class="modal-close" onclick="closeModal('accountModal')"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body">
      <div class="account-tabs">
        <button class="tab-btn active" onclick="switchTab('login')">Login</button>
        <button class="tab-btn" onclick="switchTab('register')">Register</button>
      </div>
      <div id="loginForm" class="tab-content active">
        <input type="email"    id="loginEmail" placeholder="Email" />
        <input type="password" id="loginPass"  placeholder="Password" />
        <button class="btn-primary full-btn" onclick="login()">Login</button>
      </div>
      <div id="registerForm" class="tab-content">
        <input type="text"     id="regName"  placeholder="Full Name" />
        <input type="email"    id="regEmail" placeholder="Email" />
        <input type="password" id="regPass"  placeholder="Password" />
        <button class="btn-primary full-btn" onclick="register()">Create Account</button>
      </div>
    </div>
  </div>
</div>
 
<!-- Product Detail -->
<div class="modal-overlay" id="productModal">
  <div class="modal product-modal">
    <button class="modal-close" onclick="closeModal('productModal')"><i class="fas fa-times"></i></button>
    <div id="productModalContent"></div>
  </div>
</div>
 
<!-- Toast -->
<div class="toast" id="toast"></div>
 
<!-- Scroll Top -->
<button class="scroll-top" id="scrollTop" onclick="scrollToTop()">
  <i class="fas fa-arrow-up"></i>
</button>
<script src="script.js?v=2"></script>
</body>
</html>