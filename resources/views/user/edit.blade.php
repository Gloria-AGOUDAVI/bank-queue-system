<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier rendez-vous</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #4e73df, #1cc88a);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border-radius: 20px;
            padding: 30px;
            width: 400px;
        }

        h3 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-primary {
            background: #4e73df;
            border: none;
        }

        .btn-primary:hover {
            background: #224abe;
        }

        .btn-secondary {
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="card shadow bg-white">

    <h3>✏️ Modifier votre rendez-vous</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/modifier/{{ $appointment->id }}">
        @csrf

        <!-- DATE -->
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="appointment_date"
                   class="form-control"
                   value="{{ $appointment->appointment_date }}"
                   min="{{ date('Y-m-d') }}"
                   required>
        </div>

        <!-- HEURE -->
        <div class="mb-3">
            <label>Heure</label>
            <select name="appointment_time" class="form-select" required>
                <option value="08:00" {{ $appointment->appointment_time == '08:00:00' ? 'selected' : '' }}>08h - 09h</option>
                <option value="09:00" {{ $appointment->appointment_time == '09:00:00' ? 'selected' : '' }}>09h - 10h</option>
                <option value="10:00" {{ $appointment->appointment_time == '10:00:00' ? 'selected' : '' }}>10h - 11h</option>
                <option value="11:00" {{ $appointment->appointment_time == '11:00:00' ? 'selected' : '' }}>11h - 12h</option>
                <option value="14:00" {{ $appointment->appointment_time == '12:00:00' ? 'selected' : '' }}>14h - 15h</option>
                <option value="15:00" {{ $appointment->appointment_time == '14:00:00' ? 'selected' : '' }}>15h - 16h</option>
                <option value="16:00" {{ $appointment->appointment_time == '15:00:00' ? 'selected' : '' }}>16h - 17h</option>
                <option value="17:00" {{ $appointment->appointment_time == '16:00:00' ? 'selected' : '' }}>17h - 18h</option>
                
            </select>
        </div>

        <!-- BOUTONS -->
        <div class="d-flex justify-content-between">
            <a href="/mes-tickets" class="btn btn-secondary">Retour</a>

            <button class="btn btn-primary">
                💾 Enregistrer
            </button>
        </div>

    </form>
</div>

</body>
</html>