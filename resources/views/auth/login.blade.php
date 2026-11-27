
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | MechanicFinder</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            background: #FFFFFF;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(16,42,67,0.10);
        }

        .logo {
            text-align: center;
            font-size: 25px;
            font-weight: bold;
            color: #102A43;
            margin-bottom: 25px;
        }

        h1 {
            text-align: center;
            color: #102A43;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 28px;
            line-height: 1.5;
        }

        label {
            display: block;
            font-weight: bold;
            color: #334155;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            color: #475569;
            font-size: 14px;
        }

        .remember input {
            width: auto;
            margin: 0;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-button:hover {
            background: #1d4ed8;
        }

        .links {
            text-align: center;
            margin-top: 22px;
            line-height: 2;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .error {
            color: #B91C1C;
            font-size: 13px;
            margin-top: -14px;
            margin-bottom: 15px;
        }

        .message {
            background: #DCFCE7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="logo">🚗 MechanicFinder</div>

    <h1>Welcome Back</h1>

    <p class="subtitle">
        Login to your account and find trusted roadside assistance.
    </p>

    @if (session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="message" style="background:#fee2e2;color:#991b1b;">
            Please check your login details and try again.
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf

        <label for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Enter your email address"
            required
            autofocus
        >
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
        >
        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <div class="remember">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Remember me</label>
        </div>

        <button type="submit" class="login-button">Login</button>
    </form>

    <div class="links">
        <p>Don't have an account?
            <a href="{{ url('/register') }}">Create an Account</a>
        </p>

        <p><a href="{{ url('/') }}">← Back to Homepage</a></p>
    </div>

</div>

</body>
</html>
