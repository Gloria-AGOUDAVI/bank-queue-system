<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ticket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .ticket {
            max-width: 500px;
            margin: 60px auto;
            padding: 25px;
            border-radius: 20px;
            background: linear-gradient(145deg, #ffffff, #e6f0ff);
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            position: relative;
        }

        /* NOM ET NUMERO */
        .ticket-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .ticket-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: #4e73df;
            margin-bottom: 10px;
        }

        .ticket-number {
            font-size: 36px;
            font-weight: 800;
            color: #1cc88a;
        }

        /* SECTIONS */
        .ticket-section {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0,0,0,0.08);
        }

        .ticket-section:last-child {
            border-bottom: none;
        }

        .section-item {
            flex: 1;
            text-align: center;
        }

        .section-item strong {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #4e73df;
        }

        .section-item span {
            font-size: 16px;
            font-weight: 500;
            color: #333;
        }

        /* BAS DU TICKET */
        .ticket-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 25px;
        }

        .estimated-time {
            font-size: 14px;
            font-weight: 600;
            color: #ff6b6b;
            text-align: center;
            flex: 1;
        }

        .btn-view {
            font-size: 13px;
            padding: 6px 12px;
            border-radius: 8px;
        }

        @media(max-width: 480px){
            .ticket-section {
                flex-direction: column;
            }
            .section-item {
                margin-bottom: 10px;
            }
            .ticket-footer {
                flex-direction: column;
                gap: 10px;
            }
        }

    </style>
</head>
<body>

<div class="ticket">

    <!-- NOM ET NUMERO -->
    <div class="ticket-header">
        <h2>🎟️ Ticket</h2>
        <div class="ticket-number">{{ $appointment->ticket_number }}</div>
    </div>

    <!-- SECTIONS -->
    <div class="ticket-section">
        <div class="section-item">
            <strong>📍 Position actuelle</strong>
            <span>{{ $appointment->getDynamicPosition() }}</span>
        </div>
        <div class="section-item">
            <strong>🏦 Agence</strong>
            <span>{{ $appointment->agency->name ?? '-' }}</span>
        </div>
    </div>

    <div class="ticket-section">
        <div class="section-item">
            <strong>💼 Opération</strong>
            <span>{{ $appointment->operation->name ?? '-' }}</span>
        </div>
    </div>

    <div class="ticket-section">
        <div class="section-item">
            <strong>📅 Date</strong>
            <span>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}</span>
        </div>
        <div class="section-item">
            <strong>⏰ Heure</strong>
            <span>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H\hi') }}</span>
        </div>
    </div>

    <!-- BAS DU TICKET -->
    <div class="ticket-footer">
        <div class="estimated-time">
            ⏱️ {{ $appointment->getStatusMessage() }}
        </div>
        <a href="/mes-tickets" class="btn btn-primary btn-view">
            📜 Voir mes tickets
        </a>
    </div>

</div>

</body>
</html>