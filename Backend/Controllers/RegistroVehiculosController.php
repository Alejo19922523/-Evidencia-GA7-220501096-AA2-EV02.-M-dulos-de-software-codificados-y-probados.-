<?php

class RegistroVehiculosController
{
    private $model;

    public function __construct()
    {
        $this->model = new RegistroVehiculosModel();
    }

    // GET /registroVehiculos/selectVehiculos
    public function selectVehiculos()
    {
        $data = $this->model->selectVehiculos();
        if (!empty($data)) {
            response('success', $data);
        } else {
            response('empty', [], 'No hay vehículos registrados');
        }
    }
}
?>
