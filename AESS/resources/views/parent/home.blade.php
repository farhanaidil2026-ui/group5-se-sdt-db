
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home - AESS</title>

    <link rel="stylesheet" href="{{ asset('assets/home.css') }}">
</head>

<body class="home-page">

    <!-- HEADER -->
    <header class="home-header">

        <div class="home-brand">
            AUTISM EARLY SCREENING<br>
            SUPPORT SYSTEM
        </div>

        <div class="header-mode">
            <span>Parent Mode</span>
            <a href="{{ url($parentModeLink) }}">Switch Mode</a>
        </div>

    </header>

    <div class="home-layout">

        <!-- SIDEBAR -->
        <aside class="home-sidebar">

            <p class="sidebar-heading">YOUR WORKSPACE</p>

            <nav class="sidebar-menu">

                <a href="{{ url('/parent/home') }}" class="active">
                    <span>⌂</span> Home
                </a>

                <a href="{{ url('/parent/child-profile') }}">
                    <span>♙</span> Child Profile
                </a>

                <a href="{{ url($parentModeLink) }}">
                    <span>▤</span> Parent Dashboard
                </a>

            </nav>

            <div class="sidebar-extra">

                <a href="{{ url($parentModeLink) }}">Parent Mode</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="home-logout-button">
                        Log Out
                    </button>
                </form>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="home-main">

            <div class="breadcrumb">
                Home&nbsp; / &nbsp;Choose Mode
            </div>

            <h1 class="page-title">Choose Mode</h1>

            <!-- MODE NAVIGATION -->
            <div class="mode-bar">

                <a href="{{ url('/parent/home') }}" class="mode-home active-mode">
                    HOME
                </a>

                <a href="#" class="mode-button">
                    CHILD MODE
                </a>

                <a href="{{ url($parentModeLink) }}" class="mode-button">
                    PARENT MODE
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="mode-logout">
                        LOG OUT
                    </button>
                </form>

            </div>

            <!-- WELCOME SECTION -->
            <section class="welcome-section">

                <h2>Hello, {{ $userName }}!</h2>

                <p>Let's help your child grow and thrive.</p>

            </section>

            <!-- CHILD PROFILE -->
            <section class="child-card">

                @if ($child)

                    @if (!empty($child->photo))

                        <img
                            src="{{ asset($child->photo) }}"
                            alt="Child photo"
                            class="child-avatar"
                        >

                    @else

                        <div class="child-avatar placeholder-avatar">
                            👧
                        </div>

                    @endif

                    <div class="child-information">

                        <span>Child</span>

                        <h3>{{ $child->child_name }}</h3>

                        <a href="{{ url('/parent/child-profile') }}">
                            Edit Profile
                        </a>

                    </div>

                @else

                    <div class="child-avatar placeholder-avatar">
                        👧
                    </div>

                    <div class="child-information">

                        <span>Child Profile</span>

                        <h3>No profile added yet</h3>

                        <a href="{{ url('/parent/child-profile') }}">
                            Create Profile
                        </a>

                    </div>

                @endif

            </section>

            <!-- QUICK ACCESS -->
            <section class="quick-section">

                <h3>Quick Access</h3>

                <div class="quick-grid">

                    <a href="#" class="quick-card mchat-card">

                        <div class="quick-icon">▤</div>

                        <div>
                            <h4>M-CHAT-R™</h4>
                            <p>Start or continue M-CHAT screening</p>
                        </div>

                    </a>

                    <a href="#" class="quick-card customization-card">

                        <div class="quick-icon">☷</div>

                        <div>
                            <h4>Customization</h4>
                            <p>Customize your child's experience</p>
                        </div>

                    </a>

                </div>

            </section>

        </main>

    </div>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="mobile-bottom-nav">

        <a href="{{ url('/parent/home') }}" class="bottom-link active-bottom">

            <span>⌂</span>
            <small>Home</small>

        </a>

        <a href="{{ url('/parent/child-profile') }}" class="bottom-link">

            <span>♙</span>
            <small>Child Profile</small>

        </a>

        <a href="{{ url($parentModeLink) }}" class="bottom-link">

            <span>▤</span>
            <small>Parent</small>

        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bottom-link">
                <span>↪</span>
                <small>Log Out</small>
            </button>
        </form>

    </nav>

</body>
</html>
