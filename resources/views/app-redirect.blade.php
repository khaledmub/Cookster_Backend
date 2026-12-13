<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cookster</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: system-ui, sans-serif;
            color: #faf6f0;
            background: radial-gradient(circle at 50% 20%, #4a2c1d, #1a120d 70%);
        }
        .ck-redirect {
            text-align: center;
            padding: 24px;
        }
        .ck-redirect__mark {
            font-weight: 700;
            letter-spacing: .08em;
            color: #c9a227;
            margin-bottom: 8px;
        }
        .ck-redirect__hint {
            opacity: .75;
            font-size: .9rem;
        }
    </style>
</head>
<body>
    <div class="ck-redirect">
        <p class="ck-redirect__mark">Cookster</p>
        <p class="ck-redirect__hint">Opening the app&hellip;</p>
    </div>
    <script>
        function init(){
            var isAndroid = "{{ $isAndroid ? 'true' : 'false' }}" === "true";
            var isIOS = "{{ $isIos ? 'true' : 'false' }}" === "true";
            var id = "{{ $id }}";

            var appScheme;
            var appStoreUrl;

            if(isAndroid){
                appScheme = "cookster://open.cookster.app/web/visitProfile?id="+id;
                appStoreUrl = "https://play.google.com/store/apps/details?id=com.cookster.cooksterapp";
            }
            else if(isIOS){
                appScheme = "cookster://open.cookster.app/web/visitProfile?id="+id;
                appStoreUrl = "https://apps.apple.com/us/app/cookster-كوكستر/id6746804733";
            }
            else{
                return;
            }

            window.location = appScheme;

            setTimeout(function () {
                window.location = appStoreUrl;
            }, 1500);
        }

        init();
    </script>
</body>
</html>