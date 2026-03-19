<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Editar Usuario</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

        <style>
            body{
                background: #f4f6f9;
            }
            .card{
                border-radius: 15px;
            }
            .form-control:focus{
                box-shadow: none;
                border-color: #0d6efd;
            }
            h3{
                font-size: 20px;
                margin-bottom: 10px;
            }
        </style>
    </head>

    <body>
        <div class="container-fluid d-flex justify-content-center align-items-center vh-100">
            <div class="col-md-6">
                <div class="card shadow p-3">
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger text-center">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success text-center">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <h3 class="text-center mb-4">
                        <i class="bi bi-pencil-square"></i> Editar Usuario
                    </h3>

                    <div id="mensaje" class="alert alert-danger d-none text-center">
                        Código postal no encontrado
                    </div>

                    <form method="post" action="/usuarios/actualizar/<?= $usuario->id ?>" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6">
                                <input class="form-control mb-3" name="nombre" value="<?= old('nombre', $usuario->nombre) ?>" required>
                                
                                <div class="invalid-feedback">
                                    Campo obligatorio
                                </div>
                            </div>

                            <div class="col-md-6">
                                <input class="form-control mb-3" name="apellidos" value="<?= old('apellidos', $usuario->apellidos) ?>" required>
                                
                                <div class="invalid-feedback">
                                    Campo obligatorio
                                </div>
                            </div>
                        </div>

                        <select class="form-control mb-3" name="sexo" required>
                            <option value="">
                                Sexo
                            </option>
                            <option <?= $usuario->sexo == 'Masculino' ? 'selected' : '' ?>>
                                Masculino
                            </option>
                            <option <?= $usuario->sexo == 'Femenino' ? 'selected' : '' ?>>
                                Femenino
                            </option>
                        </select>

                        <input class="form-control mb-3" name="correo" type="email" value="<?= old('correo', $usuario->correo) ?>" required>
                        <div class="invalid-feedback">
                            Correo obligatorio
                        </div>

                        <input class="form-control mb-3" name="telefono" value="<?= old('telefono', $usuario->telefono) ?>" required>
                        <div class="invalid-feedback">
                            Teléfono obligatorio
                        </div>

                        <input id="cp" class="form-control mb-3" name="cp" value="<?= old('cp', $usuario->cp) ?>" required pattern="[0-9]{5}">
                        <div class="invalid-feedback">
                            CP válido (5 dígitos)
                        </div>

                        <select id="colonia" class="form-control mb-3" name="colonia" required>
                            <option value="<?= old('colonia', $usuario->colonia) ?>">
                                <?= old('colonia', $usuario->colonia) ?>
                            </option>
                        </select>

                        <div class="row">
                            <div class="col-md-6">
                                <input id="municipio" name="municipio" class="form-control mb-3" value="<?= old('municipio', $usuario->municipio) ?>" readonly required>
                            </div>

                            <div class="col-md-6">
                                <input id="estado" name="estado" class="form-control mb-3" value="<?= old('estado', $usuario->estado) ?>" readonly required>
                            </div>
                        </div>

                        <select class="form-control mb-3" name="tipo_usuario" required>
                            <option value="">
                                Tipo Usuario
                            </option>
                            <option <?= $usuario->tipo_usuario == 'Administrativo' ? 'selected' : '' ?>>
                                Administrativo
                            </option>
                            <option <?= $usuario->tipo_usuario == 'Administrativo-Operativo' ? 'selected' : '' ?>>
                                Administrativo-Operativo
                            </option>
                            <option <?= $usuario->tipo_usuario == 'Operativo' ? 'selected' : '' ?>>
                                Operativo
                            </option>
                        </select>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="reset_password" value="1" id="resetPass">
                            <label class="form-check-label" for="resetPass">
                                Generar nueva contraseña automáticamente
                            </label>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="/usuarios" class="btn btn-secondary w-50">
                               <i class="bi bi-arrow-left"></i>
                            </a>

                            <button class="btn btn-success w-50">
                                Actualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            (() => {
                const forms = document.querySelectorAll('.needs-validation');

                forms.forEach(form => {
                    form.addEventListener('submit', e => {
                        if (!form.checkValidity()) {
                            e.preventDefault();
                            e.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    });
                });
            })();
    
            document.getElementById('cp').addEventListener('blur', function() {
                let cp = this.value;

                if(cp.length === 5){
                    fetch(`https://sepomex.icalialabs.com/api/v1/zip_codes?zip_code=${cp}`)
                    .then(res => res.json())
                    .then(data => {
                        if(data.zip_codes && data.zip_codes.length > 0){
                            let coloniaSelect = document.getElementById('colonia');
                            coloniaSelect.innerHTML = '<option value="">Selecciona colonia</option>';

                            data.zip_codes.forEach(item => {
                                coloniaSelect.innerHTML += `<option value="${item.d_asenta}">${item.d_asenta}</option>`;
                            });

                            document.getElementById('municipio').value = data.zip_codes[0].d_mnpio;
                            document.getElementById('estado').value = data.zip_codes[0].d_estado;
                        } 
                        else{
                            document.getElementById('mensaje').classList.remove('d-none');
                        }
                    })
                    .catch(() => {
                        document.getElementById('mensaje').innerText = "Error al consultar CP";
                        document.getElementById('mensaje').classList.remove('d-none');
                    });
                }
            });
        </script>
    </body>
</html>