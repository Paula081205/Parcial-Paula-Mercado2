<?php
require_once "plantilla.html";
startblock('article');
$admins = $consultar->listar('tAdmin');
$usuarios = $consultar->listar('tUsuario');
$libros = $consultar->listar('tLibro');
$autores = $consultar->listar('tAutor');
$programas = $consultar->listar('tPrograma');
?>
<div class="row">
    <div class="col-md-12 grid-margin">
        <div class="row">
            <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                <h3 class="font-weight-bold">Bienvenido</h3>
                <h6 class="font-weight-normal mb-0">
                    Sistema interno de biblioteca
                    <span class="text-primary">UDI</span>
                </h6>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card tale-bg">
            <div class="card-people mt-auto">
                <img src="assets/images/dashboard/people.svg" alt="people">
                <div class="weather-info">
                    <div class="d-flex">
                        <div>
                            <h2 class="mb-0 font-weight-normal">
                                <i class="icon-sun me-2"></i>38<sup>C</sup>
                            </h2>
                        </div>
                        <div class="ms-2">
                            <h4 class="location font-weight-normal">Barrancabermeja</h4>
                            <h6 class="font-weight-normal">Santander</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 grid-margin transparent">
        <div class="row">
            <div class="col-md-6 mb-4 stretch-card transparent">
                <div class="card card-tale">
                    <div class="card-body">
                        <p class="mb-4">Admins</p>
                        <p class="fs-30 mb-2"><p class="fs-30 mb-2"><?php echo count($admins)?></p></p>
                        <p>total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 stretch-card transparent">
                <div class="card card-dark-blue">
                    <div class="card-body">
                        <p class="mb-4">Usuarios</p>
                        <p class="fs-30 mb-2"><p class="fs-30 mb-2"><?php echo count($usuarios)?></p></p>
                        <p>total</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                <div class="card card-light-blue">
                    <div class="card-body">
                        <p class="mb-4">Libros</p>
                        <p class="fs-30 mb-2"><p class="fs-30 mb-2"><?php echo count($libros)?></p></p>
                        <p>Total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-lg-0 stretch-card transparent">
                <div class="card card-light-danger">
                    <div class="card-body">
                        <p class="mb-4">Autores</p>
                        <p class="fs-30 mb-2"><p class="fs-30 mb-2"><?php echo count($autores)?></p></p>
                        <p></p>
                    </div>
                </div>
            </div>
           
        </div>
        <div class="row mt-3">
            <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                <div class="card card-light-blue">
                    <div class="card-body">
                        <p class="mb-4">Programas</p>
                        <p class="fs-30 mb-2"><?php echo count($programas)?></p>
                        <p>Total</p>
                    </div>
                </div>
            </div>
        </div>
 
    </div>
</div>
<?php endblock(); ?>