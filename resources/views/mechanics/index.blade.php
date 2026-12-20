
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find a Mechanic | MechanicFinder</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #102A43;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 { margin: 0; }

        header a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h1 { color: #102A43; }

        .search-section, .map-section, .mechanic-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(16, 42, 67, 0.07);
        }

        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
        }

        button, .register-button {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }

        .search-button, .register-button {
            background: #2563eb;
            color: white;
        }

        .location-button {
            background: #16a34a;
            color: white;
        }

        .clear-button {
            background: #e2e8f0;
            color: #0f172a;
        }

        #mechanic-map {
            width: 100%;
            height: 450px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
        }

        /* Premium mechanic result card */

        .mechanic-card {
            border: 1px solid #dbe4ee;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .mechanic-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(16, 42, 67, .12);
        }

        .mechanic-header {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin: 18px 0;
        }

        .mechanic-photo {
            width: 112px;
            height: 112px;
            flex-shrink: 0;
            border-radius: 18px;
            object-fit: cover;
            border: 3px solid #dce9f1;
            background: #e2e8f0;
        }

        .avatar-fallback {
            width: 112px;
            height: 112px;
            flex-shrink: 0;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #102A43, #0D9488);
            color: white;
            font-size: 43px;
            border: 3px solid #dce9f1;
        }

        .mechanic-heading {
            flex: 1;
            min-width: 180px;
        }

        .mechanic-heading h3 {
            color: #102A43;
            font-size: 23px;
            margin: 0 0 7px;
        }

        .business-name {
            color: #64748b;
            font-size: 14px;
            margin: 0 0 10px;
        }

        .rank {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #e8f0ff;
            color: #1d4ed8;
            border: 1px solid #c7d8ff;
            padding: 8px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .3px;
            margin-bottom: 8px;
        }

        .top-match {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: 7px;
            padding: 7px 12px;
            border-radius: 30px;
            color: #805b10;
            background: #fff7df;
            border: 1px solid #e8c66d;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .4px;
        }

        .status-line {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin: 12px 0;
        }

        .available, .unavailable {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
        }

        .available {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #86efac;
        }

        .unavailable {
            color: #b91c1c;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        /* MCDM score panel */

        .score-panel {
            background: linear-gradient(145deg, #102A43, #183e5c);
            border: 1px solid #31536d;
            border-radius: 17px;
            padding: 22px;
            margin: 20px 0;
            color: #f8fafc;
        }

        .score-heading {
            color: #d8e8f3;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .score-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .overall-score {
            color: #5eead4;
            font-size: 40px;
            line-height: 1.15;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .score-out-of {
            color: #d5e5ef;
            font-size: 14px;
            font-weight: 600;
        }

        .score-caption {
            color: #d5e5ef;
            font-size: 13px;
            margin: 8px 0 16px;
        }

        .score-track {
            height: 10px;
            background: rgba(255,255,255,.16);
            border-radius: 20px;
            overflow: hidden;
            margin: 8px 0 17px;
        }

        .score-fill {
            height: 100%;
            background: linear-gradient(90deg, #0D9488, #5eead4);
            border-radius: 20px;
        }

        .criteria-title {
            color: #fff;
            font-size: 14px;
            margin: 18px 0 12px;
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,.17);
        }

        .score-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 9px 0 0;
            font-size: 13px;
            color: #eaf2f7;
        }

        .score-row strong { color: #fff; }

        .score-track.criterion {
            height: 7px;
            margin: 7px 0 13px;
        }

        .score-note {
            color: #cbdce7;
            font-size: 12px;
            margin: 4px 0 12px;
        }

        .gps-warning {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            margin: 14px 0;
            border-radius: 11px;
            color: #92400e;
            background: #fffbeb;
            border: 1px solid #fcd34d;
            font-size: 13px;
            line-height: 1.5;
        }

        .gps-warning-icon {
            font-size: 19px;
            line-height: 1.2;
        }

        .distance {
            color: #0D9488;
            font-weight: 800;
        }

        .mechanic-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 5px 20px;
            margin-top: 15px;
        }

        .mechanic-details p {
            line-height: 1.6;
            margin: 7px 0;
            overflow-wrap: anywhere;
        }

        .profile-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            padding: 14px 18px;
            background: linear-gradient(135deg, #102A43, #0D9488);
            color: #fff;
            border: 1px solid #d6a43b;
            border-radius: 11px;
            font-weight: 800;
            text-decoration: none;
            transition: all .25s ease;
        }

        .profile-link:hover {
            background: linear-gradient(135deg, #d49a28, #f5bd50);
            color: #101a2b;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(16, 26, 43, .15);
        }

        .message {
            background: #e0f2fe;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .method-note {
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            header { padding: 18px 5%; }
            header a { margin-left: 0; margin-right: 15px; }
            .container { margin-top: 20px; }
            .search-section, .map-section, .mechanic-card { padding: 17px; }
            .score-panel { padding: 17px; }
            .overall-score { font-size: 34px; }
            .mechanic-photo, .avatar-fallback {
                width: 90px;
                height: 90px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>🔧 MechanicFinder</h2>
    <nav>
        <a href="/">Home</a>
        <a href="/mechanics/register">Register Mechanic</a>
    </nav>
</header>

<div class="container">

    <h1>Find a Mechanic</h1>
    <p>Discover registered roadside mechanics in Sri Lanka.</p>

    <!-- Search and filters -->
    <section class="search-section">
        <h2>Find the Right Mechanic</h2>
        <p>Search using your location, vehicle type and required service.</p>

        <form method="GET" action="/mechanics" id="search-form">

            <input type="hidden" name="latitude" id="latitude"
                   value="{{ request('latitude') }}">

            <input type="hidden" name="longitude" id="longitude"
                   value="{{ request('longitude') }}">

            <button type="button" class="location-button" onclick="getMyLocation()">
                📍 Use My Current Location
            </button>

            <div id="location-message" class="message" style="display:none;"></div>

            <div class="filters">

                <div>
                    <label for="district">District</label>
                    <select name="district" id="district">
                        <option value="">All Districts</option>

                        @foreach ([
                            'Ampara','Anuradhapura','Badulla','Batticaloa',
                            'Colombo','Galle','Gampaha','Hambantota',
                            'Jaffna','Kalutara','Kandy','Kegalle',
                            'Kilinochchi','Kurunegala','Mannar',
                            'Matale','Matara','Monaragala','Mullaitivu',
                            'Nuwara Eliya','Polonnaruwa','Puttalam',
                            'Ratnapura','Trincomalee','Vavuniya'
                        ] as $district)

                            <option value="{{ $district }}"
                                {{ request('district') == $district ? 'selected' : '' }}>
                                {{ $district }}
                            </option>

                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="vehicle_type">Vehicle Type</label>
                    <select name="vehicle_type" id="vehicle_type">
                        <option value="">All Vehicles</option>
                        <option value="Cars" {{ request('vehicle_type') == 'Cars' ? 'selected' : '' }}>Cars</option>
                        <option value="Vans" {{ request('vehicle_type') == 'Vans' ? 'selected' : '' }}>Vans</option>
                        <option value="Bikes" {{ request('vehicle_type') == 'Bikes' ? 'selected' : '' }}>Bikes</option>
                        <option value="Buses" {{ request('vehicle_type') == 'Buses' ? 'selected' : '' }}>Buses</option>
                        <option value="Lorries" {{ request('vehicle_type') == 'Lorries' ? 'selected' : '' }}>Lorries</option>
                    </select>
                </div>

                <div>
                    <label for="service">Required Service</label>
                    <select name="service" id="service">
                        <option value="">All Services</option>
                        <option value="Engine Repair" {{ request('service') == 'Engine Repair' ? 'selected' : '' }}>Engine Repair</option>
                        <option value="Battery Replacement" {{ request('service') == 'Battery Replacement' ? 'selected' : '' }}>Battery Replacement</option>
                        <option value="Tyre Repair" {{ request('service') == 'Tyre Repair' ? 'selected' : '' }}>Tyre Repair</option>
                        <option value="Brake Repair" {{ request('service') == 'Brake Repair' ? 'selected' : '' }}>Brake Repair</option>
                        <option value="Electrical Repair" {{ request('service') == 'Electrical Repair' ? 'selected' : '' }}>Electrical Repair</option>
                    </select>
                </div>

            </div>

            <button type="submit" class="search-button">Search Mechanics</button>
            <a href="/mechanics">
                <button type="button" class="clear-button">Clear Filters</button>
            </a>

        </form>
    </section>

    <!-- Google Maps -->
    <section class="map-section">
        <h2>📍 Mechanic Locations Map</h2>
        <p>Explore registered mechanic locations and your current location.</p>

        <div id="mechanic-map"></div>

        <p><small>Map provided by Google Maps Platform.</small></p>
    </section>

    <!-- Recommendation results -->
    <section>

        <h2>Intelligent Mechanic Recommendations</h2>

        <div class="method-note">
            <strong>How recommendations work:</strong>
            Mechanics are ranked using a Weighted Sum Model (WSM).
            The system uses five fixed criteria:
            distance (30%), vehicle compatibility (25%),
            service compatibility (20%), availability (15%) and
            customer rating (10%).

            The total weight always remains 100%.
            If mechanic GPS coordinates or a customer rating are
            unavailable, the corresponding criterion contributes zero
            to the overall score. The system does not redistribute
            missing weights. Mechanics are filtered for selected
            vehicle and service requirements before ranking.
            An unavailable mechanic is clearly labelled.
        </div>

        @if ($mechanics->isNotEmpty())

            <p>
                {{ $mechanics->count() }} mechanic(s) found.
                Results are ordered by their overall MCDM score.
            </p>

            @foreach ($mechanics as $mechanic)

                <div class="mechanic-card">

                    <div class="rank">
                        RECOMMENDATION #{{ $loop->iteration }}
                    </div>

                    @if ($mechanic->is_available && $mechanic->id === optional($mechanics->firstWhere('is_available', true))->id)
                        <span class="top-match">🏆 TOP AVAILABLE MATCH</span>
                    @endif

                    <!-- Mechanic profile photo -->
                    <div class="mechanic-header">

                        @if ($mechanic->profile_photo)
                            <img
                                class="mechanic-photo"
                                src="{{ asset('storage/' . $mechanic->profile_photo) }}"
                                alt="Profile photo of {{ $mechanic->name }}"
                                loading="lazy"
                            >
                        @else
                            <div class="avatar-fallback" aria-label="Default mechanic avatar">
                                🔧
                            </div>
                        @endif

                        <div class="mechanic-heading">
                            <h3>{{ $mechanic->business_name }}</h3>

                            <p class="business-name">
                                {{ $mechanic->district }} District, Sri Lanka
                            </p>

                            <div class="status-line">
                                <strong>Current status:</strong>

                                @if ($mechanic->is_available)
                                    <span class="available">✓ AVAILABLE</span>
                                @else
                                    <span class="unavailable">✕ UNAVAILABLE</span>
                                @endif
                            </div>
                        </div>

                    </div>

                    <!-- Overall MCDM score -->
                    <div class="score-panel">

                        <div class="score-heading">
                            Overall recommendation score
                        </div>

                        <div class="score-summary">
                            <div>
                                <span class="overall-score">
                                    {{ number_format((float) $mechanic->mcdm_score, 2) }}
                                </span>
                                <span class="score-out-of">/ 100</span>
                            </div>
                        </div>

                        <div class="score-track">
                            <div class="score-fill"
                                 style="width: {{ max(0, min(100, (float) $mechanic->mcdm_score)) }}%;">
                            </div>
                        </div>

                        <p class="score-caption">
                            Weighted recommendation score calculated using
                            the fixed 100% MCDM criteria.
                        </p>

                        <h4 class="criteria-title">
                            Individual MCDM criteria
                        </h4>

                        <!-- Distance -->
                        <div class="score-row">
                            <span>Distance <small>(30%)</small></span>

                            <strong>
                                @if ($mechanic->distance_score !== null)
                                    {{ number_format((float) $mechanic->distance_score, 2) }} / 100
                                @else
                                    Not evaluated
                                @endif
                            </strong>
                        </div>

                        @if ($mechanic->distance_score !== null)
                            <div class="score-track criterion">
                                <div class="score-fill"
                                     style="width: {{ max(0, min(100, (float) $mechanic->distance_score)) }}%;">
                                </div>
                            </div>
                        @else
                            <div class="gps-warning">
                                <span class="gps-warning-icon">📍</span>
                                <span>
                                    <strong>GPS UNAVAILABLE</strong><br>
                                    Mechanic GPS coordinates or your current
                                    location are unavailable. Distance has
                                    not been calculated. This criterion
                                    contributes zero to the overall score.
                                </span>
                            </div>
                        @endif

                        <!-- Vehicle compatibility -->
                        <div class="score-row">
                            <span>Vehicle compatibility <small>(25%)</small></span>
                            <strong>
                                {{ number_format((float) $mechanic->vehicle_score, 2) }} / 100
                            </strong>
                        </div>

                        <div class="score-track criterion">
                            <div class="score-fill"
                                 style="width: {{ max(0, min(100, (float) $mechanic->vehicle_score)) }}%;">
                            </div>
                        </div>

                        <!-- Service compatibility -->
                        <div class="score-row">
                            <span>Service compatibility <small>(20%)</small></span>
                            <strong>
                                {{ number_format((float) $mechanic->service_score, 2) }} / 100
                            </strong>
                        </div>

                        <div class="score-track criterion">
                            <div class="score-fill"
                                 style="width: {{ max(0, min(100, (float) $mechanic->service_score)) }}%;">
                            </div>
                        </div>

                        <!-- Availability -->
                        <div class="score-row">
                            <span>Availability <small>(15%)</small></span>
                            <strong>
                                {{ number_format((float) $mechanic->availability_score, 2) }} / 100
                            </strong>
                        </div>

                        <div class="score-track criterion">
                            <div class="score-fill"
                                 style="width: {{ max(0, min(100, (float) $mechanic->availability_score)) }}%;">
                            </div>
                        </div>

                        <!-- Customer rating -->
                        <div class="score-row">
                            <span>Customer rating <small>(10%)</small></span>

                            <strong>
                                @if ($mechanic->rating_score !== null)
                                    {{ number_format((float) $mechanic->rating_score, 2) }} / 100
                                @else
                                    Not Rated
                                @endif
                            </strong>
                        </div>

                        @if ($mechanic->rating_score !== null)
                            <div class="score-track criterion">
                                <div class="score-fill"
                                     style="width: {{ max(0, min(100, (float) $mechanic->rating_score)) }}%;">
                                </div>
                            </div>
                        @else
                            <p class="score-note">
                                No customer rating is available.
                                This criterion contributes zero to the
                                overall fixed-weight score.
                            </p>
                        @endif

                    </div>

                    <!-- Mechanic information -->
                    <div class="mechanic-details">

                        <p>
                            <strong>Mechanic:</strong>
                            {{ $mechanic->name }}
                        </p>

                        <p>
                            <strong>District:</strong>
                            {{ $mechanic->district }}
                        </p>

                        <p>
                            <strong>Address:</strong>
                            {{ $mechanic->address }}
                        </p>

                        <p>
                            <strong>Phone:</strong>
                            {{ $mechanic->phone }}
                        </p>

                        <p>
                            <strong>Vehicle Types:</strong>
                            {{ $mechanic->vehicle_types }}
                        </p>

                        <p>
                            <strong>Services:</strong>
                            {{ $mechanic->services }}
                        </p>

                        <p>
                            <strong>Customer Rating:</strong>

                            @if ((float) $mechanic->rating > 0)
                                {{ number_format((float) $mechanic->rating, 2) }} / 5
                            @else
                                Not Rated
                            @endif
                        </p>

                        <p>
                            <strong>Availability:</strong>

                            @if ($mechanic->is_available)
                                <span class="available">Available</span>
                            @else
                                <span class="unavailable">Unavailable</span>
                            @endif
                        </p>

                    </div>

                    @if ($mechanic->distance_km !== null)

                        <p class="distance">
                            📍 Distance:
                            {{ number_format((float) $mechanic->distance_km, 2) }} km
                        </p>

                    @elseif ($driverLatitude !== null && $driverLongitude !== null)

                        <div class="gps-warning">
                            <span class="gps-warning-icon">📍</span>
                            <span>
                                <strong>GPS UNAVAILABLE</strong><br>
                                Distance unavailable - mechanic GPS not registered.
                            </span>
                        </div>

                    @endif

                    <a href="{{ route('mechanics.show', $mechanic->id) }}"
                       class="profile-link">
                        View Full Profile →
                    </a>

                </div>

            @endforeach

        @else

            <div class="mechanic-card">
                <p>No mechanics found. Please try different search filters.</p>
            </div>

        @endif

        <a href="/mechanics/register" class="register-button">
            + Register a Mechanic
        </a>

    </section>

</div>

<footer>
    Emergency Mechanic Finder | Sri Lanka
</footer>

<script>
    // Get driver's current GPS location
    function getMyLocation() {

        const message = document.getElementById('location-message');

        if (!navigator.geolocation) {
            message.style.display = 'block';
            message.textContent =
                'Your browser does not support GPS location.';
            return;
        }

        message.style.display = 'block';
        message.textContent = 'Detecting your current location...';

        navigator.geolocation.getCurrentPosition(

            function(position) {

                document.getElementById('latitude').value =
                    position.coords.latitude;

                document.getElementById('longitude').value =
                    position.coords.longitude;

                message.textContent =
                    'Location detected successfully! Click Search Mechanics to find nearby mechanics.';
            },

            function(error) {

                message.textContent =
                    'Unable to detect your location. Please allow location access and try again.';
            },

            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    }

    // Mechanic data from Laravel
    const mechanics = @json($mechanics);

    // Driver GPS coordinates
    const driverLatitude = @json($driverLatitude);
    const driverLongitude = @json($driverLongitude);

    // Google Maps initialisation callback
    function initMap() {

        const sriLanka = {
            lat: 7.8731,
            lng: 80.7718
        };

        const map = new google.maps.Map(
            document.getElementById('mechanic-map'),
            {
                center: sriLanka,
                zoom: 7,
                mapTypeControl: true,
                streetViewControl: false,
                fullscreenControl: true
            }
        );

        const bounds = new google.maps.LatLngBounds();
        let markerCount = 0;

        const infoWindow = new google.maps.InfoWindow();

        // Add mechanic markers
        mechanics.forEach(function(mechanic) {

            if (
                mechanic.latitude !== null &&
                mechanic.longitude !== null &&
                Number.isFinite(Number(mechanic.latitude)) &&
                Number.isFinite(Number(mechanic.longitude))
            ) {

                const latitude = Number(mechanic.latitude);
                const longitude = Number(mechanic.longitude);

                const position = {
                    lat: latitude,
                    lng: longitude
                };

                const marker = new google.maps.Marker({
                    position: position,
                    map: map,
                    title: mechanic.business_name || 'Mechanic location'
                });

                const content = document.createElement('div');

                const details = [
                    mechanic.business_name || 'Mechanic business',
                    'Mechanic: ' + (mechanic.name || 'Not provided'),
                    'Address: ' + (mechanic.address || 'Not provided'),
                    'Phone: ' + (mechanic.phone || 'Not provided'),
                    'MCDM Score: ' + mechanic.mcdm_score + ' / 100',
                    'Availability: ' +
                        (mechanic.is_available ? 'Available' : 'Unavailable')
                ];

                details.forEach(function(detail) {

                    const line = document.createElement('div');
                    line.textContent = detail;
                    content.appendChild(line);

                });

                marker.addListener('click', function() {

                    infoWindow.setContent(content);
                    infoWindow.open({
                        anchor: marker,
                        map: map
                    });

                });

                bounds.extend(position);
                markerCount++;

            }

        });

        // Add driver's current location marker
        if (
            driverLatitude !== null &&
            driverLongitude !== null &&
            Number.isFinite(Number(driverLatitude)) &&
            Number.isFinite(Number(driverLongitude))
        ) {

            const driverPosition = {
                lat: Number(driverLatitude),
                lng: Number(driverLongitude)
            };

            const driverMarker = new google.maps.Marker({
                position: driverPosition,
                map: map,
                title: 'Your Current Location',
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/blue-dot.png'
                }
            });

            driverMarker.addListener('click', function() {

                infoWindow.setContent('Your Current Location');

                infoWindow.open({
                    anchor: driverMarker,
                    map: map
                });

            });

            bounds.extend(driverPosition);
            markerCount++;

        }

        // Zoom to show all markers
        if (markerCount > 0) {

            map.fitBounds(bounds);

            if (markerCount === 1) {
                map.setZoom(14);
            }

        }

    }
</script>

<!-- Google Maps JavaScript API -->
<script
    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap&loading=async"
    async
    defer>
</script>

</body>
</html>
