<?php

class IngresoVehiculosModel extends Mysql
{
    public function __construct()
    {
        parent::__construct();
    }

    // Lista los tickets activos (vehiculos actualmente en el parqueadero)
    public function selectIngresosActivos()
    {
        $sql = "SELECT t.id_ticket, t.fk_placa, tv.nom_vehiculo, t.fecha, t.hora_entrada, t.estado,
                       b.numero_bloque
                FROM ticket t
                INNER JOIN vehiculo v ON v.placa = t.fk_placa
                INNER JOIN tipo_vehiculo tv ON tv.id_tp_vehiculo = v.fk_id_tp_vehiculo
                LEFT JOIN ticket_bloque tb ON tb.pk_fk_id_ticket = t.id_ticket
                LEFT JOIN bloque b ON b.id_bloque = tb.pk_fk_id_bloque
                WHERE t.estado = 'ACTIVO'
                ORDER BY t.id_ticket DESC";
        return $this->select_all($sql);
    }

    // Historial completo (activos + finalizados)
    public function selectIngresos()
    {
        $sql = "SELECT t.id_ticket, t.fk_placa, tv.nom_vehiculo, t.fecha, t.hora_entrada,
                       t.hora_salida, t.total_tiempo, t.estado
                FROM ticket t
                INNER JOIN vehiculo v ON v.placa = t.fk_placa
                INNER JOIN tipo_vehiculo tv ON tv.id_tp_vehiculo = v.fk_id_tp_vehiculo
                ORDER BY t.id_ticket DESC";
        return $this->select_all($sql);
    }

    // Busca el vehiculo por placa para validar que exista y traer su dueño
    public function selectVehiculoPorPlaca(string $placa)
    {
        $sql = "SELECT v.placa, v.fk_num_documento, v.fk_id_tp_documento, v.fk_id_tp_vehiculo,
                       tv.nom_vehiculo
                FROM vehiculo v
                INNER JOIN tipo_vehiculo tv ON tv.id_tp_vehiculo = v.fk_id_tp_vehiculo
                WHERE v.placa = '" . $this->connectionEscape($placa) . "'";
        return $this->select($sql);
    }

    // Verifica si la placa ya tiene un ticket activo (ya esta dentro del parqueadero)
    public function tieneIngresoActivo(string $placa)
    {
        $sql = "SELECT id_ticket FROM ticket
                WHERE fk_placa = '" . $this->connectionEscape($placa) . "' AND estado = 'ACTIVO'";
        return $this->select($sql);
    }

    // Busca un bloque disponible (estado = 1 -> libre) para el tipo de vehiculo
    public function selectBloqueDisponible(int $idTpVehiculo)
    {
        $sql = "SELECT id_bloque FROM bloque
                WHERE fk_id_tp_vehiculo = $idTpVehiculo AND estado = 1
                LIMIT 1";
        return $this->select($sql);
    }

    // Registra la entrada de un vehiculo
    public function insertIngreso(string $placa)
    {
        $vehiculo = $this->selectVehiculoPorPlaca($placa);
        if (empty($vehiculo)) {
            return 'not_found';
        }

        $activo = $this->tieneIngresoActivo($placa);
        if (!empty($activo)) {
            return 'exist';
        }

        $bloque = $this->selectBloqueDisponible((int)$vehiculo['fk_id_tp_vehiculo']);
        if (empty($bloque)) {
            return 'no_space';
        }

        $sql = "INSERT INTO ticket
                    (id_ticket, fk_num_documento, fk_id_tp_documento, fk_placa, fecha, hora_entrada, estado)
                VALUES (NULL, ?, ?, ?, CURDATE(), CURTIME(), 'ACTIVO')";
        $arrData = [
            $vehiculo['fk_num_documento'],
            (int)$vehiculo['fk_id_tp_documento'],
            $placa
        ];
        $insertado = $this->insert($sql, $arrData);

        if ($insertado) {
            $idTicket = $this->select("SELECT MAX(id_ticket) AS id FROM ticket")['id'];

            $sqlTb = "INSERT INTO ticket_bloque (pk_fk_id_ticket, pk_fk_id_bloque) VALUES (?, ?)";
            $this->insert($sqlTb, [(int)$idTicket, (int)$bloque['id_bloque']]);

            $sqlBloque = "UPDATE bloque SET estado = 0 WHERE id_bloque = ?";
            $this->update($sqlBloque, [(int)$bloque['id_bloque']]);

            return 'ok';
        }
        return 'error';
    }

    // Registra la salida de un vehiculo y libera el bloque
    public function registrarSalida(int $idTicket)
    {
        $ticket = $this->select("SELECT * FROM ticket WHERE id_ticket = $idTicket AND estado = 'ACTIVO'");
        if (empty($ticket)) {
            return 'not_found';
        }

        $sql = "UPDATE ticket
                SET hora_salida = CURTIME(),
                    total_tiempo = TIMEDIFF(CURTIME(), hora_entrada),
                    estado = 'FINALIZADO'
                WHERE id_ticket = ?";
        $actualizado = $this->update($sql, [$idTicket]);

        if ($actualizado) {
            $bloque = $this->select(
                "SELECT pk_fk_id_bloque FROM ticket_bloque WHERE pk_fk_id_ticket = $idTicket"
            );
            if (!empty($bloque)) {
                $this->update(
                    "UPDATE bloque SET estado = 1 WHERE id_bloque = ?",
                    [(int)$bloque['pk_fk_id_bloque']]
                );
            }
            return 'ok';
        }
        return 'error';
    }

    // Pequeño helper de escape ya que select()/select_all() no usan prepared statements
    private function connectionEscape(string $value): string
    {
        return addslashes(trim($value));
    }
}
?>
