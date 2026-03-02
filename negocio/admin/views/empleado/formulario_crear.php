<h1>Nuevo Empleado</h1>
<form action="empleado.php?accion=crear" method="POST">
    <!-- campo oculto para detectar el envío del formulario -->
    <input type="hidden" name="empleado" value="1">

    <label for="">Nombre del Empleado</label>
    <input type="text" name="nombre">
    <label for="">Primer Apellido</label>
    <input type="text" name="primer_apellido">
    <label for="">Segundo Apellido</label>
    <input type="text" name="segundo_apellido">
    <label for="">Fecha de Nacimiento</label>
    <input type="date" name="fecha_nacimiento">
    <label for="">RFC</label>
    <input type="text" name="rfc">
    <label for="">CURP</label>
    <input type="text" name="curp">
    <label for="">Imagen</label>
    <input type="text" name="imagen">
    
    <label for="id_usuario">Usuario</label>
    <select name="id_usuario">
        <?php foreach($usuarios as $usuario): ?>
        <option value="<?php echo $usuario['id_usuario']; ?>"><?php echo $usuario['correo']; ?></option>
        <?php endforeach; ?>
    </select>

    <label for="id_municipio">Municipio</label>
    <select name="id_municipio">
        <?php foreach($municipios as $municipio): ?>
        <option value="<?php echo $municipio['id_municipio']; ?>"><?php echo $municipio['municipio']; ?></option>
        <?php endforeach; ?>
    </select>

    <label for="id_negocio">Negocio</label>
    <select name="id_negocio" >
        <?php foreach($negocios as $negocio): ?>
        <option value="<?php echo $negocio['id_negocio']; ?>"><?php echo $negocio['negocio']; ?></option>
        <?php endforeach; ?>

    </select>


    <input type="submit" name="enviar" value="Guardar">
</form>
