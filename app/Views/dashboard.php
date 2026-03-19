<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-lock-fill fs-4"></i>
            <div>
                <strong>
                    Acceso denegado:
                </strong>
                <br>
                <?= session()->getFlashdata('error') ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-center">
        <div class="row g-4 justify-content-center" style="max-width: 800px; width:100%;">
            <div class="col-md-5">
                <div class="card text-center shadow-sm">
                    <div class="card-header">
                        <strong>Usuarios</strong>
                    </div>

                    <div class="card-body">
                        <div style="font-size: 60px; color: #6c757d;">
                            <img src="<?= base_url('img/usuarios.png') ?>" style="filter: brightness(0); width:80px;">
                        </div>
                    </div>

                    <div class="card-footer bg-white">
                        <a href="/usuarios/crear" class="btn btn-primary w-100">
                            Agregar Usuarios
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card text-center shadow-sm">
                    <div class="card-header">
                        <strong>Reportes</strong>
                    </div>

                    <div class="card-body">
                        <div style="font-size: 60px; color: #6c757d;">
                            <img src="<?= base_url('img/Reportes.png') ?>" style="filter: brightness(0); width:80px;">
                        </div>
                    </div>

                    <div class="card-footer bg-white">
                        <a href="/usuarios" class="btn btn-primary w-100">
                            Ver Reportes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>