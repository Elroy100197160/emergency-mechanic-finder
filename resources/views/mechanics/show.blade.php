
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mechanic->business_name }} | MechanicFinder</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f5f8;
            color: #182230;
            line-height: 1.6;
        }

        a { text-decoration: none; }

        .navbar {
            background: #101a2b;
            color: white;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
            color: white;
        }

        .brand span { color: #f5b942; }

        .nav-link {
            color: #e5eaf2;
            font-weight: 600;
            font-size: 14px;
        }

        .page {
            max-width: 1120px;
            margin: 35px auto;
            padding: 0 20px 50px;
        }

        .back-link {
            display: inline-block;
            color: #42536b;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .back-link:hover { color: #d28b13; }

        .profile-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #101a2b, #1d3555);
            color: white;
            border-radius: 22px;
            padding: 42px;
            box-shadow: 0 15px 35px rgba(16, 26, 43, 0.16);
        }

        .profile-hero::after {
            content: "⚙";
            position: absolute;
            right: 35px;
            top: -55px;
            font-size: 230px;
            color: rgba(255,255,255,0.045);
            pointer-events: none;
        }

        .profile-top {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .business-icon {
            width: 100px;
            height: 100px;
            flex-shrink: 0;
            border-radius: 22px;
            background: linear-gradient(145deg, #f7c65c, #e39b21);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .eyebrow {
            color: #f5bd50;
            text-transform: uppercase;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 7px;
        }

        .profile-hero h1 {
            font-size: clamp(27px, 4vw, 38px);
            line-height: 1.2;
            margin-bottom: 8px;
        }

        .mechanic-name {
            color: #d5dfed;
            font-size: 16px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 18px;
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
        }

        .available {
            background: rgba(34, 197, 94, 0.17);
            color: #86efac;
            border: 1px solid rgba(134, 239, 172, 0.35);
        }

        .unavailable {
            background: rgba(239, 68, 68, 0.17);
            color: #fca5a5;
            border: 1px solid rgba(252, 165, 165, 0.35);
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 1.35fr 0.85fr;
            gap: 22px;
            margin-top: 25px;
        }

        .panel {
            background: white;
            border: 1px solid #e5eaf0;
            border-radius: 18px;
            padding: 27px;
            box-shadow: 0 5px 18px rgba(16, 26, 43, 0.045);
        }

        .panel h2 {
            font-size: 19px;
            margin-bottom: 20px;
            color: #142238;
        }

        .detail-row {
            display: flex;
            gap: 14px;
            padding: 15px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .detail-row:last-child { border-bottom: none; }

        .detail-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #fff5df;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .detail-label {
            color: #7b8797;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
        }

        .detail-value {
            color: #253449;
            font-size: 15px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .detail-value a { color: #1764b0; }

        /* Customer rating summary */

        .rating-panel {
            background: linear-gradient(145deg, #fffaf0, #fff);
            border: 1px solid #f5e5c5;
        }

        .rating-number {
            font-size: 43px;
            font-weight: 800;
            color: #17243a;
            line-height: 1.2;
        }

        .stars {
            color: #e6a323;
            font-size: 24px;
            letter-spacing: 3px;
        }

        .rating-caption {
            color: #778396;
            font-size: 13px;
            margin-top: 5px;
        }

        .rating-empty {
            text-align: center;
            padding: 8px 5px 2px;
        }

        .rating-empty-number {
            font-size: 58px;
            line-height: 1.2;
            font-weight: 800;
            color: #17243a;
            margin-bottom: 7px;
        }

        .rating-empty-stars {
            color: #e6a323;
            font-size: 27px;
            letter-spacing: 5px;
            margin-bottom: 8px;
        }

        .rating-empty-title {
            color: #17243a;
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .rating-empty-caption {
            color: #778396;
            font-size: 13px;
        }

        .first-review-box {
            margin-top: 20px;
            padding: 17px;
            background: #fff5df;
            border: 1px solid #f3dfb5;
            border-radius: 13px;
            text-align: left;
        }

        .first-review-title {
            color: #80540d;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .first-review-description {
            color: #786345;
            font-size: 13px;
            line-height: 1.6;
        }

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .tag {
            display: inline-block;
            background: #eef4fb;
            color: #284b70;
            border: 1px solid #dce8f5;
            padding: 8px 13px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }

        .service-tag {
            background: #fff5e4;
            color: #8c5a0b;
            border-color: #f5e2bd;
        }

        .full-width { margin-top: 22px; }

        /* Customer review form */

        .review-intro {
            color: #778396;
            font-size: 14px;
            margin-bottom: 22px;
        }

        .review-form {
            margin-top: 15px;
        }

        .review-label {
            display: block;
            font-weight: 700;
            color: #253449;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .star-choice {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 7px;
            margin-bottom: 8px;
            width: fit-content;
        }

        .star-choice input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
        }

        .star-choice label {
            font-size: 42px;
            color: #d4d9e1;
            cursor: pointer;
            line-height: 1.3;
            transition: color 0.2s, transform 0.2s;
        }

        .star-choice label:hover {
            transform: scale(1.12);
        }

        .star-choice label:hover,
        .star-choice label:hover ~ label,
        .star-choice input:checked ~ label {
            color: #e6a323;
        }

        .star-choice input:focus-visible + label {
            outline: 2px solid #d99a25;
            outline-offset: 4px;
            border-radius: 4px;
        }

        .rating-help {
            color: #8993a2;
            font-size: 12px;
            margin-bottom: 23px;
        }

        .review-textarea {
            width: 100%;
            min-height: 135px;
            resize: vertical;
            border: 1px solid #d8e0e9;
            border-radius: 12px;
            padding: 15px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            margin-bottom: 18px;
            background: #fbfcfe;
            color: #253449;
        }

        .review-textarea:focus {
            outline: 2px solid #f5bd50;
            border-color: #d99a25;
            background: white;
        }

        .submit-review {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: linear-gradient(120deg, #101a2b, #263d5c);
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .submit-review:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(16, 26, 43, 0.2);
        }

        .review-alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 14px;
        }

        .success-alert {
            background: #e9f8ef;
            color: #176b38;
            border: 1px solid #bce8ca;
        }

        .error-alert {
            background: #fff0f0;
            color: #a12828;
            border: 1px solid #f3c5c5;
        }

        .login-notice {
            padding: 20px;
            background: #f4f6f9;
            border: 1px solid #e5eaf0;
            border-radius: 12px;
            color: #58677a;
        }

        .login-notice a {
            color: #1764b0;
            font-weight: 700;
        }

        /* Customer reviews */

        .review-item {
            padding: 20px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .review-item:last-child { border-bottom: none; }

        .review-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .reviewer-name {
            font-weight: 800;
            color: #253449;
        }

        .review-date {
            color: #8290a2;
            font-size: 12px;
        }

        .review-stars {
            color: #e6a323;
            font-size: 18px;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .review-comment {
            color: #58677a;
            font-size: 14px;
            margin-top: 9px;
            overflow-wrap: anywhere;
        }

        .empty-reviews {
            color: #778396;
            font-size: 14px;
        }

        /* Google Maps */

        #profile-map {
            width: 100%;
            height: 340px;
            border-radius: 13px;
            background: #edf1f6;
        }

        .map-fallback {
            padding: 25px;
            background: #f4f6f9;
            border-radius: 12px;
            color: #58677a;
        }

        .map-link {
            display: inline-block;
            margin-top: 12px;
            color: #1764b0;
            font-weight: 700;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #8290a2;
            font-size: 13px;
        }

        @media (max-width: 760px) {
            .navbar { padding: 16px 5%; }

            .profile-hero { padding: 28px 22px; }

            .profile-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .business-icon {
                width: 75px;
                height: 75px;
                font-size: 36px;
            }

            .profile-grid { grid-template-columns: 1fr; }

            .panel { padding: 22px; }

            #profile-map { height: 270px; }

            .star-choice label { font-size: 37px; }

            .submit-review { width: 100%; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="{{ url('/') }}" class="brand">Mechanic<span>Finder</span></a>
    <a href="{{ url('/mechanics') }}" class="nav-link">Find Mechanics</a>
</header>

<main class="page">

    <a href="{{ url('/mechanics') }}" class="back-link">
        ← Back to mechanic search
    </a>

    <section class="profile-hero">
        <div class="profile-top">
            <div class="business-icon">🔧</div>

            <div>
                <div class="eyebrow">Mechanic Business Profile</div>

                <h1>{{ $mechanic->business_name }}</h1>

                <p class="mechanic-name">
                    Managed by {{ $mechanic->name }}
                </p>

                @if ($mechanic->is_available)
                    <span class="status available">● Currently Available</span>
                @else
                    <span class="status unavailable">● Currently Unavailable</span>
                @endif
            </div>
        </div>
    </section>

    @php
        $vehicleTypes = preg_split(
            '/\s*,\s*/',
            (string) $mechanic->vehicle_types,
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        $services = preg_split(
            '/\s*,\s*/',
            (string) $mechanic->services,
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        $reviewCount = $mechanic->reviews->count();

        $rating = $reviewCount > 0
            ? (float) $mechanic->reviews->avg('rating')
            : 0;
    @endphp

    <div class="profile-grid">

        <section class="panel">
            <h2>Business Information</h2>

            <div class="detail-row">
                <div class="detail-icon">👤</div>
                <div>
                    <div class="detail-label">Mechanic Name</div>
                    <div class="detail-value">{{ $mechanic->name }}</div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">📍</div>
                <div>
                    <div class="detail-label">Business Address</div>
                    <div class="detail-value">
                        {{ $mechanic->address }}, {{ $mechanic->district }}, Sri Lanka
                    </div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">📞</div>
                <div>
                    <div class="detail-label">Contact Number</div>
                    <div class="detail-value">
                        <a href="tel:{{ $mechanic->phone }}">
                            {{ $mechanic->phone }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">✉️</div>
                <div>
                    <div class="detail-label">Email Address</div>
                    <div class="detail-value">
                        <a href="mailto:{{ $mechanic->email }}">
                            {{ $mechanic->email }}
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Customer Rating Summary -->

        <section class="panel rating-panel">
            <h2>Customer Rating</h2>

            @if ($reviewCount > 0)

                <div class="rating-number">
                    {{ number_format($rating, 2) }}
                    <span style="font-size:18px;color:#788497;">/ 5</span>
                </div>

                <div class="stars">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= round($rating) ? '★' : '☆' }}
                    @endfor
                </div>

                <p class="rating-caption">
                    Based on {{ $reviewCount }}
                    {{ $reviewCount === 1 ? 'customer review' : 'customer reviews' }}
                </p>

            @else

                <div class="rating-empty">

                    <div class="rating-empty-number">—</div>

                    <div class="rating-empty-stars">
                        ★★★★★
                    </div>

                    <div class="rating-empty-title">
                        Not Rated Yet
                    </div>

                    <p class="rating-empty-caption">
                        No customer ratings submitted yet
                    </p>

                    <div class="first-review-box">
                        <div class="first-review-title">
                            ✨ Be the first to review!
                        </div>

                        <p class="first-review-description">
                            Your feedback will help other customers choose
                            a mechanic with confidence.
                        </p>
                    </div>

                </div>

            @endif
        </section>

    </div>

    <section class="panel full-width">
        <h2>Supported Vehicle Types</h2>

        <div class="tag-list">
            @forelse ($vehicleTypes as $vehicle)
                <span class="tag">{{ trim($vehicle) }}</span>
            @empty
                <span class="detail-value">No vehicle types listed.</span>
            @endforelse
        </div>
    </section>

    <section class="panel full-width">
        <h2>Available Services</h2>

        <div class="tag-list">
            @forelse ($services as $service)
                <span class="tag service-tag">✓ {{ trim($service) }}</span>
            @empty
                <span class="detail-value">No services listed.</span>
            @endforelse
        </div>
    </section>

    <!-- Interactive Customer Rating and Review Form -->

    <section class="panel full-width">

        <h2>
            {{ $existingReview ? 'Update Your Review' : 'Rate This Mechanic' }}
        </h2>

        @if (session('success'))
            <div class="review-alert success-alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="review-alert error-alert">
                <strong>Please correct the following:</strong>

                <ul style="padding-left:20px;margin-top:6px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @auth

            <p class="review-intro">
                Rate your experience and share your feedback.
                Your review can help other customers choose the right mechanic.
            </p>

            <form
                class="review-form"
                method="POST"
                action="{{ route('mechanics.reviews.store', $mechanic) }}"
            >
                @csrf

                <label class="review-label">
                    Select your rating
                </label>

                <div class="star-choice">

                    @for ($i = 5; $i >= 1; $i--)

                        <input
                            type="radio"
                            id="rating-{{ $i }}"
                            name="rating"
                            value="{{ $i }}"
                            required
                            @checked((int) old('rating', $existingReview?->rating) === $i)
                        >

                        <label
                            for="rating-{{ $i }}"
                            title="{{ $i }} stars"
                            aria-label="{{ $i }} stars"
                        >★</label>

                    @endfor

                </div>

                <p class="rating-help">
                    Choose between 1 and 5 stars
                </p>

                <label class="review-label" for="review">
                    Your comment
                </label>

                <textarea
                    class="review-textarea"
                    id="review"
                    name="review"
                    maxlength="2000"
                    placeholder="Write your experience about this mechanic..."
                >{{ old('review', $existingReview?->review) }}</textarea>

                <button type="submit" class="submit-review">
                    ✉ Submit Review
                </button>

            </form>

        @else

            <div class="login-notice">
                Please <a href="{{ route('login') }}">log in</a>
                to submit a customer rating and review.
            </div>

        @endauth

    </section>

    <!-- Customer Reviews List -->

    <section class="panel full-width">
        <h2>Customer Reviews ({{ $reviewCount }})</h2>

        @forelse ($mechanic->reviews as $review)

            <div class="review-item">

                <div class="review-heading">
                    <span class="reviewer-name">
                        {{ $review->user?->name ?? 'Customer' }}
                    </span>

                    <span class="review-date">
                        {{ $review->created_at->format('d M Y') }}
                    </span>
                </div>

                <div class="review-stars">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= $review->rating ? '★' : '☆' }}
                    @endfor
                </div>

                @if ($review->review)
                    <p class="review-comment">
                        {{ $review->review }}
                    </p>
                @endif

            </div>

        @empty

            <p class="empty-reviews">
                No customer reviews yet. Be the first to rate this mechanic.
            </p>

        @endforelse
    </section>

    <!-- Google Maps Business Location -->

    <section class="panel full-width">
        <h2>Business Location</h2>

        @if ($mechanic->latitude !== null && $mechanic->longitude !== null)

            <div id="profile-map"></div>

            <a
                class="map-link"
                target="_blank"
                rel="noopener noreferrer"
                href="https://www.google.com/maps/dir/?api=1&destination={{ $mechanic->latitude }},{{ $mechanic->longitude }}"
            >
                Get directions on Google Maps →
            </a>

            @if (config('services.google_maps.key'))

                <script>
                    function initMechanicProfileMap() {
                        const location = {
                            lat: Number(@json($mechanic->latitude)),
                            lng: Number(@json($mechanic->longitude))
                        };

                        const map = new google.maps.Map(
                            document.getElementById('profile-map'),
                            {
                                center: location,
                                zoom: 15,
                                mapTypeControl: true,
                                streetViewControl: true,
                                fullscreenControl: true
                            }
                        );

                        const marker = new google.maps.Marker({
                            position: location,
                            map: map,
                            title: @json($mechanic->business_name)
                        });

                        const infoWindow = new google.maps.InfoWindow({
                            content: document.createTextNode(
                                @json($mechanic->business_name)
                            )
                        });

                        marker.addListener('click', function () {
                            infoWindow.open(map, marker);
                        });
                    }
                </script>

                <script
                    async
                    defer
                    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMechanicProfileMap">
                </script>

            @else

                <p class="map-fallback">
                    Google Maps API key is not configured. You can still use
                    the Google Maps directions link above.
                </p>

            @endif

        @else

            <div class="map-fallback">
                <strong>Location not registered yet.</strong>
                <p>
                    This mechanic has not provided GPS coordinates for the business.
                </p>
            </div>

        @endif
    </section>

</main>

<footer class="footer">
    © {{ date('Y') }} MechanicFinder — Emergency Roadside Assistance in Sri Lanka
</footer>

</body>
</html>
