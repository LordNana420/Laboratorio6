<?php
require_once ("persistencia/TipoDAO.php");

class Tipo{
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
        $tipoDAO = new TipoDAO();
        $conexion -> abrir();
        $conexion -> ejecutar($tipoDAO -> consultar());
        $tipos = array();
        while(($datos = $conexion -> registro()) != null){
            $tipo = new Tipo($datos[0], $datos[1]);
            array_push($tipos, $tipo);
        }
        $conexion -> cerrar();
        return $tipos;
    }
    
}


?>