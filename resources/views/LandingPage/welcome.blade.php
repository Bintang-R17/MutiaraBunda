<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Klinik Mutiara Bunda - Pelayanan Kesehatan Terpercaya')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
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
            @include('LandingPage.section.about')

            <!-- Contact Section -->
            @include('LandingPage.section.contact')

            <!-- Map Section -->
            @include('LandingPage.section.map')
        @endif
    </main>

    <!-- Footer -->
    @include('LandingPage.partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    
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

        // Navbar scroll effect
        window.addEventListener("scroll", function () {
            const navbar = document.querySelector(".navbar");
            if (window.scrollY > 50) {
                navbar.classList.add("scrolled", "bg-white", "shadow-sm");
            } else {
                navbar.classList.remove("scrolled", "bg-white", "shadow-sm");
            }
        });

        // Animation on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll(".card, .section-title, .testimonial-card");
            elements.forEach((element) => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.3;
                if (elementPosition < screenPosition) {
                    element.classList.add("fade-in");
                }
            });
        }

        window.addEventListener("load", animateOnScroll);
        window.addEventListener("scroll", animateOnScroll);
    </script>
</body>
</html>