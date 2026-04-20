<?php

/**
 * Description of ApuntesController
 *
 * @author dmonje
 */
class DemandantesController extends AppController
{

    public $helpers = array(
        'Html' => array('className' => 'TwitterBootstrap.BootstrapHtml'),
        'Form' => array('className' => 'TwitterBootstrap.BootstrapForm'),
        'Paginator' => array('className' => 'TwitterBootstrap.BootstrapPaginator'),
        'Number',
        'App',
        'Text',
        'Model'
    );
    public $components = array('PersonasInfo', 'Paginator');
    public $uses = array(
        'Demandante',
        'Pais',
        'HorarioContacto',
        'ClasificacionDemandante',
        'TipoEvento',
        'TipoEquipamiento',
        'TipoCalefaccion',
        'EstadoConservacion',
        'MotivoBaja',
        'TipoPiso',
        'TipoChalet',
        'TipoGaraje',
        'TipoOficina',
        'TipoTerreno',
        'Documento',
        'MedioCaptacion'
    );
    public $paginate = [
        'limit' => 50,
        'recursive' => 0,
        'fields' => [
            'Demandante.*',
            'Demanda.tipo',
            'Demanda.operacion',
            'Demanda.precio_min',
            'Demanda.precio',
            'Agente.id',
            'Agente.nombre_contacto',
            'Demanda.habitaciones',
            'Demanda.banos',
            'Demanda.data_polygons'
        ],
        'order' => ['Demandante.id' => 'desc']
    ];
    private static $tiposInmueble = array(
        '01' => 'piso',
        '02' => 'chalet',
        '03' => 'local',
        '04' => 'oficina',
        '05' => 'garaje',
        '06' => 'terreno',
        '07' => 'nave',
        '08' => 'otro'
    );
    private static $tiposInmueble_desc = array(
        '01' => 'piso',
        '02' => 'chalet/casa',
        '03' => 'local',
        '04' => 'oficina',
        '05' => 'garaje',
        '06' => 'terreno',
        '07' => 'nave',
        '08' => 'otro'
    );
    private static $metros = array(
        '40' => '40 m2',
        '60' => '60 m2',
        '80' => '80 m2',
        '100' => '100 m2',
        '120' => '120 m2',
        '140' => '140 m2',
        '160' => '160 m2',
        '180' => '180 m2',
        '200' => '200 m2',
        '400' => '400 m2',
        '600' => '600 m2',
        '700' => '700 m2',
        '800' => '800 m2'
    );
    private static $operaciones = array(
        'ven' => 'venta',
        'alq' => 'alquiler',
        'tra' => 'traspaso',
        'opc' => 'opción a compra',
        'ren' => 'en rentabilidad'
    );

    private static $basesLegitimacion = [
        'rc' => 'relación contractual',
        'ce' => 'consentimiento explícito',
        'il' => 'interés legítimo',
        'ol' => 'obligación legal'
    ];

    private function getPaises()
    {
        $CI = $this;
        return $this->Alfa->getTypologyInfo('Pais', function () use ($CI) {
            return $CI->Pais->find('all', array('order' => 'description', 'callbacks' => false));
        });
    }

    private function getEstadosConservacion()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('EstadoConservacion', function () use ($CI) {
            return $CI->EstadoConservacion->find('all', array('order' => 'id', 'callbacks' => false));
        });
    }

    private function getHorariosContacto()
    {
        $CI = $this;
        return $this->Alfa->getTypologyInfo('HorarioContacto', function () use ($CI) {
            return $CI->HorarioContacto->find('all', array('order' => 'id', 'callbacks' => false));
        });
    }

    private function getClasificacionesDemandante()
    {
        $CI = $this;
        return $this->Alfa->getTypologyInfo('ClasificacionDemandante', function () use ($CI) {
            return $CI->ClasificacionDemandante->find('all', array('order' => 'id', 'callbacks' => false));
        });
    }

    private function getEstadosInmueble()
    {
        $CI = $this;
        return $this->Alfa->getTypologyInfo('EstadoConservacion', function () use ($CI) {
            return $CI->EstadoConservacion->find('all', array('order' => 'id', 'callbacks' => false));
        });
    }

    private function getTiposEquipamiento()
    {
        $CI = $this;
        return $this->Alfa->getTypologyInfo('TipoEquipamiento', function () use ($CI) {
            return $CI->TipoEquipamiento->find('all', array('order' => 'id', 'callbacks' => false));
        });
    }

    private function getTiposCalefaccion()
    {
        $CI = $this;
        return $this->Alfa->getTypologyInfo('TipoCalefaccion', function () use ($CI) {
            return $CI->TipoCalefaccion->find('all', array('order' => 'id', 'callbacks' => false));
        });
    }

    private function getMediosCaptacion()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('MedioCaptacion', function () use ($CI) {
            return $CI->MedioCaptacion->find('all', array(
                'order' => 'orden',
                'callbacks' => false
            ));
        });
    }

    private function getSubtiposInmueble($tipo_inmueble_id)
    {

        switch ($tipo_inmueble_id) {
            case '01': // Piso
                $class = 'TipoPiso';
                $info_array = $this->TipoPiso->find('all', array('callbacks' => false, 'order' => 'id'));
                break;
            case '02': // Chalet/casa
                $class = 'TipoChalet';
                $info_array = $this->TipoChalet->find('all', array('callbacks' => false, 'order' => 'id'));
                break;
            case '04': // Oficina
                $class = 'TipoOficina';
                $info_array = $this->TipoOficina->find('all', array('callbacks' => false, 'order' => 'id'));
                break;
            case '05': // Garaje
                $class = 'TipoGaraje';
                $info_array = $this->TipoGaraje->find('all', array('callbacks' => false, 'order' => 'id'));
                break;
            case '06': // Terreno
                $class = 'TipoTerreno';
                $info_array = $this->TipoTerreno->find('all', array('callbacks' => false, 'order' => 'id'));
                break;
            default:
                $result = array();
                break;
        }

        if (isset($class) && isset($info_array)) {
            foreach ($info_array as $info) {
                $result[$info[$class]['id']] = $info[$class]['description'];
            }
        }
        return $result;
    }

    private function getMotivosBaja()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('MotivoBaja', function () use ($CI) {
            return $CI->MotivoBaja->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    /**
     * @param $demandanteId
     * @param $info
     * @return array
     */
    private function addDocumento($demandanteId, $info)
    {

        // Comprueba que se haya pasado una imagen
        if (empty($info)) {
            return false;
        }
        $config = Configure::read('alfainmo');

        $path = $config['documents.path'] . str_replace('/', DIRECTORY_SEPARATOR, date('Y/m') . '/');
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }
        $file_ext = pathinfo($info['name'], PATHINFO_EXTENSION);

        $nombre_base = 'dm_' . str_pad((int) $demandanteId, 7, '0', STR_PAD_LEFT);
        $orden = 0;
        do {
            $orden++;
            $file = $nombre_base . '-' . str_pad($orden, 2, '0', STR_PAD_LEFT) . '.' . $file_ext;
        } while (file_exists($path . $file));

        // Copia el archivo y devuelve el array
        if (!copy($info['tmp_name'], $path . $file)) {
            return false;
        }

        $result = [];
        $result['Documento']['demandante_id'] = $demandanteId;
        $result['Documento']['path'] = date('Y/m');
        $result['Documento']['fichero'] = $file;
        $result['Documento']['tipo'] = $info['type'];
        $result['Documento']['nombre'] = $info['name'];
        $result['Documento']['descripcion'] = $info['name'];

        return $result;
    }

    /**
     * @param $id
     * @param $demandanteId
     */
    public function delDocumento($id, $demandanteId)
    {
        $this->layout = null;
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->layout = null;
            $doc = $this->Documento->find('first', [
                'conditions' => [
                    'Documento.id' => $id,
                    'Documento.demandante_id' => $demandanteId
                ]
            ]);
            if (!empty($doc)) {
                if ($this->Documento->delete($id)) {
                    // Elimina físicamente el documento
                    $config = Configure::read('alfainmo');
                    $folder = $config['documents.path'];

                    $doc_path = $folder . $doc['Documento']['path'] . DIRECTORY_SEPARATOR;
                    $doc_name = $doc['Documento']['fichero'];

                    unlink($doc_path . $doc_name);
                }
            }
        }
    }

    /**
     * @param $id
     * @param $demandanteId
     */
    public function updDocumento($id, $demandanteId)
    {

        $this->autoRender = false;
        $this->layout = null;
        if ($this->request->is('ajax') && $this->request->is('post')) {
            foreach ($this->request->data as $field => $value) {
                $info['Documento.' . $field] = "'$value'";
            }
            $this->Documento->updateAll($info, ['Documento.id' => $id, 'Documento.demandante_id' => $demandanteId]);
        }
    }

    /**
     *
     * @param type $polygons
     * @return type
     */
    private function __getGeomFromText($polygons)
    {

        $result = null;

        if (!empty($polygons)) {
            $params = explode(',', $polygons);
            $param_result = '';
            $param_count = count($params);
            if (($param_count >> 1) == ($param_count / 2)) {
                for ($i = 0; $i < count($params); $i += 2) {
                    $param_result .= ',' . $params[$i] . ' ' . $params[$i + 1];
                }
            }
            if ($param_result != '') {
                if ($params[0] != $params[$param_count - 2] || $params[1] != $params[$param_count - 1]) {
                    $param_result .= ',' . $params[0] . ' ' . $params[1];
                }
                $param_result = 'POLYGON((' . substr($param_result, 1) . '))';

                $consulta = "SELECT ST_GeomFromText('$param_result') AS geom";
            }
        }
        if (isset($consulta)) {
            // pepe = pepe
            $db = ConnectionManager::getDataSource("default");
            $rows = $db->fetchAll($consulta);
            foreach ($rows as $row) {
                $result = $row[0]['geom'];
                break;
            }
        }

        return $result;
    }

    /**
     * @param $info
     */
    private function enviarDocumentos($info)
    {
        if (!isset($_FILES['documentos'])) {
            return;
        }
        $demandanteId = $info['Demandante']['id'];

        /* Comprueba si hay documentos */
        foreach ($_FILES['documentos']['tmp_name'] as $index => $tmp_name) {

            if (empty($tmp_name)) {
                continue;
            }
            $info = [
                'name' => $_FILES['documentos']['name'][$index],
                'type' => $_FILES['documentos']['type'][$index],
                'tmp_name' => $tmp_name,
                'error' => $_FILES['documentos']['error'][$index],
                'size' => $_FILES['documentos']['size'][$index]
            ];

            if ($info['error'] == 0) {

                $result = $this->addDocumento($demandanteId, $info);
                if ($result !== false) {
                    $this->Documento->create();
                    $this->Documento->save($result);
                } else {
                    $error = 'El archivo no se ha cargado al producirse un error.';
                }
            } else {

                $errores = [
                    '1' => 'El archivo excede el tamaño máximo.',
                    '2' => 'El archivo excede el tamaño máximo.',
                    '3' => 'El archivo no se ha cargado completamente.',
                    '4' => 'El archivo no se ha cargado.',
                    '5' => 'El archivo no se ha cargado.',
                    '6' => 'Error, falta la carpeta temporal.',
                    '7' => 'Fallo al escribir la imagen en disco.',
                    '8' => 'Extensión de archivo no soportada.'
                ];

                $cod_error = $info['error'];
                if (isset($errores[$cod_error])) {
                    $error = $errores[$cod_error];
                } else {
                    $error = 'El archivo no se ha cargado al producirse un error.';
                }
            }
        }

        if (isset($error)) {
            $this->setDangerFlash($error);
        }
    }

    /**
     * @param $tipo_inmueble_id
     */
    private function cargarInfoBusqueda($tipo_inmueble_id)
    {
        $this->set('tiposInmueble', array('' => '-- tipo --') + self::$tiposInmueble);

        $subtipos = array('' => '-- subtipo --');
        if (!empty($tipo_inmueble_id)) {
            $subtipos += $this->getSubtiposInmueble($tipo_inmueble_id);
        }
        $this->set('subtiposInmueble', $subtipos);

        $this->set('operaciones', array('' => '-- operación --') + self::$operaciones);
        $this->set('maximoAnios', array('' => '-- max. años --', 'on' => 'obra nueva', '10' => 'hasta 10 años', '20' => 'hasta 20 años', '30' => 'hasta 30 años'));
        $this->set('minimoDormitorios', array('' => '- dor -', '1' => '1+', '2' => '2+', '3' => '3+', '4' => '4+'));
        $this->set('minimoBannos', array('' => '- bañ -', '1' => '1+', '2' => '2+', '3' => '3+', '4' => '4+'));
        $this->set('estadosConservacion', array('' => '-- conservación --') + self::getEstadosInmueble());

        $this->set('tiposEquipamiento', array('' => '-- equipamiento --') + $this->getTiposEquipamiento());
        $this->set('tiposCalefaccion', array('' => '-- calefacción --') + $this->getTiposCalefaccion());

        $this->set('paises', $this->getPaises());
        $this->set('horariosContacto', $this->getHorariosContacto());
        $this->set('clasificaciones', $this->getClasificacionesDemandante());
        $this->set('mediosCaptacion', $this->getMediosCaptacion());

        $this->set('agentes', $this->getAllAgentesAgencia());
    }

    /**
     *
     */
    public function index()
    {

        if ($this->request->is('post')) {
            $this->passedArgs = $this->request->data;
            $this->Session->write("demandasSearch", $this->request->data);
        } elseif ($this->Session->check("demandasSearch")) {
            $this->request->data = $this->Session->read("demandasSearch");
        }

        if (!empty($this->passedArgs)) {
            $this->request->data = $this->request->data + $this->passedArgs;
        }

        $agencia = $this->viewVars['agencia']['Agencia'];

        $search = $this->PersonasInfo->crearBusqueda($this->request->data, 'Demandante');
        $search['Demandante.agencia_id'] = $agencia['id'];

        if ($this->isAgente() && !$this->isCoordinador()) {
            $agente = $this->viewVars['agente']['Agente'];
            $search['Demandante.agente_id'] = $agente['id'];
        }

        if (!empty($this->passedArgs['sortBy'])) {
            $sortBy = explode(' ', $this->passedArgs['sortBy']);
            if (!isset($sortBy[1])) {
                $sortBy[1] = 'asc';
            }
            switch ($sortBy[0]) {
                case 'referencia':
                    $this->paginate['order'] = array('Demandante.numero_agencia' => 'asc', 'Demandante.codigo' => 'asc');
                    break;
                case 'created':
                    $this->paginate['order'] = [
                        'Demandante.created' => 'desc'
                    ];
                    break;
                default:
                    $this->paginate['order'] = array('Demandante.' . $sortBy[0] => $sortBy[1]);
            }
        }

        $this->Paginator->settings = $this->paginate;
        $this->set('clasificaciones', array('' => '-- clasificación --') + $this->getClasificacionesDemandante());

        // Filtros adicionales
        $subtipos = array('' => '-- subtipo --');
        if (!empty($this->request->data['tipo'])) {
            $subtipos += $this->getSubtiposInmueble($this->request->data['tipo']);
        }

        $this->set('tiposInmueble', array('' => '-- tipo inmueble --') + self::$tiposInmueble_desc);
        $this->set('subtiposInmueble', $subtipos);
        $this->set('operaciones', array('' => '-- operación --') + self::$operaciones);
        $this->set('maximoAnios', array('' => '-- años --', 'on' => 'obra nueva', '10' => 'hasta 10 años', '20' => 'hasta 20 años', '30' => 'hasta 30 años'));
        $this->set('minimoDormitorios', array('' => '-- dor --', '1' => '1+', '2' => '2+', '3' => '3+', '4' => '4+'));
        $this->set('minimoBannos', array('' => '-- bañ --', '1' => '1+', '2' => '2+', '3' => '3+', '4' => '4+'));
        $this->set('estadosConservacion', array('' => '-- conservación --') + self::getEstadosConservacion());

        $this->set('tiposEquipamiento', array('' => '-- equipamiento --') + $this->getTiposEquipamiento());
        $this->set('tiposCalefaccion', array('' => '-- calefacción --') + $this->getTiposCalefaccion());
        $this->set('metros', self::$metros);

        $this->set('info', $this->Paginator->paginate('Demandante', $search));

        $log = $this->Demandante->getDataSource()->getLog();

        foreach ($log['log'] as $value) {
            error_log('Query Demandantes: ' . $value['query']);
        }
        $log = null;
    }

    /**
     *
     */
    public function add()
    {

        if ($this->request->is('post')) {
            $info = $this->request->data;

            $datasource = $this->Demandante->getDataSource();
            try {
                $info['Demandante']['motivo_baja_id'] = null;
                $this->Demandante->saveAssociated($info);
                $datasource->commit();

                $id = $this->Demandante->getLastInsertID();

                $this->setSuccessFlash("El demandante se ha creado correctamente.");
                $this->request->data = null;
            } catch (Exception $ex) {
                $datasource->rollback();

                CakeLog::error($ex);
                if ($ex->getCode() == 23000) {
                    $this->setDangerFlash("Se ha producido un error al salvar la información.");
                }
            }
        }

        if (!isset($id)) {

            $agencia = $this->viewVars['agencia']['Agencia'];
            $this->request->data['Demandante']['pais_id'] = $agencia['pais_id'];

            $tipo_inmueble_id = (isset($this->request->data['Demanda']['tipo'])) ? $this->request->data['Demanda']['tipo'] : '';
            $this->cargarInfoBusqueda($tipo_inmueble_id);

            $this->view = '/Demandantes/edit/';
        } else {

            $this->view($id);
            $this->view = '/Demandantes/view/';
        }

        $this->set('basesLegitimacion', array('' => '-- base de legitimación --') + self::$basesLegitimacion);
    }

    /**
     * @param $id
     *
     * @return CakeResponse|void|null
     */
    public function view($id = null)
    {

        if (!isset($id)) {
            return $this->redirect(array('controller' => 'demandantes', 'url' => 'index'));
        }

        $info = $this->Demandante->find('first', array('conditions' => array('Demandante.id' => $id), 'recursive' => 2));
        $this->request->data = $info;

        $this->set('tiposInmueble', array('' => '-- tipo --') + self::$tiposInmueble);
        $this->set('operaciones', array('' => '-- operación --') + self::$operaciones);
        $this->set('maximoAnios', array('' => '-- años --', 'on' => 'obra nueva', '10' => 'hasta 10 años', '20' => 'hasta 20 años', '30' => 'hasta 30 años'));
        $this->set('estadosConservacion', array('' => '-- conservación --') + self::getEstadosInmueble());

        $subtipos = array('' => '-- subtipo --');
        $tipo_inmueble_id = (isset($info['Demanda']['tipo'])) ? $info['Demanda']['tipo'] : '';
        if (!empty($tipo_inmueble_id)) {
            $subtipos += $this->getSubtiposInmueble($tipo_inmueble_id);
        }
        $this->set('subtiposInmueble', $subtipos);

        $this->set('tiposEquipamiento', array('' => '-- equipamiento --') + $this->getTiposEquipamiento());
        $this->set('tiposCalefaccion', array('' => '-- calefacción --') + $this->getTiposCalefaccion());

        $this->set('info', $info);
    }

    /**
     *
     * @param type $id
     */
    public function edit($id = null)
    {

        $selectedTab = (isset($_REQUEST['selectedTab']))  ? $_REQUEST['selectedTab'] : 'tab1';
        $this->set('selectedTab', $selectedTab);

        if ($this->request->is('post')) {
            $info = $this->request->data;
            $id = $info['Demandante']['id'];

            if (empty($info['Demandante']['fecha_baja'])) {
                $info['Demandante']['motivo_baja_id'] = null;
            } else if (empty($info['Demandante']['motivo_baja_id'])) {
                $info['Demandante']['motivo_baja_id'] = null;
            }

            // Aquí debemos extraer las coordenadas
            $info['Demanda']['data_geom'] = $this->__getGeomFromText($info['Demanda']['data_polygons']);
            $this->Demandante->saveAssociated($info);
            $this->enviarDocumentos($info);

            $lastInfo = $this->Session->read('Demandante.info');

            // Envía Email en caso de baja y agente asociado
            $agencia = $this->viewVars['agencia']['Agencia'];
            if ($agencia['agente_asociado'] == 't') {
                if ($info['Demandante']['motivo_baja_id'] == 'VA' && $info['Demandante']['motivo_baja_id'] != $lastInfo['Demandante']['motivo_baja_id']) {

                    // Envía Email a la Central
                    $referencia = $info['Demandante']['referencia'];

                    $this->enviarEmail([
                        'fromAddress' => 'central@alfainmobiliaria.com',
                        'fromName' => $agencia['numero_agencia'] . ' - ' . $agencia['nombre_agencia'],
                        'toAddress' => 'expansion@alfainmo.com',
                        'toName' => 'Central Alfa Inmobiliaria',
                        'subject' => 'Baja de demandante con referencia ' . $referencia . ' agencia ' . $agencia['numero_agencia'],
                        'content' => 'La agencia es agente asociado.'
                    ]);
                }
            }

            if (isset($info['Demandante']) && $info['Demandante']['fecha_baja'] != $lastInfo['Demandante']['fecha_baja'] && !empty($info['Demandante']['fecha_baja'])) {
                $msg2 = ' y <b>ha sido dado de baja</b>';
            } else {
                $msg2 = '';
            }
            $msg = "El demandante se ha modificado correctamente$msg2.";
            $this->setSuccessFlash($msg);
        }
        $info = $this->Demandante->find('first', array('conditions' => array('Demandante.id' => $id), 'recursive' => 2));

        $this->Session->write('Demandante.info', $info);

        $this->set('motivosBaja', $this->getMotivosBaja());
        $this->set('basesLegitimacion', array('' => '-- base de legitimación --') + self::$basesLegitimacion);

        $this->request->data = $info;
        $this->set('info', $info);

        $tipo_inmueble_id = (isset($this->request->data['Demanda']['tipo'])) ? $this->request->data['Demanda']['tipo'] : '';
        $this->cargarInfoBusqueda($tipo_inmueble_id);
    }
}
