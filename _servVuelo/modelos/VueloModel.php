
<?php
require_once 'Basedatos.php';

class VueloModel extends Basedatos
{
    private $table;
    private $conexion;
    public function __construct()
    {
        $this->table = "vuelo";
        $this->conexion = $this->getConexion();
    }


    public function getAll()
    {
        $objetosVuelos = array();

        try {
            $sql = "SELECT 
                    v.identificador,
                    ao.codaeropuerto AS aeropuerto_origen,
                    ao.nombre AS nombre_origen,
                    ao.pais AS pais_origen,
                    ad.codaeropuerto AS aeropuerto_destino,
                    ad.nombre AS nombre_destino,
                    ad.pais AS pais_destino,
                    v.tipovuelo,
                    COUNT(p.idpasaje) AS num_pasajeros
                FROM $this->table v
                JOIN aeropuerto ao ON v.aeropuertoorigen = ao.codaeropuerto
                JOIN aeropuerto ad ON v.aeropuertodestino = ad.codaeropuerto
                LEFT JOIN pasaje p ON v.identificador = p.identificador
                GROUP BY v.identificador";

            $statement = $this->conexion->query($sql);
            $registros = $statement->fetchAll(PDO::FETCH_ASSOC);
            $statement = null;

            foreach ($registros as $reg) {
                $v = new stdClass();

                $v->identificador = $reg["identificador"];
                $v->aeropuerto_origen = $reg["aeropuerto_origen"];
                $v->nombre_origen = $reg["nombre_origen"];
                $v->pais_origen = $reg["pais_origen"];
                $v->aeropuerto_destino = $reg["aeropuerto_destino"];
                $v->nombre_destino = $reg["nombre_destino"];
                $v->pais_destino = $reg["pais_destino"];
                $v->tipovuelo = $reg["tipovuelo"];
                $v->num_pasajeros = $reg["num_pasajeros"];

                array_push($objetosVuelos, $v);
            }

            return $objetosVuelos;
        } catch (PDOException $e) {
            return "ERROR AL CARGAR.<br>" . $e->getMessage();
        }
    }
    public function getVuelo($id)
    {
        try {
            $sql = "SELECT 
                    v.identificador,
                    ao.codaeropuerto AS aeropuerto_origen,
                    ao.nombre AS nombre_origen,
                    ao.pais AS pais_origen,
                    ad.codaeropuerto AS aeropuerto_destino,
                    ad.nombre AS nombre_destino,
                    ad.pais AS pais_destino,
                    v.tipovuelo,
                    COUNT(p.idpasaje) AS num_pasajeros
                FROM $this->table v
                JOIN aeropuerto ao ON v.aeropuertoorigen = ao.codaeropuerto
                JOIN aeropuerto ad ON v.aeropuertodestino = ad.codaeropuerto
                LEFT JOIN pasaje p ON v.identificador = p.identificador
                WHERE v.identificador = ?
                GROUP BY v.identificador";

            $sentencia = $this->conexion->prepare($sql);
            $sentencia->bindParam(1, $id);
            $sentencia->execute();

            $row = $sentencia->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $v = new stdClass();

                $v->identificador = $row["identificador"];
                $v->aeropuerto_origen = $row["aeropuerto_origen"];
                $v->nombre_origen = $row["nombre_origen"];
                $v->pais_origen = $row["pais_origen"];
                $v->aeropuerto_destino = $row["aeropuerto_destino"];
                $v->nombre_destino = $row["nombre_destino"];
                $v->pais_destino = $row["pais_destino"];
                $v->tipovuelo = $row["tipovuelo"];
                $v->num_pasajeros = $row["num_pasajeros"];

                return $v;
            }

            return "SIN DATOS";
        } catch (PDOException $e) {
            return "ERROR AL CARGAR.<br>" . $e->getMessage();
        }
    }
}
