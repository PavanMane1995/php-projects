<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Packages - Time2Teleport</title>

    <!-- Favicon: location pin SVG -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%237000FF' d='M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z'/%3E%3C/svg%3E">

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

        .card-lift:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(112, 0, 255, 0.1);
        }

        .hero-packages {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&q=80&w=2070');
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

        [x-cloak] { display: none !important; }
    </style>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('packageApp', () => ({
                search: '',
                saved: [],
                savedOnly: false,
                toggleSave(id) {
                    this.saved = this.saved.includes(id) ? this.saved.filter(x => x !== id) : [...this.saved, id];
                    try { localStorage.setItem('savedTrips', JSON.stringify(this.saved)); } catch (e) {}
                },
                filterCategory: 'All',
                filterTag: 'All',
                sortBy: 'default',
                showFilters: false,
                categories: ['All', 'Asia', 'Europe', 'Islands'],
                tags: ['All', 'Romantic', 'Honeymoon', 'Family', 'Adventure'],
                packages: [
                    { id: 1,  title: 'Blue Waters of Andaman - Island Escape',        price: 26563,  duration: 5,  location: 'Andaman, India',            category: 'Islands', tag: 'Best Seller',     link: 'andaman.php',           image: 'https://www.indiantempletour.com/wp-content/uploads/2022/08/Andaman-and-Nicobar-Islands-Package-1.jpg' },
                    { id: 2,  title: 'Serene Bali Honeymoon Package',                  price: 45209,  duration: 7,  location: 'Ubud & Seminyak, Bali',      category: 'Asia',    tag: 'Honeymoon',       link: 'bali-honeymoon.php',    image: 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&q=80&w=2070' },
                    { id: 3,  title: 'Tales of Love in Bali - Romantic Tour',          price: 37394,  duration: 6,  location: 'Kuta & Nusa Dua, Bali',      category: 'Asia',    tag: 'Romantic',        link: 'balitales.php',         image: 'https://www.agoda.com/wp-content/uploads/2024/09/Romantic-Getaways-in-Bali-Featured-Image.jpg' },
                    { id: 4,  title: 'Amazing Tour of Bhutan - Culture & Nature',      price: 56698,  duration: 7,  location: 'Thimphu & Paro, Bhutan',     category: 'Asia',    tag: 'Culture',         link: 'BhutanTrip.php',        image: 'https://www.ayodhyacarhire.com/wp-content/uploads/2025/07/Bhutan.jpg' },
                    { id: 5,  title: 'Eastern Europe Tour - Imperial Cities',          price: 175178, duration: 8,  location: 'Vienna, Budapest, Prague',   category: 'Europe',  tag: 'Grand Tour',      link: 'easterneurope.php',     image: 'https://images.unsplash.com/photo-1517736996303-4eec4a66bb17?auto=format&fit=crop&q=80&w=2070' },
                    { id: 6,  title: 'Europe Grand Tour - London to Rome',             price: 378847, duration: 15, location: 'UK, France, Swiss, Italy',   category: 'Europe',  tag: 'Ultimate Europe', link: 'europegrand.php',       image: 'https://clairesfootsteps.com/wp-content/uploads/2018/06/shutterstock_556743958.jpg' },
                    { id: 7,  title: 'Bali Family Getaway - Adventure & Relax',        price: 47579,  duration: 7,  location: 'Ubud & Kuta, Bali',          category: 'Asia',    tag: 'Family',          link: 'balifamily.php',        image: 'https://rltours.in/wp-content/uploads/2023/12/Family-Bali-Packages.jpg' },
                    { id: 8,  title: 'Dazzling Kuala Lumpur & Genting',                price: 29045,  duration: 4,  location: 'KL & Genting, Malaysia',     category: 'Asia',    tag: 'City Break',      link: 'Kuala-lumpur.php',      image: 'https://images.trvl-media.com/place/6152226/4a8faa58-6526-4c68-8469-8083806e3d0a.jpg' },
                    { id: 9,  title: 'Mauritius Escapades - Tropical Paradise',        price: 47382,  duration: 5,  location: 'Mauritius',                  category: 'Islands', tag: 'Romantic',        link: 'Mauritiusescape.php',   image: 'https://www.andbeyond.com/wp-content/uploads/sites/5/GettyImages-1205111263-RS.jpg' },
                    { id: 10, title: 'Phu Quoc & Thailand Escape - Dual Delight',      price: 51564,  duration: 8,  location: 'Vietnam & Thailand',         category: 'Asia',    tag: 'Adventure',       link: 'phuquoc-thailand.php',  image: 'https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&q=80&w=2070' },
                    { id: 11, title: 'Phuket Fun Trails - Adventure & Waterpark',      price: 28331,  duration: 5,  location: 'Phuket, Thailand',           category: 'Asia',    tag: 'Adventure',       link: 'PhuketFunTrails.php',   image: 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&q=80&w=2070' },
                    { id: 12, title: 'Timeless Italy Journey - Art & Heritage',        price: 119340, duration: 9,  location: 'Rome, Florence & Milan',     category: 'Europe',  tag: 'Historic',        link: 'TimelessItaly.php',     image: 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&q=80&w=2070' }
                ],
                init() {
                    try { this.saved = JSON.parse(localStorage.getItem('savedTrips')) || []; } catch (e) {}
                    // Apply the choices sent from the homepage search
                    const params = new URLSearchParams(window.location.search);
                    this.search = params.get('search') || '';
                    const tag = params.get('tag');
                    if (this.tags.includes(tag)) this.$nextTick(() => this.filterTag = tag);
                },
                get filteredPackages() {
                    let filtered = this.packages.filter(p => {
                        const matchesSearch = p.title.toLowerCase().includes(this.search.toLowerCase()) ||
                                              p.location.toLowerCase().includes(this.search.toLowerCase());
                        const matchesCategory = this.filterCategory === 'All' || p.category === this.filterCategory;
                        const matchesTag      = this.filterTag === 'All'      || p.tag === this.filterTag;
                        return (!this.savedOnly || this.saved.includes(p.id)) && matchesSearch && matchesCategory && matchesTag;
                    });
                    if (this.sortBy === 'price-low')  filtered.sort((a, b) => a.price - b.price);
                    if (this.sortBy === 'price-high') filtered.sort((a, b) => b.price - a.price);
                    if (this.sortBy === 'duration')   filtered.sort((a, b) => b.duration - a.duration);
                    return filtered;
                },
                resetFilters() {
                    this.savedOnly = false;
                    this.search = '';
                    this.filterCategory = 'All';
                    this.filterTag = 'All';
                    this.sortBy = 'default';
                }
            }));
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="assets/css/logo.css">
    <link rel="stylesheet" href="assets/css/packages.css">
</head>
<body class="bg-white text-gray-800" x-data="packageApp">

    <!-- ░░ NAVIGATION (WITHOUT TOP BAR) ░░ -->
    <nav class="bg-white sticky top-0 z-50 py-3 px-4 md:px-12 shadow-sm" id="main-nav">
        <div class="max-w-7xl mx-auto flex justify-between items-center">

            <!-- Logo → clickable to homepage -->
            <a href="index.php" class="flex items-center space-x-2 group" aria-label="Time2Teleport Home">
                <img src="assets/images/logo.png" alt="Time2Teleport logo" class="site-logo">
                <div>
                    <span class="text-xl font-bold tracking-tight leading-tight block">Time2Teleport</span>
                    <span class="text-xs text-gray-500 font-normal">A Travel Agency</span>
                </div>
            </a>

            <!-- Desktop links -->
            <div class="hidden lg:flex items-center space-x-10 font-medium">
                <a href="index.php"    class="hover:text-purple-main transition relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main after:transition-transform hover:after:scale-x-100">Home</a>
                <a href="about.php"    class="hover:text-purple-main transition relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main after:transition-transform hover:after:scale-x-100">About</a>
                <a href="packages.php" class="text-purple-main relative after:content-[''] after:absolute after:w-full after:scale-x-100 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main">Trip Packages</a>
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
            <a href="about.php"    class="text-gray-700 hover:text-purple-main hover:pl-2 transition-all">About</a>
            <a href="packages.php" class="text-purple-main hover:pl-2 transition-all">Trip Packages</a>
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
    <section class="hero-packages h-[300px] md:h-[400px] flex flex-col justify-center items-center text-center px-4">
        <h1 class="text-white text-4xl md:text-6xl font-extrabold mb-4">Our Packages</h1>
        <div class="flex items-center text-white space-x-2 text-sm">
            <a href="index.php" class="hover:text-purple-300 transition">Home</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="opacity-70">Trip Packages</span>
        </div>
    </section>

    <!-- Filters & Packages Section -->
    <section class="py-12 md:py-20 px-4 md:px-12">
        <div class="max-w-7xl mx-auto">
            <!-- Filters -->
            <div class="mb-12">
                <div class="flex flex-col md:flex-row gap-4 mb-6">
                    <input type="text" x-model="search" placeholder="Search by destination or package name..."
                           class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-main bg-white text-gray-800">
                    <button @click="showFilters = !showFilters" class="md:hidden flex items-center justify-center gap-2 bg-purple-main text-white px-4 py-3 rounded-lg font-medium">
                        <i class="fas fa-filter"></i> Filters
                    </button>
                </div>

                <!-- Desktop Filters -->
                <div class="hidden md:grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Category</label>
                        <select x-model="filterCategory" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-main bg-white">
                            <template x-for="cat in categories" :key="cat">
                                <option :value="cat" x-text="cat"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Experience</label>
                        <select x-model="filterTag" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-main bg-white">
                            <template x-for="tag in tags" :key="tag">
                                <option :value="tag" x-text="tag"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Sort By</label>
                        <select x-model="sortBy" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-main bg-white">
                            <option value="default">Default</option>
                            <option value="price-low">Price: Low to High</option>
                            <option value="price-high">Price: High to Low</option>
                            <option value="duration">Duration</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button @click="resetFilters()" class="w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded-lg transition">
                            Reset Filters
                        </button>
                    </div>
                </div>

                <!-- Mobile Filters (Collapsible) -->
                <div x-show="showFilters" class="md:hidden grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg mb-4">
                    <div>
                        <label class="block text-xs font-semibold mb-2 text-gray-700">Category</label>
                        <select x-model="filterCategory" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-purple-main bg-white">
                            <template x-for="cat in categories" :key="cat">
                                <option :value="cat" x-text="cat"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-2 text-gray-700">Experience</label>
                        <select x-model="filterTag" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-purple-main bg-white">
                            <template x-for="tag in tags" :key="tag">
                                <option :value="tag" x-text="tag"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-2 text-gray-700">Sort By</label>
                        <select x-model="sortBy" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-purple-main bg-white">
                            <option value="default">Default</option>
                            <option value="price-low">Price Low</option>
                            <option value="price-high">Price High</option>
                            <option value="duration">Duration</option>
                        </select>
                    </div>
                    <button @click="resetFilters(); showFilters=false" class="bg-purple-main hover:bg-purple-700 text-white font-medium px-3 py-2 text-sm rounded-lg transition">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Quick picks -->
            <div class="chips">
                <template x-for="tag in tags" :key="tag">
                    <button type="button" class="chip" :class="{ on: filterTag === tag }" :aria-pressed="filterTag === tag" @click="filterTag = tag"
                        x-text="({All:'🌍', Romantic:'🌹', Honeymoon:'💍', Family:'👨‍👩‍👧', Adventure:'🧗'}[tag] || '') + ' ' + tag"></button>
                </template>
                <button type="button" class="chip" :class="{ on: savedOnly }" :aria-pressed="savedOnly" @click="savedOnly = !savedOnly" x-text="`❤️ Saved (${saved.length})`"></button>
            </div>
            <p class="text-center text-gray-500 mb-6" aria-live="polite" x-text="`${filteredPackages.length} trips waiting for you`"></p>

            <!-- Packages Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                <template x-for="pkg in filteredPackages" :key="pkg.id">
                    <a :href="pkg.link" class="group bg-white rounded-2xl overflow-hidden card-shadow card-lift hover:shadow-2xl transition">
                        <div class="relative overflow-hidden h-48">
                            <button type="button" class="heart" :class="{ on: saved.includes(pkg.id) }" :aria-pressed="saved.includes(pkg.id)" aria-label="Save trip" @click.prevent.stop="toggleSave(pkg.id)">♥</button>
                            <img :src="pkg.image" :alt="pkg.title" class="w-full h-full object-cover group-hover:scale-110 transition">
                            <span class="absolute top-4 right-4 bg-purple-main text-white px-3 py-1 rounded-full text-xs font-semibold" x-text="pkg.tag"></span>
                        </div>
                        <div class="p-5 md:p-6">
                            <h3 class="text-base md:text-lg font-bold mb-2 group-hover:text-purple-main transition line-clamp-2" x-text="pkg.title"></h3>
                            <p class="text-gray-600 text-xs md:text-sm mb-3" x-text="`${pkg.duration} days • ${pkg.location}`"></p>
                            <div class="flex justify-between items-center">
                                <span class="text-xl md:text-2xl font-bold text-purple-main" x-text="`₹${pkg.price.toLocaleString('en-IN')}`"></span>
                                <i class="fas fa-arrow-right text-purple-main group-hover:translate-x-2 transition"></i>
                            </div>
                        </div>
                    </a>
                </template>
            </div>

            <!-- No Results -->
            <div x-show="filteredPackages.length === 0" class="text-center py-12">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-600 text-lg">No packages found. Try adjusting your filters.</p>
            </div>
        </div>
    </section>

    <!-- ░░ FOOTER ░░ -->
    <footer class="bg-gray-950 text-white pt-16 md:pt-20 pb-8 px-4 md:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 md:gap-12 mb-12">

            <!-- Col 1: Brand + social -->
            <div>
                <a href="index.php" class="flex items-center space-x-2 mb-5 group w-fit" aria-label="Home">
                    <img src="assets/images/logo.png" alt="Time2Teleport logo" class="site-logo">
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
                        <span>Godrej Greens, Undri, Pune 411060</span>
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

    <!-- Scroll to top -->
    <button onclick="window.scrollTo({top:0,behavior:'smooth'})"
            class="fixed bottom-6 right-6 bg-purple-main text-white w-12 h-12 rounded-full shadow-lg flex items-center justify-center hover-purple-main transition z-50"
            aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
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
    <script src="assets/js/packages.js"></script>
</body>
</html>