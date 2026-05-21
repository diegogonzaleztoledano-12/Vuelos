<?php
require_once 'Basedatos.php';

class PasajeroModel extends Basedatos
{
    private $table;
    private $conexion;

    public function __construct()
    {
        $this->table = "pasajero";
        $this->conexion = $this->getConexion();
    }

    public function getAll()
    {
        $objetosPasajeros = array();

        try {
            $sql = "SELECT 
                    pasajerocod,
                    nombre,
                    tlf,
                    direccion,
                    pais
                FROM $this->table";

            $statement = $this->conexion->query($sql);
            $registros = $statement->fetchAll(PDO::FETCH_ASSOC);
            $statement = null;

            foreach ($registros as $reg) {
                $p = new stdClass();

                $p->pasajerocod = $reg["pasajerocod"];
                $p->nombre = $reg["nombre"];
                $p->tlf = $reg["tlf"];
                $p->direccion = $reg["direccion"];
                $p->pais = $reg["pais"];

                array_push($objetosPasajeros, $p);
            }

            return $objetosPasajeros;
        } catch (PDOException $e) {
            return "ERROR AL CARGAR.<br>" . $e->getMessage();
        }
    }

    public function getPasajero($id)
    {
        try {
            $sql = "SELECT 
                    pasajerocod,
                    nombre,
                    tlf,
                    direccion,
                    pais
                FROM $this->table
                WHERE pasajerocod = ?";

            $sentencia = $this->conexion->prepare($sql);
            $sentencia->bindParam(1, $id);
            $sentencia->execute();

            $row = $sentencia->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $p = new stdClass();

                $p->pasajerocod = $row["pasajerocod"];
                $p->nombre = $row["nombre"];
                $p->tlf = $row["tlf"];
                $p->direccion = $row["direccion"];
                $p->pais = $row["pais"];

                return $p;
            }

            return "SIN DATOS";

        } catch (PDOException $e) {
            return "ERROR AL CARGAR.<br>" . $e->getMessage();
        }
    }

    public function getPasajerosPorPasaje($idpasaje)
    {
        try {
            $sql = "SELECT 
                    pa.pasajerocod,
                    pa.nombre,
                    pa.tlf,
                    pa.direccion,
                    pa.pais
                FROM $this->table pa
                JOIN pasaje ps ON pa.pasajerocod = ps.pasajerocod
                WHERE ps.idpasaje = ?";

            $sentencia = $this->conexion->prepare($sql);
            $sentencia->bindParam(1, $idpasaje);
            $sentencia->execute();

            $row = $sentencia->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $p = new stdClass();

                $p->pasajerocod = $row["pasajerocod"];
                $p->nombre = $row["nombre"];
                $p->tlf = $row["tlf"];
                $p->direccion = $row["direccion"];
                $p->pais = $row["pais"];

                return $p;
            }

            return "SIN DATOS";

        } catch (PDOException $e) {
            return "ERROR AL CARGAR.<br>" . $e->getMessage();
        }
    }
}
