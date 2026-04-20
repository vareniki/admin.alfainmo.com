<?php

/**
 * Description of ApuntesController
 *
 * @author dmonje
 */
class HerramientasController extends AppController {

    public $helpers = [
        'Html' => ['className' => 'TwitterBootstrap.BootstrapHtml'],
        'Form' => ['className' => 'TwitterBootstrap.BootstrapForm'],
        'Paginator' => ['className' => 'TwitterBootstrap.BootstrapPaginator'],
        'Number',
        'App',
        'Inmuebles'];

    public $components = ['Herramientas'];
    public $uses = ['Inmueble', 'Demandante', 'TipoPiso', 'TipoChalet', 'TipoOficina', 'TipoGaraje',
        'TipoTerreno', 'TipoContrato', 'Evento', 'TipoEvento', 'EstadoInmueble', 'Propietario', 'Agencia', 'VImgInmuebleDestacado', 'InmuebleDestacado'];
    private static $estados_conservacion = ['01' => 'a reformar', '02' => 'buen estado', '03' => 'promoción obra nueva'];
    private static $interior_exterior = ['01' => 'exterior', '02' => 'interior', '03' => 'mixto'];

    /**
     * @return mixed
     */
    private function getTiposContrato() {
        $CI = $this;
        return $this->Alfa->getTypologyInfo('TipoContrato', function () use ($CI) {
                    return $CI->TipoContrato->find('all', array('order' => 'id', 'callbacks' => false));
                });
    }

    /**
     * @return mixed
     */
    private function getTiposEstado() {
        $CI = $this;
        return $this->Alfa->getTypologyInfo('EstadoInmueble', function () use ($CI) {
                    return $CI->EstadoInmueble->find('all', array('order' => 'id', 'callbacks' => false));
                });
    }

    /**
     * @param $conditions
     * @return mixed
     */
    private function getEventos($conditions, $cambios = false) {

        if (!$this->isCentral()) {
            $conditions['Evento.agencia_id'] = $this->viewVars['agencia']['Agencia']['id'];
        }

        if (!$cambios) {
            $conditions[] = 'TipoEvento.type IN (1,2)';
        } else {
            $conditions[] = 'TipoEvento.type IN (1,2,3)';
        }

        $eventos = $this->Evento->find('all', array(
            'recursive' => 1,
            'order' => 'fecha DESC',
            'conditions' => $conditions,
            'fields' => array('Evento.*',
                'Agencia.id',
                'Agencia.numero_agencia',
                'Agencia.nombre_agencia',
                'Propietario.id',
                'Propietario.nombre_contacto',
                'Propietario.telefono1_contacto',
                'Propietario.telefono2_contacto',
                'Propietario.email_contacto',
                'Demandante.id',
                'Demandante.nombre_contacto',
                'Demandante.telefono1_contacto',
                'Demandante.telefono2_contacto',
                'Demandante.email_contacto',
                'Agente.id',
                'Agente.nombre_contacto',
                'Inmueble.id',
                'Inmueble.numero_agencia',
                'Inmueble.codigo',
                'TipoEvento.*')
        ));
        return $eventos;
    }

    /**
     * @param $info
     * @return string
     */
    private static function getSubtipoClass($info) {
        switch ($info['Inmueble']['tipo_inmueble_id']) {
            case '01': // Piso
                $class = 'Piso';
                break;
            case '02': // Chalet/casa
                $class = 'Chalet';
                break;
            case '03': // Local
                $class = 'Local';
                break;
            case '04': // Oficina
                $class = 'Oficina';
                break;
            case '05': // Garaje
                $class = 'Garaje';
                break;
            case '06': // Terreno
                $class = 'Terreno';
                break;
            case '07': // Nave
                $class = 'Nave';
                break;
            case '08': // Otro
                $class = 'Otro';
                break;
            default:
                $class = '';
        }
        return $class;
    }

    /**
     * @param $tipo_inmueble_id
     * @param $subtipo_inmueble_id
     * @return string
     */
    private function getDemSubtipoInmueble($tipo_inmueble_id, $subtipo_inmueble_id) {

        switch ($tipo_inmueble_id) {
            case '01': // Piso
                $class = 'TipoPiso';
                $info = $this->TipoPiso->findById($subtipo_inmueble_id);
                break;
            case '02': // Chalet/casa
                $class = 'TipoChalet';
                $info = $this->TipoChalet->findById($subtipo_inmueble_id);
                break;
            case '04': // Oficina
                $class = 'TipoOficina';
                $info = $this->TipoOficina->findById($subtipo_inmueble_id);
                break;
            case '05': // Garaje
                $class = 'TipoGaraje';
                $info = $this->TipoGaraje->findById($subtipo_inmueble_id);
                break;
            case '06': // Terreno
                $class = 'TipoTerreno';
                $info = $this->TipoTerreno->findById($subtipo_inmueble_id);
                break;
        }

        $result = '';
        if (isset($class)) {
            $result = $info[$class]['description'];
        }

        return $result;
    }

    /**
     * @param $info
     * @return string
     */
    private function getInmSubtipoInmueble($info) {

        switch ($info['Inmueble']['tipo_inmueble_id']) {
            case '01': // Piso
                $class = 'TipoPiso';
                $info = $this->TipoPiso->findById($info['Piso']['tipo_piso_id']);
                break;
            case '02': // Chalet/casa
                $class = 'TipoChalet';
                $info = $this->TipoChalet->findById($info['Chalet']['tipo_chalet_id']);
                break;
            case '04': // Oficina
                $class = 'TipoOficina';
                $info = $this->TipoOficina->findById($info['Oficina']['tipo_oficina_id']);
                break;
            case '05': // Garaje
                $class = 'TipoGaraje';
                $info = $this->TipoGaraje->findById($info['Garaje']['tipo_garaje_id']);
                break;
            case '06': // Terreno
                $class = 'TipoTerreno';
                $info = $this->TipoTerreno->findById($info['Terreno']['tipo_terreno_id']);
                break;
        }

        $result = '';
        if (isset($class) && isset($info[$class]['description'])) {
            $result = $info[$class]['description'];
        }

        return $result;
    }

    private function getInmueble_piso($info) {

        if (isset(self::$estados_conservacion[$info['Piso']['estado_conservacion_id']])) {
            $estado_conservacion = self::$estados_conservacion[$info['Piso']['estado_conservacion_id']];
        } else {
            $estado_conservacion = '';
        }

        if (isset(self::$interior_exterior[$info['Piso']['interior_exterior_id']])) {
            $interior_exterior = self::$interior_exterior[$info['Piso']['interior_exterior_id']];
        } else {
            $interior_exterior = '';
        }

        return array(
            'metros' => $info['Piso']['area_total_construida'],
            'habitaciones' => $info['Piso']['numero_habitaciones'],
            'bannos' => (int) $info['Piso']['numero_banos'] + (int) $info['Piso']['numero_aseos'],
            'parking' => ( $info['Piso']['plazas_parking'] > 0 ) ? $info['Piso']['plazas_parking'] : '',
            'anio' => isset($info['Piso']['anio_construccion']) ? $info['Piso']['anio_construccion'] : null,
            'conservacion' => $estado_conservacion,
            'interior' => $interior_exterior,
            'ascensor' => ( (int) $info['Piso']['numero_ascensores'] > 0 ) ? 'S' : '',
            'certificado' => (isset($info['CalificacionEnergetica'])) ? $info['CalificacionEnergetica']['description'] : ''
        );
    }

    private function getInmueble_chalet($info) {

        if (isset(self::$estados_conservacion[$info['Chalet']['estado_conservacion_id']])) {
            $estado_conservacion = self::$estados_conservacion[$info['Chalet']['estado_conservacion_id']];
        } else {
            $estado_conservacion = '';
        }

        return array(
            'metros' => $info['Chalet']['area_total_construida'],
            'habitaciones' => $info['Chalet']['numero_habitaciones'],
            'bannos' => (int) $info['Chalet']['numero_banos'] + (int) $info['Chalet']['numero_aseos'],
            'parking' => ( $info['Chalet']['plazas_parking'] > 0 ) ? $info['Chalet']['plazas_parking'] > 0 : '',
            'anio' => isset($info['Chalet']['anio_construccion']) ? $info['Chalet']['anio_construccion'] : null,
            'conservacion' => $estado_conservacion,
            'interior' => '',
            'ascensor' => ( $info['Chalet']['con_ascensor'] == 't' ) ? 'S' : '',
            'certificado' => (isset($info['CalificacionEnergetica'])) ? $info['CalificacionEnergetica']['description'] : ''
        );
    }

    private function getInmueble_local($info) {

        if (isset(self::$estados_conservacion[$info['Local']['estado_conservacion_id']])) {
            $estado_conservacion = self::$estados_conservacion[$info['Local']['estado_conservacion_id']];
        } else {
            $estado_conservacion = '';
        }

        return array(
            'metros' => $info['Local']['area_total_construida'],
            'habitaciones' => '',
            'bannos' => $info['Local']['numero_aseos'],
            'parking' => ( $info['Local']['plazas_parking'] > 0 ) ? $info['Local']['plazas_parking'] : '',
            'anio' => isset($info['Local']['anio_construccion']) ? $info['Local']['anio_construccion'] : null,
            'conservacion' => $estado_conservacion,
            'interior' => '',
            'ascensor' => '',
            'certificado' => (isset($info['CalificacionEnergetica'])) ? $info['CalificacionEnergetica']['description'] : ''
        );
    }

    private function getInmueble_oficina($info) {

        if (isset(self::$estados_conservacion[$info['Oficina']['estado_conservacion_id']])) {
            $estado_conservacion = self::$estados_conservacion[$info['Oficina']['estado_conservacion_id']];
        } else {
            $estado_conservacion = '';
        }

        if (isset(self::$interior_exterior[$info['Oficina']['interior_exterior_id']])) {
            $interior_exterior = self::$interior_exterior[$info['Oficina']['interior_exterior_id']];
        } else {
            $interior_exterior = '';
        }

        return [
            'metros' => $info['Oficina']['area_total_construida'],
            'habitaciones' => $info['Oficina']['numero_habitaciones'],
            'bannos' => (int) $info['Oficina']['numero_banos'] + (int) $info['Oficina']['numero_aseos'],
            'parking' => ( $info['Oficina']['plazas_parking'] > 0 ) ? $info['Oficina']['plazas_parking'] : '',
            'anio' => isset($info['Oficina']['anio_construccion']) ? $info['Oficina']['anio_construccion'] : null,
            'conservacion' => $estado_conservacion,
            'interior' => $interior_exterior,
            'ascensor' => ( $info['Oficina']['numero_ascensores'] > 0 ) ? 'S' : '',
            'certificado' => (isset($info['CalificacionEnergetica'])) ? $info['CalificacionEnergetica']['description'] : ''
        ];
    }

    private function getInmueble_nave($info) {

        if (isset(self::$estados_conservacion[$info['Nave']['estado_conservacion_id']])) {
            $estado_conservacion = self::$estados_conservacion[$info['Nave']['estado_conservacion_id']];
        } else {
            $estado_conservacion = '';
        }

        return [
            'metros' => $info['Nave']['area_total_construida'],
            'habitaciones' => '',
            'bannos' => $info['Nave']['numero_aseos'],
            'parking' => ( $info['Nave']['plazas_parking'] > 0 ) ? $info['Nave']['plazas_parking'] : '',
            'anio' => isset($info['Nave']['anio_construccion']) ? $info['Nave']['anio_construccion'] : null,
            'conservacion' => $estado_conservacion,
            'interior' => '',
            'ascensor' => '',
            'certificado' => (isset($info['CalificacionEnergetica'])) ? $info['CalificacionEnergetica']['description'] : ''
        ];
    }

    private function getInmueble_garaje($info) {
        return [
            'metros' => $info['Garaje']['area_total'],
            'habitaciones' => '',
            'bannos' => '',
            'parking' => '',
            'anio' => '',
            'conservacion' => '',
            'interior' => '',
            'ascensor' => '',
            'certificado' => ''
        ];
    }

    private function getInmueble_terreno($info) {
        return [
            'metros' => $info['Terreno']['area_total'],
            'habitaciones' => '',
            'bannos' => '',
            'parking' => '',
            'anio' => '',
            'conservacion' => '',
            'interior' => '',
            'ascensor' => '',
            'certificado' => ''
        ];
    }

    private function getInmueble_otro($info) {
        return [
            'metros' => $info['Otro']['area_total'],
            'habitaciones' => '',
            'bannos' => '',
            'parking' => '',
            'anio' => '',
            'conservacion' => '',
            'interior' => '',
            'ascensor' => '',
            'certificado' => ''
        ];
    }

    public function getEventoInfo($evento, &$infoaux) {
        $result = '';

        if ($evento['TipoEvento']['type'] <= 2) {

            switch ($evento['TipoEvento']['info_type']) {
                case 'v':
                    $inmueble = $evento['Evento']['numero'];
                    $zona = $evento['Evento']['numero2'];
                    $edificio = $evento['Evento']['numero3'];
                    $result = "Inmueble: <strong>$inmueble</strong>. Zona: <strong>$zona</strong>. Edificio: <strong>$edificio</strong>.";
                    break;
                case 't':
                case 'm':
                    $result = $evento['Evento']['texto'];
                    break;
            }
        } else if ($evento['TipoEvento']['type'] == 3) {

            $tipo_evento_id = $evento['Evento']['tipo_evento_id'];
            switch ($tipo_evento_id) {
                case 30: // Cambio precio de compra
                case 31: // Cambio precio de alquiler
                case 32: // Cambio precio de traspaso
                    $precio1 = number_format((int) $evento['Evento']['numero2'], 0, '.', '.');
                    $precio2 = number_format((int) $evento['Evento']['numero'], 0, ',', '.');

                    $result = "$precio1 > $precio2";
                    break;

                case 40: // Cambio en compartición de honorarios
                    $estado1 = $evento['Evento']['numero2'];
                    $estado2 = $evento['Evento']['numero'];

                    $result = "$estado1 > $estado2";
                    break;

                case 34: // Comprobación de duplicados

                    $result = $evento['Evento']['texto'];
                    break;

                case 35: // Cambio de dirección
                case 36: // Cambio de referencia catastral
                case 48: // Cambio en observaciones honorarios
                case 49: // Cambio de observaciones internas
                    $txt1 = $evento['Evento']['texto2'];
                    $txt2 = $evento['Evento']['texto'];

                    $result = "$txt1 > $txt2";
                    break;

                case 33: // Cambio de estado
                case 38: // Cambio de tipo de encargo

                    if ($evento['Evento']['numero2'] > 0) {
                        $txt1 = str_pad($evento['Evento']['numero2'], 2, "0", STR_PAD_LEFT);
                        $txt2 = str_pad($evento['Evento']['numero'], 2, "0", STR_PAD_LEFT);
                    } else {
                        $txt1 = $evento['Evento']['texto2'];
                        $txt2 = $evento['Evento']['texto'];
                    }

                    if (isset($infoaux[$tipo_evento_id][$txt1])) {
                        $txt1 = $infoaux[$tipo_evento_id][$txt1];
                    }
                    if (isset($infoaux[$tipo_evento_id][$txt2])) {
                        $txt2 = $infoaux[$tipo_evento_id][$txt2];
                    }

                    $result = "$txt1 > $txt2";
                    break;

                case 37: // Cambio de honorarios
                case 39: // Cambio en honorarios de alquiler
                    $precio1 = number_format((int) $evento['Evento']['numero2'], 0, ',', '.');
                    $precio2 = number_format((int) $evento['Evento']['numero'], 0, ',', '.');
                    $tipo = $evento['Evento']['texto'];

                    $result = "$precio1 $tipo > $precio2 $tipo";
                    break;
            }
        }
        return $result;
    }

    public function getUrlDomibus() {
        $this->layout = null;
        $this->autoRender = false;
        if ($this->request->is('ajax')) {

            $client = "alfa"; //identificador de cliente
            $shared_secret = 'sdjduvn9731$SDfsa087124ljkgas7gs87fg8g737g878js9kwk01&(%7(lsooÇ'; // Clave privada compartida. No ha de ser mandado por la URL del API
            $userid = str_pad($this->viewVars['agencia']['Agencia']['numero_agencia'], 4, '0', STR_PAD_LEFT);
            $timestamp = time(); //Toma la hora de vuestro servidor para dar una validez temporal al token
            $token = md5($userid . $shared_secret . $timestamp); //Genera el token encriptado

            $url = "https://www.domibus.com/?s2_remote_auto_login=yes&c=" . $client . "&u=" . $userid . "&id=" . $token . "&t=" . $timestamp;

            return $url;
        }
    }

    /**
     *
     */
    public function index() {
    }

    /**
     *
     */
    public function publicidad() {
        $this->set('portales', Configure::read('portales'));
    }

    /**
     * @return void
     */
    public function config_web() {

        $agencia = $this->viewVars['agencia'];
        $id = $agencia['Agencia']['id'];

        if ($this->request->is('post')) {
            $info = $this->request->data;
            try {
                $this->Agencia->save($info['Agencia']);
                $this->setSuccessFlash("La información se ha guardado correctamente.");
            } catch (Exception $ex) {

                CakeLog::error($ex);
                $str = 'La información no se ha guardado.';

                $this->setDangerFlash($str);
            }
        }

        $info = $this->Agencia->find('first', [
            'fields' => ['Agencia.*'],
            'conditions' => ['Agencia.id' => $id],
            'recursive' => 1]);
        $this->request->data = $info;

		$this->set('exp_fotocasa', [
			'0' => 'No exportar',
			'1' => 'Exportar seleccionados',
			'2' => 'Exportar todos']);

		$this->set('exp_facilitea', [
			'0' => 'No exportar',
			'1' => 'Exportar seleccionados',
			'2' => 'Exportar todos']);

		$this->set('exp_todopisos', [
			'0' => 'No exportar',
			'1' => 'Exportar seleccionados',
			'2' => 'Exportar todos']);

        $this->set('info', $info);

		$inmueblesDestacados = $this->VImgInmuebleDestacado->find('all',
			['conditions' => ['VImgInmuebleDestacado.agencia_id' => $agencia['Agencia']['id']], 'order' => 'VImgInmuebleDestacado.orden ASC']);

		$imgs = [];
		foreach ($inmueblesDestacados as $destacado) {
			$destacado = $destacado['VImgInmuebleDestacado'];
			$image_file = str_replace('/', '|', $destacado['path']) . '|' . $destacado['fichero'];
			$imgs[] = [
				'inmueble_id' =>  $destacado['inmueble_id'],
				'agencia_id' =>  $destacado['agencia_id'],
				'orden' => $destacado['orden'],
				'referencia' => $destacado['referencia'],
				'url' => "/noauth/image/m/$image_file",
			];
		}
		$this->set('destacados', $imgs);
    }

    /**
     *
     */
    public function lst_inmuebles() {

		$param = (isset($this->request->params['pass'][0])) ? $this->request->params['pass'][0] : '';

        $agencia = $this->viewVars['agencia']['Agencia'];

        $fields = [
            'Inmueble.id',
            'Inmueble.tipo_inmueble_id',
            'Inmueble.numero_agencia',
            'Inmueble.codigo',
            'Inmueble.es_venta',
            'Inmueble.es_alquiler',
            'Inmueble.es_traspaso',
            'Inmueble.es_opcion_compra',
            'Inmueble.precio_venta',
            'Inmueble.precio_alquiler',
            'Inmueble.precio_traspaso',
            'Inmueble.nombre_calle',
            'Inmueble.numero_calle',
            'Inmueble.codigo_postal',
            'Inmueble.poblacion',
            'Inmueble.provincia',
			'Inmueble.created',
            'Inmueble.fecha_baja',
            'Inmueble.fecha_captacion',
            'Inmueble.agencia_id',
            'Inmueble.agente_id',
            'Inmueble.honor_agencia',
            'Inmueble.numero_agencia',
            'Inmueble.llaves',
            'Inmueble.estado_inmueble_id',
            'Inmueble.tipo_contrato_id',
			'Inmueble.motivo_baja_id',
            'Piso.area_total_construida',
            'Piso.numero_habitaciones',
            'Piso.numero_banos',
            'Piso.numero_aseos',
            'Piso.con_parking',
            'Piso.anio_construccion',
            'Piso.plazas_parking',
            'Piso.numero_ascensores',
            'Piso.tipo_piso_id',
            'Piso.estado_conservacion_id',
            'Piso.calificacion_energetica_id',
            'Piso.interior_exterior_id',
            'Chalet.area_total_construida',
            'Chalet.numero_habitaciones',
            'Chalet.numero_banos',
            'Chalet.numero_aseos',
            'Chalet.plazas_parking',
            'Chalet.anio_construccion',
            'Chalet.con_ascensor',
            'Chalet.tipo_chalet_id',
            'Chalet.estado_conservacion_id',
            'Chalet.calificacion_energetica_id',
            'Local.area_total_construida',
            'Local.numero_aseos',
            'Local.plazas_parking',
            'Local.anio_construccion',
            'Local.estado_conservacion_id',
            'Local.calificacion_energetica_id',
            'Nave.area_total_construida',
            'Nave.numero_aseos',
            'Nave.plazas_parking',
            'Nave.anio_construccion',
            'Nave.estado_conservacion_id',
            'Nave.calificacion_energetica_id',
            'Oficina.area_total_construida',
            'Oficina.numero_habitaciones',
            'Oficina.numero_banos',
            'Oficina.numero_aseos',
            'Oficina.numero_ascensores',
            'Oficina.plazas_parking',
            'Oficina.anio_construccion',
            'Oficina.tipo_oficina_id',
            'Oficina.estado_conservacion_id',
            'Oficina.calificacion_energetica_id',
            'Oficina.interior_exterior_id',
            'Garaje.tipo_garaje_id',
            'Garaje.area_total',
            'Terreno.tipo_terreno_id',
            'Terreno.area_total',
            'Otro.area_total',
            'Otro.anio_construccion',
            'TipoInmueble.id',
            'TipoInmueble.description',
            'EstadoInmueble.id',
            'EstadoInmueble.description',
            'Inmueble.zona',
            'Propietario.nombre_contacto',
            'Propietario.telefono1_contacto',
            'Agente.nombre_contacto'
        ];

		$conditions = [
			'Inmueble.agencia_id' => $agencia['id']
		];

		if ($param == 'bajas') {
			$conditions[] = 'Inmueble.fecha_baja IS NOT NULL';
		} else {
			$conditions[] = 'Inmueble.fecha_baja IS NULL';
		}

		if ($param == 'captados') {
			$conditions[] = 'Inmueble.fecha_captacion IS NOT NULL';
		}

        if ($this->isAgente() && !$this->isCoordinador()) {
            $agente = $this->viewVars['agente']['Agente'];
            $conditions['Inmueble.agente_id'] = $agente['id'];
        }

        $inmuebles = $this->Inmueble->find('all', array(
            'fields' => $fields,
            'conditions' => $conditions,
            'recursive' => 1,
            'callbacks' => false
        ));

        foreach ($inmuebles as $inm) {

            $subtipoClass = self::getSubtipoClass($inm);
            if (empty($subtipoClass)) {
                continue;
            }

            // Precio
            $precio_venta = ($inm['Inmueble']['es_venta'] == 't') ? $inm['Inmueble']['precio_venta'] : '';
            $precio_alq = ($inm['Inmueble']['es_alquiler'] == 't') ? $inm['Inmueble']['precio_alquiler'] : '';

            // Dirección
            if (!empty($inm['Inmueble']['nombre_calle']) && !empty($inm['Inmueble']['codigo_postal'])) {
                $direccion = $inm['Inmueble']['nombre_calle'] . ' ' . $inm['Inmueble']['numero_calle'] .
                        ' C.P.' . $inm['Inmueble']['codigo_postal'] . ' - ' . $inm['Inmueble']['poblacion'] . ' (' . $inm['Inmueble']['provincia'] . ')';
            } else {
                $direccion = '';
            }

            // Portales
            $portales = '';
            $portalesArray = [];
            if (!empty($inm['Portal'])) {
                foreach ($inm['Portal'] as $portal) {
                    $portalesArray[] = $portal['description'];
                }
                $portales = implode(', ', $portalesArray);
            }

            $getInmuebleInfo = 'getInmueble_' . strtolower($subtipoClass);
            $info = $this->{$getInmuebleInfo}($inm);

			switch ($inm['Inmueble']['motivo_baja_id']) {
				case 'BT':
					$motivoBaja = 'Baja temporal';
					break;
				case 'FE':
					$motivoBaja = 'Fin de encargo';
					break;
				case 'OB':
					$motivoBaja = 'Obsolescencia / Error';
					break;
				case 'RA':
					$motivoBaja = 'Retirado Alfa';
					break;
				case 'RP':
					$motivoBaja = 'Retirado Propietario';
					break;
				case 'VA':
					$motivoBaja = 'V/A Alfa Inmobiliaria';
					break;
				case 'VC':
					$motivoBaja = 'V/A Competencia';
					break;
				case 'VP':
					$motivoBaja = 'V/A Propietario';
					break;
				default:
					$motivoBaja = '';
			}

            $info = [
                $inm['Inmueble']['numero_agencia'] . '/' . $inm['Inmueble']['codigo'],
                $inm['TipoInmueble']['description'],
                $this->getInmSubtipoInmueble($inm),
                $precio_venta,
                $precio_alq,
                $direccion,
                $inm['Inmueble']['zona'],
				$inm['EstadoInmueble']['description'],
				$inm['Inmueble']['created'],
				$inm['Inmueble']['fecha_captacion'],
                $info['metros'],
                $info['habitaciones'],
                $info['bannos'],
                $info['parking'],
                $info['anio'],
                $info['conservacion'],
                $info['interior'],
                $info['ascensor'],
                $info['certificado'],
                $inm['Propietario']['nombre_contacto'],
                $inm['Propietario']['telefono1_contacto'],
                (isset($inm['Agente']['nombre_contacto'])) ? $inm['Agente']['nombre_contacto'] : '',
                (isset($inm['TipoContrato']['description'])) ? $inm['TipoContrato']['description'] : '',
                $inm['Inmueble']['honor_agencia'],
                $inm['Inmueble']['numero_agencia'],
                $inm['Inmueble']['llaves'],
                $portales,
				$inm['Inmueble']['fecha_baja'],
				$motivoBaja
            ];

            foreach ($info as $key => $value) {
                $info[$key] = $value;
            }

            $data[] = $info;
        }

		if ($param == 'bajas') {
			$lblBajas = 'F. Baja';
			$lblMotivo = 'Motivo de Baja';
		} else {
			$lblBajas = '';
			$lblMotivo = '';
		}

        $_serialize = 'data';
        $_header = ['Referencia', 'Tipo', 'Subtipo', 'Precio venta', 'Precio alquiler', 'Dirección', 'Zona', 'Estado',
			'F. Alta', 'F. Captación', 'M Construidos',
            'Habitaciones', 'Baños', 'Parking', 'Año de construcción', 'Estado de conservación', 'Interior/exterior',
            'Ascensor', 'Certificado energetico', 'Propietario', 'móvil', 'Agente', 'Tipo de encargo', 'Honorarios',
			'Oficina', 'Llaves', 'Portales', $lblBajas, $lblMotivo];

        $this->viewClass = 'CsvView.Csv';
        $this->response->download('listado de inmuebles.csv');
        $this->set(compact('data', '_serialize', '_header'));
    }

    /**
     *
     */
    public function lst_demandantes() {

		$param = (isset($this->request->params['pass'][0])) ? $this->request->params['pass'][0] : '';

        $agencia = $this->viewVars['agencia']['Agencia'];
        $conditions = [
            'Demandante.agencia_id' => $agencia['id']
        ];

		switch ($param) {
			case 'bajas':
				$conditions[] = 'Demandante.fecha_baja IS NOT NULL';
				break;
			case 'noactivos':
				$conditions[] = 'Demandante.fecha_baja IS NULL';

				$conditions[] = '(Demanda.data_polygons IS NULL OR TRIM(Demanda.data_polygons) = \'\''
					. ' OR Demanda.tipo IS NULL OR TRIM(Demanda.tipo) = \'\''
					. ' OR Demanda.operacion IS NULL OR TRIM(Demanda.operacion) = \'\''
					. ' OR (Demanda.habitaciones IS NULL AND Demanda.tipo NOT IN (\'05\', \'06\'))'
					. ' OR (Demanda.banos IS NULL AND Demanda.tipo NOT IN (\'05\', \'06\'))'
					. ' OR Demanda.precio IS NULL)';
				break;
			case 'activos':
				$conditions[] = 'Demandante.fecha_baja IS NULL';
				$conditions[] = 'Demanda.data_polygons IS NOT NULL AND TRIM(Demanda.data_polygons) <> \'\'';
				$conditions[] = 'Demanda.tipo IS NOT NULL AND TRIM(Demanda.tipo) <> \'\'';
				$conditions[] = 'Demanda.operacion IS NOT NULL AND TRIM(Demanda.operacion) <> \'\'';
				$conditions[] = '(Demanda.habitaciones IS NOT NULL OR Demanda.tipo IN (\'05\', \'06\'))';
				$conditions[] = '(Demanda.banos IS NOT NULL OR Demanda.tipo IN (\'05\', \'06\'))';
				$conditions[] = 'Demanda.precio IS NOT NULL';
				break;
		}

        if ($this->isAgente() && !$this->isCoordinador()) {
            $agente = $this->viewVars['agente']['Agente'];
            $conditions['Demandante.agente_id'] = $agente['id'];
        }

        $demandantes = $this->Demandante->find('all', [
            'conditions' => $conditions, 'recursive' => 2 ]);

        $data = [];

        foreach ($demandantes as $dem) {

            $info = [
                $dem['Demandante']['referencia'],
                $dem['Demandante']['nombre_contacto'],
                $dem['Demandante']['telefono1_contacto'] . ((!empty($dem['Demandante']['telefono2_contacto'])) ? ' / ' . $dem['Demandante']['telefono2_contacto'] : ''),
				$dem['Demandante']['whatsapp1'] . ((!empty($dem['Demandante']['whatsapp2'])) ? ' / ' . $dem['Demandante']['whatsapp2'] : ''),
                $dem['Demandante']['email_contacto'],
				$dem['Demanda']['zona'],
                ($dem['Agente']['nombre_contacto'] != null) ? $dem['Agente']['nombre_contacto'] : '',
                (!empty($dem['Demanda']['TipoInmueble'])) ? $dem['Demanda']['TipoInmueble']['description'] : '',
                (!empty($dem['Demanda']['subtipo'])) ? $this->getDemSubtipoInmueble($dem['Demanda']['tipo'], $dem['Demanda']['subtipo']) : '',

				(!empty($dem['ClasificacionDemandante']['description'])) ? $dem['ClasificacionDemandante']['description'] : '',

                (!empty($dem['Demanda']['operacion'])) ? $dem['Demanda']['operacion'] : '',
                (!empty($dem['Demanda']['precio_min'])) ? $dem['Demanda']['precio_min'] : '',
				(!empty($dem['Demanda']['precio_max'])) ? $dem['Demanda']['precio_max'] : '',
                (!empty($dem['Demanda']['habitaciones'])) ? $dem['Demanda']['habitaciones'] : '',
                (!empty($dem['Demanda']['banos'])) ? $dem['Demanda']['banos'] : '',

				(isset($dem['Demanda']['EstadoConservacion']['description'])) ? $dem['Demanda']['EstadoConservacion']['description'] : '',
				(isset($dem['Demanda']['TipoEquipamiento']['description'])) ? $dem['Demanda']['TipoEquipamiento']['description'] : '',
				(isset($dem['Demanda']['TipoCalefaccion']['description'])) ? $dem['Demanda']['TipoCalefaccion']['description'] : '',

                ($dem['Demanda']['con_garaje'] == 't') ? 'S' : '',
                ($dem['Demanda']['con_ascensor'] == 't') ? 'S' : '',
				($dem['Demanda']['con_piscina'] == 't') ? 'S' : '',
				($dem['Demanda']['no_bajo'] == 't') ? 'S' : '',
				($dem['Demanda']['no_ultimo'] == 't') ? 'S' : '',
				($dem['Demanda']['con_trastero'] == 't') ? 'S' : '',
				($dem['Demanda']['con_terraza'] == 't') ? 'S' : '',
				($dem['Demanda']['mascotas'] == 't') ? 'S' : '',
				$dem['Demandante']['dni'],
				$dem['Demandante']['created'],
				$dem['Demandante']['fecha_baja'],
				(!empty($dem['MotivoBaja']['description'])) ? $dem['MotivoBaja']['description'] : ''
            ];

            foreach ($info as $key => $value) {
                $info[$key] = $value;
            }

            $data[] = $info;
        }

        $_serialize = 'data';

		if ($param == 'activos' || $param == 'noactivos') {
			$_header = ['Referencia', 'Demandante', 'Móvil', 'WhatsApp', 'Email', 'Zona', 'Agente', 'Tipo', 'Subtipo',
				'Clasificación', 'Operación', 'Precio mínimo', 'Precio máximo', 'Habitaciones min', 'Baños Min',
				'Conservación', 'Equipamiento', 'Calefacción', 'Parking', 'Ascensor', 'Piscina', 'No bajo',
				'No último', 'Trastero', 'Terraza', 'Mascotas', 'DNI', 'F. Alta', '', ''];
		} else {
			$_header = ['Referencia', 'Demandante', 'Móvil', 'WhatsApp', 'Email', 'Zona', 'Agente', 'Tipo', 'Subtipo',
				'Clasificación', 'Operación', 'Precio mínimo', 'Precio máximo', 'Habitaciones min', 'Baños Min',
				'Conservación', 'Equipamiento', 'Calefacción', 'Parking', 'Ascensor', 'Piscina', 'No bajo',
				'No último', 'Trastero', 'Terraza', 'Mascotas', 'DNI', 'F. Alta', 'F. Baja', 'Motivo'];
		}

        $this->viewClass = 'CsvView.Csv';
        $this->response->download('listado de demandantes.csv');
        $this->set(compact('data', '_serialize', '_header'));
    }

    /**
     *
     */
    public function lst_propietarios() {

        $agencia = $this->viewVars['agencia']['Agencia'];
        $conditions = [
            'Inmueble.agencia_id' => $agencia['id'],
            'Inmueble.fecha_baja IS NULL',
            'Inmueble.estado_inmueble_id = \'02\''
        ];

        if ($this->isAgente() && !$this->isCoordinador()) {
            $agente = $this->viewVars['agente']['Agente'];
            $conditions['Inmueble.agente_id'] = $agente['id'];
        }

        $propietarios = $this->Propietario->find('all', [
            'conditions' => $conditions,
            'recursive' => 2
        ]);

        $data = [];

        foreach ($propietarios as $prop) {
            $info = [
                $prop['Inmueble']['referencia'],
                $prop['Propietario']['nombre_contacto'],
				$prop['Propietario']['created'],
                $prop['Propietario']['email_contacto'],
                $prop['Propietario']['telefono1_contacto'] . ((!empty($prop['Propietario']['telefono2_contacto'])) ? ' / ' . $prop['Propietario']['telefono2_contacto'] : ''),
				$prop['Propietario']['whatsapp1'],
				$prop['Propietario']['provincia'],
                $prop['Propietario']['poblacion'],
                $prop['Propietario']['codigo_postal'],
                $prop['Propietario']['direccion']
            ];

            foreach ($info as $key => $value) {
                $info[$key] = $value;
            }

            $data[] = $info;
        }

        $_serialize = 'data';
        $_header = ['Referencia', 'Propietario', 'F. Alta', 'Email', 'Teléfonos', 'Whatsapp', 'Provincia', 'Población', 'C. Postal', 'Dirección'];

        $this->viewClass = 'CsvView.Csv';
        $this->response->download('listado de propietarios.csv');
        $this->set(compact('data', '_serialize', '_header'));
    }

    /**
     * @param $inmueble_id
     */
    public function lst_seguimiento($inmueble_id) {

        $infoaux = [
            '33' => $this->getTiposEstado(),
            '38' => $this->getTiposContrato()
        ];

        $eventos = $this->getEventos(['Evento.inmueble_id' => $inmueble_id], true);
        foreach ($eventos as $evento) {
            $e_fecha = substr($evento['Evento']['fecha'], 0, 16);
            $e_desc = $evento['TipoEvento']['description'];
            if (isset($evento['Propietario']['nombre_contacto'])) {
                $e_propietario = $evento['Propietario']['nombre_contacto'];
            } else {
                $e_propietario = '';
            }
            if (isset($evento['Demandante']['nombre_contacto'])) {
                $e_demandante = $evento['Demandante']['nombre_contacto'];
            } else {
                $e_demandante = '';
            }
            $e_usuario = $evento['User']['username'];

            $e_infoaux = $this->getEventoInfo($evento, $infoaux);

            $info = [$e_fecha, $e_desc, $e_propietario, $e_demandante, $e_usuario, $e_infoaux];
            foreach ($info as $key => $value) {
                $info[$key] = $value; //utf8_decode($value);
            }

            $data[] = $info;
        }

        $_serialize = 'data';
        $_header = ['Fecha', 'Tipo', 'Propietario', 'Demandante', 'Usuario', '+ Info'];

        $this->viewClass = 'CsvView.Csv';
        $this->response->download('Demandas.csv');
        $this->set(compact('data', '_serialize', '_header'));
    }

	public function sortDestacados($ids) {
		$this->layout = null;
		$this->autoRender = false;
		if ($this->request->is('ajax')) {

			$agencia = $this->viewVars['agencia']['Agencia'];
			$agenciaId = $agencia['id'];

			$i = 1;
			foreach (explode(',', $ids) as $id) {
				$this->InmuebleDestacado->query("UPDATE inmuebles_destacados SET orden=$i WHERE inmueble_id=$id AND agencia_id=$agenciaId");
				$i++;
			}
			$this->InmuebleDestacado->query('COMMIT');
		}
	}


}
