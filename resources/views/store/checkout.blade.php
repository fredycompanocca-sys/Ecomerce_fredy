<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Tienda Tecsup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">💳 Checkout</h4>
                    </div>
                    <div class="card-body">
                        <h5 class="mb-1">{{ $product->name }}</h5>
                        <p class="text-success fw-bold mb-4">S/ {{ number_format($product->price, 2) }}</p>

                        <form action="/checkout/{{ $product->id }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nombre del cliente</label>
                                <input type="text" name="customer_name" class="form-control" placeholder="Tu nombre completo" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Número de tarjeta (prueba)</label>
                                <input type="text" class="form-control" value="4242 4242 4242 4242" readonly>
                                <small class="text-muted">Tarjeta de prueba Stripe — no es real</small>
                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label">Expiración</label>
                                    <input type="text" class="form-control" value="12/30" readonly>
                                </div>
                                <div class="col">
                                    <label class="form-label">CVC</label>
                                    <input type="text" class="form-control" value="123" readonly>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100">
                                💰 Pagar con Stripe (modo prueba)
                            </button>
                        </form>
                    </div>
                    <div class="card-footer">
                        <a href="/" class="text-decoration-none">← Volver al catálogo</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>