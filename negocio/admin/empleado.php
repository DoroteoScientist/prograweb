<?php
//controlador
require_once(__DIR__."/sistema.class.php");
require_once(__DIR__.'/models/empleado.php');
$app = new Empleado;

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
        // al enviar el formulario comprobamos que existan datos POST
        if(!empty($_POST)){
            //se hace un clon
            $data=$_POST;
            $cantidad=$app->crear($data);
            if ($cantidad){
                $app->alerta('success','Se creo un nuevo empleado');
            } else {
                $app->alerta('danger','No se dio de alta nada');
            }
            $empleados=$app->leer();
            require(__DIR__."/views/empleado/index.php");  
        } else{
            // al desplegar el formulario necesitamos las listas de usuarios, municipios y negocios
            require_once(__DIR__.'/models/usuario.php');
            $usuario_app = new Usuario;
            $usuarios = $usuario_app->leer();

            require_once(__DIR__.'/models/negocio.php');
            $negocio_app = new Negocio;
            $negocios = $negocio_app->leer();

            require_once(__DIR__.'/models/municipio.php');
            $municipio_app = new Municipio;
            $municipios = $municipio_app->leer();

            // opcional: también podemos obtener empleados si se requiere
            $empleados = $app->leer();
            require(__DIR__."/views/empleado/formulario_crear.php");   
        }
        break;
    case 'actualizar':
        if(isset($_POST['empleado'])){
            //se hace un clon
            $data=$_POST;
            $cantidad=$app->actualizar($id,$data);
            if ($cantidad){
                $app->alerta('success','Se actualizo el empleado');
            } else {
                $app->alerta('danger','No se actualizo nada');
            }
            $empleados=$app->leer();
            require(__DIR__."/views/empleado/index.php");  
        }else{
            $data=$app->leerUno($id);
            require_once(__DIR__.'/models/usuario.php');
            $usuario_app = new Usuario;
            $usuarios = $usuario_app->leer();

            $data=$app->leerUno($id);
            require_once(__DIR__.'/models/negocio.php');
            $negocio_app = new Negocio;
            $negocios = $negocio_app->leer();

            $data=$app->leerUno($id);
            require_once(__DIR__.'/models/municipio.php');
            $municipio_app = new Municipio;
            $municipios = $municipio_app->leer();
            require(__DIR__."/views/empleado/formulario_actualizar.php");   
        }
        break;
    case 'borrar':
        $cantidad=$app->borrar($id);
        if ($cantidad){
            $app->alerta('success','Se elimino el municipio');
        } else {
            $app->alerta('danger','No se elimino nada');
        }
        $empleados=$app->leer();
        require(__DIR__."/views/empleado/index.php");  
        break;
    case 'leer':
    default:
        $empleados=$app->leer();
        require(__DIR__."/views/empleado/index.php");            
}
include_once(__DIR__.'/views/footer.php');

?>