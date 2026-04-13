<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Prendre un rendez-vous</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .card {
            border-radius: 15px;
        }

        .btn-primary {
            background: #4e73df;
            border: none;
        }

        .btn-primary:hover {
            background: #224abe;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 class="text-center mb-4">📅 Prendre un rendez-vous</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="/rendez-vous">
            @csrf

            <!-- OPERATION -->
            <div class="mb-3">
                <label>Opération</label>
                <select name="operation_id" class="form-select" required>
                    <option value="">Choisir</option>
                    @foreach($operations as $op)
                        <option value="{{ $op->id }}">{{ $op->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- AGENCE -->
            <div class="mb-3">
                <label>Agence</label>
                <select name="agency_id" class="form-select" required>
                    <option value="">Choisir</option>
                    @foreach($agencies as $agency)
                        <option value="{{ $agency->id }}">{{ $agency->name }}</option>
                    @endforeach
                </select>
            </div>


            <!-- DATE -->
            <div class="mb-3">
                <label>Date</label>
                <input type="date" name="appointment_date" class="form-control" required>
            </div>

            <div class="mb-4">
                <label>Heure souhaitée</label>
                <select name="time_slot" class="form-select" required>
    <option value="">Choisir une tranche</option>
    <option value="08:00">08h - 10h</option>
    <option value="10:00">10h - 12h</option>
    <option value="12:00">12h - 14h</option>
                   
               </select>
               
            </div>


            <button class="btn btn-primary w-100">
                🎟️ Générer mon ticket
            </button>
        </form>
        @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    </div>
</div>

</body>
</html>
