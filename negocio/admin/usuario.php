<?php
require_once(__DIR__."/sistema.class.php");
require_once(__DIR__.'/models/usuario.php');

$app = new Usuario;

$id = (isset($_GET['id'])) ? $_GET['id'] : null;
$accion = (isset($_GET['accion'])) ? $_GET['accion'] : null;

include_once(__DIR__.'/views/header.php');

switch($accion) {
    case 'crear':
        if(isset($_POST['correo'])) {
            $cantidad = $app->crear($_POST);
            $app->alerta($cantidad ? 'success' : 'danger', $cantidad ? 'Usuario creado' : 'Error al crear');
            $usuarios = $app->leer();
            require(__DIR__."/views/usuario/index.php");
        } else {
            require(__DIR__."/views/usuario/formulario.php");
        }
        break;

    case 'actualizar':
        if(isset($_POST['correo'])) {
            $cantidad = $app->actualizar($id, $_POST);
            $app->alerta($cantidad ? 'success' : 'danger', $cantidad ? 'Usuario actualizado' : 'Error');
            $usuarios = $app->leer();
            require(__DIR__."/views/usuario/index.php");
        } else {
            $data = $app->leerUno($id);
            require(__DIR__."/views/usuario/formulario.php");
        }
        break;

    case 'borrar':
        $cantidad = $app->borrar($id);
        $app->alerta($cantidad ? 'success' : 'danger', $cantidad ? 'Eliminado' : 'Error');
        $usuarios = $app->leer();
        require(__DIR__."/views/usuario/index.php");
        break;

    default:
        $usuarios = $app->leer();
        require(__DIR__."/views/usuario/index.php");
}

include_once(__DIR__.'/views/footer.php');
?>
