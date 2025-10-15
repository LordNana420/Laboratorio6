<?php
require_once("persistencia/Conexion.php");
require_once("persistencia/ProductoDAO.php");
require_once("persistencia/TipoDAO.php");
require_once("persistencia/proveedorDAO.php");
class Producto {
    private $id;
    private $nombre;
    private $tamaño;

    private $proveedor;
    private $tipo;
    private $precio;

    public function __construct($id = 0, $nombre = "", $tamaño = "", $proveedor = "", $tipo = "",$precio="") {
    $this->id = $id;
    $this->nombre = $nombre;
    $this->tamaño = $tamaño;
    $this->proveedor = $proveedor;
    $this->tipo = $tipo;
    $this->precio = $precio;
}

    public function getId() {
        return $this->id;
    }
    public function setId($id) {
        $this->id = $id;
    }

    public function getNombre() {
        return $this->nombre;
    }
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getTamaño() {
        return $this->tamaño;
    }
    public function setTamaño($tamaño) {
        $this->tamaño = $tamaño;
    }

    public function getProveedor() {
        return $this->proveedor;
    }
    public function setProveedor($proveedor) {
        $this->proveedor = $proveedor;
    }

    public function getTipo() {
        return $this->tipo;
    }
    public function setTipo($tipo) {
        $this->tipo = $tipo;
    }

        public function getPrecio() {
        return $this->precio;
    }
    public function setPrecio($precio) {
        $this->tipo = $precio;
    }



  

        public function consultar(){
        $conexion = new Conexion();
        $conexion -> abrir();
        $productoDAO = new ProductoDAO();          
        $conexion -> ejecutar($productoDAO -> consultar());
        $productos = array();
        while(($tupla = $conexion -> registro()) != null){

            $producto = new Producto($tupla[0], $tupla[1], $tupla[2],$tupla[3],$tupla[4], $tupla[5]);
            array_push($productos, $producto);
        }
        $conexion -> cerrar();
        return $productos;
    }

        public function registrar(){
        $conexion = new Conexion();
        $conexion -> abrir();
        $tipoDAO = new TipoDAO($this->tipo);
        $proveedorDAO = new ProveedorDAO($this->proveedor);
        $productoDAO = new ProductoDAO("", $this -> nombre,$this->tamaño,$this->proveedor,$this->tipo,$this->precio);        
        $conexion -> ejecutar($productoDAO -> registrar());
        $conexion -> cerrar();
    }



}