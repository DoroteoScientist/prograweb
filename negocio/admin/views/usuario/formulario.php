<h2><?php echo (isset($id)) ? "Editar" : "Nuevo"; ?> Usuario</h2>
<form action="usuario.php?accion=<?php echo (isset($id)) ? "actualizar&id=".$id : "crear"; ?>" method="POST">
    <div class="mb-3">
        <label class="form-label">Correo Electrónico</label>
        <input type="email" name="correo" class="form-control" 
               value="<?php echo (isset($data['correo'])) ? $data['correo'] : ''; ?>" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="contrasena" class="form-control" 
               placeholder="<?php echo (isset($id)) ? 'Dejar en blanco para no cambiar' : 'Escriba la contraseña'; ?>" 
               <?php echo (isset($id)) ? '' : 'required'; ?>>
    </div>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="usuario.php" class="btn btn-secondary">Cancelar</a>
</form>