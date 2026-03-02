<h1>Actualizar Empleado</h1>
<form action="empleado.php?accion=actualizar&id=<?php echo $data['id_empleado']; ?>" method="POST">
    <label for="">Nombre del Empleado</label>
    <input type="text" name="nombre" value="<?php echo $data['nombre']; ?>">
    
    <label for="id_usuario">Usuario</label>
    <select name="id_usuario" id="id_usuario">
        <?php foreach($usuarios as $usuario):
             $selected='';
                if($data['id_usuario']==$usuario['id_usuario']){
                    $selected='selected';
                }
             ?>
        <option value="<?php echo $usuario['id_usuario'];?>" <?php echo $selected; ?>>
            <?php echo $usuario['nombre']; ?></option>
        <?php endforeach; ?>
    </select>

    <label for="id_municipio">Municipio</label>
    <select name="id_municipio" id="id_municipio">
        <?php foreach($municipios as $municipio):
             $selected='';
                if($data['id_municipio']==$municipio['id_municipio']){
                    $selected='selected';
                }
             ?>
        <option value="<?php echo $municipio['id_municipio'];?>" <?php echo $selected; ?>>
            <?php echo $municipio['municipio']; ?></option>
        <?php endforeach; ?>
    </select>

    <label for="id_negocio">Negocio</label>
    <select name="id_negocio" id="id_negocio">
        <?php foreach($negocios as $negocio):
             $selected='';
                if($data['id_negocio']==$negocio['id_negocio']){
                    $selected='selected';
                }
             ?>
        <option value="<?php echo $negocio['id_negocio'];?>" <?php echo $selected; ?>>
            <?php echo $negocio['negocio']; ?></option>
        <?php endforeach; ?>
    </select>

    <input type="submit" name="enviar" value="Guardar">
</form>