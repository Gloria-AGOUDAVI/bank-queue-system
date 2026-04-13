<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paramètres</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            transition: 0.3s;
        }

        .card {
            border-radius: 15px;
        }

        .title {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">⚙️ Paramètres</h2>

    <!-- MESSAGES -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- THEME 
    <div class="card p-4 mb-4 shadow">
        <h5 class="title">🎨 Thème de l'application</h5>

        <button onclick="setTheme('light')" class="btn btn-light mt-2">Clair</button>
        <button onclick="setTheme('dark')" class="btn btn-dark mt-2">Sombre</button>
    </div>
-->
    <!-- NETTOYAGE SIMPLE 
    <div class="card p-4 mb-4 shadow">
        <h5 class="title">🧹 Nettoyage rapide</h5>

<form method="POST" action="{{ route('admin.cleanup') }}">
            @csrf
            <input type="hidden" name="days" value="7">

            <button class="btn btn-danger mt-3"
                onclick="return confirm('Supprimer les RDV de plus de 7 jours ?')">
                Supprimer les rendez-vous de +7 jours
            </button>
        </form>
    </div> 
    
    -->
    
    
    
    
    

    <!-- NETTOYAGE AVANCÉ 
    <div class="card p-4 shadow">
        <h5 class="title">⚡ Nettoyage avancé</h5>

<form method="POST" action="{{ route('admin.cleanup') }}">
        @csrf
-->
            <!-- STATUT 
            <div class="mb-3">
                <label>Supprimer par statut</label>
                <select name="status" class="form-select">
                    <option value="">-- Choisir --</option>
                    <option value="waiting">En attente</option>
                    <option value="confirmed">Confirmé</option>
                    <option value="done">Terminé</option>
                    <option value="cancelled">Annulé</option>
                </select>
            </div>
            -->

            <!-- DATE
            <div class="mb-3">
                <label>Supprimer une date précise</label>
                <input type="date" name="date" class="form-control">
            </div>
 -->
            <!-- ANCIENNETÉ 
            <div class="mb-3">
                <label>Supprimer les RDV plus anciens que :</label>
                <select name="days" class="form-select">
                    <option value="">-- Choisir --</option>
                    <option value="1">1 jour</option>
                    <option value="2">2 jours</option>
                    <option value="7">7 jours</option>
                    <option value="30">30 jours</option>
                </select>
            </div>

            <button class="btn btn-danger w-100 mt-2"
                onclick="return confirm('Confirmer la suppression ?')">
                🗑 Supprimer les données
            </button>

        </form>
    </div>

</div>
-->


</body>
</html>