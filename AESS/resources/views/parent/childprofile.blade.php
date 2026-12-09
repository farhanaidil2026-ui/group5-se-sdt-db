
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Child Profile | AESS</title>

    <link rel="stylesheet" href="{{ asset('assets/childprofile.css') }}">
</head>

<body class="child-profile-page">

    <!-- TOP HEADER -->
    <header class="cp-header">

        <div class="cp-brand">
            AUTISM EARLY SCREENING<br>
            SUPPORT SYSTEM
        </div>

        <div class="cp-header-right">
            <span>Parent mode</span>
            <a href="{{ url('/parent/home') }}">Switch mode</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Log out">↪</button>
            </form>
        </div>

    </header>

    <div class="cp-layout">

        <!-- SIDEBAR -->
        <aside class="cp-sidebar">

            <p class="cp-sidebar-title">YOUR WORKSPACE</p>

            <a href="{{ url('/parent/home') }}" class="cp-nav-link">
                <span>⌂</span> Home
            </a>

            <a href="{{ url('/parent/child-profile') }}" class="cp-nav-link active">
                <span>♙</span> Child Profile
            </a>

            <a href="{{ url('/parent/dashboard') }}" class="cp-nav-link">
                <span>▤</span> Parent Dashboard
            </a>

            <a href="{{ route('aac.hub', ['childID' => $child->childID ?? 1]) }}" class="cp-nav-link">
    <span>💬</span> Communication Board
</a>


            <div class="cp-sidebar-bottom">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="cp-main">

            <div class="cp-breadcrumb">
                Home / Child Profile
            </div>

            <h1 class="cp-page-title">
                Let's build your child's profile!
            </h1>

            @if ($errors->any())
                <div class="cp-message cp-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('parent.child-profile.store') }}"
                enctype="multipart/form-data"
                class="cp-form"
            >
                @csrf

                <!-- PHOTO + CHILD INFORMATION -->
                <section class="cp-information-card">

                    <div class="cp-photo-column">

                        <label for="photo" class="cp-photo-upload">

                            <img
                                id="photo-preview"
                                src=""
                                alt="Child photo preview"
                                style="display:none;"
                            >

                            <span id="photo-placeholder">
                                <span class="cp-camera">▣</span>
                                <strong>＋ Add a photo</strong>
                            </span>

                            <input
                                type="file"
                                id="photo"
                                name="photo"
                                accept="image/jpeg,image/png,image/webp"
                            >

                        </label>

                        <p class="cp-photo-hint">
                            Used to customize the Communication Board buttons.
                        </p>

                    </div>

                    <div class="cp-child-details">

                        <h2>About your child</h2>

                        <div class="cp-fields-grid">

                            <div class="cp-field">

                                <label for="child_name">
                                    What's their name?
                                </label>

                                <input
                                    type="text"
                                    id="child_name"
                                    name="child_name"
                                    placeholder="e.g. Aisyah"
                                    value="{{ old('child_name', $child_name) }}"
                                    required
                                >

                            </div>

                            <div class="cp-field">

                                <label for="birthday">
                                    When is their birthday?
                                </label>

                                <input
                                    type="date"
                                    id="birthday"
                                    name="birthday"
                                    value="{{ old('birthday', $birthday) }}"
                                    max="{{ date('Y-m-d') }}"
                                    required
                                >

                            </div>

                            <div class="cp-field">

                                <label for="age">Age</label>

                                <input
                                    type="text"
                                    id="age"
                                    value="Automatically calculated"
                                    readonly
                                >

                            </div>

                            <div class="cp-field">

                                <label for="mykad">MyKad</label>

                                <input
                                    type="text"
                                    id="mykad"
                                    name="mykad"
                                    placeholder="e.g. 000000000000"
                                    value="{{ old('mykad', $mykad) }}"
                                >

                            </div>

                        </div>

                    </div>

                </section>

                <!-- FAVOURITE ITEM -->
                <section class="cp-option-card">

                    <h2>What do they love? <span>*</span></h2>

                    <p class="cp-option-hint">
                        Choose only one
                    </p>

                    <div class="cp-choice-group">

                        @php
                            $favourites = [
                                'Apple' => '🍎',
                                'Puzzle' => '🧩',
                                'Pets' => '🐾',
                                'Cars' => '🚗'
                            ];
                        @endphp

                        @foreach ($favourites as $item => $emoji)

                            <label class="cp-choice">

                                <input
                                    type="radio"
                                    name="favourite_item"
                                    value="{{ $item }}"
                                    {{ old('favourite_item', $favourite_item) === $item ? 'checked' : '' }}
                                    required
                                >

                                <span>
                                    {{ $emoji }} {{ $item }}
                                </span>

                            </label>

                        @endforeach

                    </div>

                    <p class="cp-small-note">
                        * Used to customize the Communication Board buttons.
                    </p>

                </section>

                <!-- COMMUNICATION LEVEL -->
                <section class="cp-option-card">

                    <h2>Communication level <span>*</span></h2>

                    <p class="cp-option-hint">
                        Choose only one
                    </p>

                    <div class="cp-choice-group cp-communication-group">

                        @php
                            $levels = [
                                'Non-verbal',
                                'Single Words',
                                'Short Phrases'
                            ];
                        @endphp

                        @foreach ($levels as $level)

                            <label class="cp-choice">

                                <input
                                    type="radio"
                                    name="communication_level"
                                    value="{{ $level }}"
                                    {{ old('communication_level', $communication_level) === $level ? 'checked' : '' }}
                                    required
                                >

                                <span>{{ $level }}</span>

                            </label>

                        @endforeach

                    </div>

                </section>

                <!-- ACTION BUTTONS -->
                <div class="cp-actions">

                    <button
                        type="reset"
                        class="cp-save-button"
                        onclick="resetPhotoPreview()"
                    >
                        Clear
                    </button>

                    <button
                        type="submit"
                        class="cp-start-button"
                    >
                        Save Profile
                    </button>

                </div>

            </form>

        </main>

    </div>

    <script>

        // Preview uploaded photo
        const photoInput = document.getElementById("photo");
        const photoPreview = document.getElementById("photo-preview");
        const photoPlaceholder = document.getElementById("photo-placeholder");

        photoInput.addEventListener("change", function () {

            const file = this.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function (event) {
                    photoPreview.src = event.target.result;
                    photoPreview.style.display = "block";
                    photoPlaceholder.style.display = "none";
                };

                reader.readAsDataURL(file);
            }
        });

        function resetPhotoPreview() {
            photoPreview.src = "";
            photoPreview.style.display = "none";
            photoPlaceholder.style.display = "flex";
        }

        // Automatically calculate age from birthday
        const birthdayInput = document.getElementById("birthday");
        const ageInput = document.getElementById("age");

        function calculateAge() {

            if (!birthdayInput.value) {
                ageInput.value = "Automatically calculated";
                return;
            }

            const birthDate = new Date(birthdayInput.value + "T00:00:00");
            const today = new Date();

            let age = today.getFullYear() - birthDate.getFullYear();

            const monthDifference = today.getMonth() - birthDate.getMonth();

            if (
                monthDifference < 0 ||
                (
                    monthDifference === 0 &&
                    today.getDate() < birthDate.getDate()
                )
            ) {
                age--;
            }

            ageInput.value = age + " years old";
        }

        birthdayInput.addEventListener("change", calculateAge);

        calculateAge();

    </script>

</body>
</html>
