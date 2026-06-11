<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?> - PT Budi Indah Inti Perkasa</title>
    <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Animate.css for entrance animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <script>
        // Inline script to prevent theme flashing on load
        (function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            } else {
                document.documentElement.setAttribute('data-bs-theme', 'light');
            }
        })();
    </script>
    
    <style>
        /* CSS variables targeting both Light and Dark mode of Cyber-Tech Vibe */
        :root {
            --neon-blue: #00f2fe;
            --neon-purple: #4facfe;
            --primary-blue: #2563eb;
            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            
            /* Light theme values as default */
            --bg-dark: #f1f5f9;
            --bg-card: rgba(255, 255, 255, 0.85);
            --border-glow: linear-gradient(135deg, rgba(37, 99, 235, 0.2) 0%, rgba(37, 99, 235, 0.05) 100%);
            --border-glow-hover: linear-gradient(135deg, rgba(37, 99, 235, 0.4) 0%, rgba(168, 85, 247, 0.4) 100%);
            --bg-input: rgba(241, 245, 249, 0.85);
            --border-input: rgba(15, 23, 42, 0.08);
            --text-white: #0f172a;
            --text-slate: #475569;
            --text-muted: #64748b;
            --panel-radial: radial-gradient(circle at 30% 30%, #e2e8f0 0%, #cbd5e1 100%);
            --tech-card-bg: rgba(255, 255, 255, 0.9);
            --grid-color: rgba(15, 23, 42, 0.008);
            --orb-opacity: 0.04;
            --panel-side-bg: rgba(255, 255, 255, 0.2);
            --text-label-bg: #ffffff;
            --shadow-card: 0 20px 40px -15px rgba(15, 23, 42, 0.08);
            --shadow-card-hover: 0 25px 50px -12px rgba(37, 99, 235, 0.1), 0 30px 60px -15px rgba(15, 23, 42, 0.12);
        }

        /* Dark mode overrides */
        [data-bs-theme="dark"] {
            --bg-dark: #080c14;
            --bg-card: rgba(10, 16, 30, 0.75);
            --border-glow: linear-gradient(135deg, rgba(0, 242, 254, 0.3) 0%, rgba(79, 172, 254, 0.1) 100%);
            --border-glow-hover: linear-gradient(135deg, var(--neon-blue) 0%, var(--neon-purple) 100%);
            --bg-input: rgba(5, 8, 16, 0.65);
            --border-input: rgba(255, 255, 255, 0.05);
            --text-white: #ffffff;
            --text-slate: #94a3b8;
            --text-muted: #64748b;
            --panel-radial: radial-gradient(circle at 30% 30%, #1e1b4b 0%, #0f172a 100%);
            --tech-card-bg: rgba(10, 16, 30, 0.4);
            --grid-color: rgba(255, 255, 255, 0.007);
            --orb-opacity: 0.12;
            --panel-side-bg: rgba(8, 12, 20, 0.4);
            --text-label-bg: #0d1322;
            --shadow-card: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
            --shadow-card-hover: 0 0 30px rgba(0, 242, 254, 0.15), 0 40px 80px -15px rgba(0, 0, 0, 0.7);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(37, 99, 235, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(168, 85, 247, 0.06) 0%, transparent 45%);
            color: var(--text-white);
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            transition: background-color 0.4s ease;
        }

        h1, h2, h3, h4, h5, .brand-title {
            font-family: 'Outfit', sans-serif;
        }

        /* Seamless Split-Screen Container */
        .login-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            position: relative;
            z-index: 2;
        }

        /* Sisi Kiri: Infografis Cyber-Tech */
        .brand-panel {
            flex: 1.15;
            background: var(--panel-radial);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 4.5rem;
            overflow: hidden;
            transition: background 0.4s ease;
        }

        /* Sisi Kanan: Form Card */
        .form-panel {
            flex: 0.85;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            background: var(--panel-side-bg);
            backdrop-filter: blur(10px);
            border-left: 1px solid rgba(255, 255, 255, 0.03);
            transition: background 0.4s ease;
        }

        /* Tech grid lines overlay */
        .tech-grid {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: 
                linear-gradient(var(--grid-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-color) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
            transition: background-image 0.4s ease;
        }

        /* Floating Theme Toggle (Top Right of Login Screen) */
        .theme-toggle-login {
            position: absolute;
            top: 2rem;
            right: 2rem;
            z-index: 100;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--bg-card);
            border: 1px solid var(--border-input);
            color: var(--text-white);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow-card);
            transition: var(--transition-smooth);
        }

        .theme-toggle-login:hover {
            transform: scale(1.1) rotate(15deg);
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }

        /* Brand Elements */
        .logo-group {
            display: flex;
            align-items: center;
            gap: 1rem;
            z-index: 10;
            position: relative;
        }

        .logo-box {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            border: 1.5px solid rgba(0, 242, 254, 0.4);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 20px rgba(37, 99, 235, 0.25);
            position: relative;
        }

        .logo-box::after {
            content: '';
            position: absolute;
            top: -2px; left: -2px; right: -2px; bottom: -2px;
            border-radius: 16px;
            border: 1px solid rgba(0, 242, 254, 0.8);
            opacity: 0;
            animation: radarGlow 2.5s infinite;
        }

        @keyframes radarGlow {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(1.3); opacity: 0; }
        }

        .logo-box i {
            font-size: 1.4rem;
            color: var(--neon-blue);
            text-shadow: 0 0 10px rgba(0, 242, 254, 0.5);
        }

        .logo-text-main {
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -0.5px;
            color: var(--text-white);
        }

        .logo-text-sub {
            font-size: 0.72rem;
            font-weight: 800;
            color: var(--text-muted);
            letter-spacing: 2px;
            text-transform: uppercase;
            display: block;
        }

        .hero-body {
            margin: auto 0;
            position: relative;
            z-index: 10;
            max-width: 580px;
        }

        .pill-csr {
            background: rgba(6, 182, 212, 0.08);
            color: var(--primary-blue);
            border: 1px solid rgba(6, 182, 212, 0.25);
            padding: 0.5rem 1.15rem;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1.5rem;
            box-shadow: inset 0 0 10px rgba(6, 182, 212, 0.05);
        }

        [data-bs-theme="dark"] .pill-csr {
            color: var(--neon-blue);
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 900;
            line-height: 1.15;
            color: var(--text-white);
            margin-bottom: 1rem;
            letter-spacing: -1px;
        }

        .hero-title span {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--neon-purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        [data-bs-theme="dark"] .hero-title span {
            background: linear-gradient(135deg, var(--neon-blue) 0%, var(--neon-purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 30px rgba(0, 242, 254, 0.15);
        }

        .hero-desc {
            color: var(--text-slate);
            font-size: 1.05rem;
            line-height: 1.6;
            margin-bottom: 2.25rem;
            font-weight: 400;
        }

        /* 3D Isometric Vector Art Wrapper */
        .vector-wrapper {
            background: var(--tech-card-bg);
            border: 1px solid var(--border-input);
            border-radius: 24px;
            padding: 2rem;
            position: relative;
            box-shadow: var(--shadow-card);
            backdrop-filter: blur(8px);
            transition: var(--transition-smooth);
        }

        /* Stat Grid */
        .tech-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
            margin-top: 2rem;
        }

        .tech-stat-card {
            background: rgba(8, 12, 20, 0.05);
            border: 1px solid var(--border-input);
            border-radius: 16px;
            padding: 1.25rem 1rem;
            text-align: center;
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
        }

        [data-bs-theme="dark"] .tech-stat-card {
            background: rgba(8, 12, 20, 0.5);
        }

        .tech-stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, rgba(37, 99, 235, 0.4), transparent);
            transform: scaleX(0);
            transition: var(--transition-smooth);
        }

        .tech-stat-card:hover {
            transform: translateY(-5px);
            background: var(--bg-card);
            border-color: rgba(37, 99, 235, 0.2);
            box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.08);
        }

        .tech-stat-card:hover::before {
            transform: scaleX(1);
        }

        .tech-stat-card i {
            font-size: 1.35rem;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
            display: inline-block;
        }

        [data-bs-theme="dark"] .tech-stat-card i {
            color: var(--neon-blue);
        }

        .tech-stat-card .num {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--text-white);
            display: block;
            line-height: 1.2;
        }

        .tech-stat-card .txt {
            font-size: 0.72rem;
            color: var(--text-slate);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            margin-top: 0.2rem;
            display: block;
        }

        /* Cyberpunk Glow Border Form Card */
        .neon-card-wrapper {
            position: relative;
            width: 100%;
            max-width: 440px;
            border-radius: 28px;
            padding: 1px; /* Required for gradient border */
            background: var(--border-glow);
            box-shadow: var(--shadow-card);
            transition: var(--transition-smooth);
            z-index: 10;
        }

        .neon-card-wrapper:hover {
            background: var(--border-glow-hover);
            box-shadow: var(--shadow-card-hover);
        }

        .neon-card-inner {
            background: var(--bg-card);
            border-radius: 27px;
            padding: 3.25rem 2.75rem;
            backdrop-filter: blur(20px);
            transition: background 0.4s ease;
        }

        .form-header-group {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header-group h2 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-white);
            margin-bottom: 0.4rem;
            letter-spacing: -0.5px;
        }

        .form-header-group p {
            color: var(--text-slate);
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Modern Floating Input Groups */
        .modern-input-group {
            position: relative;
            margin-bottom: 1.75rem;
        }

        .modern-input-group input {
            width: 100%;
            padding: 1.1rem 1.25rem 1.1rem 3.25rem;
            background: var(--bg-input);
            border: 1.5px solid var(--border-input);
            border-radius: 16px;
            color: var(--text-white);
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition-smooth);
        }

        .modern-input-group input:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: var(--bg-card);
            box-shadow: 0 0 20px rgba(37, 99, 235, 0.1);
        }

        [data-bs-theme="dark"] .modern-input-group input:focus {
            border-color: var(--neon-blue);
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.1);
        }

        .modern-input-group label {
            position: absolute;
            top: 50%;
            left: 3.25rem;
            transform: translateY(-50%);
            color: var(--text-slate);
            transition: var(--transition-smooth);
            pointer-events: none;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .modern-input-group .addon-icon {
            position: absolute;
            top: 50%;
            left: 1.35rem;
            transform: translateY(-50%);
            color: var(--text-slate);
            font-size: 1.15rem;
            transition: var(--transition-smooth);
        }

        /* Floating effect triggered by focus or input presence */
        .modern-input-group input:focus ~ label,
        .modern-input-group input:not(:placeholder-shown) ~ label {
            top: 0px;
            left: 1.25rem;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--primary-blue);
            background: var(--text-label-bg);
            padding: 0 0.5rem;
            border-radius: 4px;
        }

        [data-bs-theme="dark"] .modern-input-group input:focus ~ label,
        [data-bs-theme="dark"] .modern-input-group input:not(:placeholder-shown) ~ label {
            color: var(--neon-blue);
        }

        .modern-input-group input:focus ~ .addon-icon {
            color: var(--primary-blue);
        }

        [data-bs-theme="dark"] .modern-input-group input:focus ~ .addon-icon {
            color: var(--neon-blue);
            filter: drop-shadow(0 0 5px rgba(0, 242, 254, 0.4));
        }

        /* Password Eye Toggle */
        .password-toggle-btn {
            position: absolute;
            top: 50%;
            right: 1.35rem;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-slate);
            cursor: pointer;
            padding: 0;
            font-size: 1.1rem;
            z-index: 5;
            transition: var(--transition-smooth);
        }

        .password-toggle-btn:hover {
            color: var(--text-white);
        }

        /* Cyber Button Submit */
        .cyber-btn {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: 1px solid rgba(37, 99, 235, 0.3);
            color: white;
            padding: 1.1rem;
            border-radius: 16px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            width: 100%;
            transition: var(--transition-smooth);
            box-shadow: 0 4px 20px rgba(29, 78, 216, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            position: relative;
            overflow: hidden;
        }

        [data-bs-theme="dark"] .cyber-btn {
            border-color: rgba(0, 242, 254, 0.3);
        }

        .cyber-btn::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transition: 0.6s;
        }

        .cyber-btn:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.45);
        }

        [data-bs-theme="dark"] .cyber-btn:hover {
            border-color: var(--neon-blue);
            box-shadow: 
                0 0 20px rgba(0, 242, 254, 0.2),
                0 10px 25px rgba(37, 99, 235, 0.45);
        }

        .cyber-btn:hover::before {
            left: 100%;
        }

        .cyber-btn:active {
            transform: translateY(1px);
        }

        /* Bottom Brand info styling */
        .brand-footer-text {
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 500;
            z-index: 10;
            position: relative;
        }

        /* Interactive Floating Orbs for background on Form Section */
        .orb {
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.04) 0%, transparent 70%);
            filter: blur(40px);
            pointer-events: none;
            z-index: 1;
            opacity: var(--orb-opacity);
            transition: opacity 0.4s ease;
        }

        [data-bs-theme="dark"] .orb {
            background: radial-gradient(circle, rgba(96, 165, 250, 0.12) 0%, transparent 70%);
        }

        .orb-1 { top: 10%; right: 10%; }
        .orb-2 { bottom: 15%; left: 10%; }

        /* Responsive adaptations */
        @media (max-height: 850px) {
            .brand-panel {
                padding: 2.5rem;
            }
            .hero-title {
                font-size: 2.25rem;
            }
            .hero-desc {
                font-size: 0.95rem;
                margin-bottom: 1.25rem;
            }
            .pill-csr {
                margin-bottom: 1rem;
                padding: 0.35rem 0.9rem;
                font-size: 0.7rem;
            }
            .vector-wrapper {
                padding: 1.25rem;
            }
            .tech-stats {
                margin-top: 1.25rem;
                gap: 0.85rem;
            }
            .tech-stat-card {
                padding: 0.85rem 0.5rem;
            }
            .tech-stat-card i {
                font-size: 1.15rem;
                margin-bottom: 0.35rem;
            }
            .tech-stat-card .num {
                font-size: 1.15rem;
            }
            .tech-stat-card .txt {
                font-size: 0.65rem;
            }
            .logo-group {
                gap: 0.75rem;
            }
            .logo-box {
                width: 40px;
                height: 40px;
                border-radius: 10px;
            }
            .logo-box i {
                font-size: 1.15rem;
            }
            .logo-text-main {
                font-size: 1.15rem;
            }
            .neon-card-inner {
                padding: 2.25rem 2rem;
            }
            .form-header-group {
                margin-bottom: 1.75rem;
            }
            .modern-input-group {
                margin-bottom: 1.25rem;
            }
        }

        @media (max-height: 700px) {
            .brand-panel {
                padding: 1.5rem;
            }
            .hero-title {
                font-size: 1.85rem;
                margin-bottom: 0.5rem;
            }
            .hero-desc {
                display: none; /* Hide description to save space on extremely short viewports */
            }
            .vector-wrapper {
                padding: 1rem;
            }
            .tech-stats {
                margin-top: 1rem;
                gap: 0.5rem;
            }
            .tech-stat-card {
                padding: 0.65rem 0.35rem;
            }
        }

        @media (max-width: 991.98px) {
            .brand-panel {
                display: none;
            }
            .form-panel {
                flex: 1;
                background: radial-gradient(circle at 50% 50%, var(--bg-dark) 0%, #000000 100%);
            }
            .neon-card-wrapper {
                background: rgba(255, 255, 255, 0.05);
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            }
            .neon-card-inner {
                background: var(--bg-card);
                padding: 2.75rem 2.25rem;
            }
            .modern-input-group input {
                background: var(--bg-input);
            }
            .modern-input-group input:focus ~ label,
            .modern-input-group input:not(:placeholder-shown) ~ label {
                background: var(--bg-card);
            }
        }
    </style>
</head>
<body>
    <div class="tech-grid"></div>

    <!-- Theme Toggle Floating Button -->
    <button class="theme-toggle-login" id="theme-toggle" title="Ubah Tema">
        <i class="fa-solid fa-moon"></i>
    </button>

    <div class="login-container">
        
        <!-- SISI KIRI: Infografis & 3D Isometric vector (Desktop Only) -->
        <div class="brand-panel">
            <!-- Top Logo Header -->
            <div class="logo-group animate__animated animate__fadeInDown">
                <div class="logo-box">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <h3 class="logo-text-main m-0">PT Budi Indah</h3>
                    <span class="logo-text-sub">Inti Perkasa</span>
                </div>
            </div>

            <!-- Hero Body Content -->
            <div class="hero-body animate__animated animate__fadeInLeft">
                <div class="pill-csr">
                    <i class="fa-solid fa-shield-halved"></i> CORPORATE SOCIAL RESPONSIBILITY
                </div>
                <h1 class="hero-title">
                    Sistem Informasi<br>Inventaris Barang <span>CSR</span>
                </h1>
                <p class="hero-desc">
                    Kelola dan monitor persediaan barang bantuan sosial, APD, material pembangunan, dan alat kerja CSR secara transparan, akurat, dan terdistribusi optimal.
                </p>

                <!-- 3D Isometric Supply Chain SVG -->
                <div class="vector-wrapper shadow">
                    <svg viewBox="0 0 460 200" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 100%; height: auto;">
                        <!-- Grid floor plane (isometric lines) -->
                        <path d="M20 120 L230 40 L440 120 L230 200 Z" fill="rgba(0, 242, 254, 0.015)" stroke="rgba(0, 242, 254, 0.05)" stroke-width="1.5" stroke-dasharray="3,3"/>
                        <path d="M80 120 L230 63 L380 120 L230 177 Z" stroke="rgba(0, 242, 254, 0.03)" stroke-width="1"/>
                        
                        <!-- Connecting data nodes (Glowing paths) -->
                        <path d="M110 115 L230 65 L350 115" stroke="url(#glowingPath)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M230 65 L230 145" stroke="url(#verticalGlow)" stroke-width="2" stroke-linecap="round"/>

                        <!-- Central Isometric Hub Box (Main Server/System) -->
                        <g transform="translate(195, 30)">
                            <!-- Top Plane -->
                            <path d="M35 18 L0 0 L35 -18 L70 0 Z" fill="url(#serverTop)" stroke="var(--primary-blue)" stroke-width="1.5"/>
                            <!-- Left Plane -->
                            <path d="M0 0 L0 35 L35 53 L35 18 Z" fill="url(#serverLeft)" stroke="var(--primary-blue)" stroke-width="1.5"/>
                            <!-- Right Plane -->
                            <path d="M35 18 L35 53 L70 35 L70 0 Z" fill="url(#serverRight)" stroke="var(--primary-blue)" stroke-width="1.5"/>
                            <!-- Server glowing lines -->
                            <path d="M10 22 L25 30" stroke="var(--primary-blue)" stroke-width="2" opacity="0.8"/>
                            <path d="M10 28 L25 36" stroke="var(--primary-blue)" stroke-width="2" opacity="0.8"/>
                            <path d="M45 30 L60 22" stroke="var(--neon-purple)" stroke-width="2" opacity="0.8"/>
                            <!-- Pulsing indicator node at the top -->
                            <circle cx="35" cy="0" r="4" fill="#10b981" filter="drop-shadow(0 0 5px #10b981)"/>
                        </g>

                        <!-- Left Storage Box (Isometric representation) -->
                        <g transform="translate(80, 95)">
                            <path d="M25 13 L0 0 L25 -13 L50 0 Z" fill="url(#boxTopGrad)" stroke="#4facfe" stroke-width="1"/>
                            <path d="M0 0 L0 24 L25 37 L25 13 Z" fill="url(#boxLeftGrad)" stroke="#4facfe" stroke-width="1"/>
                            <path d="M25 13 L25 37 L50 24 L50 0 Z" fill="url(#boxRightGrad)" stroke="#4facfe" stroke-width="1"/>
                            <!-- Mini Ribbon label -->
                            <path d="M20 10 L25 13 L30 10 L30 20 L25 23 L20 20 Z" fill="var(--primary-blue)" opacity="0.7"/>
                        </g>

                        <!-- Right Distribution Box (Isometric) -->
                        <g transform="translate(310, 95)">
                            <path d="M25 13 L0 0 L25 -13 L50 0 Z" fill="url(#boxTopGrad)" stroke="#a855f7" stroke-width="1"/>
                            <path d="M0 0 L0 24 L25 37 L25 13 Z" fill="url(#boxLeftGradPurple)" stroke="#a855f7" stroke-width="1"/>
                            <path d="M25 13 L25 37 L50 24 L50 0 Z" fill="url(#boxRightGradPurple)" stroke="#a855f7" stroke-width="1"/>
                            <path d="M20 10 L25 13 L30 10 L30 20 L25 23 L20 20 Z" fill="var(--neon-purple)" opacity="0.7"/>
                        </g>

                        <!-- Central database plate (Base) -->
                        <g transform="translate(200, 135)">
                            <path d="M30 15 L0 0 L30 -15 L60 0 Z" fill="rgba(37, 99, 235, 0.1)" stroke="var(--primary-blue)" stroke-width="1.5"/>
                            <path d="M0 0 L0 8 L30 23 L30 15 Z" fill="rgba(37, 99, 235, 0.15)" stroke="var(--primary-blue)" stroke-width="1.5"/>
                            <path d="M30 15 L30 23 L60 8 L60 0 Z" fill="rgba(37, 99, 235, 0.2)" stroke="var(--primary-blue)" stroke-width="1.5"/>
                            <!-- Floating ring -->
                            <path d="M30 2 L-5 -15 L30 -32 L65 -15 Z" stroke="var(--neon-purple)" stroke-width="1" stroke-dasharray="5,3" opacity="0.6"/>
                        </g>

                        <!-- Interactive Nodes / Coordinates -->
                        <circle cx="105" cy="108" r="5" fill="var(--primary-blue)" filter="drop-shadow(0 0 6px var(--primary-blue))"/>
                        <circle cx="335" cy="108" r="5" fill="var(--neon-purple)" filter="drop-shadow(0 0 6px var(--neon-purple))"/>

                        <!-- Gradients definition -->
                        <defs>
                            <linearGradient id="glowingPath" x1="110" y1="115" x2="350" y2="115" gradientUnits="userSpaceOnUse">
                                <stop stop-color="var(--primary-blue)"/>
                                <stop offset="0.5" stop-color="white"/>
                                <stop offset="1" stop-color="var(--neon-purple)"/>
                            </linearGradient>
                            <linearGradient id="verticalGlow" x1="230" y1="65" x2="230" y2="145" gradientUnits="userSpaceOnUse">
                                <stop stop-color="var(--primary-blue)" stop-opacity="0.8"/>
                                <stop offset="1" stop-color="var(--neon-purple)" stop-opacity="0.1"/>
                            </linearGradient>
                            
                            <!-- Box Gradients Blue -->
                            <linearGradient id="boxTopGrad" x1="0" y1="-13" x2="50" y2="13" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3b82f6"/>
                                <stop offset="1" stop-color="#60a5fa"/>
                            </linearGradient>
                            <linearGradient id="boxLeftGrad" x1="0" y1="0" x2="25" y2="37" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#1d4ed8"/>
                                <stop offset="1" stop-color="#1e3a8a"/>
                            </linearGradient>
                            <linearGradient id="boxRightGrad" x1="25" y1="13" x2="50" y2="37" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#2563eb"/>
                                <stop offset="1" stop-color="#1d4ed8"/>
                            </linearGradient>
                            
                            <!-- Box Gradients Purple -->
                            <linearGradient id="boxLeftGradPurple" x1="0" y1="0" x2="25" y2="37" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#701a75"/>
                                <stop offset="1" stop-color="#4a044e"/>
                            </linearGradient>
                            <linearGradient id="boxRightGradPurple" x1="25" y1="13" x2="50" y2="37" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#a855f7"/>
                                <stop offset="1" stop-color="#7e22ce"/>
                            </linearGradient>

                            <!-- Server Gradients -->
                            <linearGradient id="serverTop" x1="0" y1="-18" x2="70" y2="18" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#0f172a"/>
                                <stop offset="1" stop-color="#1e293b"/>
                            </linearGradient>
                            <linearGradient id="serverLeft" x1="0" y1="0" x2="35" y2="53" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#020617"/>
                                <stop offset="1" stop-color="#0f172a"/>
                            </linearGradient>
                            <linearGradient id="serverRight" x1="35" y1="18" x2="70" y2="53" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#1e293b"/>
                                <stop offset="1" stop-color="#0f172a"/>
                            </linearGradient>
                        </defs>
                    </svg>

                    <!-- Tech Stats Grid -->
                    <div class="tech-stats">
                        <div class="tech-stat-card">
                            <i class="fa-solid fa-server"></i>
                            <span class="num">100%</span>
                            <span class="txt">Integrity</span>
                        </div>
                        <div class="tech-stat-card">
                            <i class="fa-solid fa-bolt"></i>
                            <span class="num">&lt; 1s</span>
                            <span class="txt">Latency</span>
                        </div>
                        <div class="tech-stat-card">
                            <i class="fa-solid fa-diagram-project"></i>
                            <span class="num">Online</span>
                            <span class="txt">Tracking</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright info -->
            <div class="brand-footer-text animate__animated animate__fadeInUp">
                &copy; <?= date('Y'); ?> PT Budi Indah Inti Perkasa. Departemen CSR & Logistik Terpadu.
            </div>
        </div>

        <!-- SISI KANAN: Form Login Card -->
        <div class="form-panel">
            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>
            
            <div class="neon-card-wrapper animate__animated animate__zoomIn">
                <div class="neon-card-inner">
                    <!-- Form Header -->
                    <div class="form-header-group">
                        <h2>Sign In</h2>
                        <p>Masukkan kredensial untuk mengakses sistem</p>
                    </div>
                    
                    <!-- Form Action -->
                    <form action="<?= BASEURL; ?>/auth/login" method="POST" autocomplete="off" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken(); ?>">
                        
                        <!-- Username Field -->
                        <div class="modern-input-group">
                            <input type="text" id="username" name="username" placeholder=" " required>
                            <i class="fa-solid fa-user-shield addon-icon"></i>
                            <label for="username">Username</label>
                            <div class="invalid-feedback text-start ps-2" style="font-size: 0.75rem; color: #f87171;">
                                Username tidak boleh kosong.
                            </div>
                        </div>
                        
                        <!-- Password Field -->
                        <div class="modern-input-group">
                            <input type="password" id="password" name="password" placeholder=" " required>
                            <i class="fa-solid fa-lock-open addon-icon"></i>
                            <label for="password">Password</label>
                            <button class="password-toggle-btn" type="button" id="togglePassword" title="Lihat Password">
                                <i class="fa-solid fa-eye" id="eyeIcon"></i>
                            </button>
                            <div class="invalid-feedback text-start ps-2" style="font-size: 0.75rem; color: #f87171;">
                                Password tidak boleh kosong.
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="cyber-btn mt-4">
                            <span>Otorisasi Akses</span>
                            <i class="fa-solid fa-fingerprint"></i>
                        </button>
                    </form>
                    
                    <div class="text-center mt-4 d-lg-none">
                        <small class="text-muted" style="font-size: 0.75rem;">&copy; <?= date('Y'); ?> PT Budi Indah Inti Perkasa</small>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        (() => {
            'use strict'
            
            // Validate form on submit
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    } else {
                        // Cyberpunk styling for button during submission
                        const btn = form.querySelector('.cyber-btn');
                        btn.innerHTML = '<i class="fa-solid fa-sync fa-spin me-2"></i> Mengautentikasi...';
                        btn.disabled = true;
                    }
                    form.classList.add('was-validated')
                }, false)
            })

            // Password Toggle Action
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            const eyeIcon = document.querySelector('#eyeIcon');

            if (togglePassword && password && eyeIcon) {
                togglePassword.addEventListener('click', function () {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    
                    if (type === 'text') {
                        eyeIcon.classList.remove('fa-eye');
                        eyeIcon.classList.add('fa-eye-slash');
                        eyeIcon.style.color = 'var(--primary-blue)';
                    } else {
                        eyeIcon.classList.remove('fa-eye-slash');
                        eyeIcon.classList.add('fa-eye');
                        eyeIcon.style.color = '';
                    }
                });
            }

            // Theme Toggler functionality inside Login
            const themeToggleBtn = document.getElementById("theme-toggle");
            if (themeToggleBtn) {
                const themeIcon = themeToggleBtn.querySelector("i");
                
                function updateToggleIcon(theme) {
                    if (theme === 'dark') {
                        themeIcon.className = "fa-solid fa-sun fs-5";
                        themeToggleBtn.title = "Ubah ke Mode Terang";
                    } else {
                        themeIcon.className = "fa-solid fa-moon fs-5";
                        themeToggleBtn.title = "Ubah ke Mode Gelap";
                    }
                }

                // Initial setup
                const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
                updateToggleIcon(currentTheme);

                themeToggleBtn.addEventListener("click", function() {
                    const newTheme = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                    
                    document.documentElement.setAttribute('data-bs-theme', newTheme);
                    localStorage.setItem('theme', newTheme);
                    updateToggleIcon(newTheme);
                });
            }
        })()
    </script>

    <?php
    $flash = Helper::flash();
    if ($flash):
    ?>
    <script>
        Swal.fire({
            icon: '<?= $flash['type']; ?>',
            title: '<?= $flash['title']; ?>',
            text: '<?= $flash['message']; ?>',
            confirmButtonColor: '#2563EB',
            background: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? '#0d1322' : '#ffffff',
            color: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? '#f1f5f9' : '#0f172a'
        });
    </script>
    <?php endif; ?>
</body>
</html>
