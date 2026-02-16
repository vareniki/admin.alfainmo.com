<?php

App::uses('SessionComponent', 'Controller');

class PersonasInfoComponent extends SessionComponent {

	/**
	 * @param $texto
	 * @return array|string|string[]|null
	 */
	private static function filtrarCaracteresNoLatinos($texto) {
		return preg_replace('/[^\p{Latin}\p{N}\p{P}\p{Z}]/u', '', $texto);
	}

	/**
     * @param $request
     * @param $modelo
     * @return array
     */
    public function crearBusqueda($request, $modelo) {
        /**
         *  operacion, texto
         */
        $conditions = [];

        if (!empty($request['q'])) {
            $qs = explode(' ', strtolower($request['q']));
			$qs = self::filtrarCaracteresNoLatinos($qs);
            foreach ($qs as $q) {
                $q = trim($q);
                if (strlen($q) < 3) {
                    continue;
                }
                $q = str_replace("'", "''", $q);

                if (strpos($q, '/') !== false) {
                    $ref = explode('/', $q);
                    if (count($ref) >= 2) {

                        switch ($modelo) {
                            case 'Agente':
                                $conditions[] = array('Agente.numero_agencia' => (int) $ref[0], 'Agente.codigo' => (int) $ref[1]);
                                break;
                            case 'Propietario':
                                $conditions[] = array('Inmueble.numero_agencia' => (int) $ref[0], 'Inmueble.codigo' => (int) $ref[1]);
                                break;
                            case 'Demandante':
                                $conditions[] = array('Demandante.numero_agencia' => (int) $ref[0], 'Demandante.codigo' => (int) $ref[1]);
                                break;
                        }
                    }
                    continue;
                }

                $subcond = [];
                $subcond[]["$modelo.nombre_contacto LIKE"] = "%$q%";
                $subcond[]["$modelo.poblacion LIKE"] = "%$q%";
                $subcond[]["$modelo.provincia LIKE"] = "%$q%";
                $subcond[]["$modelo.telefono1_contacto LIKE"] = "%$q%";
                $subcond[]["$modelo.telefono2_contacto LIKE"] = "%$q%";
                $subcond[]["$modelo.observaciones LIKE"] = "%$q%";

                if ($modelo == 'Agente') {
                    $subcond[]["Agencia.nombre_agencia LIKE"] = "%$q%";
                }

                if ($modelo == 'Demandante') {
                    $subcond[]["Agente.nombre_contacto LIKE"] = "%$q%";
                }

                $conditions[]['OR'] = $subcond;
            }
        }

        if (!empty($request['clasificacion'])) {
            $conditions['clasificacion_demandante_id'] = $request['clasificacion'];
        }

        if (!isset($request['inc_bajas'])) {
            switch ($modelo) {
                case 'Agente':
                    $conditions[]['AND'] = array('User.active' => 't');
                    break;
                case 'Propietario':
                    $conditions[]['AND'] = array('Inmueble.fecha_baja IS NULL');
                    break;
            }
        }

        if ($modelo == 'Demandante') {
            // Demandantes
            if (!isset($request['inc_bajas']) || $request['inc_bajas'] != 't') {
                $conditions[]['AND'] = array('Demandante.fecha_baja IS NULL');
            }
            if (isset($request['financiacion']) && $request['financiacion'] == 't') {
                $conditions[]['AND'] = ['Demandante.necesita_financiacion' => 't'];
            }
            if (isset($request['tipo']) && !empty($request['tipo'])) {
                $conditions[]['AND'] = ['Demanda.tipo' => $request['tipo']];
            }
            if (isset($request['subtipo']) && !empty($request['subtipo'])) {
                $conditions[]['AND'] = ['Demanda.subtipo' => $request['subtipo']];
            }
            if (isset($request['operacion']) && !empty($request['operacion'])) {
                $conditions[]['AND'] = ['Demanda.operacion' => $request['operacion']];
            }
            if (isset($request['habitaciones']) && !empty($request['habitaciones'])) {
                $conditions[]['AND'] = ['Demanda.habitaciones' => $request['habitaciones']];
            }
            if (isset($request['banos']) && !empty($request['banos'])) {
                $conditions[]['AND'] = ['Demanda.banos' => $request['banos']];
            }
            if (isset($request['garaje']) && $request['garaje'] == 't') {
                $conditions[]['AND'] = ['Demanda.con_garaje' => 't'];
            }
            if (isset($request['ascensor']) && $request['ascensor'] == 't') {
                $conditions[]['AND'] = ['Demanda.con_ascensor' => 't'];
            }
            if (isset($request['trastero']) && $request['trastero'] == 't') {
                $conditions[]['AND'] = ['Demanda.con_trastero' => 't'];
            }
            if (isset($request['piscina']) && $request['piscina'] == 't') {
                $conditions[]['AND'] = ['Demanda.con_piscina' => 't'];
            }
            if (isset($request['aire']) && $request['aire'] == 't') {
                $conditions[]['AND'] = ['Demanda.con_aire' => 't'];
            }
            if (isset($request['no_bajo']) && $request['no_bajo'] == 't') {
                $conditions[]['AND'] = ['Demanda.no_bajo' => 't'];
            }
            if (isset($request['no_ultimo']) && $request['no_ultimo'] == 't') {
                $conditions[]['AND'] = ['Demanda.no_ultimo' => 't'];
            }
            if (isset($request['anios']) && !empty($request['anios'])) {
                $conditions[]['AND'] = ['Demanda.anios' => $request['anios']];
            }
            if (isset($request['estado_conservacion']) && !empty($request['estado_conservacion'])) {
                $conditions[]['AND'] = ['Demanda.estado_conservacion' => $request['estado_conservacion']];
            }
            if (isset($request['tipo_equipamiento']) && !empty($request['tipo_equipamiento'])) {
                $conditions[]['AND'] = ['Demanda.tipo_equipamiento' => $request['tipo_equipamiento']];
            }
            if (isset($request['tipo_calefaccion']) && !empty($request['tipo_calefaccion'])) {
                $conditions[]['AND'] = ['Demanda.tipo_calefaccion' => $request['tipo_calefaccion']];
            }
            if (isset($request['precio_min']) && !empty($request['precio_min'])) {
                $precioMin = (int) $request['precio_min'];
                $conditions[]['AND'] = ["Demanda.precio_min >= $precioMin"];
            }
            if (isset($request['precio']) && !empty($request['precio'])) {
                $precioMax = (int) $request['precio'];
                $conditions[]['AND'] = ["Demanda.precio <= $precioMax"];
            }
            if (isset($request['mascotas']) && $request['mascotas'] == 't') {
                $conditions[]['AND'] = ['Demanda.mascotas' => 't'];
            }
            if (isset($request['con_terraza']) && $request['con_terraza'] == 't') {
                $conditions[]['AND'] = ['Demanda.con_terraza' => 't'];
            }
            // Demanda activa
            if (isset($request['demanda_activa']) && $request['demanda_activa'] == 't') {
                $conditions[]['AND'] = array('Demanda.data_polygons IS NOT NULL AND TRIM(Demanda.data_polygons) <> \'\'');
                $conditions[]['AND'] = array('Demanda.tipo IS NOT NULL AND TRIM(Demanda.tipo) <> \'\'');
                $conditions[]['AND'] = array('Demanda.operacion IS NOT NULL AND TRIM(Demanda.operacion) <> \'\'');
                $conditions[]['AND'] = array('(Demanda.habitaciones IS NOT NULL OR Demanda.tipo IN (\'05\', \'06\'))');
                $conditions[]['AND'] = array('(Demanda.banos IS NOT NULL OR Demanda.tipo IN (\'05\', \'06\'))');
                $conditions[]['AND'] = array('Demanda.precio IS NOT NULL');
            }
        } else if ($modelo == 'Agente') {
            $conditions[]['AND'] = ['Agencia.active' => 't'];
        }

        return $conditions;
    }

    /**
     * @param $profile
     * @param $inmueble
     * @param $agencia
     * @param $agente
     * @return bool
     */
    public function canEdit($profile, $inmueble, $agencia, $agente) {

        if ($profile['is_consultor']) {
            return false;
        }

        if ($profile['is_central']) {
            return true;
        }

        if (($profile['is_agencia'] || $profile['is_coordinador']) && $agencia['Agencia']['id'] == $inmueble['Inmueble']['agencia_id']) {
            return true;
        }

        if ($profile['is_agente'] && $agente['Agente']['id'] == $inmueble['Inmueble']['agente_id']) {
            return true;
        }
        return false;
    }
}
