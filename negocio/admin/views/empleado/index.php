<h1>Empleado</h1>
<a href="empleado.php?accion=crear" class="btn btn-success">Nuevo</a>
<table class="table">
  <thead>
    <tr>
        <th scope="col">ID</th>
        <th scope="col">Nombre</th>
        <th scope="col">Primer apellido</th>
        <th scope="col">Segundo apellido</th>
        <th scope="col">Fecha de nacimiento</th>
        <th scope="col">RFC</th>
        <th scope="col">CURP</th>
        <th scope="col">Imagen</th>
        <th scope="col">Municipio</th>
        <th scope="col">Usuario</th>
        <th scope="col">Negocio</th>
        <th scope="col">Opciones</th>
    </tr>
  </thead>
  <tbody>
<?php foreach ($empleados as $empleado): ?>
    <tr>
      <th scope="row"><?php echo $empleado["id_empleado"]; ?></th>
      <td><?php echo $empleado["nombre"]; ?></td>
      <td><?php echo $empleado["primer_apellido"]; ?></td>
      <td><?php echo $empleado["segundo_apellido"]; ?></td>
      <td><?php echo $empleado["fecha_nacimiento"]; ?></td>
      <td><?php echo $empleado["rfc"]; ?></td>
      <td><?php echo $empleado["curp"]; ?></td>
      <td>
        <?php
          // ruta física para verificar existencia (subir tres niveles: empleado -> views -> admin -> negocio)
          $path_fisico = __DIR__ . '/../../../uploads/empleado/' . $empleado["imagen"];

          // ruta web relativa desde admin/empleado.php hacia carpeta uploads
          $ruta_web_base = '../uploads/empleado/';
          $ruta_default_web = '../uploads/default.jpg';

          if ($empleado["imagen"] && file_exists($path_fisico)) {
            echo '<img src="' . $ruta_web_base . $empleado["imagen"] . '" alt="Imagen de ' . $empleado["nombre"] . '" style="max-width: 100px; max-height: 100px; border-radius:50%;">';
          } else {
            echo '<img src="' . $ruta_default_web . '" alt="Imagen por defecto" style="max-width: 100px; max-height: 100px; border-radius:50%;">';
          }
        ?>
      </td>
      <td><?php echo $empleado["municipio"]; ?></td>
      <td><?php echo $empleado["correo"]; ?></td>
      <td><?php echo $empleado["negocio"]; ?></td>
      <td>
        <div class="btn-group" role="group" aria-label="Basic example">
            <a href="empleado.php?accion=actualizar&id=<?php echo $empleado["id_empleado"]; ?>"  class="btn btn-warning">Editar</a>
            <a href="empleado.php?accion=borrar&id=<?php echo $empleado["id_empleado"]; ?>"  class="btn btn-danger">Eliminar</a>
        </div>
      </td>
    </tr>
<?php endforeach; ?>
  </tbody>
</table>        
