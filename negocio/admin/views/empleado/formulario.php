<div class="container mt-4"> <!-- (no eliminar la ruta) -->
    <h2><?php echo ($accion == 'actualizar') ? 'Editar' : 'Registrar'; ?> Empleado</h2>
    <?php
      // ruta física para verificar existencia de imagen específica
      $path_imagen = __DIR__ . '/../../../uploads/empleado/' . ($data['imagen'] ?? '');
      $ruta_default = '../uploads/default.jpg';
      
      if (!empty($data['imagen']) && $data['imagen'] !== 'default.png' && file_exists($path_imagen)) {
        $src_imagen = '../uploads/empleado/' . $data['imagen'];
      } else {
        $src_imagen = $ruta_default;
      }
    ?>
    <img src="<?= $src_imagen ?>" 
         alt="Imagen del Empleado" 
         class="img-thumbnail mb-3" 
         style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%; display: block; margin-left: auto; margin-right: auto;">
    <form action="empleado.php?accion=<?php echo $accion;
                                        echo ($accion == 'actualizar') ? '&id=' . $id : ''; ?>" method="POST" enctype="multipart/form-data">

           <div class="card mb-3">
            <div class="card-header bg-primary text-white">Datos Personales</div>
            <div class="card-body row">
                <div class="col-md-4 mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" required value="<?= $data['nombre'] ?? ''; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Primer Apellido</label>
                    <input type="text" name="primer_apellido" class="form-control" required value="<?= $data['primer_apellido'] ?? ''; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Segundo Apellido</label>
                    <input type="text" name="segundo_apellido" class="form-control" value="<?= $data['segundo_apellido'] ?? ''; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>RFC</label>
                    <input type="text" name="rfc" class="form-control" maxlength="13" onkeyup="this.value = this.value.toUpperCase();" value="<?= $data['rfc'] ?? ''; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>CURP</label>
                    <input type="text" name="curp" class="form-control" maxlength="18" onkeyup="this.value = this.value.toUpperCase();" value="<?= $data['curp'] ?? ''; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nacimiento" class="form-control" value="<?= $data['fecha_nacimiento'] ?? ''; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Archivo de imagen</label>
                    <input type="file" name="imagen" class="form-control" value="<?= $data['imagen'] ?? 'default.png'; ?>">
                </div>
            </div>
        </div>

        <div class="card mb-3 border-info">
            <div class="card-header bg-info text-white">Cuenta de Usuario</div>
            <div class="card-body row">
                <div class="col-md-6 mb-3">
                    <label>Correo</label>
                    <input type="email" name="correo" class="form-control" value="<?= $data['correo'] ?? ''; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Contraseña <?php echo ($accion == 'actualizar') ? '(Dejar vacío para no cambiar)' : ''; ?></label>
                    <input type="password" name="contrasena" class="form-control" <?php echo ($accion == 'crear') ? 'required' : ''; ?>>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Municipio</label>
                <select name="id_municipio" class="form-select" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($municipios as $m): ?>
                        <option value="<?= $m['id_municipio'] ?>" <?= (isset($data['id_municipio']) && $data['id_municipio'] == $m['id_municipio']) ? 'selected' : ''; ?>>
                            <?= $m['municipio'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Negocio</label>
                <select name="id_negocio" class="form-select" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($negocios as $n): ?>
                        <option value="<?= $n['id_negocio'] ?>" <?= (isset($data['id_negocio']) && $data['id_negocio'] == $n['id_negocio']) ? 'selected' : ''; ?>>
                            <?= $n['negocio'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mb-5">
            <button type="submit" class="btn btn-success">Guardar Cambios</button>
            <a href="empleado.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
