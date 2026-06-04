<?php
require ('settings.php');

class conectarDB {	
	
	protected $conexion_db;
	
	public function __construct(){		

		try{

			$this->conexion_db = new PDO(DB_HOST,DB_USER,DB_PASS);
			$this->conexion_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			
		}catch(Exception $e){				
			echo "Error al conectar: " . $e->getCode();			
		}			
	}

}		

