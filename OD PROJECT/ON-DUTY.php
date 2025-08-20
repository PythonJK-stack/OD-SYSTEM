<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ON-DUTY Request - Students Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }

        body, html {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .hero-bg {
            background: 
                radial-gradient(circle at 20% 80%, rgba(168, 85, 247, 0.5) 0%, transparent 60%),
                radial-gradient(circle at 80% 20%, rgba(236, 72, 153, 0.5) 0%, transparent 60%),
                radial-gradient(circle at 40% 40%, rgba(59, 130, 246, 0.5) 0%, transparent 60%),
                radial-gradient(circle at 60% 80%, rgba(16, 185, 129, 0.3) 0%, transparent 50%),
                linear-gradient(135deg, #0a0f1c 0%, #1a1f3a 30%, #2d1b69 70%, #1e1b4b 100%);
            min-height: 100vh;
            position: relative;
            padding-bottom: 2rem;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .floating-element {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, rgba(168, 85, 247, 0.4), rgba(236, 72, 153, 0.4), rgba(59, 130, 246, 0.3));
            animation: float 8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); }
            33% { transform: translateY(-40px) rotate(120deg) scale(1.1); }
            66% { transform: translateY(20px) rotate(240deg) scale(0.9); }
        }

        .form-input, .form-select {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            color: white;
            appearance: none;
        }

        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        .form-select option {
            background: #1e293b;
            color: white;
            padding: 0.75rem;
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #06b6d4;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 
                0 0 0 4px rgba(6, 182, 212, 0.2),
                0 0 30px rgba(6, 182, 212, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .form-label {
            color: #e2e8f0;
            font-weight: 600;
            margin-bottom: 0.75rem;
            display: block;
            font-size: 0.95rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        .glow-button {
            background: linear-gradient(135deg, #06b6d4, #8b5cf6, #ec4899);
            background-size: 200% 200%;
            box-shadow: 
                0 15px 35px rgba(6, 182, 212, 0.4),
                0 5px 15px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            animation: gradient-shift 4s ease infinite;
        }

        .glow-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.6s;
        }

        .glow-button:hover::before {
            left: 100%;
        }

        .glow-button:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 
                0 25px 50px rgba(6, 182, 212, 0.6),
                0 10px 25px rgba(139, 92, 246, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            background-position: 100% 50%;
        }

        .form-section {
            animation: slideInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
            transform: translateY(40px);
        }

        @keyframes slideInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .gradient-text {
            background: linear-gradient(135deg, #06b6d4, #8b5cf6, #ec4899, #10b981);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradient-shift 4s ease infinite;
        }

        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .logo-glow {
            filter: drop-shadow(0 0 30px rgba(6, 182, 212, 0.7));
            transition: all 0.4s ease;
        }

        .logo-glow:hover {
            filter: drop-shadow(0 0 40px rgba(6, 182, 212, 0.9));
            transform: scale(1.08) rotate(5deg);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.8);
            z-index: 10;
            transition: color 0.3s ease;
        }

        .input-with-icon {
            padding-left: 3.5rem;
        }

        .input-group:focus-within .input-icon {
            color: #06b6d4;
        }

        .pulse-ring {
            animation: pulse-ring 3s infinite;
        }

        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(1.15); opacity: 0; }
        }

        .form-step {
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 1.5rem;
            padding: 2rem;
            margin-bottom: 2rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-step:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(6, 182, 212, 0.2);
            background: rgba(255, 255, 255, 0.08);
        }

        .date-container {
            background: rgba(6, 182, 212, 0.1);
            backdrop-filter: blur(15px);
            border: 2px solid rgba(6, 182, 212, 0.3);
            border-radius: 1.5rem;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .date-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(6, 182, 212, 0.6), transparent);
        }

        .success-animation {
            animation: successPulse 0.8s ease;
        }

        @keyframes successPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.08); }
            100% { transform: scale(1); }
        }

        .step-number {
            background: linear-gradient(135deg, #06b6d4, #8b5cf6);
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.4);
        }

        .hidden {
            display: none !important;
        }

        .error-message {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: none;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #06b6d4, #8b5cf6);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #0891b2, #7c3aed);
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .hero-bg {
                padding: 1rem;
            }
            
            .form-step {
                padding: 1.5rem;
            }
        }
    </style>
</head>

<body class="hero-bg">
    <!-- Floating Background Elements -->
    <div class="floating-element w-24 h-24 top-20 left-10" style="animation-delay: 0s;"></div>
    <div class="floating-element w-20 h-20 top-40 right-20" style="animation-delay: -2s;"></div>
    <div class="floating-element w-16 h-16 bottom-40 left-1/4" style="animation-delay: -4s;"></div>
    <div class="floating-element w-18 h-18 top-1/2 right-1/4" style="animation-delay: -3s;"></div>
    <div class="floating-element w-14 h-14 bottom-20 right-10" style="animation-delay: -1s;"></div>

    <div class="container mx-auto px-6 py-8 relative z-10">
        <!-- Logo Section -->
        <div class="flex justify-center mb-8">
            <div class="w-32 h-20 bg-gradient-to-br from-cyan-400 via-white-500 to-pink-500 rounded-3xl shadow-2xl flex items-center justify-center logo-glow">
                <img src="ace.jpg" alt="ACE Logo" class="w-full h-full object-contain">
            </div>
        </div>

        <!-- Navigation -->
        <nav class="glass-effect rounded-2xl p-4 mb-12 relative">
            <div class="flex items-center justify-between">
                <div class="glow-button text-white px-8 py-4 rounded-xl font-bold text-lg">
                    Welcome Students
                </div>
                <ul class="hidden lg:flex space-x-8">
                    <li><a href="HOME.html" class="nav-link text-white font-semibold px-6 py-3 rounded-lg hover:bg-white hover:bg-opacity-10">Home</a></li>
                    <li><a href="About Us.html" class="nav-link text-white font-semibold px-6 py-3 rounded-lg hover:bg-white hover:bg-opacity-10">About Us</a></li>
                    <li><a href="ON-DUTY.php" class="nav-link text-white font-semibold px-6 py-3 rounded-lg hover:bg-white hover:bg-opacity-10">OD Request</a></li>
                    <li><a href="login.php" class="text-white hover:text-gray-300">Admin Login</a></li>
                    <li><a href="Upload Proof.html" class="nav-link text-white font-semibold px-6 py-3 rounded-lg hover:bg-white hover:bg-opacity-10">Upload Proof</a></li>
                </ul>
                <button class="lg:hidden text-white p-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all duration-300" id="mobile-menu-btn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            <div class="mobile-menu fixed top-0 left-0 w-80 h-full glass-effect z-50 p-6 hidden" id="mobile-menu">
                <div class="flex justify-between items-center mb-8">
                    <span class="text-white font-bold text-xl gradient-text">Menu</span>
                    <button class="text-white p-2 hover:bg-white hover:bg-opacity-10 rounded-lg transition-all" id="close-menu-btn">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="space-y-4">
                    <a href="HOME.html" class="block text-white font-semibold px-4 py-4 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all duration-300">🏠 Home</a>
                    <a href="About Us.html" class="block text-white font-semibold px-4 py-4 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all duration-300">ℹ️ About Us</a>
                    <a href="ON-DUTY.php" class="block text-white font-semibold px-4 py-4 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all duration-300">📝 OD Request</a>
                    <a href="Upload Proof.html" class="block text-white font-semibold px-4 py-4 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all duration-300">📤 Upload Proof</a>
                </div>
            </div>
        </nav>

        <!-- Header -->
        <header class="text-center mb-12">
            <h1 class="text-5xl md:text-7xl font-black text-white mb-6">
                <span class="gradient-text">On Duty</span> Request
            </h1>
            <p class="text-xl md:text-2xl text-gray-200 font-medium mb-4">Submit your OD request with our streamlined process</p>
            <div class="w-40 h-1.5 bg-gradient-to-r from-cyan-400 via-purple-500 to-pink-500 mx-auto rounded-full"></div>
        </header>

        <!-- Main Form -->
        <main class="max-w-5xl mx-auto">
            <div class="glass-effect rounded-3xl p-6 md:p-12 form-section" style="animation-delay: 0.2s;">
                <form class="space-y-8" action="print.php" method="post" id="odForm">
                    <input type="hidden" name="token" value="<?php echo $_SESSION['token'] = bin2hex(random_bytes(32)); ?>">
                    <!-- Personal Information Section -->
                    <div class="form-step">
                        <h2 class="text-3xl font-bold text-white mb-8 flex items-center">
                            <div class="step-number w-10 h-10 rounded-xl mr-4 flex items-center justify-center">
                                <span class="text-white font-bold">1</span>
                            </div>
                            Personal Information
                        </h2>
                        <div class="form-grid">
                            <div class="input-group">
                                <label for="studentName" class="form-label">Student Name</label>
                                <div class="relative">
                                    <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <input type="text" id="studentName" name="studentName" required 
                                           class="form-input input-with-icon w-full px-4 py-4 rounded-xl text-lg" 
                                           placeholder="Enter your full name" aria-required="true">
                                    <p class="error-message" id="studentNameError">Please enter a valid name</p>
                                </div>
                            </div>
                            <div class="input-group">
                                <label for="regNo" class="form-label">Registration Number</label>
                                <div class="relative">
                                    <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <input type="text" id="regNo" name="regNo" required 
                                           class="form-input input-with-icon w-full px-4 py-4 rounded-xl text-lg" 
                                           placeholder="Enter your registration number" aria-required="true">
                                    <p class="error-message" id="regNoError">Please enter a valid registration number</p>
                                </div>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="input-group">
                                <label for="Year" class="form-label">Year</label>
                                <select id="Year" name="Year" required class="form-select w-full px-4 py-4 rounded-xl text-lg" aria-required="true">
                                    <option value="" disabled selected>Select Year</option>
                                    <option value="1">1st Year</option>
                                    <option value="2">2nd Year</option>
                                    <option value="3">3rd Year</option>
                                    <option value="4">4th Year</option>
                                </select>
                                <p class="error-message" id="YearError">Please select a year</p>
                            </div>
                            <div class="input-group">
                                <label for="Department" class="form-label">Department</label>
                                <select id="Department" name="Department" required class="form-select w-full px-4 py-4 rounded-xl text-lg" aria-required="true">
                                    <option value="" disabled selected>Select Department</option>
                                    <option value="CSE">Computer Science & Engineering</option>
                                    <option value="ECE">Electronics & Communication</option>
                                    <option value="BME">Biomedical Engineering</option>
                                    <option value="EEE">Electrical & Electronics</option>
                                    <option value="IT">Information Technology</option>
                                    <option value="AIDS">AI & Data Science</option>
                                    <option value="CIVIL">Civil Engineering</option>
                                    <option value="MECH">Mechanical Engineering</option>
                                    <option value="CHEMICAL">Chemical Engineering</option>
                                    <option value="BIO-TECH">Biotechnology</option>
                                    <option value="AERO">Aeronautical Engineering</option>
                                    <option value="ARCH">Architecture</option>
                                </select>
                                <p class="error-message" id="DepartmentError">Please select a department</p>
                            </div>
                            <div class="input-group">
                                <label for="Section" class="form-label">Section</label>
                                <select id="Section" name="Section" required class="form-select w-full px-4 py-4 rounded-xl text-lg" aria-required="true">
                                    <option value="" disabled selected>Select Section</option>
                                    <option value="A">Section A</option>
                                    <option value="B">Section B</option>
                                    <option value="C">Section C</option>
                                </select>
                                <p class="error-message" id="SectionError">Please select a section</p>
                            </div>
                        </div>
                    </div>
                    <!-- Date Information Section -->
                    <div class="form-step">
                        <h2 class="text-3xl font-bold text-white mb-8 flex items-center">
                            <div class="step-number w-10 h-10 rounded-xl mr-4 flex items-center justify-center">
                                <span class="text-white font-bold">2</span>
                            </div>
                            Date Information
                        </h2>
                        <div class="date-container">
                            <div class="form-grid">
                                <div class="input-group">
                                    <label for="date1" class="form-label">Date of Application</label>
                                    <div class="relative">
                                        <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <input type="date" id="date1" name="date1" required 
                                               class="form-input input-with-icon w-full px-4 py-4 rounded-xl text-lg" aria-required="true">
                                        <p class="error-message" id="date1Error">Please select a valid date</p>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label for="date" class="form-label">Date of OD</label>
                                    <div class="relative">
                                        <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <input type="date" id="date" name="date" required 
                                               class="form-input input-with-icon w-full px-4 py-4 rounded-xl text-lg" aria-required="true">
                                        <p class="error-message" id="dateError">Please select a valid OD date</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- OD Details Section -->
                    <div class="form-step">
                        <h2 class="text-3xl font-bold text-white mb-8 flex items-center">
                            <div class="step-number w-10 h-10 rounded-xl mr-4 flex items-center justify-center">
                                <span class="text-white font-bold">3</span>
                            </div>
                            OD Details
                        </h2>
                        <div class="form-grid">
                            <div class="input-group">
                                <label for="reason" class="form-label">Reason for OD</label>
                                <select id="reason" name="reason" required class="form-select w-full px-4 py-4 rounded-xl text-lg" aria-required="true">
                                    <option value="" disabled selected>Select Reason</option>
                                    <option value="Seminar">Seminar</option>
                                    <option value="Workshop">Workshop</option>
                                    <option value="Symposium">Symposium</option>
                                    <option value="NPTEL">NPTEL Exam</option>
                                    <option value="Paper Presentation">Paper Presentation</option>
                                    <option value="Quiz">Technical Quiz</option>
                                    <option value="Internship">Internship</option>
                                    <option value="Other">Other</option>
                                </select>
                                <p class="error-message" id="reasonError">Please select a reason</p>
                            </div>
                            <div class="input-group">
                                <label for="Location" class="form-label">Location</label>
                                <div class="relative">
                                    <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <input type="text" id="Location" name="Location" required 
                                           class="form-input input-with-icon w-full px-4 py-4 rounded-xl text-lg" 
                                           placeholder="Enter event location" aria-required="true">
                                    <p class="error-message" id="LocationError">Please enter a valid location</p>
                                </div>
                            </div>
                        </div>
                        <div id="otherReasonInput" class="input-group hidden mt-6">
                            <label for="otherReason" class="form-label">Specify Other Reason</label>
                            <textarea id="otherReason" name="otherReason" rows="4"
                                      class="form-input w-full px-4 py-4 rounded-xl resize-none text-lg" 
                                      placeholder="Please specify your reason for OD..." aria-required="true"></textarea>
                            <p class="error-message" id="otherReasonError">Please specify the reason</p>
                        </div>
                    </div>
                    <!-- Submit Button -->
                    <div class="text-center pt-8">
                        <div class="relative inline-block">
                            <div class="absolute inset-0 bg-gradient-to-r from-cyan-400 via-purple-500 to-pink-500 rounded-2xl pulse-ring"></div>
                            <button type="submit" class="glow-button relative z-10 text-white px-16 py-5 rounded-2xl font-bold text-xl">
                                Submit OD Request
                                <svg class="inline-block ml-3 w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="mt-32 relative">
        <div class="absolute inset-0 bg-gradient-to-t from-black via-gray-900 to-transparent opacity-90"></div>
        <div class="relative z-10 glass-effect border-t border-white border-opacity-20 py-16">
            <div class="container mx-auto px-6">
                <div class="grid md:grid-cols-4 gap-8 mb-12">
                    <div class="md:col-span-2">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="w-14 h-14 bg-gradient-to-r from-cyan-400 via-purple-500 to-pink-500 rounded-xl logo-glow">
                                <div class="w-full h-full flex items-center justify-center text-white font-bold text-xl">ACE</div>
                            </div>
                            <span class="text-white font-bold text-2xl gradient-text">Students On-Duty</span>
                        </div>
                        <p class="text-gray-300 text-lg leading-relaxed mb-6 max-w-md">
                            Streamlining the OD request process for students. Get your on-duty permissions quickly and efficiently with our modern platform.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="w-12 h-12 bg-white bg-opacity-10 rounded-lg flex items-center justify-center hover:bg-cyan-500 transition-all duration-300 glow-button">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-12 h-12 bg-white bg-opacity-10 rounded-lg flex items-center justify-center hover:bg-purple-500 transition-all duration-300 glow-button">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-12 h-12 bg-white bg-opacity-10 rounded-lg flex items-center justify-center hover:bg-pink-500 transition-all duration-300 glow-button">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.148 3.227-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.148-4.771-1.691-4.919-4.919-.058-1.265-.069-1.645-.069-4.849 0-3.204.012-3.584.069-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.058 1.644-.07 4.849-.07zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.667.072 4.947.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.667-.014 4.947-.072 4.358-.2 6.78-2.618 6.98-6.98.059-1.281.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.2-4.358-2.618-6.78-6.98-6.98-1.281-.058-1.689-.072-4.948-.072zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-12 h-12 bg-white bg-opacity-10 rounded-lg flex items-center justify-center hover:bg-blue-500 transition-all duration-300 glow-button">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.761 0 5-2.239 5-5v-14c0-2.761-2.239-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-1.337-.05-3.06-1.865-3.06-1.867 0-2.152 1.458-2.152 2.965v5.699h-3v-11h2.878v1.496h.041c.401-.761 1.379-1.557 2.837-1.557 3.036 0 3.599 2.001 3.599 4.604v6.457z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-xl mb-6 gradient-text">Quick Links</h3>
                        <ul class="space-y-3">
                            <li><a href="HOME.html" class="text-gray-300 hover:text-cyan-400 transition-all duration-300">Home</a></li>
                            <li><a href="About Us.html" class="text-gray-300 hover:text-cyan-400 transition-all duration-300">About Us</a></li>
                            <li><a href="ON-DUTY.php" class="text-gray-300 hover:text-cyan-400 transition-all duration-300">OD Request</a></li>
                            <li><a href="Upload Proof.html" class="text-gray-300 hover:text-cyan-400 transition-all duration-300">Upload Proof</a></li>
                            <li><a href="#" class="text-gray-300 hover:text-cyan-400 transition-all duration-300">Contact Us</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-xl mb-6 gradient-text">Stay Updated</h3>
                        <p class="text-gray-300 mb-4">Subscribe to our newsletter for the latest updates and tips.</p>
                        <div class="flex flex-col space-y-3">
                            <input type="email" placeholder="Enter your email" class="newsletter-input px-4 py-3 rounded-lg" required>
                            <button type="submit" class="glow-button text-white px-6 py-3 rounded-lg font-semibold">Subscribe</button>
                        </div>
                    </div>
                </div>
                <div class="border-t border-white border-opacity-10 pt-8 flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-300 text-sm mb-4 md:mb-0">
                        &copy; 2025 Students On-Duty. All rights reserved.
                    </p>
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-300 hover:text-cyan-400 transition-all duration-300">Privacy Policy</a>
                        <a href="#" class="text-gray-300 hover:text-cyan-400 transition-all duration-300">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Form animation on load
        document.addEventListener('DOMContentLoaded', function() {
            const formSections = document.querySelectorAll('.form-section');
            formSections.forEach((section, index) => {
                setTimeout(() => {
                    section.style.animationDelay = `${index * 0.2}s`;
                }, index * 100);
            });

            // Set current date for application date (12:07 PM IST, August 07, 2025)
            const today = new Date('2025-08-07T12:07:00+05:30').toISOString().split('T')[0];
            document.getElementById('date1').value = today;
            document.getElementById('date').setAttribute('min', today);
        });

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMenuBtn = document.getElementById('close-menu-btn');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        closeMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                mobileMenu.classList.add('hidden');
            }
        });

        // Show/hide other reason input
        document.getElementById('reason').addEventListener('change', function() {
            const otherReasonInput = document.getElementById('otherReasonInput');
            const otherReasonField = document.getElementById('otherReason');
            const otherReasonError = document.getElementById('otherReasonError');
            
            if (this.value === 'Other') {
                otherReasonInput.classList.remove('hidden');
                otherReasonInput.style.animation = 'slideInUp 0.5s ease forwards';
                otherReasonField.setAttribute('required', 'true');
            } else {
                otherReasonInput.classList.add('hidden');
                otherReasonField.removeAttribute('required');
                otherReasonField.value = '';
                otherReasonError.style.display = 'none';
            }
        });

        // Form validation
        function validateForm() {
            const requiredFields = document.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                const errorMessage = document.getElementById(`${field.id}Error`);
                if (!field.value.trim()) {
                    field.style.borderColor = '#ef4444';
                    field.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.2)';
                    if (errorMessage) errorMessage.style.display = 'block';
                    isValid = false;
                } else {
                    field.style.borderColor = '#10b981';
                    field.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.2)';
                    if (errorMessage) errorMessage.style.display = 'none';
                    setTimeout(() => {
                        field.style.borderColor = '';
                        field.style.boxShadow = '';
                    }, 1000);
                }
            });

            return isValid;
        }

        // Form submission
        document.getElementById('odForm').addEventListener('submit', function(e) {
            e.preventDefault();

            if (!validateForm()) {
                return;
            }

            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;

            submitButton.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing Request...
            `;
            submitButton.disabled = true;
            submitButton.style.background = 'linear-gradient(135deg, #64748b, #475569)';

            this.submit();
        });

        // Input focus animations
        document.querySelectorAll('.form-input, .form-select').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.style.transform = 'translateY(-3px)';
                this.parentElement.parentElement.style.transition = 'transform 0.3s ease';
                this.style.paddingLeft = '3.5rem';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.style.transform = 'translateY(0)';
                if (this.value) {
                    this.style.paddingLeft = '3.5rem';
                } else {
                    this.style.paddingLeft = '3rem';
                }
            });
        });

        // Parallax effect for floating elements
        let mouseX = 0, mouseY = 0;
        let targetX = 0, targetY = 0;

        window.addEventListener('mousemove', (e) => {
            mouseX = (e.clientX / window.innerWidth) * 2 - 1;
            mouseY = (e.clientY / window.innerHeight) * 2 - 1;
        });

        function animateFloatingElements() {
            targetX += (mouseX - targetX) * 0.02;
            targetY += (mouseY - targetY) * 0.02;

            const elements = document.querySelectorAll('.floating-element');
            elements.forEach((element, index) => {
                const speed = (index + 1) * 0.3;
                const currentTransform = element.style.transform || '';
                const baseTransform = currentTransform.includes('translate') ? 
                    currentTransform : currentTransform + ` translate(0px, 0px)`;
                
                element.style.transform = baseTransform.replace(
                    /translate\([^)]*\)/,
                    `translate(${targetX * speed * 10}px, ${targetY * speed * 10}px)`
                );
            });

            requestAnimationFrame(animateFloatingElements);
        }

        animateFloatingElements();

        // Real-time validation
        document.querySelectorAll('[required]').forEach(field => {
            field.addEventListener('blur', function() {
                const errorMessage = document.getElementById(`${this.id}Error`);
                if (!this.value.trim()) {
                    this.style.borderColor = '#ef4444';
                    this.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.2)';
                    if (errorMessage) errorMessage.style.display = 'block';
                } else {
                    this.style.borderColor = '#10b981';
                    this.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.2)';
                    if (errorMessage) errorMessage.style.display = 'none';
                    setTimeout(() => {
                        this.style.borderColor = '';
                        this.style.boxShadow = '';
                    }, 1000);
                }
            });
        });

        // Newsletter Form Submission
        const newsletterForm = document.querySelector('footer form');
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Thank you for subscribing! Stay tuned for updates.');
            newsletterForm.reset();
        });

        // Scroll to top
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        window.addEventListener('scroll', function() {
            if (window.scrollY > 500) {
                if (!document.getElementById('scrollTopBtn')) {
                    const scrollBtn = document.createElement('button');
                    scrollBtn.id = 'scrollTopBtn';
                    scrollBtn.innerHTML = `
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                        </svg>
                    `;
                    scrollBtn.className = 'fixed bottom-8 right-8 bg-gradient-to-r from-cyan-500 to-purple-600 text-white p-4 rounded-full shadow-2xl z-50 transition-all duration-300 hover:scale-110 hover:shadow-cyan-500/50';
                    scrollBtn.onclick = scrollToTop;
                    document.body.appendChild(scrollBtn);
                }
            } else {
                const scrollBtn = document.getElementById('scrollTopBtn');
                if (scrollBtn) {
                    scrollBtn.remove();
                }
            }
        });
    </script>
</body>
</html>