<?php

class DBGestionLibros{

    private $servidor = 'localhost';
    private $dataBase = 'db_libros';
    private $user = 'root';
    private $password = '';

    

    //Conectar Base de datos
public function getConexion(){
    $dns = "mysql:host=$this->servidor;dbname=$this->dataBase";
    $obPDO = new PDO($dns, $this->user, $this->password);

    return $obPDO;

    }

    //Obtener libros
    public function getLibros(){
        $pdoConexion = $this->getConexion();
        $resultado = [];

        if(is_object($pdoConexion)){
            $sql = "SELECT * FROM titulos";
            $resultado = $pdoConexion->query($sql);
    }

    return $resultado->fetchAll(PDO::FETCH_ASSOC);
}

    //Obtener autores
    public function getAutores(){
        $pdoConexion = $this->getConexion();
        $resultado = [];

        if(is_object($pdoConexion)){
            $sql = "SELECT * FROM autores";
            $resultado = $pdoConexion->query($sql);
    }

    return $resultado->fetchAll(PDO::FETCH_ASSOC);
}




    


}
?>