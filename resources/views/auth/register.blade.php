<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Register | {{ config('app.name', 'Laravel') }}</title>

        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body {
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", sans-serif;
                background: #fdfdfc;
                color: #1b1b18;
                line-height: 1.5;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            a { color: #f53003; text-decoration: none; }
            a:hover { text-decoration: underline; }

            .panel {
                width: 100%;
                max-width: 420px;
                padding: 2rem;
                background: #ffffff;
                border: 1px solid #e3e3e0;
                border-radius: 1.5rem;
            }
            .panel h2 {
                font-size: 1.75rem;
                font-weight: 800;
                text-align: center;
                margin-bottom: 0.25rem;
                letter-spacing: -0.02em;
            }
            .panel .subtitle {
                text-align: center;
                color: #706f6c;
                font-size: 0.95rem;
                margin-bottom: 2rem;
            }

            .errors {
                margin-bottom: 1.5rem;
                padding: 1rem;
                border-radius: 0.75rem;
                background: #fef3f2;
                color: #991b1b;
                border: 1px solid #fecaca;
            }
            .errors ul { list-style: disc inside; font-size: 0.9rem; margin-top: 0.5rem; }

            .field { margin-bottom: 1.25rem; }
            .field label {
                display: block;
                font-size: 0.875rem;
                font-weight: 600;
                margin-bottom: 0.4rem;
            }
            .field input {
                width: 100%;
                padding: 0.75rem 1rem;
                border: 1px solid #e3e3e0;
                border-radius: 0.75rem;
                background: #fdfdfc;
                color: #1b1b18;
                font-size: 1rem;
                font-family: inherit;
            }
            .field input:focus { outline: none; border-color: #f53003; box-shadow: 0 0 0 3px color-mix(in srgb, #f53003 50%, transparent); }
            .field input::placeholder { color: color-mix(in srgb, #1b1b18 40%, transparent); }

            .btn {
                width: 100%;
                padding: 0.875rem;
                border-radius: 0.75rem;
                background: #1b1b18;
                color: #fff;
                font-weight: 700;
                font-size: 1rem;
                border: none;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
            }
            .btn:hover { opacity: 0.9; }

            .footer-text {
                text-align: center;
                font-size: 0.9rem;
                color: #706f6c;
                margin-top: 1.5rem;
            }
        </style>
    </head>
    <body>
        <div class="panel">
            <h2>Register</h2>
            <p class="subtitle">Create your account to get started.</p>

            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <label>Name</label>
                    <input type="text" name="name" required placeholder="John Doe" value="{{ old('name') }}">
                </div>

                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" required placeholder="you@university.edu" value="{{ old('email') }}">
                </div>

                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>

                <div class="field">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••">
                </div>

                <button type="submit" class="btn">Register</button>
            </form>

            <p class="footer-text">
                Already have an account?
                <a href="{{ route('login') }}">Login</a>
            </p>
        </div>
    </body>
</html>
