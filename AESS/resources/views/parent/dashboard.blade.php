
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Parent Dashboard | AESS</title>

    <link rel="stylesheet" href="{{ asset('assets/parentdashboard.css') }}">

    <style>
        .db-header-right {
            position: relative;
        }

        .db-notification,
        .db-mobile-notification {
            border: none;
            background: transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .db-notification svg,
        .db-mobile-notification svg {
            width: 21px;
            height: 21px;
            stroke: #333;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .notification-panel,
        .mobile-notification-panel {
            display: none;
            position: absolute;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.13);
            padding: 18px;
            z-index: 1000;
        }

        .notification-panel {
            top: 42px;
            right: 0;
            width: 300px;
        }

        .mobile-notification-panel {
            top: 55px;
            right: 12px;
            width: min(300px, calc(100vw - 24px));
        }

        .notification-panel.show,
        .mobile-notification-panel.show {
            display: block;
        }

        .notification-panel h3,
        .mobile-notification-panel h3 {
            font-size: 16px;
            margin: 0 0 12px;
        }

        .notification-empty {
            font-size: 13px;
            color: #888;
            padding: 15px 0;
            line-height: 1.5;
        }

        .notification-close {
            display: block;
            margin-top: 10px;
            border: none;
            background: #f0eafb;
            color: #7562a7;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
        }

        .db-mobile-header {
            position: relative;
        }

        .db-child-info {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            font-size: 13px;
            color: #777;
        }

        .db-child-info strong {
            color: #333;
        }

        .db-child-photo,
        .db-child-placeholder {
            width: 38px;
            height: 38px;
            border-radius: 50%;
        }

        .db-child-photo {
            object-fit: cover;
        }

        .db-child-placeholder {
            background: #f0eafb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .db-sidebar-bottom a,
        .db-sidebar-nav a {
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>

<body class="dashboard-page">

    <!-- DESKTOP HEADER -->
    <header class="db-header">

        <div class="db-brand">
            <span>AUTISM EARLY SCREENING</span>
            <span>SUPPORT SYSTEM</span>
        </div>

        <div class="db-header-right">

            <span>Parent mode</span>

            <a href="{{ url('/parent/home') }}" class="db-switch">
                Switch mode
            </a>

            <button
                class="db-notification"
                type="button"
                id="notificationButton"
                aria-label="Notifications"
                aria-expanded="false"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M10 21h4"/>
                </svg>
            </button>

            <div class="notification-panel" id="notificationPanel">

                <h3>Notifications</h3>

                <p class="notification-empty">
                    You don't have any new notifications.
                </p>

                <button
                    type="button"
                    class="notification-close"
                    id="closeNotification"
                >
                    Close
                </button>

            </div>

        </div>

    </header>

    <!-- MOBILE TOP BAR -->
    <header class="db-mobile-header">

        <button
            type="button"
            class="db-menu-button"
            id="menuButton"
            aria-label="Open navigation menu"
            aria-expanded="false"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <span class="db-mobile-mode">Parent Mode</span>

        <button
            class="db-mobile-notification"
            type="button"
            id="mobileNotificationButton"
            aria-label="Notifications"
            aria-expanded="false"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>
        </button>

        <div class="mobile-notification-panel" id="mobileNotificationPanel">

            <h3>Notifications</h3>

            <p class="notification-empty">
                You don't have any new notifications.
            </p>

            <button
                type="button"
                class="notification-close"
                id="closeMobileNotification"
            >
                Close
            </button>

        </div>

    </header>

    <div class="db-layout">

        <!-- SIDEBAR -->
        <aside class="db-sidebar" id="sidebar">

            <p class="db-sidebar-title">YOUR WORKSPACE</p>

            <nav class="db-sidebar-nav">

                <a href="{{ url('/parent/home') }}" class="db-nav-link">
                    <span class="db-nav-icon">⌂</span>
                    <span>Home</span>
                </a>

                <a href="{{ url('/parent/child-profile') }}" class="db-nav-link">
                    <span class="db-nav-icon">♙</span>
                    <span>Child Profile</span>
                </a>

                <a href="{{ url('/parent/profile') }}" class="db-nav-link">
                    <span class="db-nav-icon">♧</span>
                    <span>BPPOKU Profile</span>
                </a>

                <a href="{{ url('/parent/dashboard') }}" class="db-nav-link active">
                    <span class="db-nav-icon">▤</span>
                    <span>Parent Dashboard</span>
                </a>

            </nav>

            <div class="db-sidebar-bottom">

                <a href="{{ url('/parent/home') }}">
                    Home / Switch Mode
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="db-logout-button">
                        Log out
                    </button>
                </form>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="db-main">

            <div class="db-breadcrumb">
                Home <span>/</span> Parent Mode
            </div>

            <!-- WELCOME -->
            <section class="db-welcome">

                <h1>
                    Hello, {{ $userName }}!
                    <span class="db-wave">👋</span>
                </h1>

                <p>Let's help your child grow and thrive.</p>

                @if ($child)

                    <div class="db-child-info">

                        @if (!empty($child->photo))

                            <img
                                src="{{ asset($child->photo) }}"
                                alt="Child photo"
                                class="db-child-photo"
                            >

                        @else

                            <div class="db-child-placeholder">👧</div>

                        @endif

                        <span>
                            Child:
                            <strong>{{ $child->child_name }}</strong>
                        </span>

                        <a href="{{ url('/parent/child-profile') }}">
                            Edit Profile
                        </a>

                    </div>

                @else

                    <div class="db-child-info">
                        <span>No child profile added yet.</span>
                        <a href="{{ url('/parent/child-profile') }}">
                            Create Profile
                        </a>
                    </div>

                @endif

            </section>

            <!-- QUICK ACCESS CARDS -->
            <section class="db-card-grid">

                <!-- M-CHAT-R -->
                <a href="#" class="db-card">

                    <div class="db-card-icon db-icon-screening">

                        <svg viewBox="0 0 48 48" aria-hidden="true">
                            <rect x="10" y="5" width="25" height="37" rx="2"/>
                            <path d="M16 12h13M16 18h13M16 24h13M16 30h13M16 36h8"/>
                            <path d="M6 12h2M6 18h2M6 24h2M6 30h2M6 36h2"/>
                        </svg>

                    </div>

                    <div class="db-card-content">

                        <h2>M-CHAT-R™</h2>

                        <p>
                            Start or continue<br>
                            M-Chat screening
                        </p>

                    </div>

                    <span class="db-card-arrow">→</span>

                </a>

                <!-- CUSTOMIZATION -->
                <a href="#" class="db-card">

                    <div class="db-card-icon">

                        <svg viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M7 13h34M7 24h34M7 35h34"/>
                            <circle cx="18" cy="13" r="4"/>
                            <circle cx="31" cy="24" r="4"/>
                            <circle cx="15" cy="35" r="4"/>
                        </svg>

                    </div>

                    <div class="db-card-content">

                        <h2>Customization</h2>

                    </div>

                    <span class="db-card-arrow">→</span>

                </a>

                <!-- PARENT VOICE -->
                <a href="{{ url('/parent/record-voice') }}" class="db-card">

                    <div class="db-card-icon">

                        <svg viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M7 19h8l12-9v28l-12-9H7z"/>
                            <path d="M34 19l7 10M41 19l-7 10"/>
                        </svg>

                    </div>

                    <div class="db-card-content">

                        <h2>Parent voice</h2>

                        <p>Record voice</p>

                    </div>

                    <span class="db-card-arrow">→</span>

                </a>

                <!-- CHILDREN PROFILE -->
                <a href="{{ url('/parent/child-profile') }}" class="db-card">

                    <div class="db-card-icon">

                        <svg viewBox="0 0 48 48" aria-hidden="true">
                            <circle cx="24" cy="14" r="8"/>
                            <path d="M9 42v-5c0-8 6-13 15-13s15 5 15 13v5"/>
                        </svg>

                    </div>

                    <div class="db-card-content">

                        <h2>Children Profile</h2>

                        <p>
                            {{ $child ? 'Edit profile' : 'Create profile' }}
                        </p>

                    </div>

                    <span class="db-card-arrow">→</span>

                </a>

            </section>

            <!-- BPPOKU PROFILE SHORTCUT -->
            <section class="db-profile-shortcut"
                style="
                    margin-top: 25px;
                    background: white;
                    padding: 20px;
                    border-radius: 13px;
                "
            >

                <h2 style="font-size:17px; margin-top:0;">
                    Parent / Guardian Information
                </h2>

                <p style="font-size:14px; color:#777;">
                    Manage your BPPOKU profile and personal information.
                </p>

                <a
                    href="{{ url('/parent/profile') }}"
                    style="
                        display:inline-block;
                        margin-top:8px;
                        color:#7562a7;
                        text-decoration:none;
                        font-size:14px;
                        font-weight:bold;
                    "
                >
                    {{ $hasParentProfile ? 'View / Edit BPPOKU Profile' : 'Complete BPPOKU Profile' }}
                    →
                </a>

            </section>

        </main>

    </div>

    <script>
        // Mobile sidebar
        const menuButton = document.getElementById("menuButton");
        const sidebar = document.getElementById("sidebar");

        if (menuButton && sidebar) {
            menuButton.addEventListener("click", function () {

                sidebar.classList.toggle("show");

                const isOpen = sidebar.classList.contains("show");

                menuButton.setAttribute("aria-expanded", isOpen);
            });
        }

        // Desktop notification
        const notificationButton =
            document.getElementById("notificationButton");

        const notificationPanel =
            document.getElementById("notificationPanel");

        const closeNotification =
            document.getElementById("closeNotification");

        if (notificationButton && notificationPanel) {

            notificationButton.addEventListener("click", function (event) {

                event.stopPropagation();

                notificationPanel.classList.toggle("show");

                notificationButton.setAttribute(
                    "aria-expanded",
                    notificationPanel.classList.contains("show")
                );
            });
        }

        if (closeNotification && notificationPanel) {

            closeNotification.addEventListener("click", function () {

                notificationPanel.classList.remove("show");

                notificationButton.setAttribute("aria-expanded", "false");
            });
        }

        // Mobile notification
        const mobileNotificationButton =
            document.getElementById("mobileNotificationButton");

        const mobileNotificationPanel =
            document.getElementById("mobileNotificationPanel");

        const closeMobileNotification =
            document.getElementById("closeMobileNotification");

        if (mobileNotificationButton && mobileNotificationPanel) {

            mobileNotificationButton.addEventListener("click", function (event) {

                event.stopPropagation();

                mobileNotificationPanel.classList.toggle("show");

                mobileNotificationButton.setAttribute(
                    "aria-expanded",
                    mobileNotificationPanel.classList.contains("show")
                );
            });
        }

        if (closeMobileNotification && mobileNotificationPanel) {

            closeMobileNotification.addEventListener("click", function () {

                mobileNotificationPanel.classList.remove("show");

                mobileNotificationButton.setAttribute("aria-expanded", "false");
            });
        }

        // Close notification when clicking outside
        document.addEventListener("click", function (event) {

            if (
                notificationPanel &&
                notificationButton &&
                !notificationPanel.contains(event.target) &&
                !notificationButton.contains(event.target)
            ) {
                notificationPanel.classList.remove("show");
                notificationButton.setAttribute("aria-expanded", "false");
            }

            if (
                mobileNotificationPanel &&
                mobileNotificationButton &&
                !mobileNotificationPanel.contains(event.target) &&
                !mobileNotificationButton.contains(event.target)
            ) {
                mobileNotificationPanel.classList.remove("show");
                mobileNotificationButton.setAttribute("aria-expanded", "false");
            }

        });
    </script>

</body>
</html>
