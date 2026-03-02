<?php
//controlador
require_once(__DIR__."/sistema.class.php");
require_once(__DIR__.'/models/negocio.php');
$app = new Negocio;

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
        if(isset($_POST['negocio'])){
            //se hace un clon
            $data=$_POST;
            $cantidad=$app->crear($data);
            if ($cantidad){
                $app->alerta('success','Se creo un nuevo negocio');
            } else {
                $app->alerta('danger','No se dio de alta nada');
            }
            $negocios=$app->leer();
            require(__DIR__."/views/negocio/index.php");  
        } else{
            require_once(__DIR__.'/models/municipio.php');
            $municipio_app = new Municipio;
            $municipios = $municipio_app->leer();
            require(__DIR__."/views/negocio/formulario_crear.php");   
        }
        break;
    case 'actualizar':
        if(isset($_POST['negocio'])){
            //se hace un clon
            $data=$_POST;
            $cantidad=$app->actualizar($id,$data);
            if ($cantidad){
                $app->alerta('success','Se actualizo el negocio');
            } else {
                $app->alerta('danger','No se actualizo nada');
            }
            $negocios=$app->leer();
            require(__DIR__."/views/negocio/index.php");  
        }else{
            $data=$app->leerUno($id);
            require_once(__DIR__.'/models/municipio.php');
            $municipio_app = new Municipio;
            $municipios = $municipio_app->leer();
            require(__DIR__."/views/negocio/formulario_actualizar.php");   
        }
        break;
    case 'borrar':
        $cantidad=$app->borrar($id);
        if ($cantidad){
            $app->alerta('success','Se elimino el negocio');
        } else {
            $app->alerta('danger','No se elimino nada');
        }
        $negocios=$app->leer();
        require(__DIR__."/views/negocio/index.php");  
        break;
    case 'leer':
    default:
        $negocios=$app->leer();
        require(__DIR__."/views/negocio/index.php");            
}
include_once(__DIR__.'/views/footer.php');

?>