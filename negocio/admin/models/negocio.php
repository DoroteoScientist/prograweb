<?php
//MODELO 
require_once(__DIR__."/../sistema.class.php");
class Negocio extends Sistema{
    //ya esta 
    function leer(){
        $this -> conectar();
        $sql = "select * from negocio m inner join municipio e on m.id_municipio = e.id_municipio;";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $municipios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $municipios;
    }

    //parece que ya esta 
    function leerUno($id_negocio){
        $this -> conectar();
        $sql = "select * from negocio where id_negocio = :id_negocio ";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id_negocio",$id_negocio, PDO::PARAM_INT); 
        $stmt->execute();
        $negocio = $stmt->fetch(PDO::FETCH_ASSOC);
        //el fechAll regresa un arreglo bidimensional
        //fetch solo regresa 1
        return $negocio;

    }
    //manda información a traves de un array
    // este ya esta bien 
    function crear($data){
        $this -> conectar();
        $sql = "insert into negocio(negocio, id_municipio) values (:negocio,:id_municipio)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":negocio",$data['negocio'], PDO::PARAM_STR); 
        $stmt->bindParam(":id_municipio",$data['id_municipio'], PDO::PARAM_INT); 
        $resultado = $stmt->execute();
        $cantidad = $stmt->rowCount();
        return $cantidad;
    }

    function actualizar($id_negocio, $data){
        $this -> conectar();
        $sql = "update negocio set negocio = :negocio, id_municipio = :id_municipio where id_negocio = :id_negocio";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":negocio", $data['negocio'], PDO::PARAM_STR);
        $stmt->bindParam(":id_municipio", $data['id_municipio'], PDO::PARAM_INT);
        $stmt->bindParam(":id_negocio", $id_negocio, PDO::PARAM_INT);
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