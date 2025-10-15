<?php
require_once ("persistencia/ProveedorDAO.php");

class Proveedor{
    private $id;
    private $valor;
    
    public function __construct($id=0, $valor=""){
        $this -> id = $id;
        $this -> valor = $valor;
    }
    
    
    public function getId(){
        return $this -> id;
    }
    
    public function getValor(){
        return $this -> valor;
    }
    
    public function consultar(){
        $conexion = new Conexion();
        $proveedorDAO = new ProveedorDAO();
        $conexion -> abrir();
        $conexion -> ejecutar($proveedorDAO -> consultar());
        $proveedores = array();
        while(($datos = $conexion -> registro()) != null){
            $proveedor = new Proveedor($datos[0], $datos[1]);
            array_push($proveedores, $proveedor);
        }
        $conexion -> cerrar();
        return $proveedores;
    }
    
}


?>