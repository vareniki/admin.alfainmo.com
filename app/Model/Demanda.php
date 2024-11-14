<?php

// app/Model/Demandante.php

class Demanda extends AppModel {

    public $name = 'Demanda';
    public $useTable = 'demandas';
    public $hasOne = 'Demandante';
    public $belongsTo = [
        'TipoInmueble' => ['foreignKey' => 'tipo'],
        'EstadoConservacion' => ['foreignKey' => 'estado_conservacion']
    ];

}
