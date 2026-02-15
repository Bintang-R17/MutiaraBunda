<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($siteSetting->site_name ?? 'Klinik Mutiara Bunda') . ' - Pelayanan Kesehatan Terpercaya')</title>
    
    @if($siteSetting && $siteSetting->meta_description)
        <meta name="description" content="{{ $siteSetting->meta_description }}">
    @endif
    
    @if($siteSetting && $siteSetting->meta_keywords)
        <meta name="keywords" content="{{ $siteSetting->meta_keywords }}">
    @endif
    
    @if($siteSetting && $siteSetting->favicon_path)
        <link rel="icon" type="image/png" href="{{ asset($siteSetting->favicon_path) }}">
    @endif
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
/* Definisi Warna */
:root {
  --primary-color: #008080; /* Teal */
  --secondary-color: #40E0D0; /* Turquoise */
  --primary-hover: #006666; /* Teal lebih gelap untuk hover */
  --secondary-hover: #30B0A0; /* Turquoise lebih gelap untuk hover */
  --light-teal: #e6f3f3; /* Background warna teal yang sangat ringan */
  --white: #ffffff;
  --dark: #212529;
  --gray: #6c757d;
  --light-gray: #f8f9fa;
  --accent-color: #ffc107;
}

/* Section Lokasi */
.map-section {
  background-color: var(--light-teal);
  padding: 60px 0;
}

.section-title {
  color: var(--primary-color);
  position: relative;
  margin-bottom: 30px;
  font-weight: 600;
  padding-bottom: 15px;
}

.section-title::after {
  content: '';
  position: absolute;
  left: 50%;
  bottom: 0;
  transform: translateX(-50%);
  width: 80px;
  height: 3px;
  background-color: var(--primary-color);
}

.maps-container-wrapper {
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.maps-container-wrapper iframe {
  width: 100%;
  height: 450px;
  display: block;
}

.alamat-info {
  background-color: var(--white);
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
  height: 100%;
}

.alamat-header {
  display: flex;
  align-items: center;
  margin-bottom: 20px;
}

.location-icon {
  color: var(--primary-color);
  font-size: 24px;
  margin-right: 10px;
}

.alamat-header h3 {
  color: var(--primary-color);
  margin: 0;
  font-size: 1.5rem;
  font-weight: 600;
}

.facility-name {
  color: var(--dark);
  margin-bottom: 15px;
  font-weight: 600;
}

.address-line, .phone-line, .hours-line {
  display: flex;
  align-items: center;
  margin-bottom: 10px;
  color: var(--gray);
}

.address-line i, .phone-line i, .hours-line i {
  margin-right: 10px;
  color: var(--primary-color);
}

.phone-line a {
  color: var(--primary-color);
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s;
}

.phone-line a:hover {
  color: var(--primary-hover);
}

.maps-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 20px;
}

.btn-custom-secondary {
  background-color: var(--secondary-color);
  color: var(--white);
  border: none;
  padding: 8px 16px;
  border-radius: 5px;
  transition: all 0.3s;
  font-weight: 500;
  text-decoration: none;
}

.btn-custom-secondary:hover {
  background-color: var(--secondary-hover);
  color: var(--white);
}

.btn-custom-outline-secondary {
  background-color: transparent;
  color: var(--primary-color);
  border: 1px solid var(--primary-color);
  padding: 8px 16px;
  border-radius: 5px;
  transition: all 0.3s;
  font-weight: 500;
  text-decoration: none;
}

.btn-custom-outline-secondary:hover {
  background-color: var(--primary-color);
  color: var(--white);
}

.rating-section {
  margin-top: 20px;
}

.stars {
  display: flex;
  align-items: center;
}

.stars i {
  color: #FFD700; /* Warna bintang */
  margin-right: 2px;
}

.rating-text {
  margin-left: 5px;
  font-weight: 600;
  color: var(--dark);
}

.review-count {
  color: var(--gray);
  font-size: 0.85rem;
}

/* Footer Styles */
footer {
  background-color: var(--primary-color) !important;
  color: var(--white);
}

footer h5 {
  font-weight: 600;
  margin-bottom: 20px;
  color: var(--white);
}

footer p {
  color: rgba(255, 255, 255, 0.7);
}

.footer-links ul li a {
  color: rgba(255, 255, 255, 0.7);
  text-decoration: none;
  transition: color 0.3s;
}

.footer-links ul li a:hover {
  color: var(--secondary-color);
}

.footer-links a {
  color: rgba(255, 255, 255, 0.7);
  text-decoration: none;
  transition: color 0.3s;
}

.footer-links a:hover {
  color: white;
}

.social-icons {
  display: flex;
  gap: 15px;
  margin-top: 20px;
}

.social-icons a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  background-color: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  color: var(--white);
  transition: all 0.3s;
}

.social-icons a:hover {
  background-color: var(--secondary-color);
  color: var(--primary-color);
}

.social-icons i {
  font-size: 1.5rem;
  margin-right: 15px;
  color: rgba(255, 255, 255, 0.7);
  transition: color 0.3s;
}

.social-icons i:hover {
  color: white;
}

footer hr {
  background-color: rgba(255, 255, 255, 0.1);
}

.logo-img {
  height: 60px;
  width: auto;
}

/* Navbar Styling */
.navbar {
  padding: 0.5rem 0;
  transition: all 0.3s ease;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.nav-link {
  font-weight: 500;
  color: #333 !important;
  padding: 0.5rem 1rem !important;
  position: relative;
  transition: all 0.3s ease;
}

.nav-link:hover,
.nav-link.active {
  color: #1a76d2 !important;
}

.nav-link.active:after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 1rem;
  width: calc(100% - 2rem);
  height: 2px;
  background: #1a76d2;
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
  .navbar-collapse {
    padding: 1rem 0;
    background: white;
    border-radius: 0 0 10px 10px;
    box-shadow: 0 5px 10px rgba(0,0,0,0.1);
  }

  .nav-item {
    margin: 0.2rem 0;
  }

  .nav-link {
    padding: 0.5rem 1.5rem !important;
  }
}

.custom-primary-text {
  color: var(--primary-color);
}

.custom-secondary-text {
  color: var(--secondary-color);
}

/* Tombol utama */
.btn-custom-primary {
  background-color: var(--primary-color);
  color: #fff;
  border: none;
  transition: background-color 0.3s ease, color 0.3s ease;
}

.btn-custom-primary:hover {
  background-color: var(--primary-hover);
  color: #fff;
}

.bg-light-blue {
  background-color: #f0f7ff;
}

.bg-light-green {
  background-color: #f0fff5;
}

.hero-section {
  padding-top: 120px;
  padding-bottom: 80px;
  background: linear-gradient(
    135deg,
    rgba(13, 110, 253, 0.1) 0%,
    rgba(25, 135, 84, 0.1) 100%
  );
}

.card {
  transition: transform 0.3s, box-shadow 0.3s;
  border: none;
  border-radius: 12px;
  overflow: hidden;
}

.card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.feature-icon {
  font-size: 3rem;
  color: var(--secondary-color);
  margin-bottom: 1rem;
}

.doctor-img {
  height: 300px;
  object-fit: cover;
}

.testimonial-card {
  position: relative;
  padding: 30px;
  border-radius: 10px;
  background-color: white;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.testimonial-card::before {
  content: "\201C";
  font-size: 80px;
  position: absolute;
  top: -10px;
  left: 10px;
  color: rgba(13, 110, 253, 0.1);
  z-index: 0;
}

.jumbotron-bg {
  background: linear-gradient(to right, #e8f8f6, #fdfdfd);
}

.hero-image {
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  border-radius: 20px;
}

.bg-custom-tosca {
  background-color: #2BBBAD !important;
}
</style>
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    @include('LandingPage.partials.navbar')

    <!-- Main Content -->
    <main>
        @yield('content', '')
        
        <!-- Default Content jika tidak ada yield content -->
        @if(!View::hasSection('content'))
            <!-- Hero Section -->
            @include('LandingPage.section.hero')

            <!-- Services Section -->
            @include('LandingPage.section.services')

            <!-- Facilities Section -->
            @include('LandingPage.section.facilities')

            <!-- Doctors Section -->
            @include('LandingPage.section.team')

            <!-- About Section -->
            @include('LandingPage.section.about')

            <!-- Testimonials Section -->
            @include('LandingPage.section.testimonials')

            <!-- Contact Section -->
            @include('LandingPage.section.contact')

            <!-- Map Section -->
            @include('LandingPage.section.map')
        @endif
    </main>

    <!-- Footer -->
    @include('LandingPage.partials.footer')

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')

    <script>
      // Smooth scrolling untuk link anchor
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();

    const targetId = this.getAttribute("href");
    const targetElement = document.querySelector(targetId);

    if (targetElement) {
      window.scrollTo({
        top: targetElement.offsetTop - 80,
        behavior: "smooth",
      });
    }
  });
});

// Mengaktifkan scrollspy untuk navigasi
document.addEventListener("DOMContentLoaded", function () {
  const navItems = document.querySelectorAll(".navbar-nav .nav-link");

  window.addEventListener("scroll", () => {
    let current = "";
    const sections = document.querySelectorAll("section");

    sections.forEach((section) => {
      const sectionTop = section.offsetTop;
      const sectionHeight = section.clientHeight;

      if (window.pageYOffset >= sectionTop - 100) {
        current = section.getAttribute("id");
      }
    });

    navItems.forEach((item) => {
      item.classList.remove("active");
      if (item.getAttribute("href") === `#${current}`) {
        item.classList.add("active");
      }
    });
  });
});

// Animasi navbar saat scroll
window.onscroll = function () {
  if (document.body.scrollTop > 50 || document.documentElement.scrollTop > 50) {
    document.querySelector(".navbar").classList.add("bg-white", "shadow-sm");
  } else {
    document.querySelector(".navbar").classList.remove("bg-white", "shadow-sm");
  }
};

  // Navbar scroll effect
  window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });

  // Smooth scrolling for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      
      const targetId = this.getAttribute('href');
      const targetElement = document.querySelector(targetId);
      
      if (targetElement) {
        window.scrollTo({
          top: targetElement.offsetTop - 80,
          behavior: 'smooth'
        });
      }
    });
  });

  // Animation on scroll
  function animateOnScroll() {
    const elements = document.querySelectorAll('.card, .section-title, .testimonial-card');
    
    elements.forEach(element => {
      const elementPosition = element.getBoundingClientRect().top;
      const screenPosition = window.innerHeight / 1.3;
      
      if (elementPosition < screenPosition) {
        element.classList.add('fade-in');
      }
    });
  }

  window.addEventListener('load', animateOnScroll);
  window.addEventListener('scroll', animateOnScroll);
</script>
</body>
</html>