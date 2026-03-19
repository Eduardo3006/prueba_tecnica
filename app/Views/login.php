<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

        <style>
            body{
                background: #f4f6f9;
            }
            .card{
                border-radius: 15px;
            }
        </style>
    </head>

    <body>
        <div class="container d-flex justify-content-center align-items-center vh-100">
            <div class="col-md-4">
                <div class="card shadow p-4">
                    <h3 class="text-center mb-4">
                        <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                    </h3>

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger text-center">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="/login/validar">
                        <input class="form-control mb-3" name="correo" type="email" placeholder="Correo" required>
                        <input class="form-control mb-3" name="password" type="password" placeholder="Contraseña" required>

                        <button class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Ingresar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>