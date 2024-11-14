<?php

// app/Model/Demandante.php

class Demandante extends AppModel {

    public $name = 'Demandante';
    public $useTable = 'demandantes';
    public $belongsTo = [
        'Agencia' => ['foreignKey' => 'agencia_id'],
        'Agente' => ['foreignKey' => 'agente_id'],
        'Pais' => ['foreignKey' => 'pais_id'],
        'HorarioContacto' => ['foreignKey' => 'horario_contacto_id'],
        'ClasificacionDemandante' => ['foreignKey' => 'clasificacion_demandante_id'],
        'MedioCaptacion' => ['foreignKey' => 'medio_captacion_id'],
        'MotivoBaja' => ['foreignKey' => 'motivo_baja_id'],
        'Demanda' => ['foreignKey' => 'demanda_id']
    ];
    public $hasMany = [
        'Evento' => ['className' => 'Evento', 'foreignKey' => 'demandante_id', 'order' => 'Evento.fecha DESC'],
        'Documento' => ['className' => 'Documento', 'order' => 'Documento.descripcion']
    ];
    public $virtualFields = ['referencia' => 'concat(Demandante.numero_agencia, "/", Demandante.codigo)'];

    /**
     * @param array $options
     *
     * @return bool|void
     */
    public function beforeSave($options = []) {

        if (empty($this->data[$this->alias]['id'])) {

            $info = $this->find('first', [
                'fields' => 'Demandante.codigo',
                'conditions' => ['Demandante.agencia_id' => $this->data[$this->alias]['agencia_id']],
                'order' => 'Demandante.codigo DESC',
                'callbacks' => false,
                'recursive' => 0
            ]);

            if (isset($info['Demandante']['codigo'])) {
                $new_id = ( (int) $info['Demandante']['codigo'] ) + 1;
            } else {
                $new_id = 1;
            }

            $this->data[$this->alias]['codigo'] = $new_id;
        }

        $info = &$this->data[$this->alias];

        if (isset($info['telefono1_contacto'])) {
            $info['telefono1_contacto'] = preg_replace("/[^0-9+]/", "", $info['telefono1_contacto']);
        }
        if (isset($info['telefono2_contacto'])) {
            $info['telefono2_contacto'] = preg_replace("/[^0-9+]/", "", $info['telefono2_contacto']);
        }
    }
}
