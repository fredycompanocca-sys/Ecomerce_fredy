<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ ucfirst($pokemon['name']) }} - Detalle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card shadow p-4 text-center" style="width: 350px;">
        <img src="{{ $pokemon['sprites']['front_default'] }}" style="width: 150px;" class="mx-auto">
        <h2 class="mt-3">{{ ucfirst($pokemon['name']) }}</h2>
        <p><strong>Peso:</strong> {{ $pokemon['weight'] }} hg</p>
        <p><strong>Tipo:</strong> 
            @foreach($pokemon['types'] as $type)
                <span class="badge bg-info">{{ $type['type']['name'] }}</span>
            @endforeach
        </p>
        <button onclick="window.close()" class="btn btn-secondary mt-3">Cerrar pestaña</button>
    </div>
</body>
</html>