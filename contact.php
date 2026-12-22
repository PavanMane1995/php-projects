<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Time2Teleport</title>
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
        
        /* Global Hover Transitions */
        h1, h2, h3, h4, img, .card-shadow, button, a {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hero-contact {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?auto=format&fit=crop&q=80&w=2070');
            background-size: cover;
            background-position: center;
        }

        .card-shadow { box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05); }
        .card-lift:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(112, 0, 255, 0.1); }
        
        .form-input {
            width: 100%;
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s;
        }
        .form-input:focus {
            outline: none;
            border-color: #7000FF;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(112, 0, 255, 0.1);
        }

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

    <!-- ░░ NAVIGATION ░░ -->
    <nav class="bg-white sticky top-0 z-50 py-3 px-4 md:px-12 shadow-sm" id="main-nav">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="index.php" class="flex items-center space-x-2 group" aria-label="Time2Teleport Home">
                <div class="bg-purple-main p-2 rounded-lg text-white group-hover:rotate-12 transition-transform">
                    <i class="fas fa-location-dot fa-lg"></i>
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight leading-tight block">Time2Teleport</span>
                    <span class="text-xs text-gray-500 font-normal">A Travel Agency</span>
                </div>
            </a>

            <div class="hidden lg:flex items-center space-x-10 font-medium">
                <a href="index.php"    class="hover:text-purple-main transition relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main after:transition-transform hover:after:scale-x-100">Home</a>
                <a href="about.php"    class="hover:text-purple-main transition relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main after:transition-transform hover:after:scale-x-100">About</a>
                <a href="packages.php" class="hover:text-purple-main transition relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main after:transition-transform hover:after:scale-x-100">Trip Packages</a>
                <a href="contact.php"  class="text-purple-main relative after:content-[''] after:absolute after:w-full after:scale-x-100 after:h-0.5 after:bottom-0 after:left-0 after:bg-purple-main">Contact</a>
            </div>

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
            <a href="packages.php" class="text-gray-700 hover:text-purple-main hover:pl-2 transition-all">Trip Packages</a>
            <a href="contact.php"  class="text-purple-main hover:pl-2 transition-all">Contact</a>
        </nav>
        <div class="border-t pt-6 pb-6">
            <a href="tel:+919685930098" class="flex items-center gap-3 text-purple-main font-medium">
                <i class="fas fa-phone-alt"></i>+91 96859 30098
            </a>
        </div>
    </div>
    <div id="menu-overlay" class="hidden fixed inset-0 bg-black/50 z-[50] lg:hidden" aria-hidden="true"></div>

    <!-- Hero -->
    <section class="hero-contact h-[300px] md:h-[400px] flex flex-col justify-center items-center text-center px-4">
        <h1 class="text-white text-4xl md:text-6xl font-extrabold mb-4">Contact Us</h1>
        <div class="flex items-center text-white space-x-2 text-sm">
            <a href="index.php" class="hover:text-purple-300 transition">Home</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="opacity-70">Contact Us</span>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="py-12 md:py-16 px-4 md:px-12 bg-white -mt-16 md:-mt-20 relative z-10">
        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            <div class="bg-white p-6 md:p-8 rounded-2xl md:rounded-[2.5rem] card-shadow card-lift text-center">
                <div class="bg-purple-50 w-14 h-14 md:w-16 md:h-16 rounded-2xl flex items-center justify-center text-purple-main text-xl md:text-2xl mx-auto mb-4 md:mb-6">
                    <i class="fas fa-location-dot"></i>
                </div>
                <h3 class="text-lg md:text-xl font-bold mb-3">Our Office</h3>
                <p class="text-gray-500 text-sm leading-relaxed">B 6 C 401 Godrej Greens<br>Undri, Pune 411060</p>
            </div>
            <div class="bg-white p-6 md:p-8 rounded-2xl md:rounded-[2.5rem] card-shadow card-lift text-center">
                <div class="bg-purple-50 w-14 h-14 md:w-16 md:h-16 rounded-2xl flex items-center justify-center text-purple-main text-xl md:text-2xl mx-auto mb-4 md:mb-6">
                    <i class="fas fa-phone-volume"></i>
                </div>
                <h3 class="text-lg md:text-xl font-bold mb-3">Contact Number</h3>
                <p class="text-gray-500 text-sm leading-relaxed"><a href="tel:+919685930098" class="hover:text-purple-main transition">+91 96859 30098</a></p>
            </div>
            <div class="bg-white p-6 md:p-8 rounded-2xl md:rounded-[2.5rem] card-shadow card-lift text-center sm:col-span-2 lg:col-span-1">
                <div class="bg-purple-50 w-14 h-14 md:w-16 md:h-16 rounded-2xl flex items-center justify-center text-purple-main text-xl md:text-2xl mx-auto mb-4 md:mb-6">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 class="text-lg md:text-xl font-bold mb-3">Email Address</h3>
                <p class="text-gray-500 text-sm leading-relaxed"><a href="mailto:info@time2teleporttravel.com" class="hover:text-purple-main transition break-all">info@time2teleporttravel.com</a></p>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="py-12 md:py-20 px-4 md:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-extrabold mb-2">Get In Touch</h2>
                <p class="text-gray-600 mb-8">Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
                
                <!-- Updated Formspree Action and Method -->
                <form id="contactForm" action="https://formspree.io/f/xvzlwlgw" method="POST" class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Full Name</label>
                        <input type="text" name="name" required class="form-input" placeholder="Your name">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Email Address</label>
                        <input type="email" name="email" required class="form-input" placeholder="your@email.com">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Phone Number</label>
                        <input type="tel" name="phone" class="form-input" placeholder="+91 XXXXX XXXXX">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Subject</label>
                        <input type="text" name="subject" required class="form-input" placeholder="How can we help?">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-gray-700">Message</label>
                        <textarea name="message" rows="5" required class="form-input resize-none" placeholder="Tell us more about your inquiry..."></textarea>
                    </div>
                    <button type="submit" id="submitBtn" class="w-full bg-purple-main hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg transition">
                        Send Message <i class="fas fa-paper-plane ml-2"></i>
                    </button>
                </form>

                <!-- Status Messages -->
                <div id="successMsg" class="hidden mt-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                    <i class="fas fa-check-circle mr-2"></i>Thank you! Your message has been sent successfully.
                </div>
                <div id="errorMsg" class="hidden mt-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    <i class="fas fa-exclamation-circle mr-2"></i>Oops! There was a problem sending your message.
                </div>
            </div>

            <!-- Business Info -->
            <div class="space-y-8">
                <div class="bg-gray-50 p-6 md:p-8 rounded-2xl">
                    <h4 class="text-xl font-bold mb-6">Business Hours</h4>
                    <div class="space-y-3 text-gray-600 text-sm">
                        <div class="flex justify-between">
                            <span>Monday - Friday</span>
                            <span class="font-semibold">9:00 AM - 6:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Saturday</span>
                            <span class="font-semibold">10:00 AM - 4:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Sunday</span>
                            <span class="font-semibold">Closed</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-6 md:p-8 rounded-2xl">
                    <h4 class="text-xl font-bold mb-6">Quick Contact</h4>
                    <div class="space-y-4 text-sm">
                        <a href="tel:+919685930098" class="flex items-start gap-4 group">
                            <div class="bg-purple-main text-white w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition">
                                <i class="fas fa-phone text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-700">Call Us Directly</p>
                                <p class="text-gray-600">+91 96859 30098</p>
                            </div>
                        </a>
                        <a href="mailto:info@time2teleporttravel.com" class="flex items-start gap-4 group">
                            <div class="bg-purple-main text-white w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition">
                                <i class="fas fa-envelope text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-700">Email Us</p>
                                <p class="text-gray-600 break-all">info@time2teleporttravel.com</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="bg-purple-main p-6 md:p-8 rounded-2xl text-white">
                    <h4 class="text-xl font-bold mb-4">Follow Us</h4>
                    <div class="flex gap-3">
                        <a href="https://www.facebook.com/share/18LMJhs3X2/" target="_blank" rel="noopener" class="bg-white/20 hover:bg-white/40 transition p-3 rounded-lg w-10 h-10 flex items-center justify-center">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/time2teleport?igsh=MWs1ZGFqa244bGQ1dw==" target="_blank" rel="noopener" class="bg-white/20 hover:bg-white/40 transition p-3 rounded-lg w-10 h-10 flex items-center justify-center">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-950 text-white pt-16 md:pt-20 pb-8 px-4 md:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 md:gap-12 mb-12">
            <div>
                <a href="index.php" class="flex items-center space-x-2 mb-5 group w-fit">
                    <div class="bg-purple-main p-2 rounded-lg text-white group-hover:rotate-12 transition">
                        <i class="fas fa-location-dot fa-lg"></i>
                    </div>
                    <span class="text-2xl font-bold tracking-tight">Time2Teleport</span>
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    Time2Teleport makes exploring the world effortless, exciting, and tailored to your unique preferences.
                </p>
                <div class="flex space-x-3">
                    <a href="#" class="bg-white/10 hover:bg-purple-main transition w-10 h-10 rounded-full flex items-center justify-center"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="bg-white/10 hover:bg-purple-main transition w-10 h-10 rounded-full flex items-center justify-center"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-6">Quick Links</h4>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li><a href="index.php" class="hover:text-purple-main transition">Home</a></li>
                    <li><a href="about.php" class="hover:text-purple-main transition">About Us</a></li>
                    <li><a href="packages.php" class="hover:text-purple-main transition">Trip Packages</a></li>
                    <li><a href="contact.php" class="hover:text-purple-main transition">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-6">Contact Information</h4>
                <ul class="space-y-4 text-gray-400 text-sm">
                    <li class="flex items-start">
                        <i class="fas fa-location-dot text-purple-main mt-1 mr-4"></i>
                        <span>B 6 C 401 Godrej Greens, Undri, Pune 411060</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto border-t border-white/10 pt-8 text-center text-gray-500 text-sm">
            <p>Copyright &copy; 2026 Time2Teleport. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // UI Helpers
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

        // AJAX Form Submission for Formspree
        const form = document.getElementById('contactForm');
        const successMsg = document.getElementById('successMsg');
        const errorMsg = document.getElementById('errorMsg');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Prepare data
            const data = new FormData(form);
            
            // Show loading state
            submitBtn.innerHTML = 'Sending... <i class="fas fa-spinner fa-spin ml-2"></i>';
            submitBtn.disabled = true;
            successMsg.classList.add('hidden');
            errorMsg.classList.add('hidden');

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: data,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    form.reset();
                    successMsg.classList.remove('hidden');
                } else {
                    const errorData = await response.json();
                    errorMsg.innerText = errorData.error || "There was a problem submitting your form.";
                    errorMsg.classList.remove('hidden');
                }
            } catch (error) {
                errorMsg.classList.remove('hidden');
            } finally {
                submitBtn.innerHTML = 'Send Message <i class="fas fa-paper-plane ml-2"></i>';
                submitBtn.disabled = false;
            }
        });
    </script>
</body>
</html>