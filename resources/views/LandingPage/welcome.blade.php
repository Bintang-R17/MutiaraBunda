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

/* Utility Classes */
.text-slate-400 { color: var(--slate-400); }
.text-slate-500 { color: var(--slate-600); }
.text-slate-600 { color: var(--slate-600); }
.text-slate-900 { color: var(--slate-900); }
.text-primary-light { color: var(--primary-light) !important; }
.bg-primary-soft { background: var(--primary-soft); }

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

/* Override card-premium hover for dark banner */
.card-premium[style*="slate-900"]::before,
.card-premium.bg-premium-dark::before {
  display: none;
}

.card-premium[style*="slate-900"]:hover,
.card-premium.bg-premium-dark:hover {
  transform: none;
  border-color: transparent;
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

/* ===== TEAM/DOCTORS SECTION STYLES ===== */
.doctor-card {
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    border: none !important;
    border-radius: 20px !important;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(15, 118, 110, 0.08);
    background: #fff;
}

.doctor-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 20px 40px rgba(15, 118, 110, 0.15);
}

.doctor-image-wrapper {
    position: relative;
    overflow: hidden;
    height: 280px;
}

.doctor-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.doctor-card:hover .doctor-img {
    transform: scale(1.1);
}

.doctor-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(
        45deg,
        rgba(15, 118, 110, 0.9) 0%,
        rgba(20, 184, 166, 0.9) 100%
    );
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.doctor-card:hover .doctor-overlay {
    opacity: 1;
    visibility: visible;
}

.doctor-info {
    text-align: center;
    color: #ffffff !important;
    transform: translateY(20px);
    transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.doctor-card:hover .doctor-info {
    transform: translateY(0);
}

.doctor-info p {
    margin: 8px 0;
    font-size: 14px;
    font-weight: 500;
    color: #ffffff !important;
    opacity: 0.95;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}

.doctor-info i {
    margin-right: 8px;
    color: #ffffff !important;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.3));
}

.doctor-card .card-body {
    padding: 25px 20px;
    background: #ffffff;
}

.doctor-card .card-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--primary);
    margin-bottom: 8px;
    line-height: 1.3;
}

.doctor-card .text-primary {
    color: var(--primary-light) !important;
    font-weight: 500;
    font-size: 0.95rem;
    margin-bottom: 12px;
}

.experience-badge .badge {
    font-size: 0.8rem;
    font-weight: 500;
    padding: 6px 12px;
    border-radius: 20px;
    background: linear-gradient(45deg, var(--primary), var(--primary-light)) !important;
    border: none;
    color: #ffffff !important;
}

.doctor-card .card-text {
    font-size: 0.9rem;
    color: var(--slate-600);
    line-height: 1.5;
    margin-bottom: 15px;
}

.doctor-actions {
    display: flex;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
}

.doctor-actions .btn {
    font-size: 0.85rem;
    font-weight: 500;
    padding: 8px 16px;
    border-radius: 25px;
    transition: all 0.3s ease;
}

.btn-custom-outline-secondary {
    color: var(--primary);
    border: 2px solid var(--primary);
    background: transparent;
}

.btn-custom-outline-secondary:hover {
    background: var(--primary);
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(15, 118, 110, 0.3);
}

.btn-custom-secondary {
    background: linear-gradient(45deg, var(--primary), var(--primary-light));
    border: none;
    color: #ffffff;
}

.btn-custom-secondary:hover {
    background: linear-gradient(45deg, #0d5b56, #11ac9f);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(15, 118, 110, 0.3);
    color: #ffffff;
}

/* Team Section Call to Action */
#bidan .bg-light {
    background: linear-gradient(135deg, #f8fdfd 0%, #e6f7f7 100%) !important;
    border: 2px solid rgba(15, 118, 110, 0.1);
    position: relative;
    overflow: hidden;
}

#bidan .bg-light::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(15, 118, 110, 0.03) 0%, transparent 70%);
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-10px) rotate(2deg); }
}

#bidan h4 {
    color: var(--primary);
    font-weight: 600;
    margin-bottom: 15px;
}

#bidan .bg-light p {
    color: var(--slate-600);
    font-size: 1rem;
    line-height: 1.6;
}

/* Responsive Design for Team Cards */
@media (max-width: 768px) {
    .doctor-image-wrapper {
        height: 250px;
    }
    
    .doctor-card .card-body {
        padding: 20px 15px;
    }
    
    .doctor-info p {
        font-size: 13px;
    }
    
    .doctor-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .doctor-actions .btn {
        width: 100%;
        margin-bottom: 5px;
    }
}

@media (max-width: 576px) {
    .doctor-image-wrapper {
        height: 220px;
    }
    
    .doctor-card .card-title {
        font-size: 1.1rem;
    }
}

.bg-custom-tosca {
    background-color: #14B8A6 !important;
}

/* ===== CTA KONSULTASI ===== */
.cta-konsultasi {
    background: linear-gradient(135deg, #f0fdfa 0%, #e0f7f5 50%, #f0fdfa 100%);
    border: 1px solid rgba(15, 118, 110, 0.1);
    border-radius: 24px;
    padding: 3rem 2rem;
    position: relative;
    overflow: hidden;
}

.cta-konsultasi::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(20, 184, 166, 0.08) 0%, transparent 70%);
    border-radius: 50%;
}

.cta-konsultasi::after {
    content: '';
    position: absolute;
    bottom: -40%;
    left: -10%;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(14, 165, 233, 0.06) 0%, transparent 70%);
    border-radius: 50%;
}

.cta-icon-pulse {
    display: inline-block;
    animation: gentlePulse 2s ease-in-out infinite;
}

@keyframes gentlePulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.85; }
}

.btn-cta-primary {
    display: inline-flex;
    align-items: center;
    padding: 14px 32px;
    background: linear-gradient(135deg, #0F766E 0%, #14B8A6 100%);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    box-shadow: 0 4px 15px rgba(15, 118, 110, 0.3);
    position: relative;
    z-index: 1;
}

.btn-cta-primary:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(15, 118, 110, 0.4);
    color: #ffffff;
    background: linear-gradient(135deg, #0d6b64 0%, #11ac9f 100%);
}

.btn-cta-primary:active {
    transform: translateY(-1px);
}

.btn-cta-outline {
    display: inline-flex;
    align-items: center;
    padding: 14px 32px;
    background: transparent;
    color: #0F766E;
    border: 2px solid #0F766E;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    position: relative;
    z-index: 1;
}

.btn-cta-outline:hover {
    background: #0F766E;
    color: #ffffff;
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(15, 118, 110, 0.3);
}

.btn-cta-outline:active {
    transform: translateY(-1px);
}

/* ===== CONTACT SECTION ===== */
.contact-section {
    padding: 100px 0;
    background: linear-gradient(180deg, #ffffff 0%, var(--slate-50, #F8FAFC) 100%);
}

.contact-badge {
    display: inline-block;
}

.contact-badge span {
    display: inline-flex;
    align-items: center;
    padding: 6px 16px;
    background: rgba(15, 118, 110, 0.06);
    color: #0F766E;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}

.contact-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #0F172A;
    letter-spacing: -0.02em;
    margin-bottom: 1rem;
}

.contact-subtitle {
    font-size: 1.1rem;
    color: #64748B;
    line-height: 1.7;
}

.contact-card {
    background: #ffffff;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 2.5rem 2rem;
    text-align: center;
    height: 100%;
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    position: relative;
    overflow: hidden;
}

.contact-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #0F766E, #14B8A6);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.contact-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(15, 118, 110, 0.1);
    border-color: rgba(15, 118, 110, 0.2);
}

.contact-card:hover::before {
    transform: scaleX(1);
}

.contact-card-icon {
    width: 64px;
    height: 64px;
    background: rgba(15, 118, 110, 0.06);
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #0F766E;
    margin-bottom: 1.25rem;
    transition: all 0.3s ease;
}

.contact-card:hover .contact-card-icon {
    background: #0F766E;
    color: #ffffff;
    transform: scale(1.08);
}

.contact-card-title {
    font-weight: 600;
    font-size: 1.1rem;
    color: #0F172A;
    margin-bottom: 0.75rem;
}

.contact-card-text {
    color: #64748B;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 0;
}

.contact-card-text a {
    color: #64748B;
    text-decoration: none;
    transition: color 0.3s ease;
}

.contact-card-text a:hover {
    color: #0F766E;
}

/* Social Links */
.social-label {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    font-weight: 600;
    color: #94A3B8;
    margin-bottom: 1.25rem;
}

.social-links {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}

.social-btn {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    background: #ffffff;
    color: #475569;
    border: 1px solid #E2E8F0;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.social-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    color: #0F766E;
    border-color: rgba(15, 118, 110, 0.3);
}

.social-whatsapp:hover {
    background: #25D366;
    color: #ffffff !important;
    border-color: #25D366;
}

@media (max-width: 768px) {
    .cta-konsultasi {
        padding: 2rem 1.5rem;
    }
    
    .btn-cta-primary,
    .btn-cta-outline {
        width: 100%;
        justify-content: center;
        padding: 12px 24px;
    }
    
    .contact-title {
        font-size: 2rem;
    }
    
    .contact-card {
        padding: 2rem 1.5rem;
    }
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