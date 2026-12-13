<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $user->name ?: 'Cookster Profile' }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta property="og:title" content="{{ $user->name ?: 'Cookster Profile' }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:type" content="profile">
    @if (!empty($user->image_url))
        <meta property="og:image" content="{{ $user->image_url }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --ck-espresso: #3f2317; --ck-gold: #c9a227; --ck-ink: #1a120d; }
        body { font-family: 'Manrope', sans-serif; margin: 0; background: radial-gradient(circle at 20% 0%, #4a2c1d 0%, var(--ck-ink) 60%); color: #fff; min-height: 100vh; }
        .wrap { max-width: 640px; margin: 0 auto; padding: 32px 20px; }
        .brand { text-align: center; margin-bottom: 20px; font-family: 'Fraunces', serif; color: var(--ck-gold); letter-spacing: .05em; }
        .card { background: rgba(255,255,255,.06); border: 1px solid rgba(201,162,39,.35); border-radius: 20px; padding: 28px 22px; text-align: center; backdrop-filter: blur(8px); }
        .avatar { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; background: #2a1810; margin: 0 auto 16px; display: block; border: 3px solid var(--ck-gold); }
        .name { margin: 0 0 8px; font-family: 'Fraunces', serif; font-size: 1.75rem; }
        .handle { color: rgba(255,255,255,.7); margin-bottom: 16px; }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; margin-top: 20px; }
        .btn { display: inline-block; padding: 12px 16px; border-radius: 999px; text-decoration: none; font-weight: 700; font-size: .92rem; }
        .btn-primary { background: linear-gradient(135deg, var(--ck-gold), #e8c55a); color: var(--ck-espresso); }
        .btn-secondary { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.35); }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="brand">Cookster</div>
        <div class="card">
            @if (!empty($user->image_url))
                <img class="avatar" src="{{ $user->image_url }}" alt="{{ $user->name }}">
            @endif

            <h1 class="name">{{ $user->name ?: 'Cookster User' }}</h1>
            @if (!empty($user->user_name))
                <div class="handle">@{{ $user->user_name }}</div>
            @endif

            <p>{{ $metaDescription }}</p>

            <div class="actions">
                <a class="btn btn-primary" href="{{ $appSchemeUrl }}">Open In App</a>
                <a class="btn btn-secondary" href="{{ $androidStoreUrl }}">Google Play</a>
                <a class="btn btn-secondary" href="{{ $iosAppStoreUrl }}">App Store</a>
                <a class="btn btn-secondary" href="{{ route('home') }}">Cookster Home</a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var ua = navigator.userAgent || '';
            var isAndroid = /Android/i.test(ua);
            var isIOS = /iPhone|iPad|iPod/i.test(ua);
            var fallbackUrl = isAndroid ? @json($androidStoreUrl) : (isIOS ? @json($iosAppStoreUrl) : null);

            if (!isAndroid && !isIOS) {
                return;
            }

            window.location.href = @json($appSchemeUrl);

            if (fallbackUrl) {
                setTimeout(function () {
                    window.location.href = fallbackUrl;
                }, 1500);
            }
        })();
    </script>
</body>
</html>