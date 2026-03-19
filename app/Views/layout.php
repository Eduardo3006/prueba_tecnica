<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Dashboard</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    </head>

    <body class="bg-light">
        <div class="container vh-100 d-flex flex-column justify-content-center">
            <div class="w-100" style="max-width: 900px; margin:auto;">
                <div class="bg-white p-4 rounded shadow">
                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                        <h5 class="mb-0">
                            Bienvenido <?= session('nombre') ?>
                        </h5>

                        <a href="/logout" class="btn btn-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                        </a>
                    </div>

                    <?= $this->renderSection('content') ?>
                </div>
            </div>
        </div>
    </body>
</html>