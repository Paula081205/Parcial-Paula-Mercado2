<?php
require('conn.php');
class siont extends conectarDB {

	public function __construct(){
		parent::__construct();
	}
	/* listar registros*/
	public function listar($tabla){
		$sql = "select * from $tabla";
		$sentencia = $this->conexion_db->prepare($sql);
		$sentencia->execute();
		$resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
		$sentencia->closeCursor();
		return $resultados;
	}
	/* seleccionar lista de registros segun condicion */
	public function seleccionar_segun($tabla, $campo, $dato){
		$sql = "select * from $tabla where $campo = :dato";
		$sentencia = $this->conexion_db->prepare($sql);
		$sentencia->execute(array('dato' => $dato));
		$resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
		$sentencia->closeCursor();
		return $resultados;
	}	
	/* segun la fecha de nacimiento, calcular la edad, y segun el criterio realizar la conculta */
	public function seleccionar_segun_rango($tabla, $dato1, $dato2){
		//$sql="select * from $tabla where $campo = :dato";
		$sql = "select * from  $tabla where timestampdiff(YEAR,nacimiento,curdate()) between :dato1 and :dato2";
		$sentencia = $this->conexion_db->prepare($sql);
		$sentencia->bindParam(':dato1', $dato1);
		$sentencia->bindParam(':dato2', $dato2);
		$sentencia->execute();
		$resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
		$sentencia->closeCursor();
		return $resultados;
	}
	public function agregar_inmueble($numero, $piso, $tipo){
		$query_save = "Insert into inmueble(numero,piso,tipo) value(:numero,:piso,:tipo)";
		$guardar = $this->conexion_db->prepare($query_save);
		$guardar->bindParam(':numero', $numero);
		$guardar->bindParam(':piso', $piso);
		$guardar->bindParam(':tipo', $tipo);
		$guardar->execute();
		$result = $this->conexion_db->lastInsertId();
		$guardar->closeCursor();
		return $result;
	}
	public function agregar_estudiante($nombre, $apellido, $ti,$genero,$nacimiento, $estado){
		$query_save = "Insert into estudiante(nombre,apellido,ti,genero,nacimiento,estado) value(:nombre,:apellido,:ti,:genero,:nacimiento,:estado)";
        $guardar = $this->conexion_db->prepare($query_save);
        $guardar->bindParam(':nombre', $datos['nombre']);
        $guardar->bindParam(':apellido', $datos['apellido']);
        $guardar->bindParam(':ti', $datos['ti']);
        $guardar->bindParam(':genero', $datos['genero']);
        $guardar->bindParam(':nacimiento', $datos['nacimiento']);
        $guardar->bindParam(':estado', $datos['estado']);
        $guardar->execute();
        $result = $this->conexion_db->lastInsertId();
        $guardar->closeCursor();
        return $result;
	}
	/* seleccionar un registro que segun condicion */
	public function seleccionar($tabla, $campo, $dato){
		$arreglo = array('campo' => $dato);
		$sql = "select * from $tabla where $campo = :campo";
		$sentencia = $this->conexion_db->prepare($sql);
		$sentencia->execute($arreglo);
		$resultados = $sentencia->fetch(PDO::FETCH_ASSOC);
		$sentencia->closeCursor();
		return $resultados;
	}
	/* registro de datos*/
	public function guardar($tabla, $datos){
		$rows   = 0;
		$campos = "";
		$pines = "";
		$contador = count($datos);
		foreach ($datos as $campo => $value) {
			$campos .= "$campo";
			$pines .= ":$campo";
			$rows++;
			if ($rows < $contador) {
				$campos .= ",";
				$pines .= ",";
			}
		}
		$query_save = "Insert into $tabla($campos) value($pines)";
		$guardar = $this->conexion_db->prepare($query_save);
		foreach ($datos as $campo => $value) {
			$guardar->bindParam(':campo', $value);
		}
		$guardar->execute($datos);
		$result = $this->conexion_db->lastInsertId();
		$guardar->closeCursor();
		return $result;
	}
	/* actualizar registro */
	public function modificar($parametros, $datos){
		$tabla = $parametros['tabla'];
		$campo = $parametros['campo'];
		$id = $parametros['id'];
		foreach ($datos as $campos => $var) {
			$query_modify = "update $tabla set $campos = :$campos where $campo = :id";
			$modificar = $this->conexion_db->prepare($query_modify);
			$temporal = array("$campos" => $var, 'id' => $id);
			$modificar->execute($temporal);
		}
		$result = 1;
		$modificar->closeCursor();
		return $result;
	}
	/* elimin ar*/
	
	public function eliminar($tabla,$campo,$id){
		$query_delete="delete from $tabla where $campo = :id";
		$eliminar=$this->conexion_db->prepare($query_delete);			
		$eliminar->execute(array('id'=>$id));				
		$result =1; // Exitoso
		$eliminar->closeCursor();
		return $result;	
	}			
	
}
