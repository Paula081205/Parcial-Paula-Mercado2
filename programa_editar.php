<?php 
require_once "plantilla.html";
startblock('article');

$id = trim($_GET['id']);
if(empty($id)){    
    $detalle = false;
}else{
    $detalle = $consultar->seleccionar('tprograma','nPrograma_id',$id);
}
?>
<div class="row mb-4">
    <div class="col-12 col-xl-12 mb-4 mb-xl-0">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-9">
                        <h3 class="font-weight-bold text-primary">Editar programa</h3>
                        <h6 class="font-weight-normal mb-0"></h6>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-custom bg-inverse-info">
                                <li class="breadcrumb-item"><a href="#">Programa</a></li>
                                <li class="breadcrumb-item active">Editar</li>
                            </ol>
                        </nav> 
                    </div>
                </div>
            </div>    
        </div>        
    </div>                      
</div> 
<div class="card">
    <div class="card-body card border-left-success">
        <form id="form_usuario">
            <input id="id" name="id" value="<?php echo $id ?>" type="hidden">
            <input id="campo" name="campo" value="nPrograma_id" type="hidden">
            <input id="id" name="tabla" value="tPrograma" type="hidden">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="datos[cNombre]" value="<?php echo $detalle["cNombre"]?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="facultad">Facultad:</label>
                        <input type="text" class="form-control" id="facultad" name="datos[cFacultad]" value="<?php echo $detalle["cFacultad"]?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="estado">Estado:</label>
                        <select name="datos[lEstado]" class="form-control">
                            <option value=""  <?php echo $e = $detalle["lEstado"]=="" ? "selected": "" ?>>selccionar estado</option>
                            <option value="1" <?php echo $e = $detalle["lEstado"]==1 ? "selected": "" ?>>Activo</option>
                            <option value="0" <?php echo $e = $detalle["lEstado"]==0 ? "selected": "" ?>>Retirado</option>
                        </select>
                    </div>
                </div>                                            
            </div>  
            <hr>
            <button 
                type="button" 
                class="btn btn-primary btn-user btn-block" 
                onclick="edit()" 
                style="width: auto;">  
                Editar
            </button>   
                       
        </form>
    </div>
</div>

<?php  endblock();?>
<script>
    function edit(){
        
        var formData = new FormData(document.getElementById("form_usuario"));
        formData.append("dato","valor");

            $.ajax({
                url:'action/editar.php',
                type: "post",
                dataType: "html",
                data: formData,
                beforeSend: function(){
                //spinner
                },
                cache: false,
                contentType: false,
                processData: false
            }).done(function(respuesta){        
                let rta = JSON.parse(respuesta);                    
                Swal.fire({
                    icon: rta['tipo'],
                    title: rta['titulo'],
                    text: rta['msg'],
                    confirmButtonText: 'OK'
                }).then(() => {
                    if(rta['tipo']!="danger"){
                        location.reload();
                    }
                }); 
            });
    }

      
</script>