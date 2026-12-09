<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriConnect | Digital Agricultural Marketplace</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Pustaka Ikon Resmi Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            DEFAULT: '#10b981', 
                            light: '#34d399',
                            dark: '#059669',
                        },
                        surface: '#f8fafc', 
                    }
                }
            }
        }
    </script>
    <style>
        /* PERBAIKAN: Font hanya diterapkan pada body, tidak merusak font ikon (*) */
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        
        .blob-bg {
            position: absolute;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: morph 8s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes morph {
            0%, 100% { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; }
            34% { border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%; }
            67% { border-radius: 100% 60% 60% 100% / 100% 100% 60% 60%; }
        }
    </style>
</head>
<body class="font-sans text-slate-800 bg-white antialiased">

    <header class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-100 shadow-xs transition-all duration-300" id="navbar">
        <div class="max-w-full w-full mx-auto px-6 sm:px-8 lg:px-12">
            <div class="flex justify-between items-center h-20">
                
                <div class="flex-shrink-0 flex items-center gap-2 cursor-pointer" onclick="window.location.href='#home'">
                    <img src="uploads/logo.png" class="w-8 h-8 object-contain" alt="Logo">
                    <span class="font-extrabold text-2xl tracking-tight text-slate-900">Agri<span class="text-primary">Connect</span></span>
                </div>

                <div class="hidden md:flex items-center gap-12">
                    <nav class="flex space-x-8" id="desktop-menu">
                        <a href="#home" data-section="home" class="nav-link text-slate-900 font-bold text-sm hover:text-primary transition-colors">Home</a>
                        <a href="#keunggulan" data-section="keunggulan" class="nav-link text-slate-400 font-bold text-sm hover:text-primary transition-colors">Advantages</a>
                        <a href="#about" data-section="about" class="nav-link text-slate-400 font-bold text-sm hover:text-primary transition-colors">About Us</a>
                    </nav>

                    <div class="flex items-center space-x-4">
                        <a href="{{ url('/login') }}" class="px-5 py-2.5 text-primary font-bold text-xs border border-emerald-100 rounded-xl hover:bg-emerald-50/50 transition-all">
                            Login
                        </a>
                        <a href="{{ url('/register') }}" class="px-5 py-2.5 text-white font-bold text-xs bg-primary rounded-xl hover:bg-primary-dark shadow-xs shadow-emerald-600/10 transition-all">
                            Register
                        </a>
                    </div>
                </div>

                <div class="md:hidden flex items-center">
                    <button class="text-slate-500 hover:text-primary focus:outline-none">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="pt-20">
        
        <section id="home" class="relative overflow-hidden bg-surface min-h-[90vh] flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20 flex flex-col lg:flex-row items-center relative z-10">
                
                <div class="lg:w-1/2 lg:pr-12 text-left mb-12 lg:mb-0">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-primary border border-emerald-200/60 mb-6 shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                        Number #1 Agricultural Marketplace
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight text-slate-900 mb-6">
                        Connecting <span class="text-primary relative inline-block">Farmers
                            <svg class="absolute w-full h-3 -bottom-1 left-0 text-emerald-200" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 50 15 100 5" stroke="currentColor" stroke-width="4" fill="transparent"/></svg>
                        </span><br>
                        and Buyers Seamlessly.
                    </h1>
                    <p class="text-sm md:text-base text-slate-500 mb-8 max-w-xl leading-relaxed font-medium">
                        Beli dan jual hasil bumi komoditas pasca-panen langsung dari lahan pertanian tanpa perantara. Membantu stabilitas serapan pasar lokal dengan transparansi harga yang nyata.
                    </p>
                    
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ url('/register') }}" class="px-6 py-3.5 bg-primary hover:bg-primary-dark text-white font-bold text-xs rounded-xl transition shadow-md shadow-emerald-600/10">
                            Mulai Transaksi
                        </a>
                        <a href="#keunggulan" class="px-6 py-3.5 border border-slate-200 hover:border-primary text-slate-600 hover:text-primary font-bold text-xs rounded-xl transition bg-white shadow-3xs">
                            Pelajari Selengkapnya
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-6 text-xs text-slate-500 font-bold">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-primary text-lg"></i> Verified Users
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-credit-card text-primary text-lg"></i> Secure Payments
                        </div>
                    </div>
                </div>

                <div class="lg:w-1/2 relative w-full h-[400px] sm:h-[500px] lg:h-[600px] flex justify-center items-center">
                    <div class="blob-bg w-[300px] h-[300px] sm:w-[400px] sm:h-[400px] lg:w-[500px] lg:h-[500px]"></div>
                    
                    <div class="relative z-10 w-full max-w-md rounded-[2.5rem] overflow-hidden shadow-xl border-4 border-white/60 backdrop-blur-xs transform lg:translate-x-4 aspect-[4/5]">
                        <img src="uploads/petani.png" alt="Farmer holding device" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    </div>

                    <div class="glass-card absolute top-10 lg:top-20 -left-2 sm:left-4 lg:-left-12 z-20 p-4 rounded-2xl shadow-sm flex items-center gap-4 animate-bounce" style="animation-duration: 3s;">
                        <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-primary border border-emerald-100">
                            <i class="fa-solid fa-arrow-trend-up text-xl"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Recent Sale</p>
                            <p class="text-sm font-extrabold text-slate-900">+Rp 2.500.000</p>
                        </div>
                    </div>

                    <div class="glass-card absolute bottom-20 lg:bottom-32 -right-2 sm:right-4 lg:-right-8 z-20 p-4 rounded-2xl shadow-sm flex flex-col gap-2 animate-bounce" style="animation-duration: 4s; animation-delay: 1s;">
                        <div class="flex items-center gap-2">
                            <img src="https://ui-avatars.com/api/?name=Agri+Connect&background=10b981&color=fff" alt="User Avatar" class="w-8 h-8 rounded-full border-2 border-white">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Top Farmer</p>
                                <div class="flex text-amber-400 text-[10px] gap-0.5">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-400 font-medium">"Sangat membantu serapan pasar!"</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="keunggulan" class="py-20 bg-emerald-50/40 relative z-20 -mt-8 rounded-t-[3rem] shadow-[0_-10px_40px_-15px_rgba(0,0,0,0.02)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-left max-w-2xl mb-16">
                    <span class="text-primary font-bold tracking-wider uppercase text-xs mb-2 block">Our Advantages</span>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-4">Why Choose AgriConnect?</h2>
                    <p class="text-sm text-slate-500 font-medium leading-relaxed">Platform agritech terintegrasi guna memangkas komparasi operasional rantai niaga demi hasil keuntungan yang adil.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white p-7 rounded-[2rem] shadow-2xs hover:shadow-sm transition border border-slate-200/60 group">
                        <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-primary mb-6 group-hover:scale-105 transition-transform border border-emerald-100/50">
                            <i class="fa-solid fa-handshake text-2xl"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-2">Direct Transactions</h3>
                        <p class="text-slate-400 text-xs font-medium leading-relaxed">Terhubung langsung tanpa tengkulak. Margin laba bersih petani meningkat optimal.</p>
                    </div>
                    <div class="bg-white p-7 rounded-[2rem] shadow-2xs hover:shadow-sm transition border border-slate-200/60 group">
                        <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-primary mb-6 group-hover:scale-105 transition-transform border border-emerald-100/50">
                            <i class="fa-solid fa-tag text-2xl"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-2">Fair & Transparent</h3>
                        <p class="text-slate-400 text-xs font-medium leading-relaxed">Kalkulasi nilai pasar terbuka real-time transparan tanpa ada biaya siluman tersembunyi.</p>
                    </div>
                    <div class="bg-white p-7 rounded-[2rem] shadow-2xs hover:shadow-sm transition border border-slate-200/60 group">
                        <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-primary mb-6 group-hover:scale-105 transition-transform border border-emerald-100/50">
                            <i class="fa-solid fa-shield-halved text-2xl"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-2">Secure Digital Ops</h3>
                        <p class="text-slate-400 text-xs font-medium leading-relaxed">Proteksi dana terjamin aman lewat mekanisme akun bersama rekening internal escrow platform.</p>
                    </div>
                    <div class="bg-white p-7 rounded-[2rem] shadow-2xs hover:shadow-sm transition border border-slate-200/60 group">
                        <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-primary mb-6 group-hover:scale-105 transition-transform border border-emerald-100/50">
                            <i class="fa-solid fa-earth-asia text-2xl"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-2">Nationwide Access</h3>
                        <p class="text-slate-400 text-xs font-medium leading-relaxed">Serapan distribusi logistik pangan segar menjangkau pengiriman ke berbagai sub-sektor daerah.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-12">
                    <div class="lg:w-1/2 w-full">
                        <div class="relative rounded-[2.5rem] overflow-hidden shadow-lg aspect-video sm:aspect-square lg:h-[450px]">
                            <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Smart Farming" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-tr from-primary/30 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-sm p-4 rounded-2xl border border-slate-200/60 shadow-xs">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-primary text-white rounded-xl flex items-center justify-center border border-primary-dark/10">
                                        <i class="fa-solid fa-leaf text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-xs text-slate-900">Sustainable Agriculture</p>
                                        <p class="text-[11px] text-slate-400 font-medium">Building a greener future together.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="lg:w-1/2 space-y-6 text-left">
                        <div>
                            <span class="text-primary font-bold tracking-wider uppercase text-xs mb-2 block">About Us</span>
                            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Revolutionizing the Agricultural Supply Chain</h2>
                        </div>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">
                            AgriConnect hadir memfasilitasi integrasi niaga ekosistem agrikultur pintar guna mempertemukan kelompok tani lokal dengan instansi retail maupun industri korporasi pembeli secara transparan.
                        </p>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">
                            Melalui implementasi modul dashboard digital yang tangguh, kami memberikan ruang kontrol penuh bagi produsen komoditas pangan untuk menetapkan harga pasar secara berdikari.
                        </p>
                        <ul class="space-y-3 pt-2">
                            <li class="flex items-center gap-3 text-xs text-slate-800 font-bold">
                                <i class="fa-solid fa-circle-check text-primary text-lg"></i> Verified Farmers & Buyers Account Profiling
                            </li>
                            <li class="flex items-center gap-3 text-xs text-slate-800 font-bold">
                                <i class="fa-solid fa-circle-check text-primary text-lg"></i> Real-time Automated Ledger Tracking Records
                            </li>
                            <li class="flex items-center gap-3 text-xs text-slate-800 font-bold">
                                <i class="fa-solid fa-circle-check text-primary text-lg"></i> Managed Operations Safety Logistics Support
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="py-16 bg-primary relative overflow-hidden">
            <div class="absolute inset-0 opacity-5">
                <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#grid)" />
                </svg>
            </div>

            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-left space-y-6">
                <h2 class="text-3xl font-extrabold text-white tracking-tight">Ready to Transform Your Agri-Business?</h2>
                <p class="text-sm text-emerald-50 max-w-xl leading-relaxed font-medium">Gabung sekarang untuk mulai mengamankan pasokan pangan segar berkualitas tinggi atau daftarkan lahan pertanian mandiri Anda di AgriConnect.</p>
                <div class="pt-2 flex flex-wrap gap-4">
                    <a href="{{ url('/register') }}" class="px-6 py-3 bg-white hover:bg-emerald-50 text-primary font-bold text-xs rounded-xl shadow-xs transition">
                        Register Now
                    </a>
                    <a href="{{ url('/login') }}" class="px-6 py-3 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs rounded-xl transition border border-emerald-700/60">
                        Login Dashboard
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-900 text-slate-400 pt-16 pb-8 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12 text-left">
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <img src="uploads/logo.png" class="w-5 h-5 object-contain" alt="Logo">
                        <span class="font-bold text-xl tracking-tight text-white">Agri<span class="text-primary">Connect</span></span>
                    </div>
                    <p class="text-xs leading-relaxed text-slate-400">
                        Penyedia layanan penghubung ekosistem niaga rantai pasok agrikultur segar secara terpercaya, aman, dan transparan bagi semua pihak.
                    </p>
                    <div class="flex space-x-4 pt-2">
                        <a href="#" class="text-slate-500 hover:text-white transition-colors"><i class="fa-brands fa-instagram text-lg"></i></a>
                        <a href="#" class="text-slate-500 hover:text-white transition-colors"><i class="fa-brands fa-facebook text-lg"></i></a>
                        <a href="#" class="text-slate-500 hover:text-white transition-colors"><i class="fa-brands fa-x-twitter text-lg"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold text-sm mb-4">Quick Links</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="#home" class="hover:text-primary transition-colors">Home Base</a></li>
                        <li><a href="#keunggulan" class="hover:text-primary transition-colors">Our Advantages</a></li>
                        <li><a href="#about" class="hover:text-primary transition-colors">About System</a></li>
                        <li><a href="{{ url('/login') }}" class="hover:text-primary transition-colors">Portal Login</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-sm mb-4">Contact Support</h4>
                    <ul class="space-y-3 text-xs">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-map-pin text-primary mt-0.5 text-sm"></i>
                            <span class="leading-relaxed">Jl. Pertanian Terpadu No. 123, <br>Jakarta Selatan, 12345, ID</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-phone text-primary text-sm"></i>
                            <span>+62 811 2233 4455</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-envelope text-primary text-sm"></i>
                            <span>support@agriconnect.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500 font-medium">
                <p>&copy; <?= date('Y') ?> AgriConnect. All rights reserved.</p>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                navbar.classList.add('shadow-md', 'bg-white/98');
                navbar.classList.remove('shadow-xs', 'bg-white/95');
            } else {
                navbar.classList.remove('shadow-md', 'bg-white/98');
                navbar.classList.add('shadow-xs', 'bg-white/95');
            }
        });

        const navLinks = document.querySelectorAll('.nav-link');
        const sections = document.querySelectorAll('section[id]');

        function changeActiveMenu(activeId) {
            navLinks.forEach(link => {
                if (link.getAttribute('data-section') === activeId) {
                    link.classList.remove('text-slate-400');
                    link.classList.add('text-slate-900'); 
                } else {
                    link.classList.remove('text-slate-900');
                    link.classList.add('text-slate-400'); 
                }
            });
        }

        const observerOptions = {
            root: null,
            rootMargin: '-40% 0px -50% 0px', 
            threshold: 0
        };

        const sectionObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    changeActiveMenu(id);
                }
            });
        }, observerOptions);

        sections.forEach(section => sectionObserver.observe(section));

        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                const targetId = link.getAttribute('data-section');
                changeActiveMenu(targetId);
            });
        });
    </script>
</body>
</html>