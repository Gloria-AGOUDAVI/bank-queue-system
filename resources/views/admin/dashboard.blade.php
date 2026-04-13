<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            height: 100vh;
            background: #1f2937;
            color: white;
            position: fixed;
            width: 220px;
            padding-top: 20px;
        }

        .sidebar a {
            color: #cbd5e1;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #374151;
            color: white;
        }

        /* CONTENT */
        .content {
            margin-left: 220px;
            padding: 20px;
        }

        /* NAVBAR */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* CARDS */
        .card-box {
            border-radius: 12px;
            padding: 20px;
            color: white;
            transition: 0.3s;
        }

        .card-box:hover {
            transform: translateY(-5px);
        }

        .bg-blue { background: linear-gradient(45deg, #4e73df, #224abe); }
        .bg-green { background: linear-gradient(45deg, #1cc88a, #17a673); }
        .bg-orange { background: linear-gradient(45deg, #f6c23e, #dda20a); }
        .bg-red { background: linear-gradient(45deg, #e74a3b, #be2617); }

        /* TABLE */
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .table thead {
            background: #343a40;
            color: white;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center mb-4">🏦 Admin</h4>

    
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/rendezvous"><i class="bi bi-calendar-check"></i> Rendez-vous</a>
    <a href="/admin/statistiques"><i class="bi bi-bar-chart"></i> Statistiques</a>
    <a href="/admin/parametres"><i class="bi bi-gear"></i> Paramètres</a>
    @if($admin->role === 'super_admin')
    <a href="{{ route('admin.create') }}"><i class="bi bi-person-plus"></i> Créer Admin</a>
@endif
</div>

<!-- CONTENT -->
<div class="content">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg mb-4 px-3">
        <div class="container-fluid">
            <h5 class="mb-0">Dashboard</h5>

            <div class="d-flex">
                <span class="me-3">👤 Admin</span>
    <form method="POST" action="{{ route('admin.logout') }}">
    @csrf
    <button class="btn btn-sm btn-outline-danger">Déconnexion</button>
</form>            </div>
        </div>
    </nav>

    <!-- STATS -->
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card-box bg-blue">
                <h6>Total Tickets</h6>
                <h2>{{ $appointments->count() }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box bg-green">
                <h6>Confirmés</h6>
                <h2>{{ $appointments->where('status','confirmed')->count() }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box bg-orange">
                <h6>En attente</h6>
                <h2>{{ $appointments->where('status','waiting')->count() }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box bg-red">
                <h6>Terminés</h6>
                <h2>{{ $appointments->where('status','done')->count() }}</h2>
            </div>
        </div>
    </div>

    <!-- FILTRE -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2">

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="waiting">Waiting</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="done">Done</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <input type="date" name="date" class="form-control">
                </div>

                @if($admin->role === 'super_admin')
<div class="col-md-3">
    <select name="agency_id" class="form-select">
        <option value="">Toutes les agences</option>

        @foreach($agencies as $agency)
            <option value="{{ $agency->id }}"
                {{ request('agency_id') == $agency->id ? 'selected' : '' }}>
                {{ $agency->name }}
            </option>
        @endforeach
    </select>
</div>
@endif

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-filter"></i> Filtrer
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Utilisateur</th>
                        <th>Opération</th>
                        <th>Agence</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Ticket</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->id }}</td>
                        <td>{{ $appointment->user->name ?? '-' }}</td>
                        <td>{{ $appointment->operation->name ?? '-' }}</td>
                        <td>{{ $appointment->agency->name ?? '-' }}</td>
                        <td>{{ $appointment->appointment_date }}</td>
                        <td>{{ $appointment->appointment_time }}</td>
                        <td><strong>{{ $appointment->ticket_number }}</strong></td>

                        <td>
                            @if($appointment->status == 'waiting')
                                <span class="badge bg-warning text-dark">Waiting</span>
                            @elseif($appointment->status == 'confirmed')
                                <span class="badge bg-success">Confirmed</span>
                            @else
                                <span class="badge bg-secondary">Done</span>
                            @endif
                        </td>

                        <td>
                            <form method="POST" action="/admin/appointments/{{ $appointment->id }}">
                                @csrf
                                @method('PATCH')

                                <select name="status" class="form-select form-select-sm mb-1">
                                    <option value="waiting">waiting</option>
                                    <option value="confirmed">confirmed</option>
                                    <option value="done">done</option>
                                </select>

                                <button class="btn btn-sm btn-dark w-100">
                                    <i class="bi bi-check"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>