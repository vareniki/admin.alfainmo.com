<?php

// app/Model/Piso.php

class Piso extends AppModel {

    public $name = 'Piso';
    public $useTable = 'pisos';
    public $belongsTo = [
        'TipoPiso' => ['foreignKey' => 'tipo_piso_id'],
        'PlantaPiso' => ['foreignKey' => 'piso'],
        'EstadoConservacion' => ['foreignKey' => 'estado_conservacion_id'],
        'TipoCalefaccion' => ['foreignKey' => 'tipo_calefaccion_id'],
        'TipoAguaCaliente' => ['foreignKey' => 'tipo_agua_caliente_id'],
        'TipoAA' => ['foreignKey' => 'tipo_aa_id'],
        'InteriorExterior' => ['foreignKey' => 'interior_exterior_id'],
        'TipoOrientacion' => ['foreignKey' => 'tipo_orientacion_id'],
        'TipoEquipamiento' => ['foreignKey' => 'tipo_equipamiento_id'],
        'TipoTendedero' => ['foreignKey' => 'tipo_tendedero_id'],
        'CalificacionEnergetica' => ['foreignKey' => 'calificacion_energetica_id'],
        'CalificacionEmisiones' => ['foreignKey' => 'calificacion_emisiones_id']
    ];

}
