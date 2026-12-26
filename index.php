<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Time2Teleport - Discover Your Destination</title>

    <!-- Favicon: location pin -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%237000FF' d='M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z'/%3E%3C/svg%3E">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        .font-handwriting { font-family: 'Dancing Script', cursive; }
        .bg-purple-main  { background-color: #7000FF; }
        .text-purple-main { color: #7000FF; }
        .border-purple-main { border-color: #7000FF; }
        .hover-purple-main:hover { background-color: #5a00cc; }

        h1, h2, h3, h4, .card-shadow, button, a {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        h2:hover, h3:hover, h4:hover { color: #7000FF; }

        .card-lift:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(112, 0, 255, 0.1);
        }

        .hero-gradient {
            background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
                        url('https://images.unsplash.com/photo-1449034446853-66c86144b0ad?auto=format&fit=crop&q=80&w=2070');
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

        /* Hide top bar on mobile */
        @media (max-width: 768px) {
            .topbar-hide-mobile { display: none; }
        }

        /* Custom scrollbar for better aesthetics */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #7000FF; border-radius: 10px; }
    </style>
</head>
<body class="bg-white text-gray-800">

    <!-- NAVIGATION -->
    <nav class="bg-white sticky top-0 z-50 py-3 px-4 md:px-12 shadow-sm" id="main-nav">
        <div class="max-w-7xl mx-auto flex justify-between items-center">

            <!-- Logo -->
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
                <a href="index.php"    class="text-purple-main relative after:content-[''] after:absolute after:w-full after:scale-x-100 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main">Home</a>
                <a href="about.php"    class="hover:text-purple-main transition relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main after:transition-transform hover:after:scale-x-100">About</a>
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
            <a href="index.php"    class="text-purple-main hover:pl-2 transition-all">Home</a>
            <a href="about.php"    class="text-gray-700 hover:text-purple-main hover:pl-2 transition-all">About</a>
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

    <!-- HERO SECTION -->
    <section class="hero-gradient min-h-[600px] flex flex-col justify-center items-center text-center px-4 relative">
        <div class="max-w-4xl mx-auto py-12 w-full">
            <h1 class="text-white text-4xl md:text-6xl font-extrabold mb-6 drop-shadow-lg">Explore the World with Time2Teleport</h1>
            <p class="text-white/90 text-lg md:text-xl mb-10 max-w-2xl mx-auto drop-shadow-md">Discover amazing destinations tailored just for you. From tropical beaches to historic landmarks.</p>
            
            <!-- Updated Search Bar Container -->
            <div class="bg-white rounded-2xl md:rounded-full p-2 md:p-3 flex flex-col md:flex-row gap-2 md:gap-0 shadow-2xl max-w-3xl mx-auto border border-gray-100 relative">
                
                <!-- Search Input with relative wrapper for dropdown -->
                <div class="flex-[2] flex items-center px-4 py-2 md:py-0 border-b md:border-b-0 md:border-r border-gray-100 relative">
                    <i class="fas fa-search text-gray-400 mr-3"></i>
                    <input type="text" id="hero-search" autocomplete="off" placeholder="Search by destination and package name..." class="w-full outline-none text-gray-700 bg-transparent text-sm md:text-base">
                    
                    <!-- Search Dropdown Suggestions -->
                    <div id="search-dropdown" class="hidden absolute top-full left-0 md:left-4 right-0 md:right-4 bg-white mt-3 rounded-xl shadow-2xl border border-gray-100 overflow-hidden z-50 max-h-60 overflow-y-auto">
                        <!-- Suggestions injected via JS -->
                    </div>
                </div>
                
                <!-- Experience Select -->
                <div class="flex-1 flex items-center px-4 py-2 md:py-0">
                    <i class="fas fa-mountain text-gray-400 mr-3"></i>
                    <select id="hero-experience" class="w-full bg-transparent text-gray-700 outline-none cursor-pointer text-sm md:text-base">
                        <option value="All">Select Experience</option>
                        <option value="Adventure">Adventure</option>
                        <option value="Tracking">Tracking</option>
                        <option value="Holliday packages">Holliday packages</option>
                        <option value="Honeymoon">Honeymoon</option>
                    </select>
                </div>

                <!-- Search Button -->
                <button onclick="handleHeroSearch()" class="bg-purple-main hover:bg-purple-700 text-white px-8 py-3 rounded-xl md:rounded-full font-bold transition-all shadow-lg hover:shadow-purple-200 mt-2 md:mt-0">
                    Search
                </button>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="py-16 md:py-20 px-4 md:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12">
            <!-- Feature 1 -->
            <div class="text-center group">
                <div class="bg-purple-50 w-20 h-20 rounded-3xl flex items-center justify-center text-purple-main text-4xl mx-auto mb-6 group-hover:bg-purple-main group-hover:text-white transition-all duration-300">
                    <i class="fas fa-map-location-dot"></i>
                </div>
                <h3 class="text-2xl font-bold mb-3">Best Destinations</h3>
                <p class="text-gray-600 leading-relaxed">Hand-picked destinations with expert guides and local insights for unforgettable experiences.</p>
            </div>

            <!-- Feature 2 -->
            <div class="text-center group">
                <div class="bg-purple-50 w-20 h-20 rounded-3xl flex items-center justify-center text-purple-main text-4xl mx-auto mb-6 group-hover:bg-purple-main group-hover:text-white transition-all duration-300">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h3 class="text-2xl font-bold mb-3">Safe & Secure</h3>
                <p class="text-gray-600 leading-relaxed">Your safety is our priority with comprehensive travel insurance and 24/7 support throughout your journey.</p>
            </div>

            <!-- Feature 3 -->
            <div class="text-center group">
                <div class="bg-purple-50 w-20 h-20 rounded-3xl flex items-center justify-center text-purple-main text-4xl mx-auto mb-6 group-hover:bg-purple-main group-hover:text-white transition-all duration-300">
                    <i class="fas fa-users-gear"></i>
                </div>
                <h3 class="text-2xl font-bold mb-3">Expert Team</h3>
                <p class="text-gray-600 leading-relaxed">Professional travel consultants with years of experience to help plan your perfect vacation.</p>
            </div>
        </div>
    </section>

    <!-- POPULAR PACKAGES -->
    <section class="py-16 md:py-24 px-4 md:px-12 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-extrabold mb-4">Popular Packages</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Handpicked travel packages designed to create unforgettable memories</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Package 1 -->
                <a href="packages.php" class="group bg-white rounded-3xl overflow-hidden card-shadow card-lift hover:shadow-2xl transition">
                    <div class="relative overflow-hidden h-64">
                        <img src="https://media.tacdn.com/media/attractions-splice-spp-674x446/11/fa/73/79.jpg" alt="Bali" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <span class="absolute top-4 right-4 bg-purple-main text-white px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Featured</span>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold mb-2 group-hover:text-purple-main transition">Serene Bali Escape</h3>
                        <p class="text-gray-500 text-sm mb-6 flex items-center"><i class="far fa-clock mr-2"></i> 7 days • Ubud & Seminyak</p>
                        <div class="flex justify-between items-center border-t pt-6">
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold">Starts From</p>
                                <span class="text-2xl font-black text-purple-main">₹45,209</span>
                            </div>
                            <div class="bg-purple-50 p-3 rounded-full group-hover:bg-purple-main group-hover:text-white transition-all">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Package 2 -->
                <a href="packages.php" class="group bg-white rounded-3xl overflow-hidden card-shadow card-lift hover:shadow-2xl transition">
                    <div class="relative overflow-hidden h-64">
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&q=80&w=500" alt="Andaman" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <span class="absolute top-4 right-4 bg-purple-main text-white px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Best Seller</span>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold mb-2 group-hover:text-purple-main transition">Blue Waters of Andaman</h3>
                        <p class="text-gray-500 text-sm mb-6 flex items-center"><i class="far fa-clock mr-2"></i> 5 days • Andaman, India</p>
                        <div class="flex justify-between items-center border-t pt-6">
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold">Starts From</p>
                                <span class="text-2xl font-black text-purple-main">₹26,563</span>
                            </div>
                            <div class="bg-purple-50 p-3 rounded-full group-hover:bg-purple-main group-hover:text-white transition-all">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Package 3 -->
                <a href="packages.php" class="group bg-white rounded-3xl overflow-hidden card-shadow card-lift hover:shadow-2xl transition">
                    <div class="relative overflow-hidden h-64">
                        <img src="https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&q=80&w=500" alt="Italy" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <span class="absolute top-4 right-4 bg-purple-main text-white px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Historic</span>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold mb-2 group-hover:text-purple-main transition">Timeless Italy Journey</h3>
                        <p class="text-gray-500 text-sm mb-6 flex items-center"><i class="far fa-clock mr-2"></i> 9 days • Rome, Florence & Milan</p>
                        <div class="flex justify-between items-center border-t pt-6">
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold">Starts From</p>
                                <span class="text-2xl font-black text-purple-main">₹119,340</span>
                            </div>
                            <div class="bg-purple-50 p-3 rounded-full group-hover:bg-purple-main group-hover:text-white transition-all">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="text-center mt-16">
                <a href="packages.php" class="inline-flex items-center gap-2 bg-purple-main hover:bg-purple-700 text-white font-bold py-4 px-10 rounded-full transition-all shadow-xl hover:-translate-y-1">
                    Explore All Packages <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="py-20 md:py-28 px-4 md:px-12">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-extrabold mb-4">What Our Clients Say</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Real stories from travelers who trusted us with their adventures</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Testimonial 1 -->
                <div class="bg-white p-8 rounded-[2.5rem] card-shadow card-lift relative group">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full mr-4 border-2 border-purple-main flex items-center justify-center text-purple-main text-2xl bg-purple-50 group-hover:bg-purple-main group-hover:text-white transition-all duration-300">
                            <i class="fas fa-user"></i>
                        </div>
                        <div><h4 class="font-bold text-lg">Arjun Mehra</h4><p class="text-xs text-purple-main font-semibold uppercase tracking-widest">Luxury Traveler</p></div>
                    </div>
                    <p class="text-gray-500 italic mb-6 leading-relaxed">"Booked a family trip to the Maldives. The customization was spot on! Everything from the flight timings to the resort selection felt premium. Best agency in Pune for luxury tours."</p>
                    <div class="text-yellow-400 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                </div>
                <!-- Testimonial 2 -->
                <div class="bg-white p-8 rounded-[2.5rem] card-shadow card-lift relative group">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full mr-4 border-2 border-purple-main flex items-center justify-center text-purple-main text-2xl bg-purple-50 group-hover:bg-purple-main group-hover:text-white transition-all duration-300">
                            <i class="fas fa-user"></i>
                        </div>
                        <div><h4 class="font-bold text-lg">Priya Sharma</h4><p class="text-xs text-purple-main font-semibold uppercase tracking-widest">Family Vacationer</p></div>
                    </div>
                    <p class="text-gray-500 italic mb-6 leading-relaxed">"Managed our Kerala group tour perfectly. The hotels were kid-friendly and the driver was very professional. Time2Teleport made our annual vacation stress-free and memorable!"</p>
                    <div class="text-yellow-400 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                </div>
                <!-- Testimonial 3 -->
                <div class="bg-white p-8 rounded-[2.5rem] card-shadow card-lift relative group">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full mr-4 border-2 border-purple-main flex items-center justify-center text-purple-main text-2xl bg-purple-50 group-hover:bg-purple-main group-hover:text-white transition-all duration-300">
                            <i class="fas fa-user"></i>
                        </div>
                        <div><h4 class="font-bold text-lg">Vikram Malhotra</h4><p class="text-xs text-purple-main font-semibold uppercase tracking-widest">Adventure Enthusiast</p></div>
                    </div>
                    <p class="text-gray-500 italic mb-6 leading-relaxed">"If you are looking for value for money without compromising on quality, go for it. My Leh-Ladakh bike trip was perfectly coordinated. Highly recommend their services."</p>
                    <div class="text-yellow-400 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-gray-950 text-white pt-20 pb-10 px-4 md:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 mb-16">

            <!-- Col 1: Brand + social -->
            <div>
                <a href="index.php" class="flex items-center space-x-3 mb-8 group w-fit" aria-label="Home">
                    <div class="bg-purple-main p-3 rounded-xl text-white group-hover:rotate-12 transition">
                        <i class="fas fa-location-dot fa-xl"></i>
                    </div>
                    <span class="text-2xl font-black tracking-tight">Time2Teleport</span>
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-8 max-w-xs">
                    Time2Teleport makes exploring the world effortless, exciting, and tailored to your unique preferences. Your journey starts here.
                </p>
                <div class="flex space-x-4">
                    <a href="https://www.facebook.com/share/18LMJhs3X2/" target="_blank" rel="noopener" aria-label="Facebook"
                       class="bg-white/10 hover:bg-purple-main transition w-11 h-11 rounded-xl flex items-center justify-center">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/time2teleport?igsh=MWs1ZGFqa244bGQ1dw==" target="_blank" rel="noopener" aria-label="Instagram"
                       class="bg-white/10 hover:bg-purple-main transition w-11 h-11 rounded-xl flex items-center justify-center">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <!-- Col 2: Quick Links -->
            <div>
                <h4 class="text-xl font-bold mb-10 relative inline-block after:content-[''] after:absolute after:w-1/2 after:h-1 after:bg-purple-main after:-bottom-2 after:left-0">Quick Links</h4>
                <ul class="space-y-4 text-gray-400 font-medium">
                    <li><a href="index.php"    class="hover:text-purple-main transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-[10px]"></i> Home</a></li>
                    <li><a href="about.php"    class="hover:text-purple-main transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-[10px]"></i> About Us</a></li>
                    <li><a href="packages.php" class="hover:text-purple-main transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-[10px]"></i> Trip Packages</a></li>
                    <li><a href="contact.php"  class="hover:text-purple-main transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-[10px]"></i> Contact Us</a></li>
                </ul>
            </div>

            <!-- Col 3: Contact Info -->
            <div>
                <h4 class="text-xl font-bold mb-10 relative inline-block after:content-[''] after:absolute after:w-1/2 after:h-1 after:bg-purple-main after:-bottom-2 after:left-0">Get In Touch</h4>
                <ul class="space-y-6 text-gray-400">
                    <li class="flex items-start">
                        <div class="bg-purple-main/20 p-3 rounded-lg mr-4 text-purple-main"><i class="fas fa-location-dot"></i></div>
                        <span class="text-sm">B 6 C 401 Godrej Greens, Undri, Pune 411060</span>
                    </li>
                    <li class="flex items-center">
                        <div class="bg-purple-main/20 p-3 rounded-lg mr-4 text-purple-main"><i class="fas fa-phone"></i></div>
                        <a href="tel:+919685930098" class="hover:text-white transition">+91 96859 30098</a>
                    </li>
                    <li class="flex items-start">
                        <div class="bg-purple-main/20 p-3 rounded-lg mr-4 text-purple-main"><i class="fas fa-envelope"></i></div>
                        <a href="mailto:info@time2teleporttravel.com" class="hover:text-white transition break-all text-sm">info@time2teleporttravel.com</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="max-w-7xl mx-auto border-t border-white/10 pt-10 flex flex-col sm:flex-row justify-between items-center gap-4 text-gray-500 text-sm text-center">
            <p>Copyright &copy;2024 Time2Teleport. All Rights Reserved.</p>
            <div class="flex items-center space-x-6">
                <a href="/terms.php"   class="hover:text-purple-main transition">Terms & Conditions</a>
                <a href="/privacy.php" class="hover:text-purple-main transition">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Support Floating Icon -->
    <a href="https://wa.me/919685930098" target="_blank" rel="noopener noreferrer"
       class="fixed bottom-24 right-6 bg-[#25D366] text-white w-14 h-14 rounded-full shadow-2xl flex items-center justify-center hover:bg-[#20b858] hover:-translate-y-1 transition-all z-50 group"
       aria-label="Contact us on WhatsApp">
        <i class="fab fa-whatsapp text-3xl group-hover:scale-110 transition-transform"></i>
    </a>

    <!-- Scroll to top -->
    <button onclick="window.scrollTo({top:0,behavior:'smooth'})"
            class="fixed bottom-6 right-6 bg-purple-main text-white w-14 h-14 rounded-2xl shadow-2xl flex items-center justify-center hover:bg-purple-700 hover:-translate-y-1 transition-all z-50 group"
            aria-label="Back to top">
        <i class="fas fa-chevron-up group-hover:-translate-y-1 transition-transform"></i>
    </button>

    <script>
        // Packages Data for Autocomplete
        const packagesData = [
            { title: 'Blue Waters of Andaman - Island Escape', location: 'Andaman, India' },
            { title: 'Serene Bali Honeymoon Package', location: 'Ubud & Seminyak, Bali' },
            { title: 'Tales of Love in Bali - Romantic Tour', location: 'Kuta & Nusa Dua, Bali' },
            { title: 'Amazing Tour of Bhutan - Culture & Nature', location: 'Thimphu & Paro, Bhutan' },
            { title: 'Eastern Europe Tour - Imperial Cities', location: 'Vienna, Budapest, Prague' },
            { title: 'Europe Grand Tour - London to Rome', location: 'UK, France, Swiss, Italy' },
            { title: 'Bali Family Getaway - Adventure & Relax', location: 'Ubud & Kuta, Bali' },
            { title: 'Dazzling Kuala Lumpur & Genting', location: 'KL & Genting, Malaysia' },
            { title: 'Mauritius Escapades - Tropical Paradise', location: 'Mauritius' },
            { title: 'Phu Quoc & Thailand Escape - Dual Delight', location: 'Vietnam & Thailand' },
            { title: 'Phuket Fun Trails - Adventure & Waterpark', location: 'Phuket, Thailand' },
            { title: 'Timeless Italy Journey - Art & Heritage', location: 'Rome, Florence & Milan' }
        ];

        // Autocomplete logic
        const searchInput = document.getElementById('hero-search');
        const searchDropdown = document.getElementById('search-dropdown');

        searchInput.addEventListener('input', function() {
            const val = this.value.toLowerCase().trim();
            searchDropdown.innerHTML = '';

            if (!val) {
                searchDropdown.classList.add('hidden');
                return;
            }

            const filtered = packagesData.filter(p => 
                p.title.toLowerCase().includes(val) || 
                p.location.toLowerCase().includes(val)
            );

            if (filtered.length > 0) {
                filtered.forEach(p => {
                    const div = document.createElement('div');
                    div.className = 'px-4 py-3 hover:bg-purple-50 cursor-pointer border-b border-gray-50 last:border-0 transition-colors flex flex-col text-left';
                    div.innerHTML = `
                        <span class="text-sm font-bold text-gray-800">${p.title}</span>
                        <span class="text-xs text-gray-500 mt-0.5"><i class="fas fa-map-marker-alt text-purple-main mr-1"></i> ${p.location}</span>
                    `;
                    div.addEventListener('click', () => {
                        searchInput.value = p.title; // Fills input with package name
                        searchDropdown.classList.add('hidden');
                    });
                    searchDropdown.appendChild(div);
                });
            } else {
                searchDropdown.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500 italic text-left">No packages or destinations found.</div>';
            }
            searchDropdown.classList.remove('hidden');
        });

        // Hide dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                searchDropdown.classList.add('hidden');
            }
        });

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

        // Hero search
        function handleHeroSearch() {
            const search     = document.getElementById('hero-search').value;
            const experience = document.getElementById('hero-experience').value;
            
            let targetUrl = 'packages.php?';
            if (search) targetUrl += 'search=' + encodeURIComponent(search) + '&';
            if (experience && experience !== 'All') targetUrl += 'tag=' + encodeURIComponent(experience) + '&';
            
            window.location.href = targetUrl;
        }

        // Navbar effect on scroll
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('main-nav');
            if (window.scrollY > 50) {
                nav.classList.add('py-2', 'shadow-md');
                nav.classList.remove('py-3', 'shadow-sm');
            } else {
                nav.classList.add('py-3', 'shadow-sm');
                nav.classList.remove('py-2', 'shadow-md');
            }
        });
    </script>
</body>
<script src="assets/js/enhance.js"></script>
</html>