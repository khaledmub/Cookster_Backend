<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $video->title ?: 'Cookster Video' }}</title>
    <meta name="description" content="{{ $video->description ?: 'Open this Cookster video in the app.' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --ck-espresso: #3f2317; --ck-gold: #c9a227; --ck-cream: #faf6f0; --ck-ink: #1a120d; }
        * { box-sizing: border-box; }
        body { font-family: 'Manrope', sans-serif; margin: 0; background: radial-gradient(circle at top, #4a2c1d 0%, var(--ck-ink) 55%); color: #fff; min-height: 100vh; }
        .wrap { max-width: 720px; margin: 0 auto; padding: 32px 20px; }
        .brand { text-align: center; margin-bottom: 20px; font-family: 'Fraunces', serif; letter-spacing: .06em; color: var(--ck-gold); }
        .card { background: rgba(255,255,255,.06); border: 1px solid rgba(201,162,39,.35); border-radius: 20px; padding: 24px; backdrop-filter: blur(8px); }
        .thumb { width: 100%; border-radius: 14px; background: #2a1810; object-fit: cover; max-height: 380px; }
        .title { margin: 18px 0 8px; font-family: 'Fraunces', serif; font-size: 1.75rem; line-height: 1.2; }
        .meta { color: rgba(255,255,255,.7); margin-bottom: 12px; font-size: .95rem; }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 22px; }
        .btn { display: inline-block; padding: 12px 18px; border-radius: 999px; text-decoration: none; font-weight: 700; font-size: .92rem; }
        .btn-primary { background: linear-gradient(135deg, var(--ck-gold), #e8c55a); color: var(--ck-espresso); }
        .btn-secondary { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.35); }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="brand">Cookster</div>
        <div class="card">
            @if (!empty($video->image_url))
                <img class="thumb" src="{{ $video->image_url }}" alt="{{ $video->title }}">
            @endif

            <h1 class="title">{{ $video->title ?: 'Cookster Video' }}</h1>
            @if (!empty($video->user_name))
                <div class="meta">By {{ $video->user_name }}</div>
            @endif
            @if (!empty($video->description))
                <p>{{ $video->description }}</p>
            @endif

            <div class="actions">
                <a class="btn btn-primary" href="{{ $appSchemeUrl }}">Open In App</a>
                <a class="btn btn-secondary" href="{{ $androidStoreUrl }}">Google Play</a>
                <a class="btn btn-secondary" href="{{ $iosAppStoreUrl }}">App Store</a>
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