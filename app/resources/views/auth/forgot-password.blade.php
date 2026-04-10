<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .card {
            width: min(100%, 420px);
            background: #ffffff;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 1.75rem;
        }

        p {
            line-height: 1.6;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        button {
            width: 100%;
            border: 0;
            border-radius: 10px;
            padding: 12px 14px;
            background: #0f766e;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
        }

        .status {
            background: #ecfdf5;
            color: #166534;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .error {
            color: #b91c1c;
            margin-top: -8px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Forgot your password?</h1>
        <p>Enter your email address and we will send you a password reset link. The link expires after {{ config('auth.passwords.'.config('auth.defaults.passwords').'.expire') }} minutes and can only be used once.</p>

        @if (session('status'))
            <div class="status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <label for="email">Email address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
            >

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Email password reset link</button>
        </form>
    </main>
</body>
</html>
