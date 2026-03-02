<?php
//MODELO 
require_once(__DIR__."/../sistema.class.php");
class Municipio extends Sistema{
    //ya esta 
    function leer(){
        $this -> conectar();
        $sql = "select * from municipio m inner join estado e on m.id_estado = e.id_estado;";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $municipios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $municipios;
    }

    //parece que ya esta 
    function leerUno($id_municipio){
        $this -> conectar();
        $sql = "select * from municipio where id_municipio = :id_municipio ";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id_municipio",$id_municipio, PDO::PARAM_INT); 
        $stmt->execute();
        $municipio = $stmt->fetch(PDO::FETCH_ASSOC);
        //el fechAll regresa un arreglo bidimensional
        //fetch solo regresa 1
        return $municipio;

    }
    //manda información a traves de un array
    // este ya esta bien 
    function crear($data){
        $this -> conectar();
        $sql = "insert into municipio(municipio, id_estado) values (:municipio,:id_estado)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":municipio",$data['municipio'], PDO::PARAM_STR); 
        $stmt->bindParam(":id_estado",$data['id_estado'], PDO::PARAM_INT); 

        $resultado = $stmt->execute();
        $cantidad = $stmt->rowCount();
        return $cantidad;
    }

    function actualizar($id_municipio, $data){
        $this -> conectar();
        $sql = "update municipio set municipio = :municipio, id_estado = :id_estado where id_municipio = :id_municipio";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":municipio",$data['municipio'], PDO::PARAM_STR); 
        $stmt->bindParam(":id_estado",$data['id_estado'], PDO::PARAM_INT); 
        $stmt->bindParam(":id_municipio",$id_municipio, PDO::PARAM_INT); 
        $resultado = $stmt->execute();
        $cantidad = $stmt->rowCount();
        return $cantidad;
    }

    function borrar($id_municipio){
        $this -> conectar();
        $sql = "delete from municipio where id_municipio = :id_municipio";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id_municipio",$id_municipio, PDO::PARAM_INT); 
        $resultado = $stmt->execute();
        $cantidad = $stmt->rowCount();
        return $cantidad;
    }
};
?>