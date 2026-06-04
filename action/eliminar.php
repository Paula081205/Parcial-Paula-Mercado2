<?php
session_start();
include '../include/consultas.php';
$editar = new siont();
$id = $_POST["id"];
$tabla = $_POST["tabla"];
$campo = $_POST["campo"];
$admin = $editar->eliminar($tabla,$campo,$id);
if($admin) {
    $msg['msg'] = 'Datos Eliminados correctamente';
    $msg['tipo'] = "success";
    $msg['titulo'] = "Exito";    
} else {
    $msg['msg'] = "Error al eliminar los datos del estudiante. Por favor, intente nuevamente.";
    $msg['tipo'] = "danger";
    $msg['titulo'] = "Alerta";    
}
echo json_encode($msg);