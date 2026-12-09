<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AAC Communication Board - Dual-Core Hub</title>
    <link rel="stylesheet" href="{{ asset('assets/communication.css') }}">
</head>
<body class="aac-body">
    <div class="aac-container">
        <div class="aac-topbar">
            <a href="{{ url('/parent/dashboard') }}" class="btn-back" aria-label="Back to Parent Portal">
                ← Parent Mode
            </a>
            <span style="font-weight: 700; color: #4E4C48;">
                {{ $childName }}
            </span>
        </div>

        @if($error)
            <div style="background:#FEE2E2; color:#7F1D1D; padding:16px; border-radius:12px; margin-bottom:20px; font-weight:700;">
                {{ $error }}
            </div>
        @endif

        @php
            $mascots = [
                'apple' => '🍎',
                'car' => '🚗',
                'star' => '⭐',
                'cat' => '🐱',
                'ball' => '⚽',
            ];
            $key = strtolower(trim($favouriteItem));
            $mascotEmoji = $mascots[$key] ?? '🍎';
        @endphp

        <div class="mascot-stage" role="img" aria-label="Mascot {{ $favouriteItem }}">
            <span class="mascot-emoji">{{ $mascotEmoji }}</span>
            <div class="mascot-plate"></div>
        </div>

        <div class="hub-buttons">
            <a href="{{ route('aac.submenu', ['category' => 'feel', 'child_id' => $childID]) }}" class="hub-btn">
                I FEEL...
            </a>
            <a href="{{ route('aac.submenu', ['category' => 'want', 'child_id' => $childID]) }}" class="hub-btn">
                I WANT...
            </a>
        </div>
    </div>
</body>
</html>
