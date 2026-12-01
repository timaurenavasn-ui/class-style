<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class & Style - Registro de Clientes</title>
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
        <h2 class="text-center mb-4" style="color: #6c5b7b;">Gestión de Clientes - Class & Style</h2>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-custom p-4">
                    <h4 class="mb-3" style="color: #6c5b7b;">Lista de Clientas Frecuentes</h4>
                    <table class="table table-hover align-middle">
                        <thead style="background-color: #fce4ec; color: #6c5b7b;">
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Lucía Mendoza</td>
                                <td>lucia@gmail.com</td>
                                <td>987654321</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Valeria Torres</td>
                                <td>valeria@gmail.com</td>
                                <td>912345678</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Camila Rojas</td>
                                <td>camila@gmail.com</td>
                                <td>951753852</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>