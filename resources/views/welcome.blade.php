
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Find suitable roadside mechanics in Sri Lanka using GPS location and intelligent recommendations.">
    <title>MechanicFinder Sri Lanka | Emergency Roadside Assistance</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', Arial, sans-serif;
            color: #172b4d;
            background: #ffffff;
            line-height: 1.6;
        }

        a { text-decoration: none; }

        .container {
            width: 86%;
            max-width: 1200px;
            margin: auto;
        }

        header {
            min-height: 120px;
            background: #ffffff;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #e9eef5;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            color: #102A43;
            font-size: 23px;
            font-weight: 800;
            white-space: nowrap;
        }

        .logo span { color: #2563EB; }

        .logo-image {
            width: 260px;
            height: 110px;
            object-fit: contain;
            display: block;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        nav a {
            color: #334155;
            font-size: 14px;
            font-weight: 600;
        }

        nav a:hover { color: #2563EB; }

        nav .login-button {
            color: #2563EB;
            border: 1px solid #2563EB;
            padding: 10px 17px;
            border-radius: 7px;
        }

        /* Register Dropdown */
        .register-dropdown {
            position: relative;
        }

        .register-dropdown summary {
            list-style: none;
            cursor: pointer;
        }

        .register-dropdown summary::-webkit-details-marker {
            display: none;
        }

        nav .register-button {
            background: #2563EB;
            color: white;
            padding: 11px 19px;
            border-radius: 7px;
        }

        nav .register-button:hover {
            background: #1D4ED8;
            color: white;
        }

        .register-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 210px;
            background: #ffffff;
            padding: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            z-index: 200;
            flex-direction: column;
            gap: 4px;
        }

        .register-dropdown[open] .register-menu {
            display: flex;
        }

        nav .register-menu a {
            display: block;
            padding: 11px 13px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            border-radius: 5px;
            white-space: nowrap;
        }

        nav .register-menu a:hover {
            background: #eff6ff;
            color: #2563EB;
        }

        nav .nav-button {
            background: #2563EB;
            color: white;
            padding: 11px 19px;
            border-radius: 7px;
        }

        .hero {
            background: linear-gradient(120deg, #102A43, #1E40AF);
            color: white;
            padding: 85px 0;
            overflow: hidden;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 55px;
        }

        .eyebrow {
            color: #F4B400;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 17px;
        }

        .hero h1 {
            font-size: clamp(36px, 4.5vw, 54px);
            line-height: 1.16;
            letter-spacing: -1.8px;
            margin-bottom: 22px;
        }

        .hero p {
            color: #E2E8F0;
            font-size: 16px;
            max-width: 560px;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        .primary-button {
            display: inline-block;
            background: #ffffff;
            color: #145ba5;
            padding: 15px 25px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s;
        }

        .primary-button:hover {
            background: #e8f3ff;
            transform: translateY(-2px);
        }

        /* Offline Emergency Mechanic Directory Button */
        .directory-button {
            display: inline-block;
            background: #0D9488;
            color: #ffffff;
            padding: 15px 25px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s;
            margin-left: 12px;
            text-decoration: none;
        }

        .directory-button:hover {
            background: #0F766E;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .hero-note {
            margin-top: 20px;
            font-size: 12px;
            color: #b9d5ee;
        }

        .map-preview {
            min-height: 340px;
            border-radius: 18px;
            background:
                linear-gradient(35deg, transparent 47%, #c8d9cf 48%, #c8d9cf 51%, transparent 52%),
                linear-gradient(120deg, transparent 43%, #d5e2d8 44%, #d5e2d8 48%, transparent 49%),
                #eaf1e9;
            position: relative;
            overflow: hidden;
            box-shadow: 0 18px 45px #071d3540;
            border: 5px solid #ffffff30;
        }

        .map-road {
            position: absolute;
            width: 130%;
            height: 16px;
            background: #ffffff;
            top: 47%;
            left: -10%;
            transform: rotate(-24deg);
            border: 1px solid #dce5e1;
        }

        .map-road.second {
            top: 30%;
            transform: rotate(42deg);
            height: 12px;
        }

        .map-pin {
            position: absolute;
            background: #2563EB;
            color: white;
            width: 48px;
            height: 48px;
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px #0003;
        }

        .map-pin span { transform: rotate(45deg); }
        .pin-one { top: 35%; left: 28%; }
        .pin-two { top: 58%; left: 65%; background: #16a36a; }
        .pin-three { top: 18%; left: 70%; background: #16a36a; }

        .map-label {
            position: absolute;
            bottom: 18px;
            left: 18px;
            background: white;
            color: #183653;
            border-radius: 9px;
            padding: 12px 16px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 4px 15px #0002;
        }

        .section { padding: 78px 0; }

        .section-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 42px;
        }

        .section-heading h2 {
            color: #102A43;
            font-size: 32px;
            margin-bottom: 12px;
            letter-spacing: -0.7px;
        }

        .section-heading p {
            color: #697b91;
            font-size: 15px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature-card {
            padding: 32px 27px;
            border: 1px solid #e8edf4;
            border-radius: 13px;
            background: white;
            box-shadow: 0 6px 24px #102A4309;
            transition: 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px #102A4315;
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: #F1F5F9;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 18px;
            color: #102A43;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #475569;
            font-size: 14px;
        }

        .how-section { background: #F1F5F9; }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            text-align: center;
        }

        .step-number {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin: 0 auto 18px;
            background: #2563EB;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .steps h3 {
            color: #102A43;
            font-size: 17px;
            margin-bottom: 9px;
        }

        .steps p {
            color: #475569;
            font-size: 14px;
        }

        .about-content {
            max-width: 820px;
            margin: auto;
            text-align: center;
        }

        .about-content p {
            color: #475569;
            font-size: 15px;
            line-height: 1.9;
        }

        .cta {
            background: #F1F5F9;
            padding: 45px 25px;
            text-align: center;
            border-radius: 15px;
            margin-top: 35px;
        }

        .cta h2 {
            color: #102A43;
            font-size: 26px;
            margin-bottom: 10px;
        }

        .cta p {
            color: #475569;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .cta-button {
            display: inline-block;
            background: #2563EB;
            color: white;
            padding: 13px 24px;
            border-radius: 7px;
            font-weight: 700;
            font-size: 14px;
        }

        .cta-button:hover { background: #1D4ED8; }

        footer {
            background: #102A43;
            color: white;
            padding: 35px 0;
            text-align: center;
        }

        footer p {
            color: #CBD5E1;
            font-size: 13px;
            margin-top: 7px;
        }

        @media (max-width: 900px) {
            .container { width: 90%; }
            .navbar { padding: 15px 0; flex-wrap: wrap; }
            nav { gap: 14px; }
            .hero-content { grid-template-columns: 1fr; }
            .map-preview { min-height: 280px; }
            .features, .steps { grid-template-columns: 1fr; }
            .section { padding: 55px 0; }
        }

        @media (max-width: 520px) {
            header { height: auto; padding: 12px 0; }
            .navbar { align-items: flex-start; gap: 15px; flex-direction: column; }
            nav { gap: 12px; }
            nav a { font-size: 12px; }
            .hero { padding: 60px 0; }
            .hero h1 { font-size: 36px; }
            .section-heading h2 { font-size: 26px; }

            .directory-button {
                margin-left: 0;
                margin-top: 12px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="container navbar">
        <a href="/" class="logo">
            <img src="{{ asset('images/mechanicfinder-logo.png') }}"
                 alt="MechanicFinder"
                 class="logo-image">
        </a>

        <nav aria-label="Main navigation">
            <a href="/">Home</a>
            <a href="#features">Features</a>
            <a href="#how-it-works">How It Works</a>
            <a href="#about">About</a>
            <a href="/mechanics" class="nav-button">Find a Mechanic</a>
            <a href="/login" class="login-button">Login</a>

            <details class="register-dropdown">
                <summary class="register-button">
                    Register <span aria-hidden="true">▾</span>
                </summary>

                <div class="register-menu">
                    <a href="/register">Customer Registration</a>
                    <a href="/mechanics/register">Mechanic Registration</a>
                </div>
            </details>
        </nav>
    </div>
</header>

<main>

    <section class="hero">
        <div class="container hero-content">

            <div>
                <div class="eyebrow">Roadside Assistance · Sri Lanka</div>

                <h1>Find Trusted Mechanics Near You</h1>

                <p>
                    Need roadside assistance? Discover suitable mechanics
                    based on your location, vehicle type and required service.
                    Find the right support when you need it most.
                </p>

                <a href="/mechanics" class="primary-button">
                    Find a Mechanic &nbsp; →
                </a>

                <a href="{{ route('offline-directory.index') }}" class="directory-button">
                    Emergency Mechanic Directory &nbsp; →
                </a>

                <div class="hero-note">
                    GPS-based location · Vehicle compatibility · Intelligent recommendations
                </div>
            </div>

            <div class="map-preview" role="img" aria-label="Illustrative preview of mechanic locations">
                <div class="map-road"></div>
                <div class="map-road second"></div>
                <div class="map-pin pin-one"><span>📍</span></div>
                <div class="map-pin pin-two"><span>🔧</span></div>
                <div class="map-pin pin-three"><span>🔧</span></div>
                <div class="map-label">📍 Mechanic locations preview</div>
            </div>

        </div>
    </section>

    <section class="section" id="features">
        <div class="container">

            <div class="section-heading">
                <h2>Our Main Features</h2>
                <p>Smarter roadside assistance through location-based technology and intelligent recommendations.</p>
            </div>

            <div class="features">

                <div class="feature-card">
                    <div class="feature-icon">📍</div>
                    <h3>GPS Location</h3>
                    <p>Use browser location services to identify your current position and discover nearby mechanics.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔧</div>
                    <h3>Mechanic Finder</h3>
                    <p>Search registered mechanics using district, vehicle compatibility and required services.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <h3>Smart Recommendations</h3>
                    <p>Compare and rank suitable mechanics using multiple criteria through a Weighted Sum Model.</p>
                </div>

            </div>
        </div>
    </section>

    <section class="section how-section" id="how-it-works">
        <div class="container">

            <div class="section-heading">
                <h2>How It Works</h2>
                <p>Find suitable roadside assistance in three simple steps.</p>
            </div>

            <div class="steps">

                <div>
                    <div class="step-number">1</div>
                    <h3>Share Your Location</h3>
                    <p>Use your current GPS location or select your preferred district.</p>
                </div>

                <div>
                    <div class="step-number">2</div>
                    <h3>Select Your Requirements</h3>
                    <p>Choose your vehicle type and the service you need.</p>
                </div>

                <div>
                    <div class="step-number">3</div>
                    <h3>Explore Recommendations</h3>
                    <p>View suitable mechanics and compare their recommendation scores.</p>
                </div>

            </div>
        </div>
    </section>

    <section class="section" id="about">
        <div class="container">

            <div class="section-heading">
                <h2>About MechanicFinder</h2>
            </div>

            <div class="about-content">
                <p>
                    MechanicFinder Sri Lanka is an intelligent GPS-based
                    emergency mechanic finder and roadside assistance web
                    application developed for the Sri Lankan context.
                    The platform aims to help drivers discover suitable
                    roadside mechanics through location services,
                    vehicle and service compatibility, availability
                    and multi-criteria recommendations.
                </p>

                <div class="cta">
                    <h2>Need to Find a Mechanic?</h2>
                    <p>Search registered roadside mechanics and explore suitable recommendations.</p>
                    <a href="/mechanics" class="cta-button">Explore Mechanics →</a>
                </div>
            </div>

        </div>
    </section>

</main>

<footer id="contact">
    <div class="container">
        <a href="/" class="logo" style="color:white;">Mechanic<span>Finder</span></a>
        <p>Intelligent Emergency Mechanic Finder | Sri Lanka</p>
        <p>Final Year Software Engineering Project</p>
        <p>© 2026 MechanicFinder Sri Lanka. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
