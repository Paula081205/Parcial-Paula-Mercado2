<?php
session_start();
include '../include/consultas.php';
$editar = new siont();
$datos = $_POST["datos"];
$id = $_POST["id"];
$tabla = $_POST["tabla"];
$campo = $_POST["campo"];
$parametros = array('tabla'=> $tabla, 'campo' => $campo,'id'=>$id);
$admin = $editar->modificar($parametros, $datos);
if($admin) {
    $msg['msg'] = 'Datos actualizados correctamente';
    $msg['tipo'] = "success";
    $msg['titulo'] = "Exito";    
} else {
    $msg['msg'] = "Error al actualizar los datos. Por favor, intente nuevamente.";
    $msg['tipo'] = "danger";
    $msg['titulo'] = "Alerta";    
}
echo json_encode($msg);