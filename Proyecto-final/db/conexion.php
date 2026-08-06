<?php

class DBGestionLibros{

    private $servidor = 'sql107.infinityfree.com';
    private $dataBase = 'if0_42588352_db_libros';
    private $user = 'if0_42588352';
    private $password = 'TdVIZKHjKXp';

    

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
