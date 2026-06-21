-- =====================================================================
-- Migracion: soporte para el modulo "Ingreso de Vehiculos"
-- Motivo: la tabla `ticket` original no permite asociar el vehiculo (placa),
-- la fecha del registro, ni dejar abierta la hora de salida mientras el
-- vehiculo permanece parqueado. Ejecutar este script DESPUES de parkinsoft.sql
-- =====================================================================

USE parkingsoft;

ALTER TABLE ticket
    ADD COLUMN fk_placa VARCHAR(10) NULL AFTER fk_id_tp_documento,
    ADD COLUMN fecha DATE NOT NULL DEFAULT (CURRENT_DATE) AFTER fk_placa,
    ADD COLUMN estado VARCHAR(15) NOT NULL DEFAULT 'ACTIVO' AFTER total_tiempo,
    MODIFY hora_salida TIME NULL,
    MODIFY total_tiempo TIME NULL;

ALTER TABLE ticket
    ADD CONSTRAINT fk_ticket_placa FOREIGN KEY (fk_placa) REFERENCES vehiculo (placa) ON UPDATE CASCADE;

-- id_ticket se vuelve autoincremental para que el modelo no tenga que calcularlo
ALTER TABLE ticket MODIFY id_ticket INT NOT NULL AUTO_INCREMENT;
