<?php 
require "plantilla.html";
startblock('article');
$lista = $consultar->listar('tautor');
?>
<div class="row mb-4">
    <div class="col-12 col-xl-12 mb-4 mb-xl-0">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-9">
                        <h3 class="font-weight-bold text-primary">Autor</h3>
                        <h6 class="font-weight-normal mb-0"></h6>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-custom bg-inverse-info">
                                <li class="breadcrumb-item"><a href="#">Autor</a></li>
                                <li class="breadcrumb-item active">Listado</li>
                            </ol>
                        </nav> 
                    </div>
                </div>
            </div>    
        </div>        
    </div>                      
</div>
<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Total consulta: <?php echo count($lista)?></h4>
                <p class="card-description">Listado de autores en base de datos</p>
                <div class="table-responsive">
                    <?php if(count($lista)){?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>nacionalidad</th>
                                <th>Accion</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $cont = 0;
                                foreach($lista as $fila){
                                    $id = $fila['nAutor_id'];
                                    $cont++;
                            ?>
                                
                            <tr>
                                <td class="py-1"><?php echo $cont?></td>
                                <td><?php echo $fila['cNombre']?></td>
                                <td><?php echo $fila['cApellido']?></td>
                                <td><?php echo $fila['cNacionalizada']?></td>
                                <td>
                                    <a 
                                        type="button" 
                                        class="btn btn-xs btn-info" 
                                        href="autor_editar.php?id=<?php echo $id?>">
                                            Editar
                                    </a> 
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php }else{ echo "<h2>Sin registros!!!</h2>";}?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php  endblock();?>