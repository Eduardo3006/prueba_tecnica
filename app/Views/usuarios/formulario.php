<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Registro de Usuarios</title>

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
        </style>
    </head>

    <body> 
        <div class="container d-flex justify-content-center align-items-center vh-100">
            <div class="col-md-6">
                <div class="card shadow p-3">
                    <h3 class="text-center mb-4">
                        <i class="bi bi-person-plus-fill"></i> 
                        Registrar Usuario
                    </h3>

                    <div id="mensaje" class="alert alert-danger d-none text-center" role="alert">
                        Código postal no encontrado
                    </div>

                    <form method="post" action="/usuarios/guardar" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6">
                                <input class="form-control mb-3" name="nombre" placeholder="Nombre" required>
                                
                                <div class="invalid-feedback">
                                    Campo obligatorio
                                </div>
                            </div>
                            <div class="col-md-6">
                                <input class="form-control mb-3" name="apellidos" placeholder="Apellidos" required>
                                
                                <div class="invalid-feedback">
                                    Campo obligatorio
                                </div>
                            </div>
                        </div>

                        <select class="form-control mb-3" name="sexo" required>
                            <option value="">
                                Sexo
                            </option>
                            <option>
                                Masculino
                            </option>
                            <option>
                                Femenino
                            </option>
                        </select>

                        <input class="form-control mb-3" name="correo" type="email" placeholder="Correo Electronico" required>
                        <div class="invalid-feedback">
                            Correo obligatorio
                        </div>

                        <input class="form-control mb-3" name="telefono" placeholder="Teléfono" required>
                        <div class="invalid-feedback">
                            Teléfono obligatorio
                        </div>

                        <input id="cp" class="form-control mb-3" name="cp" placeholder="Código Postal" required>
                        <div class="invalid-feedback">
                            CP válido (5 dígitos)
                        </div>

                        <select id="colonia" class="form-control mb-3" name="colonia" required>
                            <option value="">Selecciona colonia</option>
                        </select>

                        <div class="row">
                            <div class="col-md-6">
                                <input id="municipio" class="form-control mb-3" name="municipio" placeholder="Municipio" readonly required>
                            </div>
                            <div class="col-md-6">
                                <input id="estado" class="form-control mb-3" name="estado" placeholder="Estado" readonly required>
                            </div>
                        </div>

                        <select class="form-control mb-3" name="tipo_usuario" required>
                            <option value="">Tipo Usuario</option>
                            <option>Administrativo</option>
                            <option>Administrativo-Operativo</option>
                            <option>Operativo</option>
                        </select>

                        <div class="d-flex gap-2">
                            <a href="/dashboard" class="btn btn-outline-secondary w-50">
                                <i class="bi bi-arrow-left"></i>
                            </a>

                            <button class="btn btn-primary w-50">
                                <i class="bi bi-save"></i> Guardar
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
                    .then(res => {
                        if(!res.ok) throw new Error("No encontrado");
                        return res.json();
                    })
                    .then(data => {
                        if(data.zip_codes && data.zip_codes.length > 0){
                            let coloniaSelect = document.getElementById('colonia');
                            coloniaSelect.innerHTML = '<option value="">Selecciona colonia</option>';

                            data.zip_codes.forEach(item => { coloniaSelect.innerHTML += `<option value="${item.d_asenta}">${item.d_asenta}</option>`;});

                            document.getElementById('municipio').value = data.zip_codes[0].d_mnpio;
                            document.getElementById('estado').value = data.zip_codes[0].d_estado;
                        } 
                        else{
                            document.getElementById('mensaje').classList.remove('d-none');
                        }

                    })
                    .catch(error => {
                        let mensaje = document.getElementById('mensaje');

                        mensaje.innerText = "Error al consultar el código postal";
                        mensaje.classList.remove('d-none');
                    });
                }
            });
        </script>
    </body>
</html>