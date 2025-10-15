<?php

class ProductoDAO {
    private $id;
    private $nombre;
    private $tamaño;
    private $proveedor;
    private $tipo;
    private $precio;

  public function __construct($id = 0, $nombre = "", $tamaño = "", $proveedor = "", $tipo = "", $precio = "") {
    $this->id = $id;
    $this->nombre = $nombre;
    $this->tamaño = $tamaño;
    $this->proveedor = $proveedor;
    $this->tipo = $tipo;
    $this->precio = $precio;
}


     public function consultar(){
        return "SELECT pro.`idProducto`, pro.`nombre` AS producto,   pro.`tamaño`,  p.`nombre` AS proveedor,  t.`nombre` AS tipo, pro.`precioVenta`
        FROM `Producto` AS pro
        INNER JOIN `Proveedor` AS p 
            ON p.`idProveedor` = pro.`Proveedor_idProveedor`
        INNER JOIN `TipoProducto` AS t 
            ON t.`idTipoProducto` = pro.`TipoProducto_idTipoProducto`
    
        ;
        ";
    }

       public function registrar(){
    return "INSERT INTO `Producto` 
            (`nombre`, `tamaño`, `PrecioVenta`, `Proveedor_idProveedor`, `TipoProducto_idTipoProducto`) 
            VALUES (
                '{$this->nombre}', 
                '{$this->tamaño}', 
                '{$this->precio}', 
                '{$this->proveedor}', 
                '{$this->tipo}'
            )";
}


    
}