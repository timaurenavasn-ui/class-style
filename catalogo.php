<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class & Style - Catálogo</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fdf6f9;
        }
        .product-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            background-color: #ffffff;
            transition: transform 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .btn-pastel {
            background-color: #e2a0bb;
            color: white;
            border: none;
        }
        .btn-pastel:hover {
            background-color: #d18ca8;
            color: white;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <h2 class="text-center mb-5" style="color: #6c5b7b;">Nuestro Catálogo de Productos</h2>
        
        <div class="row g-4">
            <!-- Producto 1 -->
            <div class="col-md-4">
                <div class="card product-card p-3">
                    <div class="card-body text-center">
                        <h5 class="card-title text-dark">Blusa Satinada Pastel</h5>
                        <p class="text-muted">Corte elegante ideal para cualquier ocasión.</p>
                        <p class="fw-bold" style="color: #e2a0bb;">S/ 65.00</p>
                        <a href="#" class="btn btn-pastel">Ver Detalle</a>
                    </div>
                </div>
            </div>
            <!-- Producto 2 -->
            <div class="col-md-4">
                <div class="card product-card p-3">
                    <div class="card-body text-center">
                        <h5 class="card-title text-dark">Falda Midi Lilac</h5>
                        <p class="text-muted">Tela ligera con caída suave y cómoda.</p>
                        <p class="fw-bold" style="color: #e2a0bb;">S/ 78.00</p>
                        <a href="#" class="btn btn-pastel">Ver Detalle</a>
                    </div>
                </div>
            </div>
            <!-- Producto 3 -->
            <div class="col-md-4">
                <div class="card product-card p-3">
                    <div class="card-body text-center">
                        <h5 class="card-title text-dark">Cardigan Tejido Cream</h5>
                        <p class="text-muted">Suave al tacto en tono crema cálido.</p>
                        <p class="fw-bold" style="color: #e2a0bb;">S/ 89.00</p>
                        <a href="#" class="btn btn-pastel">Ver Detalle</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>