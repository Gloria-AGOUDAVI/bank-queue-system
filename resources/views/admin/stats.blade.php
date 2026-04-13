<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #f4f6f9;
        }

        .container {
            width: 70%;
            margin: auto;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📊 Statistiques des opérations</h2>

    <canvas id="chart"></canvas>
</div>

<script>
let labels = [
    @foreach($data as $d)
        "{{ $d->operation->name }}",
    @endforeach
];

let values = [
    @foreach($data as $d)
        {{ $d->total }},
    @endforeach
];

new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Nombre de rendez-vous',
            data: values
        }]
    }
});
</script>

</body>
</html>