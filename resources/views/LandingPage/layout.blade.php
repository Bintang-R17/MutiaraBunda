<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $siteSetting?->site_name ?? 'BPM Mutiara Bunda')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        clinic: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            teal: '#0d9488',
                            tealDark: '#0f766e',
                            orange: '#f97316',
                            orangeDark: '#ea580c',
                            sand: '#faf9f6',
                            charcoal: '#334155'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: theme('colors.clinic.sand');
            color: theme('colors.clinic.charcoal');
        }
        ::selection {
            background: theme('colors.clinic.teal');
            color: white;
        }
    </style>
</head>
<body class="antialiased">

    @include('LandingPage.partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('LandingPage.partials.footer')

</body>
</html>
