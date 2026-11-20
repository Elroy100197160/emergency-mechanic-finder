
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Mechanic Finder | Sri Lanka</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #172033;
        }

        header {
            background: #102b46;
            color: white;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            font-size: 22px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 24px;
        }

        .hero {
            padding: 100px 7%;
            background: linear-gradient(120deg, #102b46, #176b87);
            color: white;
        }

        .hero h1 {
            font-size: 46px;
            max-width: 700px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            max-width: 650px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            background: #ffb52e;
            color: #102b46;
            padding: 14px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .section {
            padding: 65px 7%;
            text-align: center;
        }

        .section h2 {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 35px;
        }

        .feature {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #00000010;
        }

        .feature h3 {
            margin: 15px 0;
            color: #176b87;
        }

        footer {
            background: #102b46;
            color: white;
            text-align: center;
            padding: 25px;
        }

        @media (max-width: 700px) {
            .features {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 34px;
            }

            nav {
                display: none;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>🚗 MechanicFinder</h2>

    <nav>
        <a href="/">Home</a>
        <a href="#features">Features</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
    </nav>
</header>

<section class="hero">
    <h1>Emergency Roadside Assistance in Sri Lanka</h1>

    <p>
        Find nearby mechanics when you need help.
        Our proposed intelligent platform helps drivers
        discover suitable roadside assistance using location
        and multiple recommendation criteria.
    </p>

    <a href="#features" class="btn">Explore Our Services</a>
</section>

<section class="section" id="features">
    <h2>Our Main Features</h2>
    <p>Smarter roadside assistance for every driver.</p>

    <div class="features">

        <div class="feature">
            <h1>📍</h1>
            <h3>GPS Location</h3>
            <p>Locate nearby mechanics using location services.</p>
        </div>

        <div class="feature">
            <h1>🔧</h1>
            <h3>Mechanic Finder</h3>
            <p>Discover mechanics based on your vehicle and service needs.</p>
        </div>

        <div class="feature">
            <h1>⭐</h1>
            <h3>Smart Recommendations</h3>
            <p>Compare mechanics using multiple criteria.</p>
        </div>

    </div>
</section>

<section class="section" id="about">
    <h2>About Our Project</h2>
    <p>
        An intelligent GPS-based emergency mechanic finder
        and roadside assistance web application designed
        for the Sri Lankan context.
    </p>
</section>

<footer id="contact">
    <p>Emergency Mechanic Finder | Sri Lanka</p>
    <p>Final Year Software Engineering Project</p>
</footer>

</body>
</html>
