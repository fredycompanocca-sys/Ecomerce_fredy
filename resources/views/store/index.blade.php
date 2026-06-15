<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Tecsup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card { transition: transform 0.2s; border-radius: 15px; }
        .card:hover { transform: scale(1.05); }
        .pokemon-avatar { width: 100px; height: 100px; margin: 10px auto; background: #f8f9fa; border-radius: 50%; cursor: pointer; }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="text-center mb-5">🛒 Tienda Tecsup</h1>
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card shadow text-center p-3">
                        <a href="/pokemon/{{ rand(1, 150) }}" target="_blank">
                            <img src="{{ $avatarUrl }}" class="pokemon-avatar" alt="Avatar">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="text-success fw-bold">S/ {{ number_format($product->price, 2) }}</p>
                            <a href="/checkout/{{ $product->id }}" class="btn btn-primary w-100">Comprar</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>