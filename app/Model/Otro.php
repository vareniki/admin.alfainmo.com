<?php

// app/Model/Otro.php

class Otro extends AppModel {

    public $name = 'Otro';
    public $useTable = 'otros';
    public $belongsTo = [
        'TipoOtro' => ['foreignKey' => 'tipo_otro_id'],
        'EstadoConservacion' => ['foreignKey' => 'estado_conservacion_id'],
        'TipoTendedero' => ['foreignKey' => 'tipo_tendedero_id']
    ];
    public $hasAndBelongsToMany = [
        'ClasificacionEdificio' => [
            'className' => 'ClasificacionEdificio',
            'joinTable' => 'otros_clasificacion_edificio',
            'foreignKey' => 'otro_id',
            'associationForeignKey' => 'clasificacion_edificio_id',
            'unique' => 'keepExisting'
        ]
    ];

}
