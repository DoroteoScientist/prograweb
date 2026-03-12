<?php
#construye la ruta absoluta
require_once(__DIR__."/config.php");
class Sistema{
    
    var $db;
    public function __construct(Type $var = null) {
        $this->conectar();
    }
    
    public function getDb() {
        return $this->db;
    }
    #metodo encargado de conectarme a la base de datos
    #solo se pone var cuando esta dentro de una clase
    
    function conectar(){
        $this->db = new PDO(DBDRIVER . ":host=" . DBHOST . ";dbname=" .
         DBNAME, DBUSER, DBPASSWORD);
    }
    function alerta($tipo,$mensaje){
        if (!is_null($tipo)&& !is_null($mensaje)){
            $alerta = array();
            $alerta['tipo']=$tipo;
            $alerta['mensaje']=$mensaje;
            include(__DIR__."/views/alerta.php");
        }
    }

    //script de php que recorra recursivamente hacia atras
    // 3 carpetas y busque un archivo llamado "config.php" y lo incluya
    function cargarImg($nombre, $path, $data)
    {
        if (isset($_FILES[$nombre]) ) {
            if( $_FILES[$nombre]['error'] == 0){
        //validaxcixon tipo
                if(in_array($_FILES[$nombre]['type'], ['image/jpeg', 'image/png', 'image/gif'])){
        //validacion tamano
                    if($_FILES[$nombre]['size'] < 5000001){
                        $origen = $_FILES[$nombre]['tmp_name'];
                        //$partes = explode('.', $_FILES[$nombre]['name']);
                        $partes = pathinfo( $_FILES[$nombre]['name']);
                        $extension = strtolower($partes['extension']);
                        $nombreR = '../..//uploads/' . $path . '/' . $data['rfc'] . '.' . $extension;
                        $destino = __DIR__ . $nombreR;
                        $directorio = dirname($destino);
                        // Crear la carpeta si no existe
                        if (!is_dir($directorio)) {
                            mkdir($directorio, 0777, true);
                        }
                        $nombreArchivo = $_FILES[$nombre]['name'];
                        // a nivel de BD se puede decidir si establecer el nombre de la img como el rfc
                        //print_r($destino);
                        //die();
                        if (move_uploaded_file($origen, $destino)) {
                            return $data['rfc'] . '.' . $extension; // Guardamos el nombre del archivo en la base de datos
                        } else {
                            return null; // mapear en el modelo si no lo está
                        }
                        }
            
                }
            }
        }

    }
}

?>