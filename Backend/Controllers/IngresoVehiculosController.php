<?php

class IngresoVehiculosController
{
    private $model;

    public function __construct()
    {
        $this->model = new IngresoVehiculosModel();
    }

    // GET /ingresoVehiculos/index -> renderiza el formulario y la tabla
    public function index()
    {
        $data = [
            'page_title' => 'Ingreso Vehículos',
            'page_tag'   => 'Ingreso Vehículos | Parkingsoft',
        ];

        $view = __DIR__ . "/../../Frontend/Views/IngresoVehiculos/ingresoVehiculos.php";
        if (file_exists($view)) {
            require_once $view;
        } else {
            echo json_encode(["status" => "error", "message" => "Vista no encontrada"]);
        }
    }

    // GET /ingresoVehiculos/selectIngresosActivos -> vehiculos actualmente parqueados
    public function selectIngresosActivos()
    {
        $data = $this->model->selectIngresosActivos();
        if (!empty($data)) {
            response('success', $data);
        } else {
            response('empty', [], 'No hay vehículos en el parqueadero');
        }
    }

    // GET /ingresoVehiculos/selectIngresos -> historial completo (activos + finalizados)
    public function selectIngresos()
    {
        $data = $this->model->selectIngresos();
        if (!empty($data)) {
            response('success', $data);
        } else {
            response('empty', [], 'No hay registros de ingreso');
        }
    }

    // POST /ingresoVehiculos/insertIngreso -> registra la entrada de un vehiculo
    public function insertIngreso()
    {
        $body = getJsonBody();
        $placa = strtoupper(clean($body['placa'] ?? ''));

        if (empty($placa)) {
            response('error', null, 'La placa es obligatoria');
        }

        $result = $this->model->insertIngreso($placa);

        switch ($result) {
            case 'not_found':
                response('not_found', null, 'La placa no está registrada en el sistema');
                break;
            case 'exist':
                response('exist', null, 'Este vehículo ya tiene un ingreso activo');
                break;
            case 'no_space':
                response('no_space', null, 'No hay espacios disponibles para este tipo de vehículo');
                break;
            case 'ok':
                response('success', null, 'Entrada registrada correctamente');
                break;
            default:
                response('error', null, 'Error al registrar la entrada');
        }
    }

    // POST /ingresoVehiculos/registrarSalida -> registra la salida (recibe id_ticket por JSON)
    public function registrarSalida()
    {
        $body = getJsonBody();
        $idTicket = (int)($body['id_ticket'] ?? 0);

        if ($idTicket <= 0) {
            response('error', null, 'Identificador de ticket inválido');
        }

        $result = $this->model->registrarSalida($idTicket);

        if ($result === 'not_found') {
            response('not_found', null, 'No se encontró un ingreso activo con ese identificador');
        } elseif ($result === 'ok') {
            response('success', null, 'Salida registrada correctamente');
        } else {
            response('error', null, 'Error al registrar la salida');
        }
    }
}
?>
