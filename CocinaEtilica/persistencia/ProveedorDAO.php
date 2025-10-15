<?php

class ProveedorDAO{
    private $id;
    private $nombre;

      public function __construct($id = 0, $nombre = "") {
    $this->id = $id;
    $this->nombre = $nombre;
    
}
    
    
        public function consultar(){
        return "select idProveedor,nombre
                from Proveedor";
    }

}


 




