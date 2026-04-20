<?php

/**
 * Class InmueblesController
 */
class InmueblesController extends AppController
{

    public $helpers = [
        'Html' => [
            'className' => 'TwitterBootstrap.BootstrapHtml'
        ],
        'Form' => [
            'className' => 'TwitterBootstrap.BootstrapForm'
        ],
        'Paginator' => [
            'className' => 'TwitterBootstrap.BootstrapPaginator'
        ],
        'Number',
        'App',
        'Model',
        'Inmuebles'
    ];
    public $components = ['Paginator', 'InmueblesInfo'];
    public $uses = [
        'Piso',
        'Chalet',
        'Local',
        'Nave',
        'Oficina',
        'Garaje',
        'Terreno',
        'Otro',
        'Propietario',
        'Demandante',
        'Inmueble',
        'Imagen',
        'Documento',
        'Evento',
        'Portal',
        'Pais',
        'PlantaPiso',
        'PuertaPiso',
        'TipoInmueble',
        'TipoPiso',
        'TipoChalet',
        'TipoGaraje',
        'TipoOficina',
        'TipoTerreno',
        'TipoOtro',
        'TipoAA',
        'SubtipoCalefaccion',
        'TipoCalefaccion',
        'TipoAguaCaliente',
        'TipoOrientacion',
        'TipoSuelo',
        'TipoPuerta',
        'TipoVentana',
        'TipoTendedero',
        'TipoEquipamiento',
        'TipoCableado',
        'EstadoConservacion',
        'Contacto',
        'TipoContrato',
        'TipoParvenca',
        'MedioCaptacion',
        'InteriorExterior',
        'CalificacionEnergetica',
        'LocalizacionLocal',
        'HorarioContacto',
        'TipoImagen',
        'TipoEvento',
        'MotivoBaja',
        'EstadoInmueble',
        'Provincia',
        'Poblacion',
        'Agente',
        'InmuebleWeb',
        'ClasificacionEdificio',
        'InmuebleDestacado'
    ];
    private static $tiposInmueble = [
        '01' => 'piso',
        '02' => 'chalet',
        '03' => 'local',
        '04' => 'oficina',
        '05' => 'garaje',
        '06' => 'terreno',
        '07' => 'nave',
        '08' => 'otro'
    ];
    private static $tiposInmueble_desc = [
        '01' => 'piso',
        '02' => 'chalet/casa',
        '03' => 'local',
        '04' => 'oficina',
        '05' => 'garaje',
        '06' => 'terreno',
        '07' => 'nave',
        '08' => 'otro'
    ];
    private static $operaciones = [
        'ven' => 'venta',
        'alq' => 'alquiler',
        'vya' => 'venta y alquiler',
        'tra' => 'traspaso',
        'opc' => 'opción a compra',
        'ren' => 'en rentabilidad'
    ];
    private static $calidadPrecio = [
        '01' => 'muy bien',
        '02' => 'normal',
        '03' => 'caro'
    ];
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
    private static $tiposCama = [
        '01' => 'Cama individual',
        '02' => 'Cama doble',
        '03' => 'Dos camas',
        '04' => 'Sin cama'
    ];
    private static $vistasVentana = [
        '01' => 'Vistas a la calle',
        '02' => 'Vistas al patio',
        '03' => 'Sin ventana'
    ];
    private static $generos = [
        '01' => 'Da igual',
        '02' => 'Chico',
        '03' => 'Chica'
    ];
    public $paginate = [
        'limit' => 50,
        'recursive' => 1,
        'fields' => [
            'Inmueble.id',
            'Inmueble.referencia',
            'Inmueble.numero_agencia',
            'Inmueble.codigo',
            'Inmueble.es_venta',
            'Inmueble.es_alquiler',
            'Inmueble.es_traspaso',
            'Inmueble.es_opcion_compra',
            'Inmueble.es_parvenca',
            'Inmueble.coord_x',
            'Inmueble.coord_y',
            'Inmueble.precio_venta',
            'Inmueble.precio_alquiler',
            'Inmueble.precio_traspaso',
            'Inmueble.precio_parvenca',
            'Inmueble.moneda_id',
            'Inmueble.poblacion',
            'Inmueble.provincia',
            'Inmueble.fecha_baja',
            'Inmueble.motivo_baja_id',
            'Inmueble.fecha_captacion',
            'Inmueble.ibi',
            'Inmueble.basuras',
            'Inmueble.created',
            'Inmueble.updated',
            'Inmueble.modified',
            'Inmueble.agencia_id',
            'Inmueble.agente_id',
            'Inmueble.nombre_calle',
            'Inmueble.numero_calle',
            'Inmueble.zona',
            'Piso.area_total_construida',
            'Piso.numero_habitaciones',
            'Piso.numero_banos',
            'Piso.numero_aseos',
            'Piso.con_parking',
            'Piso.numero_ascensores',
            'Piso.plazas_parking',
            'Piso.estado_conservacion_id',
            'Piso.tipo_piso_id',
            'Piso.piso',
            'Piso.area_terraza',
            'Chalet.area_total_construida',
            'Chalet.numero_habitaciones',
            'Chalet.numero_banos',
            'Chalet.numero_aseos',
            'Chalet.con_ascensor',
            'Chalet.plazas_parking',
            'Chalet.estado_conservacion_id',
            'Chalet.tipo_chalet_id',
            'Chalet.area_terraza',
            'Chalet.area_parcela',
            'Local.area_total_construida',
            'Local.numero_aseos',
            'Local.plazas_parking',
            'Local.estado_conservacion_id',
            'Nave.area_total_construida',
            'Nave.numero_aseos',
            'Nave.plazas_parking',
            'Nave.plazas_parking',
            'Nave.anio_construccion',
            'Oficina.area_total_construida',
            'Oficina.numero_habitaciones',
            'Oficina.numero_banos',
            'Oficina.numero_aseos',
            'Oficina.numero_ascensores',
            'Oficina.plazas_parking',
            'Oficina.estado_conservacion_id',
            'Oficina.tipo_oficina_id',
            'Oficina.piso',
            'Garaje.tipo_garaje_id',
            'Garaje.area_total',
            'Terreno.tipo_terreno_id',
            'Terreno.area_total',
            'Otro.tipo_otro_id',
            'Otro.area_total',
            'Otro.estado_conservacion_id',
            'Otro.anio_construccion',
            'TipoInmueble.id',
            'TipoInmueble.description',
            'TipoMoneda.symbol',
            'Agencia.codigo_idealista',
            'Agente.id',
            'Agente.nombre_contacto'
        ],
        'order' => [
            'Inmueble.numero_agencia' => 'asc',
            'Inmueble.codigo' => 'desc'
        ]
    ];

    /**
     *
     * @return mixed
     */
    private function getTiposInmueble()
    {
        $CI = $this;

        $tipos = $this->Alfa->getTypologyInfo('TipoInmueble', function () use ($CI) {
            return $CI->TipoInmueble->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });

        return $tipos;
    }

    /**
     *
     * @param $tipo_inmueble_id
     *
     * @return array
     */
    private function getSubtiposInmueble($tipo_inmueble_id)
    {
        switch ($tipo_inmueble_id) {
            case '01': // Piso
                $class = 'TipoPiso';
                $info_array = $this->TipoPiso->find('all', array(
                    'callbacks' => false,
                    'order' => 'id'
                ));
                break;
            case '02': // Chalet/casa
                $class = 'TipoChalet';
                $info_array = $this->TipoChalet->find('all', array(
                    'callbacks' => false,
                    'order' => 'id'
                ));
                break;
            case '04': // Oficina
                $class = 'TipoOficina';
                $info_array = $this->TipoOficina->find('all', array(
                    'callbacks' => false,
                    'order' => 'id'
                ));
                break;
            case '05': // Garaje
                $class = 'TipoGaraje';
                $info_array = $this->TipoGaraje->find('all', array(
                    'callbacks' => false,
                    'order' => 'id'
                ));
                break;
            case '06': // Terreno
                $class = 'TipoTerreno';
                $info_array = $this->TipoTerreno->find('all', array(
                    'callbacks' => false,
                    'order' => 'id'
                ));
                break;
            case '08': // Otros
                $class = 'TipoOtro';
                $info_array = $this->TipoOtro->find('all', array(
                    'callbacks' => false,
                    'order' => 'id'
                ));
            default:
                $result = [];
                break;
        }

        if (isset($class) && isset($info_array)) {
            foreach ($info_array as $info) {
                $result[$info[$class]['id']] = $info[$class]['description'];
            }
        }

        return $result;
    }

    private function getTiposPiso()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoPiso', function () use ($CI) {
            return $CI->TipoPiso->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposChalet()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoChalet', function () use ($CI) {
            return $CI->TipoChalet->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposGaraje()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoGaraje', function () use ($CI) {
            return $CI->TipoGaraje->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposOficina()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoOficina', function () use ($CI) {
            return $CI->TipoOficina->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getPaises()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('Pais', function () use ($CI) {
            return $CI->Pais->find('all', array(
                'order' => 'description',
                'callbacks' => false
            ));
        });
    }

    private function getTiposTerreno()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoTerreno', function () use ($CI) {
            return $CI->TipoTerreno->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposOtro()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoOtro', function () use ($CI) {
            return $CI->TipoOtro->find('all', array(
                'order' => 'orden',
                'callbacks' => false
            ));
        });
    }

    private function getInteriorExterior()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('InteriorExterior', function () use ($CI) {
            return $CI->InteriorExterior->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposOrientacion()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoOrientacion', function () use ($CI) {
            return $CI->TipoOrientacion->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getEstadosConservacion()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('EstadoConservacion', function () use ($CI) {
            return $CI->EstadoConservacion->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposAA()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoAA', function () use ($CI) {
            return $CI->TipoAA->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposCalefaccion()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoCalefaccion', function () use ($CI) {
            return $CI->TipoCalefaccion->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getSubtiposCalefaccion()
    {
        $result = array();
        $all = $this->SubtipoCalefaccion->find('all', array(
            'order' => 'description',
            'callbacks' => false
        ));

        foreach ($all as $info) {
            $result[] = $info['SubtipoCalefaccion']['description'];
        }

        return $result;
    }

    private function getTiposAguaCaliente()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoAguaCaliente', function () use ($CI) {
            return $CI->TipoAguaCaliente->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposEquipamiento()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoEquipamiento', function () use ($CI) {
            return $CI->TipoEquipamiento->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposSuelo()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoSuelo', function () use ($CI) {
            return $CI->TipoSuelo->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposPuerta()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoPuerta', function () use ($CI) {
            return $CI->TipoPuerta->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposVentana()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoVentana', function () use ($CI) {
            return $CI->TipoVentana->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposTendedero()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoTendedero', function () use ($CI) {
            return $CI->TipoTendedero->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getCalifEnergeticas()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('CalificacionEnergetica', function () use ($CI) {
            return $CI->CalificacionEnergetica->find('all', [
                'order' => 'id',
                'callbacks' => false
            ]);
        });
    }

    private function getCalifEmisiones()
    {
        $califEnergeticas = $this->getCalifEnergeticas();
        unset($califEnergeticas['10']);
        unset($califEnergeticas['00']);

        return $califEnergeticas;
    }

    private function getTiposCableado()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoCableado', function () use ($CI) {
            return $CI->TipoCableado->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getPlantasPiso()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('PlantaPiso', function () use ($CI) {
            return $CI->PlantaPiso->find('all', array(
                'order' => 'order_by',
                'callbacks' => false
            ));
        });
    }

    private function getPuertasPiso()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('PuertaPiso', function () use ($CI) {
            return $CI->PuertaPiso->find('all', array(
                'order' => 'order_by',
                'callbacks' => false
            ));
        });
    }

    private function getLocalizacionesLocal()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('LocalizacionLocal', function () use ($CI) {
            return $CI->LocalizacionLocal->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getHorariosContacto()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('HorarioContacto', function () use ($CI) {
            return $CI->HorarioContacto->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getTiposImagen()
    {
        return $this->TipoImagen->find('all', array(
            'order' => 'description',
            'callbacks' => false,
            'conditions' => array(
                'id >=' => '01'
            )
        ));
    }

    private function getTiposContrato()
    {
        $CI = $this;

        $tiposContrato = $this->Alfa->getTypologyInfo('TipoContrato', function () use ($CI) {
            return $CI->TipoContrato->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });

        return $tiposContrato;
    }

    private function getTiposParvenca()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('TipoParvenca', function () use ($CI) {
            return $CI->TipoParvenca->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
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

    private function getEstadosInmueble()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('EstadoInmueble', function () use ($CI) {
            return $CI->EstadoInmueble->find('all', array(
                'order' => 'id',
                'callbacks' => false
            ));
        });
    }

    private function getClasificacionesEdificio()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('ClasificacionEdificio', function () use ($CI) {
            return $CI->ClasificacionEdificio->find('all', ['order' => 'id', 'callbacks' => false]);
        });
    }

    private function getPortales()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('Portal', function () use ($CI) {
            return $CI->Portal->find('all', array(
                'order' => 'orden',
                'callbacks' => false,
                'conditions' => array(
                    'incluir' => 't'
                )
            ));
        });
    }

    private function getNoPortales()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('Portal', function () use ($CI) {
            return $CI->Portal->find('all', array(
                'order' => 'orden',
                'callbacks' => false,
                'conditions' => array(
                    'excluir' => 't'
                )
            ));
        }, false);
    }

    private function getPortalesNo00($isCentral)
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('Portal', function () use ($CI, $isCentral) {
            $conditions['id <>'] = '00';
            if (!$isCentral) {
                $conditions['central'] = 'f';
            }

            return $CI->Portal->find('all', array(
                'order' => [
                    'incluir DESC',
                    'excluir DESC',
                    'central DESC',
                    'orden'
                ],
                'callbacks' => false,
                'conditions' => $conditions
            ));
        }, false);
    }

    private function getCentralPortales()
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('Portal', function () use ($CI) {
            return $CI->Portal->find('all', array(
                'order' => 'orden',
                'callbacks' => false,
                'conditions' => [
                    'central' => 't'
                ]
            ));
        }, false);
    }

    private static function remove_emoji($string)
    {
        // Match Enclosed Alphanumeric Supplement
        $regex_alphanumeric = '/[\x{1F100}-\x{1F1FF}]/u';
        $clear_string = preg_replace($regex_alphanumeric, '', $string);

        // Match Miscellaneous Symbols and Pictographs
        $regex_symbols = '/[\x{1F300}-\x{1F5FF}]/u';
        $clear_string = preg_replace($regex_symbols, '', $clear_string);

        // Match Emoticons
        $regex_emoticons = '/[\x{1F600}-\x{1F64F}]/u';
        $clear_string = preg_replace($regex_emoticons, '', $clear_string);

        // Match Transport And Map Symbols
        $regex_transport = '/[\x{1F680}-\x{1F6FF}]/u';
        $clear_string = preg_replace($regex_transport, '', $clear_string);

        // Match Supplemental Symbols and Pictographs
        $regex_supplemental = '/[\x{1F900}-\x{1F9FF}]/u';
        $clear_string = preg_replace($regex_supplemental, '', $clear_string);

        // Match Miscellaneous Symbols
        $regex_misc = '/[\x{2600}-\x{26FF}]/u';
        $clear_string = preg_replace($regex_misc, '', $clear_string);

        // Match Dingbats
        $regex_dingbats = '/[\x{2700}-\x{27BF}]/u';
        $clear_string = preg_replace($regex_dingbats, '', $clear_string);

        return $clear_string;
    }

    /**
     *
     * @param
     *            $provincia_id
     *
     * @return mixed
     */
    public function getPoblaciones($provincia_id)
    {
        $CI = $this;

        return $this->Alfa->getTypologyInfo('Poblacion', function () use ($CI, $provincia_id) {
            return $CI->Poblacion->find('all', [
                'order' => 'Poblacion.description',
                'callbacks' => false,
                'conditions' => [
                    'provincia_id' => $provincia_id
                ]
            ]);
        }, false);
    }

    /**
     *
     * @param
     *            $info
     *
     * @return null
     */
    private function salvarInmueble($info, $lastInfo = null)
    {

        if (!isset($info['Inmueble']['id']) || empty($info['Inmueble']['id'])) {
            $id = null;
        } else {
            $id = $info['Inmueble']['id'];
        }

        $dataSource = $this->Inmueble->getDataSource();
        $dataSource->begin();
        try {
            $agencia = $this->viewVars['agencia']['Agencia'];
            $agente = isset($this->viewVars['agente']['Agente']) ? $this->viewVars['agente']['Agente'] : [];

            $cambios = $this->InmueblesInfo->getActualizacionCambios(
                $info,
                $lastInfo,
                $agencia,
                $agente,
                ($this->request->data['_checkdup'] == '1'),
                $this->getSubtiposInmueble($info['Inmueble']['tipo_inmueble_id'])
            );

            if (!empty($cambios)) {
                $this->Evento->saveMany($cambios);
            }

            if (isset($info['Inmueble']['Portal']) && !empty($info['Inmueble']['Portal'] && is_array($info['Inmueble']['Portal']))) {
                $portales = $info['Inmueble']['Portal'];

                if (!in_array('01', $portales) && !in_array('19', $portales)) {
                    if (($key = array_search('13', $portales)) !== false) {
                        unset($info['Inmueble']['Portal'][$key]);
                    }
                    if (($key = array_search('16', $portales)) !== false) {
                        unset($info['Inmueble']['Portal'][$key]);
                    }
                }
                if (!in_array('03', $portales)) {
                    if (($key = array_search('07', $portales)) !== false) {
                        unset($info['Inmueble']['Portal'][$key]);
                    }
                    if (($key = array_search('08', $portales)) !== false) {
                        unset($info['Inmueble']['Portal'][$key]);
                    }
                }
            }

            $campos = [
                'nombre_calle',
                'observaciones',
                'descripcion',
                'descripcion_abreviada',
                'nombre_colaborador',
                'observaciones_pvi',
                'observaciones_honorarios'
            ];

            // Elimina caracteres no latinos
            foreach ($campos as $campo) {
                $info['Inmueble'][$campo] = self::remove_emoji($info['Inmueble'][$campo]);
            }

            if (empty($info['Inmueble']['tipo_contrato_id'])) {
                $info['Inmueble']['tipo_contrato_id'] = null;
            }

            if (empty($info['Inmueble']['motivo_baja_id'])) {
                $info['Inmueble']['motivo_baja_id'] = null;
            }

            $this->Inmueble->save($info['Inmueble']);
            if ($id == null) {
                $id = $this->Inmueble->getLastInsertID();
            }

            switch ($info['Inmueble']['tipo_inmueble_id']) {
                case '01':
                    $info['Piso']['inmueble_id'] = $id;

                    // En caso de que la calificación de emisiones sea en blanco, asignar nulo
                    if (empty($info['Piso']['calificacion_emisiones_id'])) {
                        $info['Piso']['calificacion_emisiones_id'] = null;
                    }
                    if (empty($info['Piso']['tipo_calefaccion_id'])) {
                        $info['Piso']['tipo_calefaccion_id'] = null;
                    }
                    if (empty($info['Piso']['tipo_tendedero_id'])) {
                        $info['Piso']['tipo_tendedero_id'] = null;
                    }
                    if (empty($info['Piso']['tipo_agua_caliente_id'])) {
                        $info['Piso']['tipo_agua_caliente_id'] = null;
                    }
                    if (empty($info['Piso']['tipo_aa_id'])) {
                        $info['Piso']['tipo_aa_id'] = null;
                    }
                    if (empty($info['Piso']['tipo_equipamiento_id'])) {
                        $info['Piso']['tipo_equipamiento_id'] = null;
                    }
                    $this->Piso->save($info['Piso']);

                    break;
                case '02':
                    $info['Chalet']['inmueble_id'] = $id;

                    // En caso de que la calificación de emisiones sea en blanco, asignar nulo
                    if (empty($info['Chalet']['calificacion_emisiones_id'])) {
                        $info['Chalet']['calificacion_emisiones_id'] = null;
                    }
                    if (empty($info['Chalet']['tipo_calefaccion_id'])) {
                        $info['Chalet']['tipo_calefaccion_id'] = null;
                    }
                    if (empty($info['Chalet']['tipo_tendedero_id'])) {
                        $info['Chalet']['tipo_tendedero_id'] = null;
                    }
                    if (empty($info['Chalet']['tipo_agua_caliente_id'])) {
                        $info['Chalet']['tipo_agua_caliente_id'] = null;
                    }
                    if (empty($info['Chalet']['tipo_aa_id'])) {
                        $info['Chalet']['tipo_aa_id'] = null;
                    }
                    if (empty($info['Chalet']['tipo_equipamiento_id'])) {
                        $info['Chalet']['tipo_equipamiento_id'] = null;
                    }

                    $this->Chalet->save($info['Chalet']);
                    break;
                case '03':
                    $info['Local']['inmueble_id'] = $id;

                    // En caso de que la calificación de emisiones sea en blanco, asignar nulo
                    if (empty($info['Local']['calificacion_emisiones_id'])) {
                        $info['Local']['calificacion_emisiones_id'] = null;
                    }
                    if (empty($info['Local']['tipo_calefaccion_id'])) {
                        $info['Local']['tipo_calefaccion_id'] = null;
                    }
                    if (empty($info['Local']['tipo_agua_caliente_id'])) {
                        $info['Local']['tipo_agua_caliente_id'] = null;
                    }
                    if (empty($info['Local']['tipo_aa_id'])) {
                        $info['Local']['tipo_aa_id'] = null;
                    }

                    $this->Local->save($info['Local']);
                    break;
                case '04':
                    $info['Oficina']['inmueble_id'] = $id;

                    // En caso de que la calificación de emisiones sea en blanco, asignar nulo
                    if (empty($info['Oficina']['calificacion_emisiones_id'])) {
                        $info['Oficina']['calificacion_emisiones_id'] = null;
                    }
                    if (empty($info['Oficina']['tipo_calefaccion_id'])) {
                        $info['Oficina']['tipo_calefaccion_id'] = null;
                    }
                    if (empty($info['Oficina']['tipo_agua_caliente_id'])) {
                        $info['Oficina']['tipo_agua_caliente_id'] = null;
                    }
                    if (empty($info['Oficina']['tipo_aa_id'])) {
                        $info['Oficina']['tipo_aa_id'] = null;
                    }

                    $this->Oficina->save($info['Oficina']);
                    break;
                case '05':
                    $info['Garaje']['inmueble_id'] = $id;
                    $this->Garaje->save($info['Garaje']);
                    break;
                case '06':
                    $info['Terreno']['inmueble_id'] = $id;
                    $this->Terreno->save($info['Terreno']);
                    break;
                case '07':
                    $info['Nave']['inmueble_id'] = $id;

                    // En caso de que la calificación de emisiones sea en blanco, asignar nulo
                    if (empty($info['Nave']['calificacion_emisiones_id'])) {
                        $info['Nave']['calificacion_emisiones_id'] = null;
                    }
                    if (empty($info['Nave']['tipo_agua_caliente_id'])) {
                        $info['Nave']['tipo_agua_caliente_id'] = null;
                    }
                    if (empty($info['Nave']['tipo_aa_id'])) {
                        $info['Nave']['tipo_aa_id'] = null;
                    }

                    $this->Nave->save($info['Nave']);
                    break;
                case '08':
                    $info['Otro']['inmueble_id'] = $id;
                    $this->Otro->save($info['Otro']);
                    break;
            }

            $info['Contacto']['inmueble_id'] = $id;
            $info['Propietario']['inmueble_id'] = $id;

            $this->Contacto->save($info['Contacto']);
            $this->Propietario->save($info['Propietario']);

            $estados = $this->getEstadosInmueble();
            if (isset($estados[$info['Inmueble']['estado_inmueble_id']])) {
                $comoEstado = ' como "' . strtoupper($estados[$info['Inmueble']['estado_inmueble_id']]) . '"';
            } else {
                $comoEstado = '';
            }

            $this->setSuccessFlash("La información se ha guardado correctamente$comoEstado.");

            $dataSource->commit();

            // Envía Email en caso de baja y agente asociado
            if ($agencia['agente_asociado'] == 't') {
                if (($info['Inmueble']['motivo_baja_id'] == 'VA' && $info['Inmueble']['motivo_baja_id'] != $lastInfo['Inmueble']['motivo_baja_id'])
                    || ($info['Inmueble']['estado_inmueble_id'] == '03' && $info['Inmueble']['estado_inmueble_id'] != $lastInfo['Inmueble']['estado_inmueble_id'])
                ) {
                    // Envía Email a la Central
                    $referencia = $info['Inmueble']['referencia'];

                    if ($info['Inmueble']['motivo_baja_id'] == 'VA') {
                        $asunto = 'Baja de inmueble con referencia ' . $referencia . ' agencia ' . $agencia['numero_agencia'];
                        $mensaje = 'La agencia que ha causado la baja del inmueble es agente asociado.';
                    } else {
                        $asunto = 'Reserva de inmueble con referencia ' . $referencia . ' agencia ' . $agencia['numero_agencia'];
                        $mensaje = 'La agencia que ha causado la reserva del inmueble es agente asociado.';
                    }

                    $this->enviarEmail([
                        'fromAddress' => 'central@alfainmobiliaria.com',
                        'fromName' => $agencia['numero_agencia'] . ' - ' . $agencia['nombre_agencia'],
                        'toAddress' => 'expansion@alfainmo.com',
                        'toName' => 'Central Alfa Inmobiliaria',
                        'subject' => $asunto,
                        'content' => $mensaje
                    ]);
                }
            }
        } catch (Exception $ex) {
            $dataSource->rollback();

            $this->setDangerFlash("Se ha producido un error al guardar la información. ERROR: " . $ex->getMessage());
        }

        return $id;
    }

    /**
     *
     * @param
     *            $info
     */
    private function editInmueble_piso($info)
    {
        $this->set('tiposPiso', $this->getTiposPiso());

        $this->set('interiorExterior', $this->getInteriorExterior());
        $this->set('tiposOrientacion', $this->getTiposOrientacion());
        $this->set('estadosConservacion', $this->getEstadosConservacion());
        $this->set('tiposAA', $this->getTiposAA());
        $this->set('tiposCalefaccion', $this->getTiposCalefaccion());
        $this->set('subtiposCalefaccion', $this->getSubtiposCalefaccion());
        $this->set('tiposAguaCaliente', $this->getTiposAguaCaliente());
        $this->set('tiposEquipamiento', $this->getTiposEquipamiento());
        $this->set('tiposSuelo', $this->getTiposSuelo());
        $this->set('tiposPuerta', $this->getTiposPuerta());
        $this->set('tiposVentana', $this->getTiposVentana());
        $this->set('tiposTendedero', $this->getTiposTendedero());
        $this->set('califEnergeticas', $this->getCalifEnergeticas());
        $this->set('califEmisiones', $this->getCalifEmisiones());

        $this->set('plantasPiso', $this->getPlantasPiso());
        $this->set('puertasPiso', $this->getPuertasPiso());
    }

    /**
     *
     * @param $info
     */
    private function editInmueble_chalet($info)
    {
        $this->set('tiposChalet', $this->getTiposChalet());

        $this->set('interiorExterior', $this->getInteriorExterior());
        $this->set('tiposOrientacion', $this->getTiposOrientacion());
        $this->set('estadosConservacion', $this->getEstadosConservacion());

        $this->set('tiposAA', $this->getTiposAA());
        $this->set('tiposCalefaccion', $this->getTiposCalefaccion());
        $this->set('subtiposCalefaccion', $this->getSubtiposCalefaccion());
        $this->set('tiposAguaCaliente', $this->getTiposAguaCaliente());
        $this->set('tiposEquipamiento', $this->getTiposEquipamiento());
        $this->set('tiposSuelo', $this->getTiposSuelo());
        $this->set('tiposPuerta', $this->getTiposPuerta());
        $this->set('tiposVentana', $this->getTiposVentana());
        $this->set('tiposTendedero', $this->getTiposTendedero());
        $this->set('califEnergeticas', $this->getCalifEnergeticas());
        $this->set('califEmisiones', $this->getCalifEmisiones());
    }

    /**
     *
     * @param $info
     */
    private function editInmueble_local($info)
    {
        $this->set('estadosConservacion', $this->getEstadosConservacion());
        $this->set('tiposAA', $this->getTiposAA());
        $this->set('tiposCalefaccion', $this->getTiposCalefaccion());
        $this->set('subtiposCalefaccion', $this->getSubtiposCalefaccion());
        $this->set('tiposAguaCaliente', $this->getTiposAguaCaliente());
        $this->set('tiposSuelo', $this->getTiposSuelo());
        $this->set('tiposPuerta', $this->getTiposPuerta());
        $this->set('tiposVentana', $this->getTiposVentana());
        $this->set('califEnergeticas', $this->getCalifEnergeticas());
        $this->set('califEmisiones', $this->getCalifEmisiones());

        $this->set('puertasLocal', $this->getPuertasPiso());
        $this->set('localizacionesLocal', $this->getLocalizacionesLocal());
    }

    /**
     *
     * @param $info
     */
    private function editInmueble_oficina($info)
    {
        $this->set('tiposOficina', $this->getTiposOficina());

        $this->set('interiorExterior', $this->getInteriorExterior());
        $this->set('tiposOrientacion', $this->getTiposOrientacion());
        $this->set('estadosConservacion', $this->getEstadosConservacion());
        $this->set('tiposAA', $this->getTiposAA());
        $this->set('tiposCalefaccion', $this->getTiposCalefaccion());
        $this->set('subtiposCalefaccion', $this->getSubtiposCalefaccion());
        $this->set('tiposAguaCaliente', $this->getTiposAguaCaliente());
        $this->set('tiposSuelo', $this->getTiposSuelo());
        $this->set('tiposPuerta', $this->getTiposPuerta());
        $this->set('tiposVentana', $this->getTiposVentana());
        $this->set('tiposCableado', $this->getTiposCableado());
        $this->set('califEnergeticas', $this->getCalifEnergeticas());
        $this->set('califEmisiones', $this->getCalifEmisiones());

        $this->set('plantasOficina', $this->getPlantasPiso());
        $this->set('puertasOficina', $this->getPuertasPiso());
    }

    /**
     *
     * @param $info
     */
    private function editInmueble_garaje($info)
    {
        $this->set('tiposGaraje', $this->getTiposGaraje());
    }

    /**
     *
     * @param
     *            $info
     *
     * @return void
     */
    private function editInmueble_terreno($info)
    {
        $this->set('tiposTerreno', $this->getTiposTerreno());
    }

    /**
     *
     * @param $info
     */
    private function editInmueble_nave($info)
    {
        $this->set('estadosConservacion', $this->getEstadosConservacion());
        $this->set('tiposAA', $this->getTiposAA());
        $this->set('tiposCalefaccion', $this->getTiposCalefaccion());
        $this->set('subtiposCalefaccion', $this->getSubtiposCalefaccion());
        $this->set('tiposAguaCaliente', $this->getTiposAguaCaliente());
        $this->set('tiposSuelo', $this->getTiposSuelo());
        $this->set('tiposPuerta', $this->getTiposPuerta());
        $this->set('tiposVentana', $this->getTiposVentana());
        $this->set('califEnergeticas', $this->getCalifEnergeticas());

        $this->set('plantasNave', $this->getPlantasPiso());
        $this->set('puertasNave', $this->getPuertasPiso());
        $this->set('califEmisiones', $this->getCalifEmisiones());
    }

    private static function getUrl($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_COOKIEJAR, "cookie.txt");
        curl_setopt($ch, CURLOPT_COOKIEFILE, "cookie.txt");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, false);

        curl_setopt($ch, CURLOPT_HEADER, false);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 5.1; rv:31.0) Gecko/20100101 Firefox/31.0');

        curl_setopt($ch, CURLOPT_AUTOREFERER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 20);

        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }

    private function editInmueble_otro($info)
    {
        $tiposOtro = $this->getTiposOtro();
        foreach ($tiposOtro as $key => $value) {
            $tiposOtro[$key] = str_replace('propiedad', 'resto de propiedades', $value);
        }
        $this->set('clasificacionesEdificio', $this->getClasificacionesEdificio());
        $this->set('estadosConservacion', $this->getEstadosConservacion());
        $this->set('tiposOtro', $tiposOtro);
        $this->set('tiposTendedero', $this->getTiposTendedero());
        $this->set('generos', self::$generos);
        $this->set('tiposCama', self::$tiposCama);
        $this->set('vistasVentana', self::$vistasVentana);

        $this->set('tipologiasOtro', [
            '0' => '(seleccionar)',
            '1' => 'piso compartido',
            '2' => 'chalet compartido'
        ]);
    }

    /**
     *
     * @return void
     */
    public function add()
    {

        $tipos = $this->getTiposInmueble();
        $tipos['08'] = 'otros (habitación, trastero, edificio, hotel...)';

        $this->set('tiposInmueble', $tipos);
        $this->set('tiposPiso', $this->getTiposPiso());
        $this->set('tiposChalet', $this->getTiposChalet());
        $this->set('tiposOficina', $this->getTiposOficina());
        $this->set('tiposGaraje', $this->getTiposGaraje());
        $this->set('tiposTerreno', $this->getTiposTerreno());

        $tiposOtro = $this->getTiposOtro();
        foreach ($tiposOtro as $key => $value) {
            $tiposOtro[$key] = str_replace('propiedad', 'resto de propiedades', $value);
        }
        $this->set('tiposOtro', $tiposOtro);
    }

    /**
     */
    public function index()
    {
        if ($this->request->is('post')) {
            $this->passedArgs = $this->request->data;
            $this->Session->write("inmueblesSearch", $this->request->data);
        } elseif ($this->Session->check("inmueblesSearch")) {
            $this->request->data = $this->Session->read("inmueblesSearch");
        }
        if (!empty($this->passedArgs)) {
            $this->request->data = $this->request->data + $this->passedArgs;
        }

        $agencia = $this->viewVars['agencia']['Agencia'];

        if (empty($this->request->data['pais_id'])) {
            $this->request->data['pais_id'] = $agencia['pais_id'];
        }

        $subtipos = array(
            '' => '-- subtipo --'
        );
        if (!empty($this->request->data['tipo'])) {
            $subtipos += $this->getSubtiposInmueble($this->request->data['tipo']);
        }

        $this->set('paises', array(
            '' => '-- país --'
        ) + $this->getPaises());

        $this->set('tiposInmueble', array(
            '' => '-- tipo inmueble --'
        ) + self::$tiposInmueble_desc);
        $this->set('subtiposInmueble', $subtipos);
        $this->set('operaciones', array(
            '' => '-- operación --'
        ) + self::$operaciones);
        $this->set('maximoAnios', array(
            '' => '-- años --',
            'on' => 'obra nueva',
            '10' => 'hasta 10 años',
            '20' => 'hasta 20 años',
            '30' => 'hasta 30 años'
        ));
        $this->set('minimoDormitorios', array(
            '' => '- dor -',
            '1' => '1+',
            '2' => '2+',
            '3' => '3+',
            '4' => '4+'
        ));
        $this->set('minimoBannos', array(
            '' => '- bañ -',
            '1' => '1+',
            '2' => '2+',
            '3' => '3+',
            '4' => '4+'
        ));
        $this->set('estadosConservacion', array(
            '' => '-- conservación --'
        ) + self::getEstadosConservacion());

        $this->set('tiposEquipamiento', array(
            '' => '-- equipamiento --'
        ) + $this->getTiposEquipamiento());
        $this->set('tiposCalefaccion', array(
            '' => '-- calefacción --'
        ) + $this->getTiposCalefaccion());
        $this->set('estadosInmueble', array(
            '' => '-- estado --'
        ) + $this->getEstadosInmueble());
        $this->set('tiposContrato', array(
            '' => '-- encargo --'
        ) + $this->getTiposContrato());
        $this->set('calidadPrecio', array(
            '' => '-- calidad / precio --'
        ) + self::$calidadPrecio);
        $this->set('motivosBaja', array(
            '' => '-- motivo de baja --'
        ) + $this->getMotivosBaja());
        $this->set('plantasPiso', $this->getPlantasPiso());
        $this->set('metros', self::$metros);

        $this->set('agentes', array(
            '' => '-- agente --'
        ) + $this->getAllAgentesAgencia());

        $portales = $this->getPortalesNo00($this->isCentral());

        if ($this->viewVars['agencia']['Agencia']['id'] > 1 && empty($this->viewVars['agencia']['Agencia']['codigo_idealista'])) {
            unset($portales['13']);
            unset($portales['14']);
            unset($portales['15']);
            unset($portales['16']);
            unset($portales['19']);
        }
        unset($portales['01']);
        unset($portales['18']);
        unset($portales['05']);
        unset($portales['17']);
        unset($portales['20']);

        $this->set('portales', array(
            '' => '-- portales --'
        ) + $portales);

        $search = $this->InmueblesInfo->crearBusqueda($this->request->data, $agencia, $this->isCentral());

        if (!empty($search)) {

            if (!empty($this->request->data['sortBy'])) {
                $sortBy = $this->request->data['sortBy'];

                switch ($sortBy) {
                    case 'precio':
                        if (isset($search['Inmueble.es_alquiler'])) {
                            $this->paginate['order'] = ['Inmueble.precio_alquiler' => 'asc'];
                        } else if (isset($search['Inmueble.es_traspaso'])) {
                            $this->paginate['order'] = ['Inmueble.precio_traspaso' => 'asc'];
                        } else {
                            $this->paginate['order'] = ['Inmueble.precio_venta' => 'asc', 'Inmueble.precio_alquiler' => 'asc'];
                        }
                        break;
                    case 'precio-desc':
                        if (isset($search['Inmueble.es_alquiler'])) {
                            $this->paginate['order'] = ['Inmueble.precio_alquiler' => 'desc'];
                        } else if (isset($search['Inmueble.es_traspaso'])) {
                            $this->paginate['order'] = ['Inmueble.precio_traspaso' => 'desc'];
                        } else {
                            $this->paginate['order'] = ['Inmueble.precio_venta' => 'desc', 'Inmueble.precio_alquiler' => 'desc'];
                        }
                        break;
                    case 'referencia':
                        $this->paginate['order'] = array('Inmueble.numero_agencia' => 'asc', 'Inmueble.codigo' => 'asc');
                        break;
                    case 'referencia-desc':
                        $this->paginate['order'] = array('Inmueble.numero_agencia' => 'desc', 'Inmueble.codigo' => 'desc');
                        break;
                    case 'resumen':
                        $this->paginate['order'] = [
                            'Inmueble.tipo_inmueble_id' => 'asc',
                            'Inmueble.provincia' => 'asc',
                            'Inmueble.poblacion' => 'asc'
                        ];
                        break;
                    case 'created':
                        $this->paginate['order'] = [
                            'Inmueble.created' => 'asc'
                        ];
                        break;
                    case 'created-desc':
                        $this->paginate['order'] = [
                            'Inmueble.created' => 'desc'
                        ];
                        break;
                    default:
                        $this->paginate['order'] = array('Inmueble.numero_agencia' => 'asc', 'Inmueble.codigo' => 'asc');
                }
            }

            $this->Paginator->settings = $this->paginate;

            $info = $this->Paginator->paginate('Inmueble', $search);
            $this->set('info', $info);
        } else {
            $this->set('info', []);
        }
    }

    /**
     *
     * @param $id
     */
    public function view($id = null)
    {
        /*
         * Comprueba si se le pasa un parámetro ($id). En caso de que se le pase dicho parámetro reinicia y obtiene la última página.
         * Si no, entonces busca los parámetros por "post"
         */

        // Llama a la función específica en función del tipo de inmueble actual
        $info = $this->Inmueble->find('first', [
            'conditions' => [
                'Inmueble.id' => $id
            ],
            'recursive' => 2
        ]);

        $this->set('info', $info);

        $tipoInmueble = self::$tiposInmueble[$info['Inmueble']['tipo_inmueble_id']];
        $this->set('tipoInmueble', $tipoInmueble);
        $this->set('calidadPrecio', self::$calidadPrecio);

        if ($info['Inmueble']['tipo_inmueble_id'] == '08') {
            $this->set('generos', self::$generos);
            $this->set('tiposCama', self::$tiposCama);
            $this->set('vistasVentana', self::$vistasVentana);

            $this->set('tipologiasOtro', [
                '0' => '(seleccionar)',
                '1' => 'piso compartido',
                '2' => 'chalet compartido'
            ]);
        }

        // Comprueba si hay destacados
        $agencia = $this->viewVars['agencia']['Agencia'];
        $destacado = $this->InmuebleDestacado->find(
            'first',
            ['conditions' => ['InmuebleDestacado.inmueble_id' => $id, 'InmuebleDestacado.agencia_id' => $agencia['id']]]
        );
        if (!empty($destacado)) {
            $destacadoWeb = ($destacado['InmuebleDestacado']['destacado_web'] != null) ? $destacado['InmuebleDestacado']['destacado_web'] : 'f';
        } else {
            $destacadoWeb = 'f';
        }
        $this->set('destacadoWeb', $destacadoWeb);

        // Comprueba si actualmente está publicado en Web
        $numero_agencia = $info['Inmueble']['numero_agencia'];
        $codigo = $info['Inmueble']['codigo'];
        $sql = "SELECT count(*) AS total FROM v_inmuebles_web WHERE numero_agencia=$numero_agencia AND codigo=$codigo";
        $result = $this->Inmueble->query($sql);
        $total = $result[0][0]['total'];

        $this->set('visibleEnWeb', $total > 0);
    }

    /**
     *
     * @param $id
     */
    public function edit($id = null)
    {
        /*
         * Comprueba si se le pasa un parámetro ($id). En caso de que se le pase dicho parámetro reinicia
         * y obtiene la última página. Si no, entonces busca los parámetros por "post"
         */

        $selectedTab = (isset($_REQUEST['selectedTab']))  ? $_REQUEST['selectedTab'] : 'tab1';
        $nuevoInmueble = false;
        if ($id == null && $this->request->is('post')) {
            $info = $this->request->data;

            if (!empty($info)) {

                if (!isset($info['Inmueble']['id'])) {

                    /*
                     * NUEVO INMUEBLE
                     */
                    $nuevoInmueble = true;
                    $lastInfo = $this->Session->read('Inmueble.info');
                    $id = $this->salvarInmueble($info, $lastInfo);
                } else {

                    /*
                     * EDICIÓN DE INMUEBLE
                     */
                    $id = $info['Inmueble']['id'];

                    if ($info['Inmueble']['estado_inmueble_id'] == '02') {
                        $aceptar_estado = true;
                        $campos = '';
                        if (!$this->InmueblesInfo->comprobarDatosObligatorios($info, $campos)) {
                            $this->setDangerFlash('Compruebe que ha rellenado los siguientes campos obligatorios para la captación: <strong>' . $campos . '</strong>');
                            $aceptar_estado = false;
                        }

                        // Comprueba que la referencia catastral tenga el formato correct
                        if (!$this->InmueblesInfo->comprobarRefCatastral($info)) {
                            $this->setDangerFlash('La referencia catastral no es correcta. Comprueba que tiene el siguiente formato: <strong>9999999XX9999X99999</strong>');
                            $aceptar_estado = false;
                        }

                        // Si los datos obligatorios son correctos y el estado anterior es '01' o '05' entonces comprueba la NO existencia de duplicados
                        if ($aceptar_estado && ($info['_estado_inmueble_id'] == '01' || $info['_estado_inmueble_id'] == '05')) {
                            // No compares los activos bancarios.
                            if (empty($info['Inmueble']['es_activo_bancario']) || $info['Inmueble']['es_activo_bancario'] != 't') {

                                $conditions = $this->InmueblesInfo->getDuplicadosSql($info);
                                if (!empty($conditions)) {
                                    $found = $this->Inmueble->find('first', array(
                                        'conditions' => $conditions,
                                        'fields' => [
                                            'Inmueble.numero_agencia',
                                            'Inmueble.codigo'
                                        ],
                                        'recursive' => 0,
                                        'callbacks' => false
                                    ));

                                    if (!empty($found)) {
                                        $this->setDangerFlash('Duplicado con referencia ' . $found['Inmueble']['numero_agencia'] . '/' . $found['Inmueble']['codigo']);
                                        $aceptar_estado = false;
                                    }
                                }
                            }
                        }

                        if (!$aceptar_estado) {
                            $info['Inmueble']['estado_inmueble_id'] = '01';
                        } else {
                            $msg = $this->InmueblesInfo->comprobarPublicarEnWeb($info);
                            if ($msg != null) {
                                $this->setWarningFlash($msg);
                            }
                        }
                    } else if ($info['Inmueble']['estado_inmueble_id'] == '01') {

                        // Comprueba que la referencia catastral tenga el formato correct
                        if (!$this->InmueblesInfo->comprobarRefCatastral($info)) {
                            $this->setDangerFlash('La referencia catastral no es correcta. Comprueba que tiene uno de los siguientes formatos: <strong>9999999XX9999X9999XX</strong> / <strong>99999X999999999999XX</strong></strong>');
                        }

                        // Comprobación de posibles duplicados siempre que estemos en la solapa de dirección.
                        if ($this->request->data['_checkdup'] == '1') {
                            $conditions = $this->InmueblesInfo->getDuplicadosSql($info);
                            if (!empty($conditions)) {
                                $found = $this->Inmueble->find('first', [
                                    'conditions' => $conditions,
                                    'fields' => [
                                        'Inmueble.numero_agencia',
                                        'Inmueble.codigo'
                                    ],
                                    'recursive' => 0,
                                    'callbacks' => false
                                ]);

                                if (!empty($found)) {
                                    $this->setDangerFlash('Posible duplicado con referencia ' . $found['Inmueble']['numero_agencia'] . '/' . $found['Inmueble']['codigo'] . '. Ignorar si es comercialización conjunta/producto bancario.');
                                }
                            }
                        }
                    }

                    $lastInfo = $this->Session->read('Inmueble.info');

                    // Ahora comprueba que si los honorarios se calculan en porcentaje estos honorarios no puedan ser más de 100
                    if (isset($info['Inmueble']['honor_agencia']) && (int) $info['Inmueble']['honor_agencia'] >= 100 && $info['Inmueble']['honor_agencia_unid'] != 'e') {
                        $info['Inmueble']['honor_agencia_unid'] = 'e';
                    }
                    if (isset($info['Inmueble']['honor_agencia_alq']) && (int) $info['Inmueble']['honor_agencia_alq'] >= 100 && $info['Inmueble']['honor_agencia_alq_unid'] != 'e') {
                        $info['Inmueble']['honor_agencia_alq_unid'] = 'e';
                    }
                    if (isset($info['Inmueble']['honor_compartidos']) && (int) $info['Inmueble']['honor_compartidos'] >= 100 && $info['Inmueble']['honor_compartidos_unid'] != 'e') {
                        $info['Inmueble']['honor_compartidos_unid'] = 'e';
                    }
                    if (isset($info['Inmueble']['honor_comprador']) && (int) $info['Inmueble']['honor_comprador'] >= 100 && $info['Inmueble']['honor_comprador_unid'] != 'e') {
                        $info['Inmueble']['honor_comprador_unid'] = 'e';
                    }

                    $this->salvarInmueble($info, $lastInfo);
                    $this->enviarFotos($info);
                    $this->enviarDocumentos($info);
                }
            } else {

                $this->setDangerFlash('No se han grabado los datos del inmueble, es posible que deba enviar menos imágenes de una sóla vez.');

                if (isset($_SESSION['Inmueble']['info'])) {
                    $info = $_SESSION['Inmueble']['info'];
                    $id = $info['Inmueble']['id'];
                } else {
                    return;
                }
            }

            if (!empty($info['selectedTab'])) {
                $selectedTab = $info['selectedTab'];
            }
        }
        $this->set('selectedTab', $selectedTab);

        $info = $this->Inmueble->find('first', array(
            'conditions' => array(
                'Inmueble.id' => $id
            ),
            'recursive' => 2
        ));

        $this->Session->write('Inmueble.info', $info);

        $agencia = $this->viewVars['agencia']['Agencia'];

        if (!isset($info['Inmueble']['pais_id'])) {
            $info['Inmueble']['pais_id'] = $agencia['pais_id'];
        }
        if (!isset($info['Propietario']['pais_id'])) {
            $info['Propietario']['pais_id'] = $agencia['pais_id'];
        }

        $this->request->data = $this->InmueblesInfo->depurarInfoInmueble($info, [
            'TipoSuelo',
            'TipoPuerta',
            'TipoVentana',
            'Portal',
            'NoPortal',
            'CentralPortal',
            'ClasificacionEdificio'
        ]);

        if (isset($info['referer'])) {
            $this->request->data['referer'] = $info['referer'];
        }

        if (!$nuevoInmueble && !empty($this->passedArgs)) {
            $this->InmueblesInfo->validarThumbnails($info);
        }

        $this->set('info', $info);
        $this->set('tiposImagen', $this->getTiposImagen());
        $this->set('paises', $this->getPaises());
        $this->set('horariosContacto', $this->getHorariosContacto());

        if ($info['TipoContrato']['id'] == 'LC') {
            $this->set('tiposParvenca', $this->getTiposParvenca());
        }
        $this->set('mediosCaptacion', $this->getMediosCaptacion());
        $this->set('motivosBaja', $this->getMotivosBaja());
        $this->set('estadosInmueble', $this->getEstadosInmueble());

        $this->set('calidadPrecio', self::$calidadPrecio);

        $tiposContrato = $this->getTiposContrato();
        if ($info['Inmueble']['es_venta'] !== 't') {
            unset($tiposContrato['AI']);
            unset($tiposContrato['LC']);
            unset($tiposContrato['PV']);
        }

        $this->set('tiposContrato', $tiposContrato);

        $portales = $this->getPortales();
        $noPortales = $this->getNoPortales();

        if ($info['Inmueble']['pais_id'] != 34 && $info['Inmueble']['pais_id'] != 376 && $info['Inmueble']['pais_id'] != 33) {
            // Eliminar todos los portales
            $portalesIDs = [
                '01',
                '03',
                '07',
                '08',
                '13',
                '14',
                '15',
                '16',
                '19'
            ];
            foreach ($portalesIDs as $portalID) {
                unset($portales[$portalID]);
            }
            $portalesIDs = [
                '09',
                '12'
            ];
            foreach ($portalesIDs as $portalID) {
                unset($noPortales[$portalID]);
            }
        }

        if (isset($agencia['exp_fotocasa']) && (int) $agencia['exp_fotocasa'] != 1) {
            unset($portales['23']);
        }

        if ((isset($agencia['exp_facilitea']) && (int) $agencia['exp_facilitea'] != 1)
            || !isset($agencia['exp_facilitea'])
            || !in_array($info['TipoInmueble']['id'], ['01', '02'])
        ) {

            unset($portales['25']);
        }

        if ((isset($agencia['exp_todopisos']) && (int) $agencia['exp_todopisos'] != 1)
            || !isset($agencia['exp_todopisos'])
        ) {

            unset($portales['26']);
        }

        if ($info['TipoInmueble']['id'] == '08' && $info['Otro']['tipo_otro_id'] != '01') {
            unset($portales['11']);
        }

        switch ($agencia['numero_agencia']) {
            case 6528:
                $portales['18'] = 'inmovilla';
        }

        // Si es promoción de obra nueva, no se permite que aparezca en Idealista
        $estadoInmueble = '';
        foreach (['Piso', 'Chalet', 'Local', 'Nave', 'Oficina', 'Garaje', 'Terreno', 'Otro'] as $tipo) {
            if (isset($info[$tipo]['estado_conservacion_id']) && !empty($info[$tipo]['estado_conservacion_id'])) {
                $estadoInmueble = $info[$tipo]['estado_conservacion_id'];
            }
        }

        if (($info['Inmueble']['es_promocion'] == 't' || $estadoInmueble == '03') ||
            $info['TipoInmueble']['id'] == '08' && $info['Otro']['tipo_otro_id'] != '01' && $info['Otro']['tipo_otro_id'] != '03' && $info['Otro']['tipo_otro_id'] != '05'
        ) {

            // Idealista
            unset($portales['01']);
            unset($portales['13']);
            unset($portales['16']);
            unset($portales['19']);
            unset($portales['24']);

            if (isset($portales['05'])) {
                unset($portales['05']);
                unset($noPortales['05']);
            }
            $this->set('noMsgIdealista', true);
        }

        if (empty($agencia['codigo_idealista']) && $agencia['numero_agencia'] > 1) {
            unset($portales['13']);
            unset($portales['16']);
            unset($portales['19']);
            unset($portales['24']);

            $this->set('noMsgIdealista', true);
        }

        if ($info['TipoInmueble']['id'] == '08' && $info['Otro']['tipo_otro_id'] != '01' && $info['Otro']['tipo_otro_id'] != '03') {
            // Pisos.com
            unset($portales['03']);
            unset($portales['07']);
            unset($portales['08']);
            unset($portales['14']);
            unset($portales['15']);
        }

        switch ($info['TipoInmueble']['id']) {
            case '03':
            case '04':
            case '06':
            case '07':
                break;
            default:
                unset($portales['11']);
        }

        $this->set('portales', $portales);
        $this->set('noPortales', $noPortales);
        $this->set('centralPortales', $this->getCentralPortales());

        if ($info['Agencia']['id'] == $agencia['id']) {
            $this->set('agentes', $this->getAllAgentesAgencia());
        } else {
            $agentes = $this->getAllAgentesAgencia();
            if (!empty($info['Agente'])) {
                $agentes[$info['Agente']['id']] = $info['Agente']['nombre_contacto'];
            }
            $this->set('agentes', $agentes);
        }

        if (isset($info['Inmueble']['pais_id']) && $info['Inmueble']['pais_id'] == 34 && isset($info['Inmueble']['codigo_postal']) && strlen($info['Inmueble']['codigo_postal']) == 5) {

            $provId = substr($info['Inmueble']['codigo_postal'], 0, 3);
        }
        if (isset($provId)) {
            $this->set('poblaciones_ids', $this->getPoblaciones(substr($provId, 0, 2)));
        } else {
            $this->set('poblaciones_ids', []);
        }

        $tipoInmueble = self::$tiposInmueble[$info['Inmueble']['tipo_inmueble_id']];
        $editInmueble = "editInmueble_$tipoInmueble";
        if (method_exists($this, $editInmueble)) {
            $this->{$editInmueble}($info);
        }

        $this->set('tipoInmueble', $tipoInmueble);

        $this->set('noBotones', 'S');

        // Comprueba si hay destacados
        $destacado = $this->InmuebleDestacado->find(
            'first',
            ['conditions' => [
                'InmuebleDestacado.inmueble_id' => $id,
                'InmuebleDestacado.agencia_id' => $agencia['id']
            ]]
        );

        if (!empty($destacado)) {
            $destacadoWeb = ($destacado['InmuebleDestacado']['destacado_web'] != null) ? $destacado['InmuebleDestacado']['destacado_web'] : 'f';
        } else {
            $destacadoWeb = 'f';
        }
        $this->set('destacadoWeb', $destacadoWeb);
        $this->set('visibleEnWeb', $this->InmueblesInfo->visibleEnWeb($info));
    }

    /**
     *
     * @param string $tam
     * @param null $img
     *
     * @return int
     */
    public function image($tam = 'm', $img = null)
    {
        $config = Configure::read('alfainmo');
        $folder = $config['images.path'];

        $this->layout = null;
        $this->autoRender = false;

        $pref = ($tam != 'o') ? $tam . '_' : '';

        if ($img == null) {
            header('Content-Type: image/png');
            $this->response->type('image/png');

            return readfile($folder . $tam . '_sin_fotos.png');
        } else {
            $img = str_replace('|', '/', $img);
            $ext = pathinfo($img, PATHINFO_EXTENSION);

            $path = pathinfo($img, PATHINFO_DIRNAME);
            if ($path == '.') {
                $path = '';
            }

            $basename = pathinfo($img, PATHINFO_BASENAME);
            $file = $folder . $path . DIRECTORY_SEPARATOR . $pref . $basename;

            header("Content-Type: image/$ext");
            $this->response->type("image/$ext");

            return readfile($file);
        }
    }


    /**
     *
     * @param type $info
     * @return type
     */
    private function enviarFotos($info)
    {
        if (!isset($_FILES['fotos'])) {
            return;
        }
        $inmuebleId = $info['Inmueble']['id'];
        /* Comprueba si hay imágenes */
        foreach ($_FILES['fotos']['tmp_name'] as $file) {
            if (empty($file)) {
                continue;
            }

            $maxFichero = $this->Imagen->find('first', [
                'fields' => [
                    'MAX(fichero) AS fichero'
                ],
                'conditions' => [
                    'Imagen.inmueble_id' => $inmuebleId
                ],
                'recursive' => 0
            ]);

            $maxFichero = $maxFichero[0]['fichero'];
            if ($maxFichero == null) {
                $orden = 0;
            } else {
                $orden = (int) substr($maxFichero, 8, 2);
            }

            $result = $this->InmueblesInfo->addFoto($inmuebleId, $file, $orden);
            if ($result !== false) {
                $this->Imagen->create();
                $this->Imagen->save($result);
            }
        }
    }

    /**
     *
     * @param type $info
     * @return type
     */
    private function enviarDocumentos($info)
    {
        if (!isset($_FILES['documentos'])) {
            return;
        }
        $inmuebleId = $info['Inmueble']['id'];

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

                $result = $this->InmueblesInfo->addDocumento($inmuebleId, $info);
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
     * Subir una foto (nueva)
     */

    public function addFoto2($inmuebleId)
    {
        $this->layout = null;
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
        }
    }

    /**
     * Subir una imagen
     *
     * @param $inmuebleId
     */
    public function addFoto($inmuebleId)
    {
        $this->layout = null;
        $this->autoRender = false;
        if ($this->request->is('ajax')) {

            $fileElementName = $_POST['file_element'];
            $fnam = $_FILES[$fileElementName]['name'];
            $size = @filesize($_FILES[$fileElementName]['tmp_name']);

            $error = "";
            if (!empty($_FILES[$fileElementName]['error'])) {

                $errores = [
                    '1' => 'La foto excede el tamaño máximo.',
                    '2' => 'La foto excede el tamaño máximo.',
                    '3' => 'La foto ha sido tan sólo parcialmente cargada',
                    '4' => 'La foto no se ha cargado.',
                    '5' => 'La foto no se ha cargado.',
                    '6' => 'Error, falta la carpeta temporal',
                    '7' => 'Fallo al escribir la imagen en disco',
                    '8' => 'La extensión de la imagen no es correcta'
                ];

                $cod_error = $_FILES[$fileElementName]['error'];
                if (isset($errores[$cod_error])) {
                    $error = $errores[$cod_error];
                } else {
                    $error = 'La foto no se ha cargado.';
                }
            } elseif (empty($_FILES[$fileElementName]['tmp_name']) || $_FILES[$fileElementName]['tmp_name'] == 'none') {

                $error = 'No se ha enviado la imagen.';
            } else {

                // Obtiene el número máximo de foto
                $result = $this->InmueblesInfo->addFoto($inmuebleId, $_FILES[$fileElementName]['tmp_name']);
                if ($result !== false) {
                    $this->Imagen->create();
                    $result = $this->Imagen->save($result);
                }
            }

            $res = new stdClass();

            $res->img_id = $result['Imagen']['id'];
            $res->img_descripcion = $result['Imagen']['descripcion'];
            $res->img_inmueble_id = $result['Imagen']['inmueble_id'];
            $res->img_tipo_imagen_id = $result['Imagen']['tipo_imagen_id'];
            $res->img_fichero = $result['Imagen']['fichero'];
            $res->img_path = $result['Imagen']['path'];
            $res->img_orden = $result['Imagen']['orden'];

            $config = Configure::read('alfainmo');
            $path = $config['images.path'];

            $res->error = $error;
            $res->filename = $fnam;
            $res->path = $path;
            $res->size = sprintf("%.2fMB", $size / 1048576);
            $res->dt = date('Y-m-d H:i:s');
            echo json_encode($res);
        }
    }

    /**
     *
     * @param type $id
     * @param type $inmuebleId
     */
    public function delFoto($id, $inmuebleId)
    {
        $this->layout = null;
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->layout = null;
            $image = $this->Imagen->find('first', [
                'conditions' => [
                    'Imagen.id' => $id,
                    'Imagen.inmueble_id' => $inmuebleId
                ]
            ]);
            if (!empty($image)) {
                if ($this->Imagen->delete($id)) {
                    $this->InmueblesInfo->delFoto($image);
                }
            }
        }
    }

    /**
     *
     * @param type $id
     * @param type $inmuebleId
     */
    public function rotarFoto($id, $inmuebleId)
    {
        $this->layout = null;
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->layout = null;
            $image = $this->Imagen->find('first', [
                'conditions' => [
                    'Imagen.id' => $id,
                    'Imagen.inmueble_id' => $inmuebleId
                ]
            ]);
            if (!empty($image)) {
                $this->InmueblesInfo->rotarFoto($image);
            }
        }
    }

    /**
     *
     * @param type $idInmueble
     * @param type $idsFotos
     */
    public function sortFotos($idInmueble, $idsFotos)
    {
        $this->layout = null;
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $i = 1;
            foreach (explode(',', $idsFotos) as $id) {
                $this->Imagen->query("UPDATE imagenes SET orden=$i WHERE id=$id");
                $i++;
            }
        }
    }

    /**
     *
     * @param type $idFoto
     */
    public function updFoto($idFoto)
    {
        $this->autoRender = false;
        $this->layout = null;
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $info = array();
            foreach ($this->request->data as $id => $value) {
                $info['Imagen.' . $id] = "'$value'";
            }
            $this->Imagen->updateAll($info, [
                'Imagen.id' => $idFoto
            ]);
        }
    }

    /**
     *
     * @param type $id
     * @param type $inmuebleId
     */
    public function delDocumento($id, $inmuebleId)
    {
        $this->layout = null;
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->layout = null;
            $doc = $this->Documento->find('first', [
                'conditions' => [
                    'Documento.id' => $id,
                    'Documento.inmueble_id' => $inmuebleId
                ]
            ]);
            if (!empty($doc)) {
                if ($this->Documento->delete($id)) {
                    $this->InmueblesInfo->delDocumento($doc);
                }
            }
        }
    }

    /**
     *
     * @param type $id
     * @param type $inmuebleId
     */
    public function updDocumento($id, $inmuebleId)
    {
        $this->autoRender = false;
        $this->layout = null;
        if ($this->request->is('ajax') && $this->request->is('post')) {
            foreach ($this->request->data as $field => $value) {
                $info['Documento.' . $field] = "'$value'";
            }

            $this->Documento->updateAll($info, [
                'Documento.id' => $id,
                'Documento.inmueble_id' => $inmuebleId
            ]);
        }
    }

    /**
     *
     * @param
     *            $id
     *
     * @return null|string
     */
    public function fichaEscaparate($id, $orientacion)
    {
        $this->autoRender = false;
        $this->layout = null;
        $this->response->type('application/rtf');

        $info = $this->Inmueble->find('first', [
            'conditions' => [
                'Inmueble.id' => $id
            ],
            'recursive' => 2
        ]);

        $view = new View($this, false);
        $view->set('info', $info);
        $view->set('orientacion', $orientacion);

        $subtipo = ucfirst(self::$tiposInmueble[$info['Inmueble']['tipo_inmueble_id']]);

        if ((!empty($info[$subtipo]['calificacion_energetica_id'] && !empty($info[$subtipo]['consumo_energia'])) || !empty($info[$subtipo]['calificacion_emisiones_id'] && !empty($info[$subtipo]['emisiones_co2'])))) {

            $letra1 = $info[$subtipo]['CalificacionEnergetica']['description'];
            $val1 = $info[$subtipo]['consumo_energia'];
            $letra2 = $info[$subtipo]['CalificacionEmisiones']['description'];
            $val2 = $info[$subtipo]['emisiones_co2'];

            // Genera una imagen temporal
            $url = Router::url('/', true) . "noauth/certificado/$letra1/$val1/$letra2/$val2";
            $content = self::getUrl($url);

            $temp = tempnam('tmp', 'escaparate');
            rename($temp, $temp . '.png');
            file_put_contents($temp . '.png', $content);

            $view->set('certificado', $temp . '.png');
        }

        return $view->render('ficha_escaparate_' . $orientacion);
    }

    /**
     *
     * @param type $lat
     * @param type $lng
     * @return bool
     */
    private static function getaddress($lat, $lng)
    {
        $url = 'https://maps.googleapis.com/maps/api/geocode/json?latlng=' . trim($lat) . ',' . trim($lng) . '&sensor=false';
        $json = @file_get_contents($url);
        $data = json_decode($json);
        $status = $data->status;

        if ($status == "OK") {
            return $data->results[0]->formatted_address;
        } else {
            return false;
        }
    }

    /**
     *
     * @param type $oficina
     * @return type
     */
    public function leer_inmuebles($oficina = null)
    {
        if ($oficina == null) {
            $this->set('info_array', array());

            return;
        }

        $info_array = $this->Inmueble->find('all', array(
            'fields' => array(
                'Inmueble.id',
                'Inmueble.numero_agencia',
                'Inmueble.codigo',
                'Inmueble.coord_x',
                'Inmueble.coord_y',
                'Inmueble.poblacion',
                'Inmueble.provincia',
                'Inmueble.codigo_postal',
                'Inmueble.nombre_calle',
                'Inmueble.numero_calle'
            ),
            'callbacks' => false,
            'conditions' => array(
                'Inmueble.estado_inmueble_id <>' => '05',
                'Inmueble.numero_agencia' => $oficina,
                'Inmueble.motivo_baja_id IS NULL'
            ),
            'recursive' => 1,
            'order' => 'Inmueble.id'
        ));

        $result = array();
        foreach ($info_array as &$info) {
            $codigo_postal = $info['Inmueble']['codigo_postal'];
            if (empty($codigo_postal) || empty($info['Inmueble']['coord_x']) || empty($info['Inmueble']['coord_y'])) {
                continue;
            }
            $direccion = self::getaddress($info['Inmueble']['coord_x'], $info['Inmueble']['coord_y']);

            if ($direccion === false || strpos($direccion, $info['Inmueble']['codigo_postal']) !== false) {
                continue;
            }
            $info['direccion'] = $direccion;

            $result[] = $info;
        }
        $this->set('info_array', $result);
    }
}
