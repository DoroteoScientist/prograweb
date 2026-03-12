<?php // admin/empleado.php (no eliminar la ruta)
require_once(__DIR__ . "/sistema.class.php");
require_once(__DIR__ . '/models/empleado.php');
require_once(__DIR__ . '/models/municipio.php');
require_once(__DIR__ . '/models/usuario.php');
require_once(__DIR__ . '/models/negocio.php');

$app = new Empleado;
$appMuni = new Municipio;
$appUser = new Usuario;
$appNeg = new Negocio;

$id = $_GET['id'] ?? null;
$accion = $_GET['accion'] ?? null;
$empleado = [];
$data = [];

include_once(__DIR__ . '/views/header.php');

switch ($accion) {
    case 'crear':
        $municipios = $appMuni->leer();
        $negocios = $appNeg->leer();

        if (isset($_POST['correo'])) { // Validamos que venga el dato del nuevo usuario
            if ($app->crearConTransaccion($_POST)) {
                $app->alerta('success', 'Empleado y Usuario creados correctamente');
            } else {
                $app->alerta('danger', 'Error en la transacción. Datos duplicados o inválidos');
            }
            $empleados = $app->leer();
            require(__DIR__ . "/views/empleado/index.php");
        } else {
            require(__DIR__ . "/views/empleado/formulario.php");
        }
        break;
    case 'actualizar':
        $municipios = $appMuni->leer();
        $usuarios = $appUser->leer();
        $negocios = $appNeg->leer();
        if (isset($_POST['nombre'])) {
            $cantidad = $app->actualizar($id, $_POST);
            $app->alerta($cantidad ? 'success' : 'danger', $cantidad ? 'Actualizado' : 'Error');
            $empleados = $app->leer();
            require(__DIR__ . "/views/empleado/index.php");
        } else {
            $data = $app->leerUno($id);
            require(__DIR__ . "/views/empleado/formulario.php");
        }
        break;

    case 'borrar':
        $app->borrar($id);
        $empleados = $app->leer();
        require(__DIR__ . "/views/empleado/index.php");
        break;

    default:
        $empleados = $app->leer();
        require(__DIR__ . "/views/empleado/index.php");
}
include_once(__DIR__ . '/views/footer.php');

?>