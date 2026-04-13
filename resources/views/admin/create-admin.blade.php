<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un administrateur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            max-width: 600px;
            margin: 60px auto;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .btn-primary {
            background: #224abe;
            border: none;
        }

        .btn-primary:hover {
            background: #1b3a9a;
        }
    </style>
</head>
<body>

<div class="card p-4">
    <h4 class="mb-4 text-center">➕ Créer un administrateur</h4>

    <form method="POST" action="{{ route('admin.store') }}">
        @csrf

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Agence</label>
            <select name="agency_id" class="form-select" required>
                <option value="">Choisir une agence</option>

                @foreach($agencies as $agency)
                    <option value="{{ $agency->id }}">
                        {{ $agency->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary w-100">
            Créer administrateur
        </button>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-light w-100 mt-2">
            Retour
        </a>
    </form>
</div>

</body>
</html>