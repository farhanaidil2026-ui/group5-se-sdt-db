
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | AESS</title>

    <link rel="stylesheet" href="{{ asset('assets/forgot.css') }}">
</head>

<body class="forgot-page">

    <div class="forgot-container">

        <!-- Header -->
        <header class="forgot-header">

            <div class="forgot-brand">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </div>

        </header>

        <!-- Main Content -->
        <main class="forgot-main">

            <!-- Left Information -->
            <section class="forgot-info">

                <h1>🔑 Reset Password</h1>

                <p>
                    Enter your registered email and we'll send you an email to
                    reset your password.
                </p>

            </section>

            <!-- Right Form -->
            <section class="forgot-form-section">

                <form
                    method="POST"
                    action="{{ route('password.email') }}"
                    class="forgot-form"
                >

                    @csrf

                    <!-- Error Message -->
                    @if ($errors->any())
                        <div class="forgot-error">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Success Message -->
                    @if (session('success'))
                        <div class="forgot-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Email Input -->
                    <div class="forgot-input-group">

                        <span class="forgot-email-icon">

                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="14" rx="1"></rect>
                                <path d="M3 7l9 7 9-7"></path>
                            </svg>

                        </span>

                        <input
                            type="email"
                            name="email"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            required
                        >

                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="forgot-submit">
                        Send Reset Link
                    </button>

                </form>

            </section>

            <!-- Back Link -->
            <a href="{{ route('login') }}" class="forgot-back">
                ← Back to Sign In
            </a>

        </main>

    </div>

</body>
</html>
