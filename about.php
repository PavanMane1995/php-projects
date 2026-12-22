<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Time2Teleport</title>

    <!-- Favicon: location pin SVG -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%237000FF'><path d='M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z'/></svg>">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-handwriting { font-family: 'Dancing Script', cursive; }
        .bg-purple-main { background-color: #7000FF; }
        .text-purple-main { color: #7000FF; }
        .border-purple-main { border-color: #7000FF; }
        .hover-purple-main:hover { background-color: #5a00cc; }

        h1, h2, h3, h4, img, .card-shadow, button, a {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        img:hover { transform: scale(1.05); }
        h2:hover, h3:hover, h4:hover { color: #7000FF; }

        .hero-about {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&q=80&w=2042');
            background-size: cover;
            background-position: center;
        }
        .card-shadow { box-shadow: 0 10px 30px rgba(0,0,0,0.05); }

        /* Mobile menu slide-in */
        #mobile-menu {
            transition: transform 0.3s ease, opacity 0.3s ease;
        }
        #mobile-menu.hidden {
            transform: translateX(100%);
            opacity: 0;
            pointer-events: none;
        }
        #mobile-menu.open {
            transform: translateX(0);
            opacity: 1;
        }
    </style>
</head>
<body class="bg-white text-gray-800">

    <!-- ░░ NAVIGATION (WITHOUT TOP BAR) ░░ -->
    <nav class="bg-white sticky top-0 z-50 py-3 px-4 md:px-12 shadow-sm" id="main-nav">
        <div class="max-w-7xl mx-auto flex justify-between items-center">

            <!-- Logo → clickable to homepage -->
            <a href="index.php" class="flex items-center space-x-2 group" aria-label="Time2Teleport Home">
                <div class="bg-purple-main p-2 rounded-lg text-white group-hover:rotate-12 transition-transform">
                    <i class="fas fa-location-dot fa-lg"></i>
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight leading-tight block">Time2Teleport</span>
                    <span class="text-xs text-gray-500 font-normal">A Travel Agency</span>
                </div>
            </a>

            <!-- Desktop links -->
            <div class="hidden lg:flex items-center space-x-10 font-medium">
                <a href="index.php"    class="hover:text-purple-main transition relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main after:transition-transform hover:after:scale-x-100">Home</a>
                <a href="about.php"    class="text-purple-main relative after:content-[''] after:absolute after:w-full after:scale-x-100 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main">About</a>
                <a href="packages.php" class="hover:text-purple-main transition relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main after:transition-transform hover:after:scale-x-100">Trip Packages</a>
                <a href="contact.php"  class="hover:text-purple-main transition relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main after:transition-transform hover:after:scale-x-100">Contact</a>
            </div>

            <!-- Right: phone + hamburger -->
            <div class="flex items-center space-x-3">
                <a href="tel:+919685930098" class="hidden sm:flex items-center group cursor-pointer">
                    <div class="bg-gray-100 p-2.5 rounded-full mr-2 group-hover:bg-purple-100 transition-colors">
                        <i class="fas fa-phone-alt text-purple-main text-sm"></i>
                    </div>
                    <div class="text-xs">
                        <p class="text-gray-500">Call Us:</p>
                        <p class="font-bold group-hover:text-purple-main transition-colors">+91 96859 30098</p>
                    </div>
                </a>
                <button id="hamburger-btn" class="lg:hidden text-2xl hover:text-purple-main transition p-1" aria-label="Open menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Drawer -->
    <div id="mobile-menu" class="hidden fixed top-0 right-0 h-full w-72 bg-white z-[60] shadow-2xl flex flex-col pt-6 px-6">
        <div class="flex justify-between items-center mb-8">
            <span class="text-lg font-bold text-purple-main">Menu</span>
            <button id="close-menu-btn" class="text-2xl text-gray-500 hover:text-purple-main" aria-label="Close menu">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="flex flex-col space-y-5 font-medium flex-1">
            <a href="index.php"    class="text-gray-700 hover:text-purple-main hover:pl-2 transition-all">Home</a>
            <a href="about.php"    class="text-purple-main hover:pl-2 transition-all">About</a>
            <a href="packages.php" class="text-gray-700 hover:text-purple-main hover:pl-2 transition-all">Trip Packages</a>
            <a href="contact.php"  class="text-gray-700 hover:text-purple-main hover:pl-2 transition-all">Contact</a>
        </nav>
        <div class="border-t pt-6 pb-6">
            <a href="tel:+919685930098" class="flex items-center gap-3 text-purple-main font-medium">
                <i class="fas fa-phone-alt"></i>+91 96859 30098
            </a>
        </div>
    </div>
    <div id="menu-overlay" class="hidden fixed inset-0 bg-black/50 z-[50] lg:hidden" aria-hidden="true"></div>

    <!-- Page Header Hero -->
    <section class="hero-about h-[300px] md:h-[400px] flex flex-col justify-center items-center text-center px-4">
        <h1 class="text-white text-4xl md:text-6xl font-extrabold mb-4">About Us</h1>
        <div class="flex items-center text-white space-x-2 text-sm">
            <a href="index.php" class="hover:text-purple-300 transition">Home</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="opacity-70">About Us</span>
        </div>
    </section>

    <!-- ░░ ABOUT INTRO ░░ -->
    <section class="py-16 md:py-20 px-4 md:px-12">
        <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-12 items-center">
            <div>
                <h2 class="text-4xl md:text-5xl font-extrabold mb-6">About us</h2>
                <p class="text-gray-600 text-lg mb-4 leading-relaxed">
                    At Time2Teleport, we believe travel should be more than just a trip—it should be an unforgettable experience. Our mission is to make exploring the world effortless, exciting, and tailored to your unique preferences.
                </p>
                <p class="text-gray-600 text-lg mb-4 leading-relaxed">
                    We specialize in curated travel packages and personalized travel planning designed to suit every kind of traveler. Whether you’re seeking a relaxing getaway, an adventurous escape, or a cultural journey, Time2Teleport brings your dream destinations within reach.
                </p>
                <p class="text-gray-600 text-lg mb-4 leading-relaxed">
                    Our team is passionate about travel and committed to delivering seamless experiences—from planning and booking to on-ground support. We focus on quality, convenience, and value, ensuring every journey you take with us is smooth and memorable.
                </p>
                <p class="text-gray-800 font-medium text-lg mt-6 leading-relaxed">
                    At Time2Teleport, we don’t just plan trips—we create experiences that stay with you long after you return.
                    <br><br>
                    <span class="text-purple-main font-bold">Let us help you teleport to your next adventure.</span>
                </p>
            </div>
            <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&q=80&w=600" alt="About Time2Teleport" class="rounded-2xl card-shadow">
        </div>
    </section>

    <!-- ░░ STATS ░░ -->
    <section class="py-16 md:py-20 px-4 md:px-12 bg-purple-main text-white">
        <div class="max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="cursor-default">
                <h3 class="text-3xl md:text-4xl font-extrabold mb-1">65K+</h3>
                <p class="text-xs md:text-sm font-bold uppercase tracking-widest opacity-70">Happy Clients</p>
            </div>
            <div class="cursor-default">
                <h3 class="text-3xl md:text-4xl font-extrabold mb-1">10K+</h3>
                <p class="text-xs md:text-sm font-bold uppercase tracking-widest opacity-70">Country Tours</p>
            </div>
            <div class="cursor-default">
                <h3 class="text-3xl md:text-4xl font-extrabold mb-1">35K+</h3>
                <p class="text-xs md:text-sm font-bold uppercase tracking-widest opacity-70">Tourism Awards</p>
            </div>
            <div class="cursor-default">
                <h3 class="text-3xl md:text-4xl font-extrabold mb-1">24/7</h3>
                <p class="text-xs md:text-sm font-bold uppercase tracking-widest opacity-70">Skilled Support</p>
            </div>
        </div>
    </section>

    <!-- ░░ VALUES ░░ -->
    <section class="py-16 md:py-20 px-4 md:px-12 bg-gray-50">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-3xl md:text-5xl font-extrabold text-center mb-12">Our Core Values</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl card-shadow text-center">
                    <div class="bg-purple-50 w-16 h-16 rounded-2xl flex items-center justify-center text-purple-main text-3xl mx-auto mb-6">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Integrity</h3>
                    <p class="text-gray-600">We believe in honest, transparent dealings with all our clients and partners.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl card-shadow text-center">
                    <div class="bg-purple-50 w-16 h-16 rounded-2xl flex items-center justify-center text-purple-main text-3xl mx-auto mb-6">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Excellence</h3>
                    <p class="text-gray-600">We strive for perfection in every aspect of your travel experience.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl card-shadow text-center">
                    <div class="bg-purple-50 w-16 h-16 rounded-2xl flex items-center justify-center text-purple-main text-3xl mx-auto mb-6">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Passion</h3>
                    <p class="text-gray-600">We genuinely love travel and want to share that passion with you.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ░░ FOOTER ░░ -->
    <footer class="bg-gray-950 text-white pt-16 md:pt-20 pb-8 px-4 md:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 md:gap-12 mb-12">

            <!-- Col 1: Brand + social -->
            <div>
                <a href="index.php" class="flex items-center space-x-2 mb-5 group w-fit" aria-label="Home">
                    <div class="bg-purple-main p-2 rounded-lg text-white group-hover:rotate-12 transition">
                        <i class="fas fa-location-dot fa-lg"></i>
                    </div>
                    <span class="text-2xl font-bold tracking-tight">Time2Teleport</span>
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    Time2Teleport makes exploring the world effortless, exciting, and tailored to your unique preferences.
                </p>
                <!-- Social icons — column 1 only -->
                <div class="flex space-x-3">
                    <a href="https://www.facebook.com/share/18LMJhs3X2/" target="_blank" rel="noopener" aria-label="Facebook"
                       class="bg-white/10 hover:bg-purple-main transition w-10 h-10 rounded-full flex items-center justify-center">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="https://www.instagram.com/time2teleport?igsh=MWs1ZGFqa244bGQ1dw==" target="_blank" rel="noopener" aria-label="Instagram"
                       class="bg-white/10 hover:bg-purple-main transition w-10 h-10 rounded-full flex items-center justify-center">
                        <i class="fab fa-instagram text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Col 2: Quick Links + Legal -->
            <div>
                <h4 class="text-lg md:text-xl font-bold mb-6 md:mb-8">Quick Links</h4>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li><a href="index.php"    class="hover:text-purple-main transition">Home</a></li>
                    <li><a href="about.php"    class="hover:text-purple-main transition">About Us</a></li>
                    <li><a href="packages.php" class="hover:text-purple-main transition">Trip Packages</a></li>
                    <li><a href="contact.php"  class="hover:text-purple-main transition">Contact Us</a></li>
                </ul>
            </div>

            <!-- Col 3: Contact Info -->
            <div>
                <h4 class="text-lg md:text-xl font-bold mb-6 md:mb-8">Contact Information</h4>
                <ul class="space-y-4 md:space-y-6 text-gray-400 text-sm">
                    <li class="flex items-start">
                        <i class="fas fa-location-dot text-purple-main mt-1 mr-4 flex-shrink-0"></i>
                        <span>B 6 C 401 Godrej Greens, Undri, Pune 411060</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone text-purple-main mr-4 flex-shrink-0"></i>
                        <a href="tel:+919685930098" class="hover:text-white transition">+91 96859 30098</a>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-envelope text-purple-main mt-1 mr-4 flex-shrink-0"></i>
                        <a href="mailto:info@time2teleporttravel.com" class="hover:text-white transition break-all">info@time2teleporttravel.com</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="max-w-7xl mx-auto border-t border-white/10 pt-8 flex flex-col sm:flex-row justify-between items-center gap-3 text-gray-500 text-xs sm:text-sm text-center">
            <p>Copyright &copy;<?php echo date('Y'); ?> Time2Teleport. All Rights Reserved.</p>
            <div class="flex items-center space-x-4">
                <a href="/terms.php"   class="hover:text-purple-main transition">Terms &amp; Conditions</a>
                <span class="opacity-30">|</span>
                <a href="/privacy.php" class="hover:text-purple-main transition">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Support Floating Icon -->
    <a href="https://wa.me/919685930098" target="_blank" rel="noopener noreferrer"
       class="fixed bottom-24 right-6 bg-[#25D366] text-white w-12 h-12 md:w-14 md:h-14 rounded-full shadow-2xl flex items-center justify-center hover:bg-[#20b858] hover:-translate-y-1 transition-all z-50 group"
       aria-label="Contact us on WhatsApp">
        <i class="fab fa-whatsapp text-2xl md:text-3xl group-hover:scale-110 transition-transform"></i>
    </a>

    <!-- Scroll to top -->
    <button onclick="window.scrollTo({top:0,behavior:'smooth'})"
            class="fixed bottom-6 right-6 bg-purple-main text-white w-12 h-12 md:w-14 md:h-14 rounded-full md:rounded-2xl shadow-lg flex items-center justify-center hover-purple-main transition z-50 group"
            aria-label="Back to top">
        <i class="fas fa-chevron-up group-hover:-translate-y-1 transition-transform"></i>
    </button>

    <script>
        // Mobile menu
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu   = document.getElementById('mobile-menu');
        const closeMenuBtn = document.getElementById('close-menu-btn');
        const overlay      = document.getElementById('menu-overlay');

        function openMenu() {
            mobileMenu.classList.remove('hidden');
            overlay.classList.remove('hidden');
            requestAnimationFrame(() => mobileMenu.classList.add('open'));
            document.body.style.overflow = 'hidden';
        }
        function closeMenu() {
            mobileMenu.classList.remove('open');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
            setTimeout(() => mobileMenu.classList.add('hidden'), 300);
        }

        hamburgerBtn.addEventListener('click', openMenu);
        closeMenuBtn.addEventListener('click', closeMenu);
        overlay.addEventListener('click', closeMenu);

        // Close menu when a link is clicked
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });
    </script>

</body>
</html>