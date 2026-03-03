<?php
//MODELO 
require_once(__DIR__."/../sistema.class.php");
class Empleado extends Sistema{
    //ya esta 
    function leer(){
        $this -> conectar();
        $sql = "select * from empleado m inner
         join usuario e on m.id_usuario = e.id_usuario
         inner join municipio n on m.id_municipio = n.id_municipio
         inner join negocio o on m.id_negocio = o.id_negocio
         ;";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $empleados;
    }

    //parece que ya esta 
    function leerUno($id_empleado){
        $this -> conectar();
        $sql = "select * from empleado where id_empleado = :id_empleado ";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id_empleado",$id_empleado, PDO::PARAM_INT); 
        $stmt->execute();
        $empleado = $stmt->fetch(PDO::FETCH_ASSOC);
        //el fechAll regresa un arreglo bidimensional
        //fetch solo regresa 1
        return $empleado;

    }
    //manda información a traves de un array
    // este ya esta bien 
    function crear($data){
        $this -> conectar();
        $this->db->beginTransaction();  
        $cantidad=0;
        try {
            $id_usuario = $data['id_usuario'];
            
            // Verificar si el usuario existe
            $sql_check = "select id_usuario from usuario where id_usuario = :id_usuario";
            $stmt_check = $this->db->prepare($sql_check);
            $stmt_check->bindParam(":id_usuario", $id_usuario, PDO::PARAM_INT);
            $stmt_check->execute();
            $usuario_existe = $stmt_check->fetch(PDO::FETCH_ASSOC);
            
            // Si el usuario no existe, crearlo
            if(!$usuario_existe){
                $sql_usuario = "insert into usuario(correo, contrasenia) values (:correo, :contrasenia)";
                $stmt_usuario = $this->db->prepare($sql_usuario);
                $correo = isset($data['correo']) && !empty($data['correo']) ? $data['correo'] : 'usuario_'.$id_usuario.'@sistema.com';
                $contrasenia = isset($data['contrasenia']) && !empty($data['contrasenia']) ? password_hash($data['contrasenia'], PASSWORD_DEFAULT) : password_hash('temporal123', PASSWORD_DEFAULT);
                $stmt_usuario->bindParam(":correo", $correo, PDO::PARAM_STR);
                $stmt_usuario->bindParam(":contrasenia", $contrasenia, PDO::PARAM_STR);
                $stmt_usuario->execute();
                $id_usuario = $this->db->lastInsertId();
            }
            
            // Ahora crear el empleado
            $sql = "insert into empleado(nombre,primer_apellido,segundo_apellido,fecha_nacimiento,rfc,curp,imagen,id_municipio
            ,id_usuario,id_negocio) values (:nombre,:primer_apellido,:segundo_apellido,:fecha_nacimiento,:rfc,:curp,:imagen,:id_municipio,:id_usuario,:id_negocio)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":nombre",$data['nombre'], PDO::PARAM_STR); 
            $stmt->bindParam(":primer_apellido",$data['primer_apellido'], PDO::PARAM_STR); 
            $stmt->bindParam(":segundo_apellido",$data['segundo_apellido'], PDO::PARAM_STR); 
            $stmt->bindParam(":fecha_nacimiento",$data['fecha_nacimiento'], PDO::PARAM_STR); 
            $stmt->bindParam(":rfc",$data['rfc'], PDO::PARAM_STR); 
            $stmt->bindParam(":curp",$data['curp'], PDO::PARAM_STR);    
            $stmt->bindParam(":imagen",$data['imagen'], PDO::PARAM_STR);    
            $stmt->bindParam(":id_municipio",$data['id_municipio'], PDO::PARAM_INT); 
            $stmt->bindParam(":id_usuario",$id_usuario, PDO::PARAM_INT); 
            $stmt->bindParam(":id_negocio",$data['id_negocio'], PDO::PARAM_INT);
            $resultado = $stmt->execute();
            $cantidad = $stmt->rowCount();
            $this->db->commit();
        }
        catch (Exception $e) {
            $this->db->rollBack();
            throw $e; 
        }
        return $cantidad;
    }

    function actualizar($id_empleado, $data){
        $this -> conectar();
        $sql = "update empleado set nombre = :nombre, primer_apellido = :primer_apellido, segundo_apellido = :segundo_apellido, fecha_nacimiento = :fecha_nacimiento, rfc = :rfc, curp = :curp, imagen = :imagen, id_municipio = :id_municipio, id_usuario = :id_usuario, id_negocio = :id_negocio where id_empleado = :id_empleado";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":nombre", $data['nombre'], PDO::PARAM_STR);
        $stmt->bindParam(":primer_apellido", $data['primer_apellido'], PDO::PARAM_STR);
        $stmt->bindParam(":segundo_apellido", $data['segundo_apellido'], PDO::PARAM_STR);
        $stmt->bindParam(":fecha_nacimiento", $data['fecha_nacimiento'], PDO::PARAM_STR);
        $stmt->bindParam(":rfc", $data['rfc'], PDO::PARAM_STR);
        $stmt->bindParam(":curp", $data['curp'], PDO::PARAM_STR);
        $stmt->bindParam(":imagen", $data['imagen'], PDO::PARAM_STR);
        $stmt->bindParam(":id_municipio", $data['id_municipio'], PDO::PARAM_INT);
        $stmt->bindParam(":id_usuario", $data['id_usuario'], PDO::PARAM_INT);
        $stmt->bindParam(":id_negocio", $data['id_negocio'], PDO::PARAM_INT);
        $stmt->bindParam(":id_empleado", $id_empleado, PDO::PARAM_INT);
        $resultado = $stmt->execute();
        $cantidad = $stmt->rowCount();
        return $cantidad;
    }

    function borrar($id_negocio){
        $this -> conectar();
        $sql = "delete from negocio where id_negocio = :id_negocio";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id_negocio",$id_negocio, PDO::PARAM_INT); 
        $resultado = $stmt->execute();
        $cantidad = $stmt->rowCount();
        return $cantidad;
    }
};
?>