<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Timeless Italy Journey - Time2Teleport</title>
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
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.3)), url('https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&q=80&w=2070');
            background-size: cover;
            background-position: center;
        }

        /* DEFENSIVE CSS - Preventing mobile/desktop overlap */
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

        .mobile-drawer { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
    <link rel="stylesheet" href="assets/css/logo.css">
</head>
<body class="bg-gray-50 text-gray-900" x-data="{ openDay: 1, mobileMenu: false }">

    <!-- ░░ NAVIGATION ░░ -->
    <nav class="bg-white sticky top-0 z-[100] shadow-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 lg:px-12 py-3 flex justify-between items-center">
            
            <a href="index.php" class="flex items-center space-x-2 shrink-0">
                <img src="assets/images/logo.png" alt="Time2Teleport logo" class="site-logo">
                <div class="leading-none">
                    <span class="text-xl font-extrabold block text-gray-900">Time2Teleport</span>
                    <span class="text-[10px] text-gray-400 font-semibold uppercase tracking-widest">A Travel Agency</span>
                </div>
            </a>

            <div class="desktop-nav-links items-center space-x-8 font-semibold text-sm text-gray-900">
                <a href="index.php" class="hover:text-purple-main transition">Home</a>
                <a href="about.php" class="hover:text-purple-main transition">About</a>
                <a href="packages.php" class="text-purple-main">Trip Packages</a>
                <a href="contact.php" class="hover:text-purple-main transition">Contact</a>
            </div>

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
                <p class="text-[10px] text-gray-400 mb-4 uppercase font-bold tracking-widest leading-none">Italy Awaits! Call us</p>
                <a href="tel:+919685930098" class="inline-flex items-center gap-3 bg-purple-main text-white px-6 py-4 rounded-2xl w-full font-bold shadow-lg">
                    <i class="fas fa-phone-alt"></i> +91 96859 30098
                </a>
            </div>
        </div>
    </div>

    <!-- ░░ HERO SECTION ░░ -->
    <section class="hero-gradient h-[400px] md:h-[550px] flex flex-col justify-center lg:justify-end items-center text-center px-4 md:pb-24">
        <div class="max-w-4xl">
            <span class="bg-purple-main text-white px-4 py-1.5 rounded-full text-[10px] md:text-xs font-bold uppercase tracking-widest mb-4 inline-block shadow-lg">The Grand Italian Experience</span>
            <h1 class="text-white text-3xl md:text-6xl font-black mb-4 md:mb-6 leading-tight drop-shadow-md">Timeless Italy Journey</h1>
            <div class="flex items-center justify-center text-white space-x-6 md:space-x-10 text-[12px] md:text-base font-semibold">
                <span class="flex items-center bg-black/20 px-3 py-1.5 rounded-lg backdrop-blur-sm"><i class="far fa-clock mr-2 text-purple-300"></i> 8 Nights / 9 Days</span>
                <span class="flex items-center bg-black/20 px-3 py-1.5 rounded-lg backdrop-blur-sm"><i class="fas fa-location-dot mr-2 text-purple-300"></i> Rome, Florence & Venice</span>
            </div>
        </div>
    </section>

    <!-- ░░ QUICK INFO BAR: DESKTOP ░░ -->
    <div class="desktop-only-bar bg-white border-b sticky top-[68px] z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-12 py-5 flex justify-between items-center w-full">
            <div class="flex space-x-16">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1 tracking-widest">Starts From</p>
                    <p class="text-2xl font-black text-purple-main">₹1,19,340 <span class="text-xs text-gray-400 font-normal">/ person</span></p>
                </div>
                <div class="border-l border-gray-100 pl-16">
                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1 tracking-widest">Destinations</p>
                    <p class="font-bold text-gray-800">Rome | Siena | Florence | Milan</p>
                </div>
                <div class="border-l border-gray-100 pl-16">
                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1 tracking-widest">Experience</p>
                    <p class="font-bold text-gray-800">Vatican & Cinque Terre</p>
                </div>
            </div>
            <a href="#enquire" class="bg-purple-main text-white px-10 py-4 rounded-2xl font-bold hover:shadow-xl hover:-translate-y-0.5 transition-all active:scale-95">Request Callback</a>
        </div>
    </div>

    <!-- ░░ QUICK INFO BAR: MOBILE ░░ -->
    <div class="mobile-only-bar bg-white border-b sticky top-[64px] z-50 shadow-md p-4 justify-between items-center w-full">
        <div class="leading-none">
            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Starting From</p>
            <p class="text-xl font-black text-purple-main">₹1,19,340</p>
        </div>
        <a href="#enquire" class="bg-purple-main text-white px-5 py-3 rounded-xl text-xs font-black shadow-lg transition-transform active:scale-95">Request Callback</a>
    </div>

    <!-- ░░ MAIN CONTENT ░░ -->
    <main class="max-w-7xl mx-auto px-4 lg:px-12 py-12 flex flex-col lg:flex-row gap-10">
        
        <div class="lg:w-2/3 space-y-10">
            <!-- Overview -->
            <div class="bg-white p-6 md:p-10 rounded-[2.5rem] card-shadow border border-gray-50 text-gray-900">
                <h2 class="text-2xl md:text-3xl font-black mb-6 flex items-center">
                    <i class="fas fa-landmark text-purple-main mr-4"></i> Package Overview
                </h2>
                <p class="text-gray-600 leading-relaxed text-sm md:text-lg mb-10">
                    Explore the eternal beauty of Italy on this historic tour of the country's most sought-after cities and countryside havens. From the ancient Roman ruins of the eternal city to the beautiful Renaissance centre of Florence, learn about world history, art, and above all, Italian culture. Cruise through the pastel villages of Cinque Terre, walk the mediaeval streets of Siena and San Gimignano, and relax in glitzy Portofino. Adopt the spirit of <em>la dolce vita</em>, one city at a time.
                </p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-8 border-t border-gray-100">
                    <div class="text-center bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <i class="fas fa-hotel text-purple-main text-lg mb-2"></i>
                        <p class="text-[10px] md:text-xs font-bold text-gray-800 uppercase leading-none">4★ Premium Stay</p>
                    </div>
                    <div class="text-center bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <i class="fas fa-bus-alt text-purple-main text-lg mb-2"></i>
                        <p class="text-[10px] md:text-xs font-bold text-gray-800 uppercase leading-none">Guided Tours</p>
                    </div>
                    <div class="text-center bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <i class="fas fa-pizza-slice text-purple-main text-lg mb-2"></i>
                        <p class="text-[10px] md:text-xs font-bold text-gray-800 uppercase leading-none">Tuscan Dinner</p>
                    </div>
                    <div class="text-center bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <i class="fas fa-ferry text-purple-main text-lg mb-2"></i>
                        <p class="text-[10px] md:text-xs font-bold text-gray-800 uppercase leading-none">Island Ferry</p>
                    </div>
                </div>
            </div>

            <!-- Itinerary -->
            <div class="bg-white p-6 md:p-10 rounded-[2.5rem] card-shadow border border-gray-50 text-gray-900">
                <h2 class="text-2xl md:text-3xl font-black mb-10 flex items-center">
                    <i class="fas fa-map-location-dot text-purple-main mr-4 text-2xl"></i> Detailed Itinerary
                </h2>
                <div class="space-y-4">
                    <template x-for="(day, index) in [
                        { t: 'Arrival in Rome', d: 'Meet our representative at the airport and transfer to your hotel. Enjoy free time to begin exploring Rome’s historic streets at your own pace.' },
                        { t: 'Rome & Vatican Visit', d: 'Panoramic tour including the Arch of Constantine and Colosseum. Visit Vatican City with an option for the Sistine Chapel.' },
                        { t: 'Free Day in Rome', d: 'Explore at leisure. Optional excursions to the island of Capri or the ruins of Pompeii and Naples.' },
                        { t: 'Rome - Orvieto - Siena', d: 'Journey into Umbria. Stop at the mediaeval town of Orvieto before exploring Siena’s world-famous Piazza del Campo.' },
                        { t: 'Mediaeval Villages & Florence', d: 'Visit Monteriggioni walls and San Gimignano’s towers. Proceed to Florence for a traditional Tuscan dinner.' },
                        { t: 'Florence City Tour', d: 'Guided tour covering the Duomo, Ponte Vecchio, and Michelangelo Square. Free afternoon for art and shopping.' },
                        { t: 'Pisa, Cinque Terre & Genoa', d: 'Visit the Leaning Tower of Pisa. Travel by train to the colorful villages of Cinque Terre before proceeding to Genoa.' },
                        { t: 'Portofino & Milan', d: 'Board a boat to the glamorous harbour of Portofino. Arrive in Milan to witness its stunning Duomo and fashion districts.' },
                        { t: 'Final Departure', d: 'Final Italian breakfast and check-out. Enjoy last-minute shopping before your private transfer to the airport.' }
                    ]">
                        <div class="itinerary-step relative pb-4 md:pb-6 last:pb-0">
                            <div class="itinerary-line"></div>
                            <button @click="openDay = openDay === (index + 1) ? 0 : (index + 1)" class="w-full flex items-center text-left focus:outline-none group">
                                <div class="w-8 h-8 md:w-9 md:h-9 rounded-full bg-purple-main text-white flex items-center justify-center font-black text-xs z-10 mr-4 md:mr-6 shrink-0 shadow-md transition group-hover:scale-110" x-text="index + 1"></div>
                                <div class="flex-1">
                                    <h4 class="text-base md:text-lg font-bold transition group-hover:text-purple-main" x-text="'Day ' + (index+1) + ': ' + day.t"></h4>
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
                <div class="bg-white p-8 rounded-[2.5rem] card-shadow border-t-8 border-green-500 text-gray-900">
                    <h3 class="text-xl font-black mb-6 flex items-center text-green-600">
                        <i class="fas fa-check-circle mr-3"></i> Package Inclusions
                    </h3>
                    <ul class="space-y-4 text-xs md:text-sm text-gray-600 font-medium">
                        <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> 8 Nights in Premium 4★ Hotels</li>
                        <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> Daily Buffet Breakfast throughout</li>
                        <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> Guided Tours: Rome, Florence, Vatican</li>
                        <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> Train to Cinque Terre villages</li>
                        <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> Ferry boat transfer to Portofino</li>
                        <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-3 shrink-0"></i> All Inter-city Private Transfers</li>
                    </ul>
                </div>
                <div class="bg-white p-8 rounded-[2.5rem] card-shadow border-t-8 border-red-500 text-gray-900">
                    <h3 class="text-xl font-black mb-6 flex items-center text-red-600">
                        <i class="fas fa-times-circle mr-3"></i> Package Exclusions
                    </h3>
                    <ul class="space-y-4 text-xs md:text-sm text-gray-600 font-medium">
                        <li class="flex items-start"><i class="fas fa-times text-red-500 mt-1 mr-3 shrink-0"></i> International Airfare & Visa</li>
                        <li class="flex items-start"><i class="fas fa-times text-red-500 mt-1 mr-3 shrink-0"></i> Overseas Travel Insurance</li>
                        <li class="flex items-start"><i class="fas fa-times text-red-500 mt-1 mr-3 shrink-0"></i> GST & TCS (As per Govt. Norms)</li>
                        <li class="flex items-start"><i class="fas fa-times text-red-500 mt-1 mr-3 shrink-0"></i> Personal nature expenses (Laundry)</li>
                        <li class="flex items-start"><i class="fas fa-times text-red-500 mt-1 mr-3 shrink-0"></i> Departure transfer on last day</li>
                    </ul>
                </div>
            </div>
        </div>

        <aside class="lg:w-1/3">
            <div id="enquire" class="bg-white p-8 md:p-10 rounded-[2.5rem] card-shadow border-2 border-purple-50 sticky top-28">
                <h3 class="text-2xl font-black mb-2 text-gray-900">Book Italy</h3>
                <p class="text-gray-400 text-sm mb-8 leading-relaxed">Request your customized Italy quote today.</p>
                
                <form id="enquiry-form" action="https://formspree.io/f/xdabwbkr" method="POST" class="space-y-5">
                    <!-- Sequential Backend Fields -->
                    <input type="hidden" name="Package Name" id="hidden_package_name">
                    <input type="hidden" name="_subject" value="New Callback Request: Timeless Italy Journey">
                    <input type="hidden" name="Source URL" id="hidden_source_url">

                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase mb-2 block tracking-widest leading-none">Full Name</label>
                        <input type="text" name="name" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 px-5 text-sm focus:border-purple-main outline-none font-medium transition-all" placeholder="Enter name">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase mb-2 block tracking-widest leading-none">Email Address</label>
                        <input type="email" name="email" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 px-5 text-sm focus:border-purple-main outline-none font-medium transition-all" placeholder="Enter email">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase mb-2 block tracking-widest leading-none">Phone Number</label>
                        <input type="tel" name="phone" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 px-5 text-sm focus:border-purple-main outline-none font-medium transition-all" placeholder="+91 00000 00000">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase mb-2 block tracking-widest leading-none">Travel Date</label>
                        <input type="text" name="travel_date" required class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 px-5 text-sm focus:border-purple-main outline-none font-medium transition-all" placeholder="Ex: Sept 2024">
                    </div>

                    <div id="form-status" class="hidden text-xs font-bold p-4 rounded-2xl text-center"></div>

                    <button type="submit" id="submit-btn" class="w-full bg-purple-main text-white py-5 rounded-2xl font-black text-sm shadow-xl shadow-purple-100 mt-6 flex items-center justify-center transition-all active:scale-95 disabled:opacity-70">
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
                        <i class="fas fa-headset text-purple-200 text-xl mb-1"></i>
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Expert</p>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-star text-purple-200 text-xl mb-1"></i>
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Premium</p>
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
                <p class="text-gray-400 text-sm leading-relaxed mb-8 max-w-sm">Discover the beauty of Italy with Time2Teleport. Expertly crafted journeys that bring history and culture to life.</p>
                <div class="flex justify-center md:justify-start space-x-4">
                    <a href="https://www.facebook.com/share/18LMJhs3X2/" target="_blank" class="w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center hover:bg-purple-main transition-all duration-300"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/time2teleport?igsh=MWs1ZGFqa244bGQ1dw==" target="_blank" class="w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center hover:bg-purple-main transition-all duration-300"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div>
                <h4 class="font-black text-xl mb-8 border-b border-white/5 pb-2 inline-block">Quick Explore</h4>
                <ul class="text-gray-400 text-sm space-y-4">
                    <li><a href="index.php" class="hover:text-purple-main transition-colors">Home</a></li>
                    <li><a href="about.php" class="hover:text-purple-main transition-colors">About Us</a></li>
                    <li><a href="packages.php" class="hover:text-purple-main transition-colors">Trip Packages</a></li>
                    <li><a href="contact.php" class="hover:text-purple-main transition-colors">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-black text-xl mb-8 border-b border-white/5 pb-2 inline-block">Contact Info</h4>
                <ul class="text-gray-400 text-sm space-y-6">
                    <li class="flex items-start gap-4"><i class="fas fa-location-dot mt-1 text-purple-main shrink-0"></i> <span>Godrej Greens, Undri, Pune 411060</span></li>
                    <li class="flex items-center gap-4"><i class="fas fa-phone text-purple-main shrink-0"></i> <a href="tel:+919685930098" class="hover:text-white">+91 96859 30098</a></li>
                    <li class="flex items-center gap-4"><i class="fas fa-envelope text-purple-main shrink-0"></i> <a href="mailto:info@time2teleporttravel.com" class="hover:text-white break-all">info@time2teleporttravel.com</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto border-t border-white/5 pt-10 text-[11px] font-bold text-gray-500 uppercase tracking-widest text-center flex flex-col md:flex-row justify-between gap-6">
            <p>© 2024 Time2Teleport. All Rights Reserved.</p>
            <div class="flex items-center justify-center gap-8">
                <a href="/terms.php" class="hover:text-purple-main">Terms</a>
                <a href="/privacy.php" class="hover:text-purple-main">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="fixed bottom-6 right-6 bg-purple-main text-white w-12 h-12 rounded-full shadow-2xl flex items-center justify-center z-50 hover:-translate-y-2 transition-transform">
        <i class="fas fa-chevron-up text-lg"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const pkg = document.getElementById('hidden_package_name');
            const url = document.getElementById('hidden_source_url');
            if (pkg) pkg.value = document.title;
            if (url) url.value = window.location.href;

            const form = document.getElementById('enquiry-form');
            const status = document.getElementById('form-status');
            const submitBtn = document.getElementById('submit-btn');
            const btnText = document.getElementById('btn-text');
            const btnIcon = document.getElementById('btn-icon');

            form.addEventListener("submit", async function(e) {
                e.preventDefault();
                submitBtn.disabled = true;
                btnText.innerText = "Processing...";
                btnIcon.className = "fas fa-circle-notch fa-spin ml-3";
                status.classList.add('hidden');

                const data = new FormData(e.target);
                try {
                    const response = await fetch(e.target.action, {
                        method: form.method,
                        body: data,
                        headers: { 'Accept': 'application/json' }
                    });

                    if (response.ok) {
                        status.innerText = "SUCCESS! We will call you back shortly.";
                        status.className = "text-xs font-black p-4 rounded-2xl bg-green-50 text-green-700 block mt-4";
                        status.classList.remove('hidden');
                        form.reset();
                        pkg.value = document.title;
                        url.value = window.location.href;
                    } else {
                        status.innerText = "ERROR! Please try again.";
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