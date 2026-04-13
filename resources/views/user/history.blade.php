<!DOCTYPE html>
<html>
<head>
    <title>Mes tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>


@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="container mt-5">
    <h3>📜 Mes rendez-vous</h3>

    <table class="table mt-3">
        <thead>
            <tr>
                <th>Ticket</th>
                <th>Opération</th>
                <th>Agence</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($appointments as $a)
            <tr>
                <td>{{ $a->ticket_number }}</td>
                <td>{{ $a->operation->name }}</td>
                <td>{{ $a->agency->name }}</td>
                <td>{{ $a->appointment_date }}</td>

                <td>
                    <span class="badge bg-secondary">{{ $a->status }}</span>
                </td>

                <td>
    <a href="{{ route('appointment.show', $a->id) }}" class="btn btn-sm btn-info">Voir</a>

    <a href="{{ route('appointment.edit', $a->id) }}" class="btn btn-sm btn-warning">Modifier</a>

    <a href="{{ route('appointment.cancel', $a->id) }}" class="btn btn-sm btn-danger">Annuler</a>
</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>