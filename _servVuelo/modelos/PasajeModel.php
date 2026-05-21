<?php
require_once 'Basedatos.php';
require_once 'Pasaje.php';

class PasajeModel extends Basedatos
{
    private $table;
    private $conexion;
    public function __construct()
    {
        $this->table = "pasaje";
        $this->conexion = $this->getConexion();
    }

    private function realizarComprobaciones($p)
    {
        $sqlCheck = "SELECT 
        (SELECT COUNT(*) FROM $this->table WHERE pasajerocod = ? AND identificador = ?) as existe_pasajero,
        (SELECT COUNT(*) FROM $this->table WHERE numasiento = ? AND identificador = ?) as asiento_ocupado";

        $stmt = $this->conexion->prepare($sqlCheck);
        $stmt->execute([
            $p->pasajerocod,
            $p->identificador,
            $p->numasiento,
            $p->identificador
        ]);

        $verificacion = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'pasajero_existe' => (bool)$verificacion['existe_pasajero'],
            'asiento_ocupado' => (bool)$verificacion['asiento_ocupado']
        ];
    }

    public function guardar($p)
    {
        $check = $this->realizarComprobaciones($p);

        if ($check['pasajero_existe']) {
            return "ERROR AL INSERTAR. EL PASAJERO – " . $p->pasajerocod . " - YA ESTÁ EN EL VUELO –" . $p->identificador . "-.";
        }

        if ($check['asiento_ocupado']) {
            return "ERROR AL INSERTAR. EL NÚMERO DE ASIENTO –" . $p->numasiento . "- YA ESTÁ OCUPADO EN EL VUELO –" . $p->identificador . "-";
        }

        try {
            $sql = "INSERT INTO $this->table (pasajerocod, identificador, numasiento, clase, pvp) VALUES (?, ?, ?, ?, ?)";
            $this->conexion->prepare($sql)->execute([
                $p->pasajerocod,
                $p->identificador,
                $p->numasiento,
                $p->clase,
                $p->pvp
            ]);
            return "REGISTRO INSERTADO CORRECTAMENTE.";
        } catch (PDOException $e) {
            return "ERROR SQL: " . $e->getMessage();
        }
    }


    public function borrarPasaje($id)
    {
        try {
            $sql = "DELETE FROM $this->table WHERE idpasaje = ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$id]);

            if ($stmt->rowCount() > 0) {
                return "REGISTRO BORRADO CORRECTAMENTE.";
            } else {
                return "ERROR: EL PASAJE CON ID $id NO EXISTE.";
            }
        } catch (PDOException $e) {
            return "ERROR AL BORRAR: " . $e->getMessage();
        }
    }


    public function actualizarPasaje( $p)
    {
        $check = $this->realizarComprobaciones($p);

        if ($check['pasajero_existe']) {
            return "ERROR AL ACTUALIZAR. EL PASAJERO – " . $p->pasajerocod . " - YA ESTÁ EN EL VUELO –" . $p->identificador . "-.";
        }

        if ($check['asiento_ocupado']) {
            return "ERROR AL ACTUALIZAR. EL NÚMERO DE ASIENTO –" . $p->numasiento . "- YA ESTÁ OCUPADO EN EL VUELO –" . $p->identificador . "-";
        }

        try {
            $sql = "UPDATE $this->table 
                SET pasajerocod = ?, identificador = ?, numasiento = ?, clase = ?, pvp = ? 
                WHERE idpasaje = ?";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([
                $p->pasajerocod,
                $p->identificador,
                $p->numasiento,
                $p->clase,
                $p->pvp,
                $p->idpasaje
            ]);

            return "REGISTRO ACTUALIZADO CORRECTAMENTE.";
        } catch (PDOException $e) {
            return "ERROR SQL: " . $e->getMessage();
        }
    }
}
