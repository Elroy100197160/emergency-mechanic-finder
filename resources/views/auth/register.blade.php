<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | MechanicFinder Sri Lanka</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #F1F5F9;
            color: #102A43;
            min-height: 100vh;
        }

        nav {
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
        }

        .logo {
            color: #102A43;
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
        }

        nav a:last-child {
            color: #2563EB;
            text-decoration: none;
            font-weight: 600;
        }

        .container {
            max-width: 1050px;
            margin: 55px auto;
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(20, 50, 90, .09);
        }

        .intro {
            background: linear-gradient(145deg, #102A43, #2563EB);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .intro .icon { font-size: 55px; margin-bottom: 25px; }
        .intro h1 { font-size: 32px; line-height: 1.3; margin-bottom: 18px; }
        .intro p { color: #E2E8F0; line-height: 1.8; }

        .intro ul { list-style: none; margin-top: 30px; }
        .intro li { margin: 16px 0; color: #F8FAFC; }

        .form-area { padding: 45px 40px; }
        .form-area h2 { font-size: 27px; margin-bottom: 10px; }
        .subtitle { color: #475569; margin-bottom: 28px; font-size: 14px; }

        label { display: block; font-size: 14px; font-weight: 600; margin: 18px 0 8px; }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #CBD5E1;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
        }

        input:focus { border-color: #2563EB; box-shadow: 0 0 0 3px #2563EB1a; }

        .error { color: #B91C1C; font-size: 13px; margin-top: 6px; }
        .alert { background: #FEF2F2; color: #B91C1C; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #2563EB;
            color: white;
            font-size: 15px;
            font-weight: 700;
            margin-top: 25px;
            cursor: pointer;
        }

        button:hover { background: #1D4ED8; }

        .login { text-align: center; margin-top: 22px; font-size: 14px; color: #475569; }
        .login a { color: #2563EB; font-weight: 700; text-decoration: none; }

        footer { text-align: center; color: #64748B; padding: 20px; font-size: 13px; }

        @media(max-width: 750px) {
            .container { grid-template-columns: 1fr; margin: 20px; padding: 0; }
            .intro { padding: 35px 28px; }
            .form-area { padding: 35px 28px; }
        }
    </style>
</head>
<body>

<nav>
    <a class="logo" href="/">🚗 MechanicFinder</a>
    <a href="/">Home</a>
</nav>

<main class="container">
    <section class="intro">
        <div class="icon">🚗</div>
        <h1>Find the Right Mechanic When You Need One</h1>
        <p>Create your customer account and explore intelligent roadside assistance services across Sri Lanka.</p>
        <ul>
            <li>✓ Discover nearby mechanics</li>
            <li>✓ Find services for your vehicle</li>
            <li>✓ Explore intelligent recommendations</li>
        </ul>
    </section>

    <section class="form-area">
        <h2>Create Your Account</h2>
        <p class="subtitle">Register to get started with MechanicFinder Sri Lanka.</p>

        @if ($errors->any())
            <div class="alert">
                Please correct the errors below.
            </div>
        @endif

        <form method="POST" action="/register">
            @csrf

            <label for="name">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required autocomplete="name">
            @error('name') <p class="error">{{ $message }}</p> @enderror

            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email address" required autocomplete="email">
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Create a password" required autocomplete="new-password">
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Re-enter your password" required autocomplete="new-password">

            <button type="submit">Create Account →</button>
        </form>

        <p class="login">Already have an account? <a href="/login">Sign in</a></p>
    </section>
</main>

<footer>© 2026 MechanicFinder Sri Lanka. All rights reserved.</footer>

</body>
</html>
