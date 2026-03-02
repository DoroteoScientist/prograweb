<?php
//controlador
require_once(__DIR__."/sistema.class.php");
require_once(__DIR__.'/models/municipio.php');
$app = new Municipio;

//if ternario
/* Es lo mismo
if(isset($_GET['id'])){
    $id = $_GET['id'];
} else{
    $id = null;
}
*/
$id = (isset($_GET['id']))?$_GET['id']:null;
$accion = (isset($_GET['accion']))?$_GET['accion']:null;
//La accion hara un punto de inflexion para decirle al enrutador que hacer
include_once(__DIR__.'/views/header.php');

switch($accion){
    case 'crear':
        if(isset($_POST['municipio'])){
            //se hace un clon
            $data=$_POST;
            $cantidad=$app->crear($data);
            if ($cantidad){
                $app->alerta('success','Se creo un nuevo municipio');
            } else {
                $app->alerta('danger','No se dio de alta nada');
            }
            $municipios=$app->leer();
            require(__DIR__."/views/municipio/index.php");  
        } else{
            require_once(__DIR__.'/models/estado.php');
            $estado_app = new Estado;
            $estados = $estado_app->leer();
            require(__DIR__."/views/municipio/formulario_crear.php");   
        }
        break;
    case 'actualizar':
        if(isset($_POST['municipio'])){
            //se hace un clon
            $data=$_POST;
            $cantidad=$app->actualizar($id,$data);
            if ($cantidad){
                $app->alerta('success','Se actualizo el municipio');
            } else {
                $app->alerta('danger','No se actualizo nada');
            }
            $municipios=$app->leer();
            require(__DIR__."/views/municipio/index.php");  
        }else{
            $data=$app->leerUno($id);
            require_once(__DIR__.'/models/estado.php');
            $estado_app = new Estado;
            $estados = $estado_app->leer();
            require(__DIR__."/views/municipio/formulario_actualizar.php");   
        }
        break;
    case 'borrar':
        $cantidad=$app->borrar($id);
        if ($cantidad){
            $app->alerta('success','Se elimino el municipio');
        } else {
            $app->alerta('danger','No se elimino nada');
        }
        $municipios=$app->leer();
        require(__DIR__."/views/municipio/index.php");  
        break;
    case 'leer':
    default:
        $municipios=$app->leer();
        require(__DIR__."/views/municipio/index.php");            
}
include_once(__DIR__.'/views/footer.php');

?>