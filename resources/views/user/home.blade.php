<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bank Queue System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold">🏦 BankQueue</a>

        <div>
            @guest
                <a href="/login" class="btn btn-outline-primary me-2">Connexion</a>
                <a href="/register" class="btn btn-primary">Inscription</a>
            @endguest

            @auth
                <span class="me-3">👤 {{ auth()->user()->name }}</span>

                <a href="/rendez-vous" class="btn btn-success me-2">Rendez-vous</a>

                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button class="btn btn-danger btn-sm">Déconnexion</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
    <style>
        
        body {
            background: linear-gradient(120deg, #4e73df, #224abe);
            color: white;
        }

        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .btn-custom {
            margin: 10px;
            padding: 12px 25px;
            border-radius: 30px;
        }
    </style>
</head>
<body>

<div class="hero">
    <div>
        <h1 class="mb-4">🏦 Bank Queue System</h1>
        <p class="mb-4">
            Gagnez du temps ! Prenez votre rendez-vous en ligne et évitez les files d’attente.
        </p>

        <a href="/rendez-vous" class="btn btn-light btn-custom">
            📅 Prendre un rendez-vous
        </a>

        <a href="/mes-tickets" class="btn btn-outline-light btn-custom">
            📜 Mes tickets
        </a>
    </div>
</div>

</body>
</html>