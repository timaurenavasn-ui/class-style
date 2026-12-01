<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class & Style - Control de Inventario</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fdf6f9;
        }
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            background-color: #ffffff;
        }
        .badge-pastel {
            background-color: #e2a0bb;
            color: white;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <h2 class="text-center mb-4" style="color: #6c5b7b;">Control de Inventario - Class & Style</h2>
        
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card card-custom p-4">
                    <h4 class="mb-3" style="color: #6c5b7b;">Stock Actual de Prendas y Accesorios</h4>
                    <table class="table table-hover align-middle">
                        <thead style="background-color: #fce4ec; color: #6c5b7b;">
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Stock</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>PRD-001</td>
                                <td>Blusa Satinada Pastel</td>
                                <td>Blusas</td>
                                <td>24</td>
                                <td><span class="badge badge-pastel">Disponible</span></td>
                            </tr>
                            <tr>
                                <td>PRD-002</td>
                                <td>Falda Midi Lilac</td>
                                <td>Faldas</td>
                                <td>12</td>
                                <td><span class="badge badge-pastel">Disponible</span></td>
                            </tr>
                            <tr>
                                <td>PRD-003</td>
                                <td>Cardigan Tejido Cream</td>
                                <td>Tejidos</td>
                                <td>8</td>
                                <td><span class="badge badge-pastel">Stock Bajo</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>