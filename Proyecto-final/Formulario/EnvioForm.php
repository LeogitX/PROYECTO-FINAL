<?php

include 'db/conexion.php';

    class Formulario{

       public function procesarForm(){ 
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['boton'])){ 
            //Procesar datos 
            $data = $_POST;
            
            //validar datos
            $errores = $this->validarDatos($data);
            if (!empty($errores)) {
                return $errores;
            }

            //conectar a la base de datos
            $db = new DBGestionLibros();
            $pdoConexion = $db->getConexion();

            //Insertar datos en la base de datos
            $sql = "INSERT INTO contacto
            (nombre, apellido, correo, tel, mensaje)
            VALUES
            (:nombre, :apellido, :correo, :tel, :mensaje)";

            // Preparacion de la consulta
            $stmt = $pdoConexion->prepare($sql);
            $stmt->bindParam(':nombre', $data['nombre']);
            $stmt->bindParam(':apellido', $data['apellido']);
            $stmt->bindParam(':correo', $data['correo']);
            $stmt->bindParam(':tel', $data['tel']);
            $stmt->bindParam(':mensaje', $data['mensaje']);

            // Ejecutar la consulta y redirigir al usuario a la página de contacto
            if($stmt->execute()){
                header('Location: contact.php?ok=1'); 
                exit; 
            } else {
            
                echo "Error al enviar la informacion";
            } 

          
         }

    
        }

        private function validarDatos($data) { 
            $errores = []; if (trim($data['nombre']) === '') { $errores[] = 'El nombre es obligatorio'; } 
            if (trim($data['apellido']) === '') { $errores[] = 'El apellido es obligatorio'; } 
            if (trim($data['correo']) === '') { $errores[] = 'El correo es obligatorio'; } 
            elseif (!filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) { $errores[] = 'El correo no es válido'; } 
            if (trim($data['tel']) === '') { $errores[] = 'El teléfono es obligatorio'; } 
            if (trim($data['mensaje']) === '') { $errores[] = 'El mensaje es obligatorio'; } 
            return $errores; 
             } 
        }


            

            
        
    
