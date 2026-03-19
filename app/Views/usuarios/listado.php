<!DOCTYPE html>
<html>
    <head>
        <title>Reportes</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

        <style>
            body{
                background: #f4f6f9;
            }
            .card{
                border-radius: 15px;
            }
            .table th{
                font-size: 14px;
            }
            .table td{
                vertical-align: middle;
            }
            .btn-sm{
                padding: 5px 10px;
            }
        </style>
    </head>

    <body>
        <div class="container mt-5">
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show text-center">
                    <?= session()->getFlashdata('error') ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show text-center">
                    <?= session()->getFlashdata('success') ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">
                        <i class="bi bi-people"></i> Reportes de Usuarios 
                    </h4>
                    
                    <a href="/usuarios/exportar" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel"></i> Exportar Excel
                    </a>

                    <a href="/usuarios/crear" class="btn btn-success">
                        <i class="bi bi-person-plus"></i> Nuevo Usuario
                    </a>

                    <a href="/dashboard" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Estatus</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="text-center">
                            <?php foreach($usuarios as $u): ?>
                                <tr>
                                    <td><?= $u->id ?></td>
                                    <td><?= $u->nombre ?> <?= $u->apellidos ?></td>
                                    <td><?= $u->correo ?></td>
                                    <td>
                                        <span class="badge bg-<?= $u->estatus == 'activo' ? 'success' : 'danger' ?>">
                                            <?= $u->estatus ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalVer<?= $u->id ?>">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <a href="/usuarios/editar/<?= $u->id ?>" class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalEliminar<?= $u->id ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalEliminar<?= $u->id ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Eliminar Usuario</h5>
                                                <button class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <i class="bi bi-exclamation-triangle text-danger" style="font-size: 40px;"></i>
                                                <p class="mt-3">¿Seguro que deseas eliminar este usuario?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Cancelar
                                                </button> 
                                                <a href="/usuarios/eliminar/<?= $u->id ?>" class="btn btn-danger">
                                                    Sí, eliminar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="modalVer<?= $u->id ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title">
                                                    <i class="bi bi-person"></i> Detalle
                                                </h5>
                                                <button class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body text-start">
                                                <p>
                                                    <strong>Nombre: </strong> 
                                                    <?= $u->nombre ?> <?= $u->apellidos ?>
                                                </p>
                                                <p>
                                                    <strong>Correo: </strong> 
                                                    <?= $u->correo ?>
                                                </p>
                                                <p>
                                                    <strong>Teléfono: </strong> 
                                                    <?= $u->telefono ?>
                                                </p>
                                                <p>
                                                    <strong>Rol: </strong> 
                                                    <?= $u->tipo_usuario ?>
                                                </p>

                                                <hr>

                                                <p>
                                                    <strong>Dirección:</strong>
                                                </p>
                                                <p>
                                                    <?= $u->colonia ?>, <?= $u->municipio ?>, <?= $u->estado ?>, CP <?= $u->cp ?>
                                                </p>
                                                
                                                <hr>

                                                <?php if(session('rol') == 'Administrativo'): ?>
                                                    <span class="badge bg-dark">
                                                        <?= $u->password_visible ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">••••••••</span>
                                                <?php endif; ?>
                                                <hr>

                                                <span class="badge bg-<?= $u->estatus == 'activo' ? 'success' : 'danger' ?>">
                                                    <?= $u->estatus ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>