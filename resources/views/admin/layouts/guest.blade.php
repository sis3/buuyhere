{{-- Pages de connexion de l'administration buyhere --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Connexion') | buyhere admin</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/buyhere/favicon-buyhere.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:600,700|figtree:400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @include('admin.partials.theme')
    <style>
        body.ad-auth { min-height: 100vh; display: grid; place-items: center; padding: 2rem 1rem; background: radial-gradient(60% 55% at 80% 20%, rgba(63, 180, 229, .2), transparent 70%), radial-gradient(50% 50% at 0% 100%, rgba(27, 87, 120, .55), transparent 70%), var(--ad-navy); position: relative; overflow: hidden; }
        body.ad-auth::before, body.ad-auth::after { content: ""; position: absolute; border-radius: 50%; border: 3px solid transparent; pointer-events: none; }
        body.ad-auth::before { width: 620px; height: 620px; right: -200px; top: -180px; border-left-color: rgba(63, 180, 229, .35); border-right-color: rgba(63, 180, 229, .12); animation: ad-spin 30s linear infinite; }
        body.ad-auth::after { width: 420px; height: 420px; left: -160px; bottom: -150px; border-left-color: rgba(255, 255, 255, .12); border-right-color: rgba(255, 255, 255, .25); animation: ad-spin 24s linear infinite reverse; }
        @keyframes ad-spin { to { transform: rotate(360deg); } }
        .ad-auth__box { width: min(420px, 100%); position: relative; z-index: 1; }
        .ad-auth__logo { display: block; height: 42px; width: auto; margin: 0 auto 1.5rem; }
        .ad-auth__card { background: #fff; border-radius: 20px; padding: 2rem; box-shadow: 0 40px 80px -40px rgba(0, 0, 0, .7); animation: ad-in .5s var(--ad-ease) both; }
        .ad-auth__card h1 { font-size: 1.4rem; margin: 0 0 .35rem; color: var(--ad-navy); }
        .ad-auth__card > p { color: var(--ad-steel); margin-bottom: 1.4rem; }
        .ad-auth__card .form-control { padding: .7rem .9rem; }
        .ad-auth__foot { text-align: center; margin-top: 1.25rem; font-size: .9rem; }
        .ad-auth__foot a { color: #B7C6D2; text-decoration: none; }
        .ad-auth__foot a:hover { color: #fff; }
        .ad-pass { position: relative; }
        .ad-pass button { position: absolute; right: .5rem; top: 50%; transform: translateY(-50%); border: 0; background: transparent; color: var(--ad-steel); width: 34px; height: 34px; }
    </style>
</head>
<body class="ad-auth">
    <div class="ad-auth__box">
        <img src="{{ asset('assets/buyhere/logo-buyhere-light.png') }}" alt="buyhere" class="ad-auth__logo">
        <div class="ad-auth__card">
            @foreach(['status' => 'success', 'success' => 'success', 'error' => 'danger'] as $key => $type)
                @if(session($key))<div class="ad-flash ad-flash--{{ $type }}"><i class="fas fa-circle-info"></i><span>{{ session($key) }}</span></div>@endif
            @endforeach
            @yield('content')
        </div>
        <div class="ad-auth__foot"><a href="{{ url('/') }}"><i class="fas fa-arrow-left me-1"></i>Retour au site</a></div>
    </div>
    <script>
    document.querySelectorAll('[data-show-pass]').forEach(function (b) {
        b.addEventListener('click', function () {
            var i = b.previousElementSibling; var show = i.type === 'password';
            i.type = show ? 'text' : 'password';
            b.innerHTML = show ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
            b.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        });
    });
    </script>
</body>
</html>
