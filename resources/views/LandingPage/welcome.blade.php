<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($siteSetting?->site_name ?? 'BPM Mutiara Bunda') . ' - Bidan Praktek Mandiri Terpercaya')</title>
    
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
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
<style>
/* Premium Design System */
:root {
  --primary: #0F766E; /* Deep Clinical Teal */
  --primary-light: #14B8A6; /* Vibrant Mint */
  --primary-soft: rgba(20, 184, 166, 0.05); /* Ultra Soft Mint */
  --secondary: #0EA5E9; /* Corporate Blue */
  --accent: #F59E0B; /* Clinical Gold */
  --slate-50: #F8FAFC;
  --slate-100: #F1F5F9;
  --slate-200: #E2E8F0;
  --slate-400: #94A3B8;
  --slate-600: #475569;
  --slate-900: #0F172A; /* Rich Navy */
  --white: #FFFFFF;
  --glass: rgba(255, 255, 255, 0.7);
  --glass-border: rgba(255, 255, 255, 0.3);
  --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
  --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
  --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
  --shadow-xl: 0 25px 50px -12px rgb(0 0 0 / 0.15);
  --radius-xl: 2.5rem;
}

body {
  font-family: 'Outfit', sans-serif;
  color: var(--slate-900);
  background-color: var(--white);
  line-height: 1.7;
  -webkit-font-smoothing: antialiased;
  overflow-x: hidden;
}

/* Texture Overlay */
body::before {
  content: "";
  position: fixed;
  top: 0; left: 0; width: 100%; height: 100%;
  background-image: url("https://www.transparenttextures.com/patterns/p6.png");
  opacity: 0.03;
  pointer-events: none;
  z-index: 9999;
}

/* Base Layout */
section {
  padding: 120px 0;
  position: relative;
  overflow: hidden;
}

.bg-premium-slate { background-color: var(--slate-50); }
.bg-premium-dark { background-color: var(--slate-900); color: var(--white); }

/* Advanced Typography */
.display-title {
  font-weight: 800;
  letter-spacing: -0.04em;
  line-height: 1.1;
  color: var(--slate-900);
}

.section-title {
  font-weight: 700;
  font-size: 2.5rem;
  margin-bottom: 2rem;
  letter-spacing: -0.02em;
  color: var(--slate-900);
}

.text-gradient {
  background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  display: inline-block;
}

.text-slate-500 { color: var(--slate-600); }

/* Premium Components */
.btn-premium {
  padding: 1rem 2.5rem;
  border-radius: 9999px;
  font-weight: 700;
  text-transform: uppercase;
  font-size: 0.85rem;
  letter-spacing: 0.05em;
  transition: all 0.5s cubic-bezier(0.19, 1, 0.22, 1);
  display: inline-flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
  position: relative;
  overflow: hidden;
}

.btn-premium-primary {
  background: var(--primary);
  color: var(--white);
  border: none;
  box-shadow: 0 10px 20px -5px rgba(15, 118, 110, 0.4);
}

.btn-premium-primary:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 30px -10px rgba(15, 118, 110, 0.5);
  background: var(--primary-light);
  color: var(--white);
}

.btn-premium-outline {
  background: transparent;
  border: 2px solid var(--primary);
  color: var(--primary);
}

.btn-premium-outline:hover {
  background: var(--primary);
  color: var(--white);
}

/* Interactive Cards */
.card-premium {
  background: var(--white);
  border: 1px solid var(--slate-100);
  border-radius: var(--radius-xl);
  padding: 3rem;
  transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
  height: 100%;
  position: relative;
  z-index: 1;
}

.card-premium::before {
  content: '';
  position: absolute;
  top: 0; left: 0; width: 100%; height: 100%;
  background: linear-gradient(135deg, var(--white) 0%, var(--slate-50) 100%);
  border-radius: inherit;
  z-index: -1;
  opacity: 0;
  transition: opacity 0.6s ease;
}

.card-premium:hover {
  transform: translateY(-15px) scale(1.02);
  box-shadow: var(--shadow-xl);
  border-color: var(--primary-light);
}

.card-premium:hover::before {
  opacity: 1;
}

.card-icon-box {
  width: 80px;
  height: 80px;
  background: var(--primary-soft);
  color: var(--primary);
  border-radius: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
  margin-bottom: 2rem;
  transition: all 0.3s ease;
}

.card-premium:hover .card-icon-box {
  background: var(--primary);
  color: var(--white);
  transform: rotate(5deg);
}

/* Navbar Premium */
.navbar {
  padding: 1.5rem 0;
  transition: all 0.5s ease;
}

.navbar.scrolled {
  background: var(--glass);
  backdrop-filter: blur(20px);
  padding: 0.75rem 0;
  box-shadow: var(--shadow-md);
  border-bottom: 1px solid var(--glass-border);
}

/* Decorations */
.blur-decor {
  position: absolute;
  border-radius: 50%;
  filter: blur(100px);
  z-index: 0;
  pointer-events: none;
  opacity: 0.4;
}

.decor-primary { background: var(--primary-light); }
.decor-secondary { background: var(--secondary); }

/* Animations Base (Wait for JS) */
.reveal {
  opacity: 0;
}

/* Responsive */
@media (max-width: 991px) {
  section { padding: 80px 0; }
  .section-title { font-size: 2rem; }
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

    <!-- GSAP Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    
    @stack('scripts')

<script>
document.addEventListener("DOMContentLoaded", function () {
  // 1. GSAP Reveal Animations

  // 2. GSAP Reveal Animations
  gsap.registerPlugin(ScrollTrigger);

  const revealElements = document.querySelectorAll(".reveal, .card-premium, .section-title, .about-image-stack");
  
  revealElements.forEach((el) => {
    gsap.fromTo(el, 
      { 
        opacity: 0, 
        y: 60,
        scale: 0.98 
      }, 
      {
        opacity: 1,
        y: 0,
        scale: 1,
        duration: 1.2,
        ease: "power4.out",
        scrollTrigger: {
          trigger: el,
          start: "top 88%",
          toggleActions: "play none none none"
        }
      }
    );
  });

  // 3. Navbar scroll effect
  const navbar = document.querySelector(".navbar");
  window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
  });

  // 4. Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function (e) {
      const targetId = this.getAttribute("href");
      if (targetId && targetId !== "#") {
        e.preventDefault();
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
          window.scrollTo({
            top: targetElement.offsetTop - 80,
            behavior: "smooth"
          });
        }
      }
    });
  });

  // 5. Magnetic Hover Effect
  const magneticItems = document.querySelectorAll(".btn-premium, .card-icon-box, .footer-social-btn");
  magneticItems.forEach(item => {
    item.addEventListener("mousemove", (e) => {
      const { left, top, width, height } = item.getBoundingClientRect();
      const x = (e.clientX - left - width / 2) * 0.4;
      const y = (e.clientY - top - height / 2) * 0.4;
      
      gsap.to(item, {
        x: x,
        y: y,
        duration: 0.6,
        ease: "power2.out"
      });
    });

    item.addEventListener("mouseleave", () => {
      gsap.to(item, {
        x: 0,
        y: 0,
        duration: 0.7,
        ease: "elastic.out(1, 0.3)"
      });
    });
  });

  // 6. Mobile navbar close on link click
  const menuToggle = document.getElementById("navbarNav");
  if (menuToggle) {
    const bsCollapse = new bootstrap.Collapse(menuToggle, { toggle: false });
    document.querySelectorAll(".navbar-nav .nav-link:not(.dropdown-toggle)").forEach((l) => {
      l.addEventListener("click", () => {
        if (window.innerWidth < 992) {
          bsCollapse.hide();
        }
      });
    });
  }
});
</script>
</body>
</html>