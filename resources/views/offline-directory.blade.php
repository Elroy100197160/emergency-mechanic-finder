
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Offline Emergency Mechanic Directory | MechanicFinder</title>

    <style>
        :root {
            --navy: #102A43;
            --blue: #2563EB;
            --teal: #0D9488;
            --grey: #F1F5F9;
            --white: #FFFFFF;
            --green: #16A34A;
            --amber: #D97706;
            --text: #243B53;
            --muted: #64748B;
            --border: #E2E8F0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--grey);
            color: var(--text);
            min-height: 100vh;
        }

        button, input {
            font: inherit;
        }

        .header {
            background: var(--navy);
            color: white;
            padding: 16px 6%;
        }

        .header-inner {
            max-width: 1250px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-logo {
            width: 180px;
            height: 76px;
            object-fit: contain;
            background: white;
            border-radius: 10px;
            padding: 5px;
        }

        .brand-text h1 {
            font-size: 19px;
            letter-spacing: .2px;
        }

        .brand-text p {
            color: #CBD5E1;
            font-size: 12px;
            margin-top: 5px;
        }

        .back-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
            padding: 11px 16px;
            border: 1px solid #486581;
            border-radius: 9px;
        }

        .back-link:hover {
            background: #243B53;
        }

        .container {
            width: 90%;
            max-width: 1250px;
            margin: 32px auto 60px;
        }

        .hero {
            background: linear-gradient(120deg, #102A43, #174B70);
            color: white;
            border-radius: 20px;
            padding: 38px;
            position: relative;
            overflow: hidden;
        }

        .hero h2 {
            font-size: clamp(25px, 4vw, 36px);
            margin-bottom: 12px;
        }

        .hero p {
            color: #D9EAF7;
            max-width: 650px;
            line-height: 1.7;
            font-size: 15px;
        }

        .hero-icon {
            position: absolute;
            right: 55px;
            top: 25px;
            font-size: 90px;
            opacity: .13;
        }

        .status-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,.12);
            padding: 10px 14px;
            border-radius: 30px;
            font-size: 13px;
        }

        .status-dot {
            width: 9px;
            height: 9px;
            background: #4ADE80;
            border-radius: 50%;
        }

        .status.offline .status-dot {
            background: #FBBF24;
        }

        .section {
            margin-top: 34px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 19px;
        }

        .section-heading h2 {
            font-size: 22px;
            color: var(--navy);
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 5px;
        }

        .total-badge {
            background: #CCFBF1;
            color: #0F766E;
            border-radius: 30px;
            padding: 9px 15px;
            font-size: 13px;
            font-weight: bold;
        }

        .district-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
        }

        .district-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 18px 12px;
            cursor: pointer;
            text-align: left;
            transition: .2s ease;
            min-height: 105px;
        }

        .district-card:hover {
            border-color: var(--teal);
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(16,42,67,.08);
        }

        .district-card.active {
            background: var(--blue);
            border-color: var(--blue);
            color: white;
        }

        .district-icon {
            font-size: 20px;
            margin-bottom: 9px;
            display: block;
            color: var(--teal);
        }

        .district-card.active .district-icon {
            color: white;
        }

        .district-name {
            display: block;
            font-size: 14px;
            font-weight: bold;
        }

        .district-count {
            display: block;
            font-size: 11px;
            margin-top: 6px;
            color: var(--muted);
        }

        .district-card.active .district-count {
            color: #DBEAFE;
        }

        .download-panel {
            margin-top: 32px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .download-panel h3 {
            color: var(--navy);
            font-size: 17px;
            margin-bottom: 7px;
        }

        .download-panel p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .download-button {
            border: none;
            background: var(--teal);
            color: white;
            padding: 14px 21px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .download-button:hover {
            background: #0F766E;
        }

        .download-button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0 16px;
            margin-bottom: 20px;
        }

        .search-box span {
            color: var(--muted);
            font-size: 19px;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            padding: 16px 12px;
            background: transparent;
            color: var(--text);
            font-size: 14px;
        }

        .mechanic-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .mechanic-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 21px;
        }

        .mechanic-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
        }

        .mechanic-card h3 {
            color: var(--navy);
            font-size: 17px;
            margin-bottom: 5px;
        }

        .business-name {
            color: var(--teal);
            font-size: 13px;
            font-weight: bold;
        }

        .saved-label {
            background: #DCFCE7;
            color: #166534;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            white-space: nowrap;
        }

        .mechanic-details {
            margin-top: 16px;
            display: grid;
            gap: 10px;
        }

        .detail-line {
            display: flex;
            gap: 9px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .detail-line strong {
            color: var(--text);
            font-weight: 600;
        }

        .call-button {
            display: block;
            text-align: center;
            text-decoration: none;
            background: var(--green);
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            margin-top: 18px;
        }

        .call-button:hover {
            background: #15803D;
        }

        .empty-state {
            background: white;
            border: 1px dashed #CBD5E1;
            padding: 35px;
            text-align: center;
            border-radius: 14px;
            color: var(--muted);
            grid-column: 1 / -1;
        }

        .empty-state strong {
            display: block;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .notice {
            margin-top: 27px;
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            border-radius: 12px;
            padding: 16px;
            color: #92400E;
            font-size: 12px;
            line-height: 1.7;
        }

        .footer {
            background: var(--navy);
            color: #CBD5E1;
            text-align: center;
            padding: 25px;
            font-size: 12px;
        }

        .footer-logo {
            width: 145px;
            height: 60px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 4px;
            margin-bottom: 12px;
        }

        @media (max-width: 900px) {
            .district-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 650px) {
            .header {
                padding: 14px 4%;
            }

            .brand-logo {
                width: 125px;
                height: 58px;
            }

            .brand-text h1 {
                font-size: 16px;
            }

            .brand-text p {
                font-size: 10px;
            }

            .container {
                width: 93%;
                margin-top: 20px;
            }

            .hero {
                padding: 26px 22px;
            }

            .hero-icon {
                right: 15px;
                font-size: 60px;
            }

            .district-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 9px;
            }

            .mechanic-list {
                grid-template-columns: 1fr;
            }

            .district-card {
                padding: 15px 10px;
            }

            .download-panel {
                align-items: stretch;
            }

            .download-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="header-inner">

        <div class="brand">
            <img
                src="{{ asset('images/mechanicfinder-logo.png') }}"
                alt="MechanicFinder Official Logo"
                class="brand-logo"
            >

            <div class="brand-text">
                <h1>MechanicFinder</h1>
                <p>Emergency Roadside Assistance · Sri Lanka</p>
            </div>
        </div>

        <a href="{{ url('/') }}" class="back-link">
            ← Back to Home
        </a>

    </div>
</header>

<main class="container">

    <section class="hero">

        <div class="hero-icon">🚗</div>

        <h2>Offline Emergency Mechanic Directory</h2>

        <p>
            Find registered mechanics across Sri Lanka, even when
            your internet connection is unavailable. Select your
            district, find contact information and call a mechanic
            using your phone.
        </p>

        <div class="status-row">

            <div class="status" id="connectionStatus">
                <span class="status-dot"></span>
                <span id="connectionText">Checking connection...</span>
            </div>

            <div class="status">
                📁 Total Registered Mechanics:
                <strong>{{ $totalMechanics }}</strong>
            </div>

        </div>

    </section>

    <section class="section">

        <div class="section-heading">
            <div>
                <h2>Select Your District</h2>
                <p>Choose one of Sri Lanka's 25 administrative districts.</p>
            </div>

            <span class="total-badge">25 Districts</span>
        </div>

        <div class="district-grid" id="districtGrid">

            @foreach ($districts as $district)

                @php
                    $count = $districtCounts[
                        mb_strtolower(trim($district))
                    ] ?? 0;
                @endphp

                <button
                    type="button"
                    class="district-card"
                    data-district="{{ $district }}"
                    onclick="selectDistrict('{{ $district }}', this)"
                >
                    <span class="district-icon">📍</span>

                    <span class="district-name">
                        {{ $district }}
                    </span>

                    <span class="district-count">
                        {{ $count }}
                        {{ $count === 1 ? 'Mechanic' : 'Mechanics' }}
                    </span>
                </button>

            @endforeach

        </div>

    </section>

    <section class="download-panel">

        <div>
            <h3>📥 Download Directory for Offline Use</h3>

            <p>
                Save the latest registered mechanic information
                to this device so you can access it without internet.
            </p>

            <p id="downloadStatus" style="margin-top:8px;">
                No offline download has been completed on this device yet.
            </p>
        </div>

        <button
            type="button"
            class="download-button"
            id="downloadButton"
        >
            ⬇ Download Directory
        </button>

    </section>

    <section class="section">

        <div class="section-heading">
            <div>
                <h2 id="resultsTitle">Mechanic Directory</h2>

                <p id="resultsSubtitle">
                    Select a district or search for a registered mechanic.
                </p>
            </div>
        </div>

        <div class="search-box">
            <span>⌕</span>

            <input
                type="search"
                id="mechanicSearch"
                placeholder="Search mechanic, business or repair service..."
                autocomplete="off"
            >
        </div>

        <div class="mechanic-list" id="mechanicList">

            <div class="empty-state">
                <strong>Welcome to the Emergency Mechanic Directory</strong>
                Select a district above or search for a mechanic.
            </div>

        </div>

    </section>

    <div class="notice">
        <strong>⚠ Important Offline Information</strong><br>

        Mechanic information displayed offline is based on the
        last downloaded directory. Live availability cannot be
        confirmed without an internet connection. Phone calls
        require an active mobile network. Please verify mechanic
        availability when contacting the service provider.
    </div>

</main>

<footer class="footer">

    <img
        src="{{ asset('images/mechanicfinder-logo.png') }}"
        alt="MechanicFinder Logo"
        class="footer-logo"
    >

    <p>MechanicFinder · Emergency Roadside Assistance · Sri Lanka</p>

</footer>

<script src="{{ asset('js/offline-directory.js') }}" defer></script>

</body>
</html>
