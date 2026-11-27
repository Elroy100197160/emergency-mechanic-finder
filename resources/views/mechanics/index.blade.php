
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
            background: #0f172a;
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

        h1 { color: #0f172a; }

        .search-section,
        .map-section,
        .mechanic-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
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
            border-radius: 7px;
            background: white;
        }

        button,
        .register-button {
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }

        .search-button,
        .register-button {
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
            border-radius: 10px;
            border: 1px solid #cbd5e1;
        }

        .mechanic-card h3 {
            color: #2563eb;
            margin-top: 0;
        }

        .mechanic-card p { line-height: 1.7; }

        /* Premium Full Profile Button */
        .profile-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            padding: 14px 18px;
            background: linear-gradient(135deg, #142238, #263f60);
            color: #ffffff;
            border: 1px solid #d6a43b;
            border-radius: 10px;
            font-weight: 800;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .profile-link:hover {
            background: linear-gradient(135deg, #d49a28, #f5bd50);
            color: #101a2b;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(16, 26, 43, 0.15);
        }

        .rank {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 8px 13px;
            border-radius: 7px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .score-panel {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            padding: 16px;
            margin: 18px 0;
        }

        .score-panel h4 {
            margin: 0 0 12px;
            color: #0f172a;
        }

        .overall-score {
            color: #15803d;
            font-size: 25px;
            font-weight: bold;
        }

        .score-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 9px 0;
            font-size: 14px;
        }

        .score-track {
            height: 8px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .score-fill {
            height: 100%;
            background: #2563eb;
            border-radius: 10px;
        }

        .available {
            color: #16a34a;
            font-weight: bold;
        }

        .unavailable {
            color: #dc2626;
            font-weight: bold;
        }

        .distance {
            color: #2563eb;
            font-weight: bold;
        }

        .message {
            background: #e0f2fe;
            padding: 12px;
            border-radius: 7px;
            margin-top: 15px;
        }

        .method-note {
            background: #eff6ff;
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

            header a {
                margin-left: 0;
                margin-right: 15px;
            }

            .container { margin-top: 20px; }

            .search-section,
            .map-section,
            .mechanic-card {
                padding: 17px;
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

    <!-- Search and Filters -->
    <section class="search-section">

        <h2>Find the Right Mechanic</h2>

        <p>Search using your location, vehicle type and required service.</p>

        <form method="GET" action="/mechanics" id="search-form">

            <input type="hidden"
                   name="latitude"
                   id="latitude"
                   value="{{ request('latitude') }}">

            <input type="hidden"
                   name="longitude"
                   id="longitude"
                   value="{{ request('longitude') }}">

            <button type="button"
                    class="location-button"
                    onclick="getMyLocation()">
                📍 Use My Current Location
            </button>

            <div id="location-message"
                 class="message"
                 style="display:none;"></div>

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

            <button type="submit" class="search-button">
                Search Mechanics
            </button>

            <a href="/mechanics">
                <button type="button" class="clear-button">
                    Clear Filters
                </button>
            </a>

        </form>

    </section>

    <!-- Google Maps -->
    <section class="map-section">

        <h2>📍 Mechanic Locations Map</h2>

        <p>
            Explore registered mechanic locations and your current location.
        </p>

        <div id="mechanic-map"></div>

        <p>
            <small>Map provided by Google Maps Platform.</small>
        </p>

    </section>

    <!-- Mechanic Results -->
    <section>

        <h2>Intelligent Mechanic Recommendations</h2>

        <div class="method-note">
            <strong>How recommendations work:</strong>
            Mechanics are ranked using a Weighted Sum Model (WSM).
            The system considers distance, vehicle compatibility,
            service compatibility, availability and customer rating.
            Criteria that are not selected or cannot be evaluated are
            excluded and the remaining weights are normalised.
        </div>

        @if ($mechanics->isNotEmpty())

            <p>
                {{ $mechanics->count() }} mechanic(s) found.
                Results are ordered by their overall MCDM score.
            </p>

            @foreach ($mechanics as $mechanic)

                <div class="mechanic-card">

                    <div class="rank">
                        Recommendation #{{ $loop->iteration }}
                    </div>

                    <h3>{{ $mechanic->business_name }}</h3>

                    <div class="score-panel">

                        <h4>Overall Recommendation Score</h4>

                        <div class="overall-score">
                            {{ number_format((float) $mechanic->mcdm_score, 2) }} / 100
                        </div>

                        <p>
                            Higher scores indicate a stronger match
                            against the selected criteria.
                        </p>

                        <h4>Individual Criteria Scores</h4>

                        <div class="score-row">
                            <span>Distance</span>

                            <strong>
                                @if ($mechanic->distance_score !== null)
                                    {{ number_format((float) $mechanic->distance_score, 2) }} / 100
                                @else
                                    N/A
                                @endif
                            </strong>
                        </div>

                        @if ($mechanic->distance_score !== null)
                            <div class="score-track">
                                <div class="score-fill"
                                     style="width: {{ max(0, min(100, (float) $mechanic->distance_score)) }}%;">
                                </div>
                            </div>
                        @endif

                        <div class="score-row">
                            <span>Vehicle Compatibility</span>

                            <strong>
                                {{ number_format((float) $mechanic->vehicle_score, 2) }} / 100
                            </strong>
                        </div>

                        <div class="score-track">
                            <div class="score-fill"
                                 style="width: {{ max(0, min(100, (float) $mechanic->vehicle_score)) }}%;">
                            </div>
                        </div>

                        <div class="score-row">
                            <span>Service Compatibility</span>

                            <strong>
                                {{ number_format((float) $mechanic->service_score, 2) }} / 100
                            </strong>
                        </div>

                        <div class="score-track">
                            <div class="score-fill"
                                 style="width: {{ max(0, min(100, (float) $mechanic->service_score)) }}%;">
                            </div>
                        </div>

                        <div class="score-row">
                            <span>Availability</span>

                            <strong>
                                {{ number_format((float) $mechanic->availability_score, 2) }} / 100
                            </strong>
                        </div>

                        <div class="score-track">
                            <div class="score-fill"
                                 style="width: {{ max(0, min(100, (float) $mechanic->availability_score)) }}%;">
                            </div>
                        </div>

                        <div class="score-row">
                            <span>Customer Rating</span>

                            <strong>
                                @if ($mechanic->rating_score !== null)
                                    {{ number_format((float) $mechanic->rating_score, 2) }} / 100
                                @else
                                    Not Rated
                                @endif
                            </strong>
                        </div>

                        @if ($mechanic->rating_score !== null)
                            <div class="score-track">
                                <div class="score-fill"
                                     style="width: {{ max(0, min(100, (float) $mechanic->rating_score)) }}%;">
                                </div>
                            </div>
                        @endif

                    </div>

                    <p><strong>Mechanic:</strong> {{ $mechanic->name }}</p>

                    <p><strong>District:</strong> {{ $mechanic->district }}</p>

                    <p><strong>Address:</strong> {{ $mechanic->address }}</p>

                    <p><strong>Phone:</strong> {{ $mechanic->phone }}</p>

                    <p><strong>Vehicle Types:</strong> {{ $mechanic->vehicle_types }}</p>

                    <p><strong>Services:</strong> {{ $mechanic->services }}</p>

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

                    @if ($mechanic->distance_km !== null)

                        <p class="distance">
                            📍 Distance:
                            {{ number_format((float) $mechanic->distance_km, 2) }} km
                        </p>

                    @elseif ($driverLatitude !== null && $driverLongitude !== null)

                        <p class="distance">
                            Distance unavailable - mechanic GPS not registered.
                        </p>

                    @endif

                    <!-- Open Individual Mechanic Profile -->
                    <a
                        href="{{ route('mechanics.show', $mechanic->id) }}"
                        class="profile-link"
                    >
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

                // Build safe information window content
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
