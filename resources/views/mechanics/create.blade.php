
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mechanic Registration | MechanicFinder</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 40px 15px;
            background: #F1F5F9;
            color: #102A43;
        }

        .container {
            max-width: 750px;
            margin: auto;
            padding: 35px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(16,42,67,0.10);
        }

        h1 {
            color: #102A43;
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 9px;
        }

        button {
            width: 100%;
            padding: 15px;
            margin-top: 25px;
            background: #2563EB;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .gps-button {
            background: #16A34A;
            margin-top: 12px;
        }

        .gps-status {
            margin-top: 12px;
            font-size: 14px;
            color: #166534;
            line-height: 1.6;
        }

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 9px;
        }

        .error {
            color: #B91C1C;
            font-size: 14px;
        }

        button:hover {
            filter: brightness(0.94);
        }

        input:focus {
            outline: none;
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }

        @media (max-width: 600px) {
            body { padding: 20px 12px; }
            .container { padding: 24px 18px; }
            h1 { font-size: 24px; }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>🔧 Mechanic Registration</h1>

    <p class="subtitle">
        Register your mechanic business with MechanicFinder.
    </p>

    @if(session('success'))
        <p class="message">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="error">
            <p>Please correct the following errors:</p>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/mechanics/register') }}" method="POST">

        @csrf

        <label>Mechanic Name</label>
        <input type="text" name="name"
               value="{{ old('name') }}" required>

        <label>Email Address</label>
        <input type="email" name="email"
               value="{{ old('email') }}" required>

        <label>Phone Number</label>
        <input type="text" name="phone"
               value="{{ old('phone') }}" required>

        <label>Business Name</label>
        <input type="text" name="business_name"
               value="{{ old('business_name') }}" required>

        <label>Business Address</label>
        <input type="text" name="address"
               value="{{ old('address') }}" required>

        <label>District</label>
        <input type="text" name="district"
               value="{{ old('district') }}" required>

        <label>Vehicle Types</label>
        <input type="text" name="vehicle_types"
               value="{{ old('vehicle_types') }}"
               placeholder="Car, Bike, Van" required>

        <label>Services Provided</label>
        <input type="text" name="services"
               value="{{ old('services') }}"
               placeholder="Tyre repair, Battery, Towing" required>

        <label>Business Latitude</label>
        <input type="number" step="any" id="latitude"
               name="latitude" value="{{ old('latitude') }}"
               placeholder="Use GPS to detect business location">

        <label>Business Longitude</label>
        <input type="number" step="any" id="longitude"
               name="longitude" value="{{ old('longitude') }}"
               placeholder="Use GPS to detect business location">

        <button type="button" class="gps-button"
                onclick="getBusinessLocation()">
            📍 Use My Current Business Location
        </button>

        <p id="gps-status" class="gps-status">
            Click the GPS button while at your mechanic business
            to capture its location.
        </p>

        <button type="submit">Register Mechanic</button>

    </form>

</div>

<script>
    function getBusinessLocation() {

        const status = document.getElementById('gps-status');

        if (!navigator.geolocation) {
            status.textContent =
                'Geolocation is not supported by this browser.';
            return;
        }

        status.textContent = 'Detecting business location...';

        navigator.geolocation.getCurrentPosition(

            function(position) {

                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                document.getElementById('latitude').value =
                    latitude.toFixed(7);

                document.getElementById('longitude').value =
                    longitude.toFixed(7);

                status.textContent =
                    'Location detected successfully! Latitude: ' +
                    latitude.toFixed(6) +
                    ', Longitude: ' +
                    longitude.toFixed(6);
            },

            function(error) {

                if (error.code === 1) {
                    status.textContent =
                        'Location permission denied. Please allow location access.';
                } else if (error.code === 2) {
                    status.textContent =
                        'Business location is unavailable. Please try again.';
                } else if (error.code === 3) {
                    status.textContent =
                        'Location request timed out. Please try again.';
                } else {
                    status.textContent =
                        'Unable to detect location.';
                }
            },

            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    }
</script>

</body>
</html>
