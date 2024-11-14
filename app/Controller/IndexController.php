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

        $sql = "SELECT count(*) AS total FROM inmuebles WHERE estado_inmueble_id='02' AND numero_agencia=$numero_agencia";
        $result = $this->Inmueble->query($sql);
        $this->set('total_captados', $result[0][0]['total']);

        $sql = "SELECT count(*) AS total FROM inmuebles WHERE estado_inmueble_id='01' AND numero_agencia=$numero_agencia";
        $result = $this->Inmueble->query($sql);
        $this->set('total_por_captar', $result[0][0]['total']);

        $sql = "SELECT count(*) AS total FROM inmuebles WHERE estado_inmueble_id='05' AND numero_agencia=$numero_agencia";
        $result = $this->Inmueble->query($sql);
        $this->set('total_bajas', $result[0][0]['total']);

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

        $this->set('demandantes_activos', $demandantes_activos);
        $this->set('demandantes_inactivos', $demandantes_alta - $demandantes_activos);

        $sql = "SELECT count(*) AS total FROM demandantes WHERE fecha_baja IS NOT NULL AND numero_agencia=$numero_agencia";
        $result = $this->Demandante->query($sql);
        $this->set('demandantes_baja', $result[0][0]['total']);
    }
}
