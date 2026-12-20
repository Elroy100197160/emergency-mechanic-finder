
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
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(16,42,67,0.10);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border-radius: 18px;
            background: #E0F2F1;
            font-size: 32px;
        }

        h1 {
            color: #102A43;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748B;
            line-height: 1.6;
        }

        .section-title {
            margin-top: 30px;
            padding-bottom: 10px;
            border-bottom: 1px solid #E2E8F0;
            color: #102A43;
            font-size: 17px;
            font-weight: 700;
        }

        label {
            display: block;
            margin: 17px 0 7px;
            font-weight: 600;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            background: #FFFFFF;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #0D9488;
            box-shadow: 0 0 0 3px rgba(13,148,136,0.12);
        }

        .photo-upload {
            margin-top: 20px;
            padding: 25px;
            border: 2px dashed #94A3B8;
            border-radius: 16px;
            background: #F8FAFC;
            text-align: center;
        }

        .photo-upload:hover {
            border-color: #0D9488;
        }

        .photo-icon {
            font-size: 38px;
            margin-bottom: 10px;
        }

        .photo-upload p {
            color: #64748B;
            font-size: 13px;
            line-height: 1.6;
        }

        .photo-upload input {
            margin-top: 12px;
            border: none;
            background: transparent;
        }

        .photo-preview {
            display: none;
            width: 145px;
            height: 145px;
            margin: 18px auto 0;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #0D9488;
            box-shadow: 0 5px 18px rgba(16,42,67,0.15);
        }

        .gps-button {
            width: 100%;
            padding: 14px;
            margin-top: 22px;
            background: #0D9488;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .gps-status {
            margin-top: 12px;
            font-size: 13px;
            color: #166534;
            line-height: 1.6;
        }

        .submit-button {
            width: 100%;
            padding: 16px;
            margin-top: 28px;
            background: linear-gradient(135deg, #102A43, #0D9488);
            color: white;
            border: none;
            border-radius: 11px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            filter: brightness(1.08);
        }

        .message {
            padding: 14px;
            border-radius: 10px;
            background: #DCFCE7;
            color: #166534;
            margin-bottom: 20px;
        }

        .error {
            padding: 12px;
            background: #FEF2F2;
            color: #B91C1C;
            border-radius: 10px;
            font-size: 14px;
        }

        .back-link {
            display: block;
            margin-top: 22px;
            text-align: center;
            color: #2563EB;
            text-decoration: none;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .container {
                padding: 24px 18px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="header-icon">🔧</div>
        <h1>Mechanic Registration</h1>
        <p class="subtitle">
            Join MechanicFinder and help drivers find reliable roadside assistance across Sri Lanka.
        </p>
    </div>

    @if(session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            <strong>Please correct these errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ url('/mechanics/register') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="section-title">📸 Business Profile Photo</div>

        <div class="photo-upload">
            <div class="photo-icon">🖼️</div>

            <strong>Upload Your Mechanic Photo</strong>

            <p>
                Choose a clear photo of yourself or your mechanic business.
                JPG, JPEG, PNG or WEBP. Maximum size: 2 MB.
            </p>

            <input
                type="file"
                name="profile_photo"
                id="profile_photo"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >

            <img
                id="photo-preview"
                class="photo-preview"
                alt="Selected mechanic profile photo preview"
            >
        </div>

        <div class="section-title">👤 Mechanic Information</div>

        <label>Mechanic Name</label>
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            required
        >

        <label>Email Address</label>
        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        <label>Phone Number</label>
        <input
            type="text"
            name="phone"
            value="{{ old('phone') }}"
            required
        >

        <div class="section-title">🏢 Business Information</div>

        <label>Business Name</label>
        <input
            type="text"
            name="business_name"
            value="{{ old('business_name') }}"
            required
        >

        <label>Business Address</label>
        <input
            type="text"
            name="address"
            value="{{ old('address') }}"
            required
        >

        <label>District</label>
        <input
            type="text"
            name="district"
            value="{{ old('district') }}"
            required
        >

        <label>Vehicle Types</label>
        <input
            type="text"
            name="vehicle_types"
            value="{{ old('vehicle_types') }}"
            placeholder="Car, Bike, Van"
            required
        >

        <label>Services Provided</label>
        <input
            type="text"
            name="services"
            value="{{ old('services') }}"
            placeholder="Tyre repair, Battery, Towing"
            required
        >

        <div class="section-title">📍 Business GPS Location</div>

        <label>Business Latitude</label>
        <input
            type="number"
            step="any"
            id="latitude"
            name="latitude"
            value="{{ old('latitude') }}"
            placeholder="Use GPS to detect business location"
        >

        <label>Business Longitude</label>
        <input
            type="number"
            step="any"
            id="longitude"
            name="longitude"
            value="{{ old('longitude') }}"
            placeholder="Use GPS to detect business location"
        >

        <button
            type="button"
            class="gps-button"
            onclick="getBusinessLocation()"
        >
            📍 Use My Current Business Location
        </button>

        <p id="gps-status" class="gps-status">
            Click the GPS button while at your mechanic business
            to capture its location.
        </p>

        <button type="submit" class="submit-button">
            Register Mechanic →
        </button>

    </form>

    <a href="{{ url('/') }}" class="back-link">
        ← Back to Homepage
    </a>

</div>

<script>
    // Preview selected profile photo
    document.getElementById('profile_photo').addEventListener(
        'change',
        function(event) {

            const file = event.target.files[0];
            const preview = document.getElementById('photo-preview');

            if (!file) {
                preview.removeAttribute('src');
                preview.style.display = 'none';
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, PNG or WEBP image.');
                event.target.value = '';
                preview.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Image size must not exceed 2 MB.');
                event.target.value = '';
                preview.style.display = 'none';
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    );

    // Detect business GPS location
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
