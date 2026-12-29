<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Tales of Love in Bali - Time2Teleport</title>
    <!-- Favicon: location pin -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%237000FF' d='M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z'/%3E%3C/svg%3E">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; scroll-behavior: smooth; -webkit-font-smoothing: antialiased; }
        .bg-purple-main { background-color: #7000FF; }
        .text-purple-main { color: #7000FF; }
        
        .hero-gradient {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.3)), url('https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&q=80&w=2070');
            background-size: cover;
            background-position: center;
        }

        /* ░░ DEFENSIVE CSS - Preventing mobile/desktop overlap ░░ */
        @media (min-width: 1024px) {
            .mobile-only-bar { display: none !important; }
            .desktop-only-bar { display: flex !important; }
            .mobile-nav-toggle { display: none !important; }
            .desktop-nav-links { display: flex !important; }
            .desktop-contact-info { display: flex !important; }
        }

        @media (max-width: 1023px) {
            .desktop-only-bar { display: none !important; }
            .mobile-only-bar { display: flex !important; }
            .desktop-nav-links { display: none !important; }
            .desktop-contact-info { display: none !important; }
        }

        .card-shadow { box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08); }
        [x-cloak] { display: none !important; }
        
        /* Itinerary Line Fix */
        .itinerary-line::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 40px;
            bottom: 0;
            width: 2px;
            background: #e5e7eb;
        }
        .itinerary-step:last-child .itinerary-line::before { display: none; }

        .mobile-drawer {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
    <link rel="stylesheet" href="assets/css/logo.css">
</head>
<body class="bg-gray-50 text-gray-900" x-data="{ openDay: 1, mobileMenu: false }">

    <!-- ░░ NAVIGATION ░░ -->
    <nav class="bg-white sticky top-0 z-[100] shadow-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 lg:px-12 py-3 flex justify-between items-center">
            
            <!-- Logo -->
            <a href="index.php" class="flex items-center space-x-2 shrink-0">
                <img src="assets/images/logo.png" alt="Time2Teleport logo" class="site-logo">
                <div class="leading-none">
                    <span class="text-xl font-extrabold block text-gray-900">Time2Teleport</span>
                    <span class="text-[10px] text-gray-400 font-semibold uppercase tracking-widest">A Travel Agency</span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <div class="desktop-nav-links items-center space-x-8 font-semibold text-sm">
                <a href="index.php" class="hover:text-purple-main transition">Home</a>
                <a href="about.php" class="hover:text-purple-main transition">About</a>
                <a href="packages.php" class="text-purple-main">Trip Packages</a>
                <a href="contact.php" class="hover:text-purple-main transition">Contact</a>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center space-x-2 md:space-x-4">
                <a href="tel:+919685930098" class="lg:hidden text-purple-main w-10 h-10 flex items-center justify-center bg-purple-50 rounded-full" aria-label="Call">
                    <i class="fas fa-phone-alt text-sm"></i>
                </a>
                
                <button @click="mobileMenu = true" class="mobile-nav-toggle text-2xl p-2 text-gray-700 hover:text-purple-main transition" aria-label="Open Menu">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="desktop-contact-info items-center text-right">
                    <div class="mr-3">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Talk to Expert</p>
                        <p class="text-sm font-bold text-gray-900">+91 96859 30098</p>
                    </div>
                    <div class="bg-purple-50 p-2.5 rounded-full text-purple-main">
                        <i class="fas fa-phone-alt text-sm"></i>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- ░░ MOBILE MENU DRAWER ░░ -->
    <div x-cloak x-show="mobileMenu" class="fixed inset-0 z-[200] lg:hidden">
        <div @click="mobileMenu = false" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>
        <div x-show="mobileMenu" 
             x-transition:enter="transform transition ease-out duration-300" 
             x-transition:enter-start="translate-x-full" 
             x-transition:enter-end="translate-x-0"
             class="mobile-drawer absolute right-0 top-0 h-full w-[80%] max-w-sm bg-white shadow-2xl p-8 flex flex-col">
            
            <div class="flex justify-between items-center mb-10">
                <span class="font-black text-purple-main tracking-tight text-xl">NAVIGATION</span>
                <button @click="mobileMenu = false" class="w-10 h-10 flex items-center justify-center bg-gray-50 rounded-full text-gray-500 hover:text-purple-main">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <nav class="flex flex-col space-y-6 text-xl font-bold text-gray-800">
                <a href="index.php" @click="mobileMenu = false" class="flex items-center gap-4 hover:text-purple-main"><i class="fas fa-home w-6 text-purple-300"></i> Home</a>
                <a href="about.php" @click="mobileMenu = false" class="flex items-center gap-4 hover:text-purple-main"><i class="fas fa-user w-6 text-purple-300"></i> About</a>
                <a href="packages.php" @click="mobileMenu = false" class="flex items-center gap-4 text-purple-main"><i class="fas fa-box w-6"></i> Trip Packages</a>
                <a href="contact.php" @click="mobileMenu = false" class="flex items-center gap-4 hover:text-purple-main"><i class="fas fa-envelope w-6 text-purple-300"></i> Contact</a>
            </nav>

            <div class="mt-auto pt-10 border-t border-gray-100">
                <p class="text-[10px] text-gray-400 mb-4 uppercase font-bold tracking-widest leading-none">Romantic Escape? Call us</p>
                <a href="tel:+919685930098" class="inline-flex items-center gap-3 bg-purple-main text-white px-6 py-4 rounded-2xl w-full font-bold shadow-lg shadow-purple-200">
                    <i class="fas fa-phone-alt"></i> +91 96859 30098
                </a>
            </div>
        </div>
    </div>

    <!-- ░░ PACKAGE HERO ░░ -->
    <section class="hero-gradient h-[400px] md:h-[550px] flex flex-col justify-center lg:justify-end items-center text-center px-4 md:pb-24">
        <div class="max-w-4xl">
            <span class="bg-purple-main text-white px-4 py-1.5 rounded-full text-[10px] md:text-xs font-bold uppercase tracking-widest mb-4 inline-block shadow-lg">Honeymoon Choice</span>
            <h1 class="text-white text-3xl md:text-6xl font-black mb-4 md:mb-6 leading-tight drop-shadow-md">Tales of Love in Bali</h1>
            <div class="flex items-center justify-center text-white space-x-6 md:space-x-10 text-[12px] md:text-base font-semibold">
                <span class="flex items-center bg-black/20 px-3 py-1.5 rounded-lg backdrop-blur-sm"><i class="far fa-clock mr-2 text-purple-300"></i> 5 Nights / 6 Days</span>
                <span class="flex items-center bg-black/20 px-3 py-1.5 rounded-lg backdrop-blur-sm"><i class="fas fa-location-dot mr-2 text-purple-300"></i> Kuta & Nusa Dua</span>
            </div>
        </div>
    </section>

    <!-- ░░ QUICK INFO: DESKTOP ░░ -->
    <div class="desktop-only-bar bg-white border-b sticky top-[68px] z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-12 py-5 flex justify-between items-center w-full">
            <div class="flex space-x-16">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1 tracking-widest">Starts From</p>
                    <p class="text-2xl font-black text-purple-main">₹37,394 <span class="text-xs text-gray-400 font-normal">/ person</span></p>
                </div>
                <div class="border-l border-gray-100 pl-16">
                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1 tracking-widest">Stay Duration</p>
                    <p class="font-bold text-gray-800">3N Kuta | 2N Nusa Dua</p>
                </div>
                <div class="border-l border-gray-100 pl-16">
                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1 tracking-widest">Theme</p>
                    <p class="font-bold text-gray-800">Romantic Adventure</p>
                </div>
            </div>
            <a href="#enquire" class="bg-purple-main text-white px-10 py-4 rounded-2xl font-bold hover:shadow-xl hover:-translate-y-0.5 transition-all active:scale-95">Request Callback</a>
        </div>
    </div>

    <!-- ░░ QUICK INFO: MOBILE ░░ -->
    <div class="mobile-only-bar bg-white border-b sticky top-[64px] z-50 shadow-md p-4 justify-between items-center w-full">
        <div class="leading-none">
            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Starting From</p>
            <p class="text-xl font-black text-purple-main">₹37,394</p>
        </div>
        <a href="#enquire" class="bg-purple-main text-white px-5 py-3 rounded-xl text-xs font-black shadow-lg shadow-purple-100 active:scale-95 transition-transform">Request Callback</a>
    </div>

    <!-- ░░ MAIN CONTENT GRID ░░ -->
    <main class="max-w-7xl mx-auto px-4 lg:px-12 py-12 flex flex-col lg:flex-row gap-10">
        
        <!-- Left: Details -->
        <div class="lg:w-2/3 space-y-10">
            
            <!-- Overview -->
            <div class="bg-white p-6 md:p-10 rounded-[2.5rem] card-shadow border border-gray-50">
                <h2 class="text-2xl md:text-3xl font-black mb-6 flex items-center text-gray-900">
                    <i class="fas fa-heart text-purple-main mr-4"></i> Package Overview
                </h2>
                <p class="text-gray-600 leading-relaxed text-sm md:text-lg mb-10">
                    Uncover the charm of Bali with a well-balanced mix of adventure, culture, and relaxation. Sail into the evening on a romantic Sunset Dinner Cruise, take in stunning volcanic views on the Kintamani Tour paired with the artistic vibe of Ubud Village, and witness a dramatic ocean sunset at Uluwatu Temple. Dive into thrills with Benoa Water Sports, then unwind with an Authentic Balinese Massage, the perfect end to your tropical retreat.
                </p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-8 border-t border-gray-100">
                    <div class="text-center bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <i class="fas fa-ship text-purple-main text-lg mb-2"></i>
                        <p class="text-[10px] md:text-xs font-bold text-gray-800 uppercase tracking-tighter leading-none">Sunset Cruise</p>
                    </div>
                    <div class="text-center bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <i class="fas fa-spa text-purple-main text-lg mb-2"></i>
                        <p class="text-[10px] md:text-xs font-bold text-gray-800 uppercase tracking-tighter leading-none">Bali Massage</p>
                    </div>
                    <div class="text-center bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <i class="fas fa-wine-glass text-purple-main text-lg mb-2"></i>
                        <p class="text-[10px] md:text-xs font-bold text-gray-800 uppercase tracking-tighter leading-none">Candlelight Dinner</p>
                    </div>
                    <div class="text-center bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <i class="fas fa-water text-purple-main text-lg mb-2"></i>
                        <p class="text-[10px] md:text-xs font-bold text-gray-800 uppercase tracking-tighter leading-none">Water Sports</p>
                    </div>
                </div>
            </div>

            <!-- Itinerary -->
            <div class="bg-white p-6 md:p-10 rounded-[2.5rem] card-shadow border border-gray-50">
                <h2 class="text-2xl md:text-3xl font-black mb-10 flex items-center text-gray-900">
                    <i class="fas fa-map-location-dot text-purple-main mr-4"></i> Detailed Itinerary
                </h2>
                <div class="space-y-4">
                    <template x-for="(day, index) in [
                        { t: 'Arrival In Bali', d: 'Arrive at Ngurah Rai International Airport. Transfer to your hotel in Kuta. Day at leisure to explore the vibrant local vibe.' },
                        { t: 'Sunset Dinner Cruise', d: 'Set sail around Bali Harbour during sunset. Enjoy live music, a cabaret show, and a luxury international buffet dinner.' },
                        { t: 'Full Day Kintamani Tour', d: 'Visit Kintamani Volcano for spectacular views. Explore art villages: Tohpati, Celuk, and Mas Village with rice terrace views.' },
                        { t: 'Uluwatu & Candle Light Dinner', d: 'Visit the cliffside Uluwatu Temple for a sunset Kecak Dance. Enjoy a private romantic candlelight dinner with wine.' },
                        { t: 'Benoa Beach & Massage', d: 'Thrill with water sports at Tanjung Benoa followed by an authentic Balinese massage to refresh your body and soul.' },
                        { t: 'Final Departure', d: 'Enjoy a leisurely breakfast and private transfer to the airport for your flight back home with lovely memories.' }
                    ]">
                        <div class="itinerary-step relative pb-4 md:pb-6 last:pb-0">
                            <div class="itinerary-line"></div>
                            <button @click="openDay = openDay === (index + 1) ? 0 : (index + 1)" class="w-full flex items-center text-left focus:outline-none group">
                                <div class="w-8 h-8 md:w-9 md:h-9 rounded-full bg-purple-main text-white flex items-center justify-center font-black text-xs z-10 mr-4 md:mr-6 shrink-0 shadow-md transition group-hover:scale-110" x-text="index + 1"></div>
                                <div class="flex-1">
                                    <h4 class="text-base md:text-xl font-bold transition group-hover:text-purple-main" x-text="'Day ' + (index+1) + ': ' + day.t"></h4>
                                </div>
                                <i class="fas fa-chevron-down text-gray-300 transition-transform duration-300" :class="openDay === (index + 1) ? 'rotate-180' : ''"></i>
                            </button>
                            <div x-show="openDay === (index + 1)" x-collapse class="ml-12 md:ml-16 mt-4 text-gray-500 text-sm md:text-base leading-relaxed" x-text="day.d"></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Inclusions/Exclusions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                <div class="bg-white p-8 rounded-[2.5rem] card-shadow border-t-8 border-green-500">
                    <h3 class="text-xl font-black mb-6 flex items-center text-green-600">
                        <i class="fas fa-check-circle mr-3"></i> Package Inclusions
                    </h3>
                    <ul class="space-y-4 text-xs md:text-sm text-gray-600">
                        <li class="flex items-start font-medium"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> 3N in Kuta (Swiss Bell or similar)</li>
                        <li class="flex items-start font-medium"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> 2N in Nusa Dua (Sunrise Aventus or similar)</li>
                        <li class="flex items-start font-medium"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> Sunset Dinner Cruise & Water Sports</li>
                        <li class="flex items-start font-medium"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> Candlelight Dinner with Wine</li>
                        <li class="flex items-start font-medium"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> All Transfers on Private Basis</li>
                    </ul>
                </div>
                <div class="bg-white p-8 rounded-[2.5rem] card-shadow border-t-8 border-red-500">
                    <h3 class="text-xl font-black mb-6 flex items-center text-red-600">
                        <i class="fas fa-times-circle mr-3"></i> Package Exclusions
                    </h3>
                    <ul class="space-y-4 text-xs md:text-sm text-gray-600">
                        <li class="flex items-start font-medium"><i class="fas fa-times text-red-500 mt-1 mr-3 shrink-0"></i> International Airfare</li>
                        <li class="flex items-start font-medium"><i class="fas fa-times text-red-500 mt-1 mr-3 shrink-0"></i> Visa on Arrival charges</li>
                        <li class="flex items-start font-medium"><i class="fas fa-times text-red-500 mt-1 mr-3 shrink-0"></i> GST & TCS Taxes Extra</li>
                        <li class="flex items-start font-medium"><i class="fas fa-times text-red-500 mt-1 mr-3 shrink-0"></i> Travel Insurance</li>
                        <li class="flex items-start font-medium"><i class="fas fa-times text-red-500 mt-1 mr-3 shrink-0"></i> Personal Gratuity & Tipping</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right: Form -->
        <aside class="lg:w-1/3">
            <div id="enquire" class="bg-white p-8 md:p-10 rounded-[2.5rem] card-shadow border-2 border-purple-50 sticky top-28">
                <h3 class="text-2xl font-black mb-2 text-gray-900">Book This Trip</h3>
                <p class="text-gray-400 text-sm mb-8 leading-relaxed">Get a customized romantic quote today.</p>
                
                <form id="enquiry-form" action="https://formspree.io/f/xdabwbkr" method="POST" class="space-y-5">
                    <input type="hidden" name="Package Name" id="hidden_package_name">
                    <input type="hidden" name="_subject" value="New Bali Tales of Love Enquiry">
                    <input type="hidden" name="Source URL" id="hidden_source_url">

                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase mb-2 block tracking-widest leading-none">Full Name</label>
                        <input type="text" name="name" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 px-5 text-sm focus:border-purple-main outline-none focus:ring-4 focus:ring-purple-100 font-medium transition-all" placeholder="Ex: Rahul Sharma">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase mb-2 block tracking-widest leading-none">Email Address</label>
                        <input type="email" name="email" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 px-5 text-sm focus:border-purple-main outline-none focus:ring-4 focus:ring-purple-100 font-medium transition-all" placeholder="rahul@example.com">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase mb-2 block tracking-widest leading-none">Phone Number</label>
                        <input type="tel" name="phone" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 px-5 text-sm focus:border-purple-main outline-none focus:ring-4 focus:ring-purple-100 font-medium transition-all" placeholder="+91 00000 00000">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase mb-2 block tracking-widest leading-none">Travel Dates</label>
                        <input type="text" name="travel_date" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 px-5 text-sm focus:border-purple-main outline-none focus:ring-4 focus:ring-purple-100 font-medium transition-all" placeholder="Ex: Dec 2024">
                    </div>

                    <div id="form-status" class="hidden text-xs font-bold p-4 rounded-2xl text-center"></div>

                    <button type="submit" id="submit-btn" class="w-full bg-purple-main text-white py-5 rounded-2xl font-black text-sm shadow-xl shadow-purple-100 mt-6 flex items-center justify-center hover:-translate-y-1 active:translate-y-0 disabled:opacity-70 transition-all">
                        <span id="btn-text">Request Callback</span>
                        <i id="btn-icon" class="fas fa-paper-plane ml-3"></i>
                    </button>
                </form>

                <div class="mt-4 pt-4 border-t border-gray-50 flex justify-between items-center px-2">
                    <div class="text-center">
                        <i class="fas fa-shield-halved text-purple-200 text-xl mb-1"></i>
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Secure</p>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-heart text-purple-200 text-xl mb-1"></i>
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Romantic</p>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-headset text-purple-200 text-xl mb-1"></i>
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Support</p>
                    </div>
                </div>
            </div>
        </aside>
    </main>

    <!-- ░░ FOOTER ░░ -->
    <footer class="bg-gray-950 text-white pt-20 pb-8 px-6 md:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 mb-16">
            <div>
                <div class="flex items-center space-x-3 mb-8">
                    <img src="assets/images/logo.png" alt="Time2Teleport logo" class="site-logo">
                    <span class="text-2xl font-black tracking-tight">Time2Teleport</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed mb-8 max-w-sm">
                    Time2Teleport makes exploring the world effortless, exciting, and tailored to your unique preferences. Discover Bali with those you love.
                </p>
                <div class="flex space-x-4">
                    <a href="https://www.facebook.com/share/18LMJhs3X2/" target="_blank" class="w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center hover:bg-purple-main transition-all duration-300" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/time2teleport?igsh=MWs1ZGFqa244bGQ1dw==" target="_blank" class="w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center hover:bg-purple-main transition-all duration-300" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div>
                <h4 class="font-black text-xl mb-8 border-b border-white/5 pb-2 inline-block">Quick Explore</h4>
                <ul class="text-gray-400 text-sm space-y-4">
                    <li><a href="index.php" class="hover:text-purple-main transition-colors flex items-center gap-3"><i class="fas fa-angle-right text-[10px]"></i> Home</a></li>
                    <li><a href="about.php" class="hover:text-purple-main transition-colors flex items-center gap-3"><i class="fas fa-angle-right text-[10px]"></i> About Us</a></li>
                    <li><a href="packages.php" class="hover:text-purple-main transition-colors flex items-center gap-3"><i class="fas fa-angle-right text-[10px]"></i> Trip Packages</a></li>
                    <li><a href="contact.php" class="hover:text-purple-main transition-colors flex items-center gap-3"><i class="fas fa-angle-right text-[10px]"></i> Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-black text-xl mb-8 border-b border-white/5 pb-2 inline-block">Contact Info</h4>
                <ul class="text-gray-400 text-sm space-y-6">
                    <li class="flex items-start gap-4">
                        <i class="fas fa-location-dot mt-1 text-purple-main"></i>
                        <span>B 6 C 401 Godrej Greens, Undri, Pune 411060</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <i class="fas fa-phone text-purple-main"></i>
                        <a href="tel:+919685930098" class="hover:text-white transition-colors">+91 96859 30098</a>
                    </li>
                    <li class="flex items-center gap-4">
                        <i class="fas fa-envelope text-purple-main"></i>
                        <a href="mailto:info@time2teleporttravel.com" class="hover:text-white transition-colors break-all">info@time2teleporttravel.com</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto border-t border-white/5 pt-10 flex flex-col md:flex-row justify-between text-[11px] font-bold text-gray-500 uppercase tracking-widest gap-6">
            <p>© 2024 Time2Teleport. All Rights Reserved.</p>
            <div class="flex items-center gap-8">
                <a href="/terms.php" class="hover:text-purple-main">Terms</a>
                <a href="/privacy.php" class="hover:text-purple-main">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <!-- Back to top -->
    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="fixed bottom-6 right-6 bg-purple-main text-white w-12 h-12 rounded-full shadow-2xl flex items-center justify-center z-50 hover:-translate-y-2 transition-transform">
        <i class="fas fa-chevron-up text-lg"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const packageField = document.getElementById('hidden_package_name');
            const urlField = document.getElementById('hidden_source_url');
            if (packageField) packageField.value = document.title;
            if (urlField) urlField.value = window.location.href;

            const form = document.getElementById('enquiry-form');
            const status = document.getElementById('form-status');
            const submitBtn = document.getElementById('submit-btn');
            const btnText = document.getElementById('btn-text');
            const btnIcon = document.getElementById('btn-icon');

            form.addEventListener("submit", async function(event) {
                event.preventDefault();
                submitBtn.disabled = true;
                btnText.innerText = "Processing...";
                btnIcon.className = "fas fa-circle-notch fa-spin ml-3";
                status.classList.add('hidden');

                const data = new FormData(event.target);

                try {
                    const response = await fetch(event.target.action, {
                        method: form.method,
                        body: data,
                        headers: { 'Accept': 'application/json' }
                    });

                    if (response.ok) {
                        status.innerText = "SUCCESS! We will call you back shortly.";
                        status.className = "text-xs font-black p-4 rounded-2xl bg-green-50 text-green-700 block mt-4";
                        status.classList.remove('hidden');
                        form.reset();
                        packageField.value = document.title;
                        urlField.value = window.location.href;
                    } else {
                        const errorData = await response.json();
                        status.innerText = errorData.errors ? errorData.errors.map(err => err.message).join(", ") : "ERROR! Please try again.";
                        status.className = "text-xs font-black p-4 rounded-2xl bg-red-50 text-red-700 block mt-4";
                        status.classList.remove('hidden');
                    }
                } catch (error) {
                    status.innerText = "NETWORK ERROR! Check connection.";
                    status.className = "text-xs font-black p-4 rounded-2xl bg-red-50 text-red-700 block mt-4";
                    status.classList.remove('hidden');
                } finally {
                    submitBtn.disabled = false;
                    btnText.innerText = "Request Callback";
                    btnIcon.className = "fas fa-paper-plane ml-3";
                }
            });
        });
    </script>

    <script src="assets/js/enquiry.js"></script>
</body>
</html>