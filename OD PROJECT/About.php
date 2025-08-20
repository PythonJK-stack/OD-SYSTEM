<?php
header('Content-Type: text/html; charset=UTF-8');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - OD Request System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #0a0f1c, #1a1f3a, #2d1b69, #1e1b4b); min-height: 100vh; }
        .glass-effect { background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(25px); border: 1px solid rgba(255, 255, 255, 0.25); }
        .glass-nav { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .logo-glow { box-shadow: 0 0 20px rgba(0, 255, 255, 0.6); }
        .button-glow { box-shadow: 0 0 15px rgba(0, 255, 255, 0.5); transition: transform 0.2s, box-shadow 0.3s; }
        .button-glow:hover { transform: scale(1.05); box-shadow: 0 0 25px rgba(0, 255, 255, 0.8); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: scale(1.05); }
        .feature-icon { background: linear-gradient(135deg, #ff6b6b, #feca57); }
        .feature-icon:hover { transform: scale(1.1); }
        .floating-element { 
            position: absolute; 
            background: linear-gradient(135deg, #ff6b6b, #feca57); 
            border-radius: 50%; 
            opacity: 0.3; 
            animation: float 6s ease-in-out infinite; 
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .mobile-menu { transform: translateX(-100%); transition: transform 0.3s ease-in-out; }
        .mobile-menu.open { transform: translateX(0); }
        .gradient-text { 
            background: linear-gradient(135deg, #667eea, #764ba2); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent; 
        }
    </style>
</head>
<body class="text-white relative overflow-hidden">
    <!-- Floating Background Elements -->
    <div class="floating-element w-24 h-24 top-20 left-10" style="animation-delay: 0s;"></div>
    <div class="floating-element w-20 h-20 top-40 right-20" style="animation-delay: -2s;"></div>
    <div class="floating-element w-16 h-16 bottom-40 left-1/4" style="animation-delay: -4s;"></div>
    <div class="floating-element w-18 h-18 top-1/2 right-1/4" style="animation-delay: -3s;"></div>
    <div class="floating-element w-14 h-14 bottom-20 right-10" style="animation-delay: -1s;"></div>

    <!-- Header -->
    <header class="container mx-auto px-6 py-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <div class="w-20 h-20 bg-gradient-to-br from-cyan-400 via-purple-500 to-pink-500 rounded-3xl shadow-2xl flex items-center justify-center logo-glow">
                    <img src="ace.jpg" alt="ACE Logo" class="w-full h-full object-contain">
                </div>
                <h1 class="text-2xl font-bold ml-4">OD Request System</h1>
            </div>
            <nav class="flex items-center">
                <!-- Desktop Menu -->
                <ul class="hidden lg:flex space-x-8">
                    <li><a href="HOME.php" class="nav-link text-white font-semibold px-6 py-3 rounded-lg hover:bg-white hover:bg-opacity-10">Home</a></li>
                    <li><a href="about.php" class="nav-link text-white font-semibold px-6 py-3 rounded-lg hover:bg-white hover:bg-opacity-10">About Us</a></li>
                    <li><a href="ON-DUTY.php" class="nav-link text-white font-semibold px-6 py-3 rounded-lg hover:bg-white hover:bg-opacity-10">OD Request</a></li>
                    <li><a href="upload-proof.php" class="nav-link text-white font-semibold px-6 py-3 rounded-lg hover:bg-white hover:bg-opacity-10">Upload Proof</a></li>
                </ul>
                <!-- Mobile Menu Button -->
                <button class="lg:hidden text-white p-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all duration-300 button-glow" id="mobile-menu-btn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <!-- Mobile Menu -->
                <div class="mobile-menu fixed top-0 left-0 w-80 h-full glass-nav z-50 p-6" id="mobile-menu">
                    <div class="flex justify-between items-center mb-8">
                        <span class="text-white font-bold text-xl gradient-text">Menu</span>
                        <button class="text-white p-2 hover:bg-white hover:bg-opacity-10 rounded-lg transition-all" id="close-menu-btn">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="space-y-4">
                        <a href="HOME.php" class="block text-white font-semibold px-4 py-4 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all duration-300">🏠 Home</a>
                        <a href="about.php" class="block text-white font-semibold px-4 py-4 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all duration-300">ℹ️ About Us</a>
                        <a href="ON-DUTY.php" class="block text-white font-semibold px-4 py-4 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all duration-300">📝 OD Request</a>
                        <a href="upload-proof.php" class="block text-white font-semibold px-4 py-4 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all duration-300">📤 Upload Proof</a>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- About Us Section -->
    <div class="container mx-auto px-6 py-8">
        <div class="glass-effect rounded-3xl p-8 max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold text-center mb-6">About Us</h2>

            <!-- Mission & Vision -->
            <div class="mb-12">
                <div class="text-center mb-6">
                    <div class="feature-icon w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Our Mission & Vision</h3>
                </div>
                <p class="text-lg text-gray-100 leading-relaxed text-center">
                    At the OD Request System, our mission is to provide a seamless platform for students at Adhiyamaan College of Engineering (Autonomous), Hosur, to request on-duty leave, fostering an efficient and supportive academic environment. We envision a future where students can easily submit requests, receive approvals, and access approved documents, enhancing their academic experience.
                </p>
            </div>

            <!-- How It Works -->
            <div class="mb-12">
                <div class="text-center mb-6">
                    <div class="feature-icon w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">How It Works</h3>
                </div>
                <p class="text-lg text-gray-100 leading-relaxed text-center">
                    Our platform allows students to submit on-duty leave requests through a user-friendly form. Requests are stored securely, converted to PDFs, and sent to Tutors and HODs for approval. Approved requests are accessible to students, ensuring a streamlined process for academic leave management.
                </p>
            </div>

            <!-- Benefits -->
            <div>
                <div class="text-center mb-6">
                    <div class="feature-icon w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-6">Benefits of Using Our Service</h3>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="glass-effect rounded-2xl p-6 card-hover">
                        <div class="flex items-center mb-3">
                            <div class="w-3 h-3 bg-gradient-to-r from-pink-500 to-purple-500 rounded-full mr-4"></div>
                            <span class="text-white font-medium">Efficient Process</span>
                        </div>
                        <p class="text-gray-200 text-sm">Submit and track OD requests quickly and easily.</p>
                    </div>
                    <div class="glass-effect rounded-2xl p-6 card-hover">
                        <div class="flex items-center mb-3">
                            <div class="w-3 h-3 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full mr-4"></div>
                            <span class="text-white font-medium">Automated Workflow</span>
                        </div>
                        <p class="text-gray-200 text-sm">Receive instant notifications and approvals from Tutors and HODs.</p>
                    </div>
                    <div class="glass-effect rounded-2xl p-6 card-hover">
                        <div class="flex items-center mb-3">
                            <div class="w-3 h-3 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full mr-4"></div>
                            <span class="text-white font-medium">Secure Data</span>
                        </div>
                        <p class="text-gray-200 text-sm">Your requests are stored securely with robust backend processing.</p>
                    </div>
                    <div class="glass-effect rounded-2xl p-6 card-hover">
                        <div class="flex items-center mb-3">
                            <div class="w-3 h-3 bg-gradient-to-r from-green-500 to-teal-500 rounded-full mr-4"></div>
                            <span class="text-white font-medium">User-Friendly</span>
                        </div>
                        <p class="text-gray-200 text-sm">Enjoy a seamless interface for submitting and tracking requests.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="container mx-auto px-6 py-4 text-center">
        <p class="text-sm">&copy; 2025 Adhiyamaan College of Engineering (Autonomous). All rights reserved.</p>
        <div class="mt-2">
            <a href="HOME.php" class="text-cyan-400 px-2 hover:underline">Home</a> |
            <a href="ON-DUTY.php" class="text-cyan-400 px-2 hover:underline">OD Request</a> |
            <a href="about.php" class="text-cyan-400 px-2 hover:underline">About Us</a> |
            <a href="upload-proof.php" class="text-cyan-400 px-2 hover:underline">Upload Proof</a>
        </div>
    </footer>

    <!-- Mobile Menu Script -->
    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMenuBtn = document.getElementById('close-menu-btn');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
        });

        closeMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('open');
        });
    </script>
</body>
</html>