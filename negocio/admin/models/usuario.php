
<?php
//MODELO 
require_once(__DIR__."/../sistema.class.php");
class Usuario extends Sistema{
    function leer(){
        $this -> conectar();
        $sql = "select * from usuario";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $usuarios;
    }
    function leerUno($id_usuario){
        $this -> conectar();
        $sql = "select * from usuario where id_usuario = :id_usuario ";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id_usuario",$id_usuario, PDO::PARAM_INT); 
        $stmt->execute();
        $usuarios = $stmt->fetch(PDO::FETCH_ASSOC);
        //el fechAll regresa un arreglo bidimensional
        //fetch solo regresa 1
        return $usuarios;
    }
    //manda información a traves de un array

    function crear($data){
        $this -> conectar();
        $sql = "insert into usuario(correo, contrasenia) values (:correo, :contrasenia)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":correo",$data['correo'], PDO::PARAM_STR);
        $stmt->bindParam(":contrasenia",$data['contrasenia'], PDO::PARAM_STR);
        $resultado = $stmt->execute();
        $cantidad = $stmt->rowCount();
        return $cantidad;
    }
    
    function obtenerPorCorreo($correo){
        $this -> conectar();
        $sql = "select * from usuario where correo = :correo";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":correo",$correo, PDO::PARAM_STR);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        return $usuario;
    }
    function actualizar($id_estado, $data){
        $this -> conectar();
        $sql = "update estado set estado = :estado where id_estado = :id_estado";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":estado",$data['estado'], PDO::PARAM_STR); 
        $stmt->bindParam(":id_estado",$id_estado, PDO::PARAM_INT); 
        $resultado = $stmt->execute();
        $cantidad = $stmt->rowCount();
        return $cantidad;
    }

    function borrar($id_estado){
        $this -> conectar();
        $sql = "delete from estado where id_estado = :id_estado";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id_estado",$id_estado, PDO::PARAM_INT); 
        $resultado = $stmt->execute();
        $cantidad = $stmt->rowCount();
        return $cantidad;
    }
};
?>