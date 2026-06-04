<?php
session_start();
include '../include/consultas.php';
$guardar = new siont();
$datos = $_POST["datos"];
$tabla = $_POST["tabla"];
$save = $guardar->guardar($tabla, $datos);
if($save) {
    $msg['msg'] = 'Datos guardados correctamente';
    $msg['tipo'] = "success";
    $msg['titulo'] = "Exito";    
} else {
    $msg['msg'] = "Error al guardar los datos. Por favor, intente nuevamente.";
    $msg['tipo'] = "danger";
    $msg['titulo'] = "Alerta";    

}
echo json_encode($msg);