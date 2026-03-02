<h1>Actualizar Municipio</h1>
<form action="municipio.php?accion=actualizar&id=<?php echo $data['id_municipio']; ?>" method="POST">
    <label for="">Nombre del Municipio</label>
    <input type="text" name="municipio" value="<?php echo $data['municipio']; ?>">
    
    <label for="id_estado">Estado</label>
    <select name="id_estado" id="id_estado">
        <?php foreach($estados as $estado):
             $selected='';
                if($data['id_estado']==$estado['id_estado']){
                    $selected='selected';
                }
             ?>
        <option value="<?php echo $estado['id_estado'];?>" <?php echo $selected; ?>>
            <?php echo $estado['estado']; ?></option>
        <?php endforeach; ?>
    </select>
    <input type="submit" name="enviar" value="Guardar">
</form>