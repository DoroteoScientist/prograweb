<div class="container-fluid"> <!-- admin/vies/empleado/formulario.php -->
    <h1>Gestión de Empleados</h1>
    <a href="empleado.php?accion=crear" class="btn btn-success mb-3">Nuevo Empleado</a>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>RFC / CURP</th>
                    <th>Nacimiento</th>
                    <th>Municipio</th>
                    <th>Negocio</th>
                    <th>Usuario (Correo)</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($empleados) && is_array($empleados)): ?>
                    <?php foreach ($empleados as $e): ?>
                        <tr>
                            <td><?= $e['id_empleado'] ?></td>
                            <td>
                                <strong><?= $e['nombre'] . " " . $e['primer_apellido'] ?></strong><br>
                                <small class="text-muted"><?= $e['segundo_apellido'] ?></small>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?= $e['rfc'] ?></span><br>
                                <span class="badge bg-info text-dark"><?= $e['curp'] ?></span>
                            </td>
                            <td><?= $e['fecha_nacimiento'] ?></td>
                            <td><?= $e['municipio'] ?></td>
                            <td><span class="text-primary"><?= $e['negocio'] ?></span></td>
                            <td><?= $e['correo'] ?></td>
                            <td>
                                <?php
                                // 1. Validamos si el registro tiene un nombre de imagen, si no, usamos default
                                $nombre_archivo = (!empty($e['imagen'])) ? $e['imagen'] : 'default.png';

                                // 2. Construimos la ruta RELATIVA para el navegador (HTML)
                                // Desde 'admin/empleado.php' (que es donde se ejecuta esto), la ruta es:
                                $src_final = "../uploads/empleado/" . $nombre_archivo;
                                ?>
                                <img src="<?= $src_final ?>"
                                    alt="Empleado"
                                    class="img-thumbnail"
                                    style="width: 80px; height: 80px; object-fit: cover; border: 2px solid #dee2e6;">
                            </td>
                            <td>

                                <div class="btn-group">
                                    <a href="empleado.php?accion=actualizar&id=<?= $e['id_empleado'] ?>" class="btn btn-sm btn-warning">Editar</a>
                                    <a href="empleado.php?accion=borrar&id=<?= $e['id_empleado'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar empleado?')">Borrar</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No hay registros disponibles.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<h1>Gestión de Usuarios</h1>
<a href="usuario.php?accion=crear" class="btn btn-success mb-3">Nuevo Usuario</a>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Correo Electrónico</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if(isset($usuarios) && is_array($usuarios)): ?>
            <?php foreach($usuarios as $u): ?>
            <tr>
                <td><?php echo $u['id_usuario']; ?></td>
                <td><?php echo $u['correo']; ?></td>
                <td>
                    <div class="btn-group">
                        <a href="usuario.php?accion=actualizar&id=<?php echo $u['id_usuario']; ?>" class="btn btn-warning">Editar</a>
                        <a href="usuario.php?accion=borrar&id=<?php echo $u['id_usuario']; ?>" class="btn btn-danger">Eliminar</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>