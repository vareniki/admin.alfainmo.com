<?php

/**
 * Description of IndexController
 *
 * @author dmonje
 */
class IndexController extends AppController {

    public $uses = ['Inmueble', 'Demandante'];

    /**
     * @return void
     */
    public function index() {
        $agentes = $this->viewVars['agentes'];
        $this->set('agentes', $agentes);
        $numero_agencia = $this->viewVars['agencia']['Agencia']['numero_agencia'];

		// OFICINA
		$sql = "SELECT count(*) AS total FROM inmuebles WHERE estado_inmueble_id='02' AND numero_agencia=$numero_agencia";
		$result = $this->Inmueble->query($sql);
		$this->set('oficina_captados', number_format((int) $result[0][0]['total'], 0, ',', '.'));

		$sql = "SELECT count(*) AS total FROM inmuebles WHERE estado_inmueble_id='01' AND numero_agencia=$numero_agencia";
		$result = $this->Inmueble->query($sql);
		$this->set('oficina_por_captar', number_format((int) $result[0][0]['total'], 0, ',', '.'));

		$sql = "SELECT count(*) AS total FROM inmuebles
                         WHERE estado_inmueble_id='05' AND numero_agencia=$numero_agencia";
		$result = $this->Inmueble->query($sql);
		$this->set('oficina_bajas', number_format((int) $result[0][0]['total'], 0, ',', '.'));

		$sql = "SELECT count(*) AS total FROM demandantes WHERE fecha_baja IS NULL AND numero_agencia=$numero_agencia";
		$result = $this->Demandante->query($sql);
		$demandantes_alta = $result[0][0]['total'];

		$sql = "SELECT COUNT(*) AS total FROM demandantes d1 JOIN demandas d2 ON d1.demanda_id = d2.id"
			. " WHERE d1.fecha_baja IS NULL AND numero_agencia=$numero_agencia"
			. " AND d2.tipo IS NOT NULL AND d2.tipo <> ''"
			. " AND d2.data_polygons IS NOT NULL AND d2.data_polygons <> ''"
			. " AND d2.operacion IS NOT NULL AND d2.operacion <> ''"
			. " AND (d2.habitaciones IS NOT NULL OR d2.tipo IN ('05', '06'))"
			. " AND (d2.banos IS NOT NULL OR d2.tipo IN ('05', '06'))"
			. " AND d2.precio IS NOT NULL";

		$result = $this->Demandante->query($sql);
		$demandantes_activos = $result[0][0]['total'];

		$this->set('oficina_demandantes_activos', number_format((int) $demandantes_activos, 0, ',', '.'));
		$this->set('oficina_demandantes_inactivos', number_format((int) $demandantes_alta - $demandantes_activos, 0, ',', '.'));

		$sql = "SELECT count(*) AS total FROM demandantes WHERE fecha_baja IS NOT NULL AND numero_agencia=$numero_agencia";
		$result = $this->Demandante->query($sql);
		$this->set('oficina_demandantes_baja', number_format((int) $result[0][0]['total'], 0, ',', '.'));

		//
		// TOTALES
		//
		$sql = "SELECT count(*) AS total FROM inmuebles i JOIN v_agencias_web a ON i.agencia_id = a.id WHERE i.estado_inmueble_id='02'";
		$result = $this->Inmueble->query($sql);
		$this->set('total_captados', number_format((int) $result[0][0]['total'], 0, ',', '.'));

		$sql = "SELECT count(*) AS total FROM inmuebles i JOIN v_agencias_web a ON i.agencia_id = a.id WHERE i.estado_inmueble_id='05' AND i.motivo_baja_id='VA'";
		$result = $this->Inmueble->query($sql);
		$this->set('total_bajas', number_format((int) $result[0][0]['total'], 0, ',', '.'));

		$sql = "SELECT COUNT(*) AS total FROM demandantes d1 JOIN demandas d2 ON d1.demanda_id = d2.id"
			. " JOIN agencias a ON d1.agencia_id = a.id"
			. " WHERE d1.fecha_baja IS NULL"
			. " AND d2.tipo IS NOT NULL AND d2.tipo <> ''"
			. " AND d2.data_polygons IS NOT NULL AND d2.data_polygons <> ''"
			. " AND d2.operacion IS NOT NULL AND d2.operacion <> ''"
			. " AND (d2.habitaciones IS NOT NULL OR d2.tipo IN ('05', '06'))"
			. " AND (d2.banos IS NOT NULL OR d2.tipo IN ('05', '06'))"
			. " AND d2.precio IS NOT NULL";

		$result = $this->Demandante->query($sql);
		$demandantes_activos = $result[0][0]['total'];

		$this->set('total_demandantes_activos', number_format((int) $demandantes_activos, 0, ',', '.'));
    }
}
