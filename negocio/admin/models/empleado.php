<?php // admin/models/empleado.php (no eliminar la ruta)
require_once(__DIR__ . "/../sistema.class.php");

class Empleado extends Sistema
{

    public function crearConTransaccion($data)
    {
        //$this->conectar();

        // Verificación básica de seguridad para evitar Undefined Array Key
        $campos_requeridos = ['correo', 'contrasena', 'nombre', 'primer_apellido', 'fecha_nacimiento', 'rfc', 'curp', 'id_municipio', 'id_negocio'];
        foreach ($campos_requeridos as $campo) {
            if (!isset($data[$campo]) || empty($data[$campo])) {
                return false; // Ni siquiera intentamos la transacción si faltan datos
            }
        }

        try {
            if ($stmt = $this->getDb()->inTransaction()) {
                $stmt = $this->getDb()->beginTransaction();
            }

            // 1. Crear Usuario
            $sqlUser = "INSERT INTO usuario (correo, contrasena) VALUES (:correo, :contrasena)";
            //$stmtUser = $this->db->prepare($sqlUser);
            $stmtUser = $this->getDb()->prepare($sqlUser);
            // Recomiendo usar password_hash aquí para producción
            $stmtUser->execute([
                ':correo'     => $data['correo'],
                ':contrasena' => $data['contrasena']
            ]);

            $id_usuario = $this->getDb()->lastInsertId();
            $imagen = $this->cargarImg('imagen', 'empleado', $data); // parámetros a enviar
            $img_final = ($imagen) ? $imagen : 'default.png'; // Si no se subió imagen, usar default.png
            // 2. Crear Empleado
            $sqlEmp = "INSERT INTO empleado (nombre, primer_apellido, segundo_apellido, fecha_nacimiento, rfc, curp, imagen, id_municipio, id_usuario, id_negocio) 
                       VALUES (:nom, :pa, :sa, :fn, :rfc, :curp, :img, :id_m, :id_u, :id_n)";

            $stmtEmp = $this->getDb()->prepare($sqlEmp);
            $stmtEmp->execute([
                ':nom'  => $data['nombre'],
                ':pa'   => $data['primer_apellido'],
                ':sa'   => $data['segundo_apellido'] ?? '', // Evita error si viene vacío
                ':fn'   => $data['fecha_nacimiento'],
                ':rfc'  => $data['rfc'],
                ':curp' => $data['curp'],
                ':img'  => $img_final, // cambiar a imagen
                ':id_m' => $data['id_municipio'],
                ':id_u' => $id_usuario,
                ':id_n' => $data['id_negocio']
            ]);
            // para imagen aplicar el concepto _FILES añadiendo enctype al formulario que se cambio por un tipo file

            $this->getDb()->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->getDb()->inTransaction()) {
                $this->getDb()->rollBack();
            }
            error_log("Error SQL en Empleado: " . $e->getMessage());
            return false;
        }
    }

    // El método leer debe permanecer con los JOINs para que el index se vea bien
    public function leer()
    {
        //$this->conectar();
        $sql = "SELECT e.*, m.municipio, u.correo, n.negocio 
                FROM empleado e
                INNER JOIN municipio m ON e.id_municipio = m.id_municipio
                INNER JOIN usuario u ON e.id_usuario = u.id_usuario
                INNER JOIN negocio n ON e.id_negocio = n.id_negocio";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function leerUno($id_empleado)
    {
        //$this->conectar();
        // Recuperamos datos del empleado y su cuenta de usuario vinculada
        $sql = "SELECT e.*, u.correo 
                FROM empleado e 
                INNER JOIN usuario u ON e.id_usuario = u.id_usuario 
                WHERE e.id_empleado = :id_empleado";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindParam(":id_empleado", $id_empleado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($id_empleado, $data)
    {
        //print_r($_FILES);
        //die();
        //$this->conectar();
        try {
            $this->getDb()->beginTransaction();
            $currentEmpleado = $this->leerUno($id_empleado);
            $nombre_archivo =  $this->cargarImg('imagen', 'empleado', $data);
            $img_final = ($nombre_archivo !== null) ? $nombre_archivo : $currentEmpleado['imagen'];

            // 1. Obtener el id_usuario vinculado a este empleado antes de actualizar
            $stmtRef = $this->getDb()->prepare("SELECT id_usuario FROM empleado WHERE id_empleado = :id");
            $stmtRef->execute([':id' => $id_empleado]);
            $id_usuario = $stmtRef->fetchColumn();

            // 2. Actualizar Usuario (Correo y opcionalmente Contraseña)
            if (!empty($data['contrasena'])) {
                // Si se proporcionó contraseña, se actualiza (usando MD5 como pediste para el ejercicio)
                $sqlUser = "UPDATE usuario SET correo = :correo, contrasena = :pass WHERE id_usuario = :id_u";
                $stmtUser = $this->getDb()->prepare($sqlUser);
                $stmtUser->execute([
                    ':correo' => $data['correo'],
                    ':pass'   => md5($data['contrasena']),
                    ':id_u'   => $id_usuario
                ]);
            } else {
                // Si no hay contraseña, solo se actualiza el correo
                $sqlUser = "UPDATE usuario SET correo = :correo WHERE id_usuario = :id_u";
                $stmtUser = $this->getDb()->prepare($sqlUser);
                $stmtUser->execute([
                    ':correo' => $data['correo'],
                    ':id_u'   => $id_usuario
                ]);
            }

            // 3. Actualizar Empleado (Incluyendo el campo imagen como texto)
            $sqlEmp = "UPDATE empleado SET 
                        nombre = :nombre, 
                        primer_apellido = :primer_apellido, 
                        segundo_apellido = :segundo_apellido, 
                        fecha_nacimiento = :fecha_nacimiento, 
                        rfc = :rfc, 
                        curp = :curp, 
                        id_municipio = :id_municipio, 
                        id_negocio = :id_negocio,
                        imagen = :img
                       WHERE id_empleado = :id_e";

            $stmtEmp = $this->getDb()->prepare($sqlEmp);
            $stmtEmp->execute([
                ':nombre'           => $data['nombre'],
                ':primer_apellido'  => $data['primer_apellido'],
                ':segundo_apellido' => $data['segundo_apellido'],
                ':fecha_nacimiento' => $data['fecha_nacimiento'],
                ':rfc'              => $data['rfc'],
                ':curp'             => $data['curp'],
                ':id_municipio'     => $data['id_municipio'],
                ':id_negocio'       => $data['id_negocio'],
                ':img'           => $img_final, // actualizar con el nuevo nombre de imagen o mantener el actual
                ':id_e'             => $id_empleado
            ]);

            $this->getDb()->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->getDb()->inTransaction()) {
                $this->getDb()->rollBack();
            }
            echo "ERROR SQL: " . $e->getMessage();
            error_log("Error en Actualizar: " . $e->getMessage());
            return false;
        }
    }

    public function borrar($id_empleado)
    {
        //$this->conectar();
        $sql = "DELETE FROM empleado WHERE id_empleado = :id_empleado";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindParam(":id_empleado", $id_empleado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }
}
?>