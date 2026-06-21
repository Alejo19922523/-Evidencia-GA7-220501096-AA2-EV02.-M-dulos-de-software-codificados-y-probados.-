/* =========================================================================
   functions_ingresoVehiculos.js
   Conecta el formulario HTML (modalIngresoVehiculo) y la tabla de la vista
   ingresoVehiculos.php con el IngresoVehiculosController (Backend).
   ========================================================================= */

$(document).ready(function () {
    if ($('#tableIngresoVehiculos').length) {
        cargarIngresosActivos();
    }

    // Envio del formulario HTML de registro de entrada (POST)
    $('#formIngresoVehiculo').on('submit', function (e) {
        e.preventDefault();
        registrarEntrada();
    });
});

// GET -> trae los vehiculos actualmente parqueados y arma la tabla
function cargarIngresosActivos() {
    $.ajax({
        url: base_url + 'ingresoVehiculos/selectIngresosActivos',
        type: 'GET',
        dataType: 'json',
        beforeSend: function () {
            $('#tableIngresoVehiculos tbody').html(
                '<tr><td colspan="8" class="text-center">Cargando...</td></tr>'
            );
        },
        success: function (resp) {
            pintarTablaIngresos(resp.data || []);
        },
        error: function () {
            $('#tableIngresoVehiculos tbody').html(
                '<tr><td colspan="8" class="text-center">Error al consultar el servidor</td></tr>'
            );
        }
    });
}

function pintarTablaIngresos(lista) {
    var tbody = $('#tableIngresoVehiculos tbody');
    tbody.empty();

    if (!lista.length) {
        tbody.html('<tr><td colspan="8" class="text-center">No hay vehículos en el parqueadero</td></tr>');
        return;
    }

    lista.forEach(function (item) {
        var fila = '<tr>' +
            '<td>' + item.id_ticket + '</td>' +
            '<td>' + item.fk_placa + '</td>' +
            '<td>' + item.nom_vehiculo + '</td>' +
            '<td>' + (item.numero_bloque ?? '-') + '</td>' +
            '<td>' + item.fecha + '</td>' +
            '<td>' + item.hora_entrada + '</td>' +
            '<td><span class="badge badge-success">' + item.estado + '</span></td>' +
            '<td>' +
            '<button class="btn btn-sm btn-warning" onclick="registrarSalida(' + item.id_ticket + ')">' +
            '<i class="fa fa-sign-out-alt"></i> Salida</button>' +
            '</td>' +
            '</tr>';
        tbody.append(fila);
    });
}

// POST -> registra la entrada del vehiculo a partir del formulario HTML
function registrarEntrada() {
    var placa = $('#txtPlacaIngreso').val().trim();

    if (placa === '') {
        sweetAlertError('La placa es obligatoria');
        return;
    }

    $.ajax({
        url: base_url + 'ingresoVehiculos/insertIngreso',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ placa: placa }),
        dataType: 'json',
        success: function (resp) {
            if (resp.status === 'success') {
                $('#modalIngresoVehiculo').modal('hide');
                $('#formIngresoVehiculo')[0].reset();
                cargarIngresosActivos();
                sweetAlertSuccess(resp.message);
            } else {
                sweetAlertError(resp.message);
            }
        },
        error: function () {
            sweetAlertError('Error de conexión con el servidor');
        }
    });
}

// POST -> registra la salida de un vehiculo dado su id_ticket
function registrarSalida(idTicket) {
    $.ajax({
        url: base_url + 'ingresoVehiculos/registrarSalida',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ id_ticket: idTicket }),
        dataType: 'json',
        success: function (resp) {
            if (resp.status === 'success') {
                cargarIngresosActivos();
                sweetAlertSuccess(resp.message);
            } else {
                sweetAlertError(resp.message);
            }
        },
        error: function () {
            sweetAlertError('Error de conexión con el servidor');
        }
    });
}

// Helpers de notificacion (usa sweetalert si esta disponible, si no, alert nativo)
function sweetAlertSuccess(msg) {
    if (typeof swal === 'function') {
        swal('Éxito', msg, 'success');
    } else {
        alert(msg);
    }
}

function sweetAlertError(msg) {
    if (typeof swal === 'function') {
        swal('Atención', msg, 'warning');
    } else {
        alert(msg);
    }
}
