

<?php

class TipoVehiculoController
{
    private $model;

    public function __construct()
    {
        $this->model = new TipoVehiculoModel();
    }

    // GET /tipoVehiculo/index
    public function index()
    {
        $data['page_title'] = 'Tipo de Vehículo';
        $this->load->view('tipoVehiculo/index', $data);
    }

    // GET /tipoVehiculo/selectTipoVehiculos
    public function selectTipoVehiculos()
    {
        $data = $this->model->selectTipoVehiculos();
        if (!empty($data)) {
            response('success', $data);
        } else {
            response('empty', [], 'No hay tipos de vehículo');
        }
    }

    // GET /tipoVehiculo/selectTpVehiculo
    public function selectTpVehiculo()
    {
        $data = $this->model->selectTpVehiculo();
        response('success', $data);
    }

    // POST /tipoVehiculo/insertTpVehiculo
    public function insertTpVehiculo()
    {
        $body = getJsonBody();
        $result = $this->model->InsertTpVehiculo(clean($body['nom_vehiculo'] ?? ''));

        if ($result === 'exist') {
            response('exist', null, 'Ese tipo de vehículo ya existe');
        } elseif ($result) {
            response('success', null, 'Tipo de vehículo creado');
        } else {
            response('error', null, 'Error al crear tipo de vehículo');
        }
    }

    // PUT /tipoVehiculo/updateTpVehiculo
    public function updateTpVehiculo()
    {
        $body = getJsonBody();
        $result = $this->model->updateTpVehiculo(
            (int)($body['id_tp_vehiculo'] ?? 0),
            clean($body['nom_vehiculo']   ?? '')
        );

        if ($result === 'exist') {
            response('exist', null, 'Ese nombre ya existe');
        } elseif ($result) {
            response('success', null, 'Tipo de vehículo actualizado');
        } else {
            response('error', null, 'Error al actualizar');
        }
    }

    // DELETE /tipoVehiculo/deleteTipoVehiculo/{id}
    public function deleteTipoVehiculo(string $id)
    {
        $result = $this->model->deleteTipoVehiculo((int)$id);
        if ($result === 'exist') {
            response('exist', null, 'Tiene tarifas asociadas, no se puede eliminar');
        } elseif ($result === 'ok') {
            response('success', null, 'Tipo de vehículo eliminado');
        } else {
            response('error', null, 'Error al eliminar');
        }
    }
}
?>
💡