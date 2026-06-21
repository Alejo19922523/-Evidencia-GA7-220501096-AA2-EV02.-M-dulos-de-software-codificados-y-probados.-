<?php headerAdmin($data); ?>

<!-- Modal: formulario HTML de registro de ENTRADA de vehiculo -->
<div class="modal fade" id="modalIngresoVehiculo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header headerRegister">
                <h5 class="modal-title">Registrar entrada de vehículo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formIngresoVehiculo" name="formIngresoVehiculo">
                    <div class="form-group">
                        <label class="control-label">Placa del vehículo</label>
                        <input class="form-control" id="txtPlacaIngreso" name="txtPlacaIngreso"
                               type="text" maxlength="10" placeholder="Ej: ABC123" required>
                        <small class="form-text text-muted">
                            El vehículo debe estar previamente registrado en el módulo "Registro Vehículos".
                        </small>
                    </div>
                    <div class="tile-footer">
                        <button id="btnGuardarIngreso" class="btn btn-primary" type="submit">
                            <i class="fa fa-fw fa-lg fa-check-circle"></i>
                            <span>Registrar entrada</span>
                        </button>&nbsp;&nbsp;
                        <a class="btn btn-secondary" data-dismiss="modal">
                            <i class="fa fa-fw fa-lg fa-times-circle"></i>Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fas fa-car"></i> <?= $data['page_title'] ?>
                <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#modalIngresoVehiculo">
                    <i class="fas fa-plus-circle"></i> Registrar entrada
                </button>
            </h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="<?= base_url(); ?>ingresoVehiculos/index"><?= $data['page_title'] ?></a></li>
        </ul>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="tile">
                <div class="tile-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="tableIngresoVehiculos">
                            <thead>
                                <tr>
                                    <th>Ticket</th>
                                    <th>Placa</th>
                                    <th>Tipo Vehículo</th>
                                    <th>Bloque</th>
                                    <th>Fecha</th>
                                    <th>Hora Ingreso</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php footerAdmin($data); ?>
