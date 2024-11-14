<?php

// app/Model/Chalet.php

class Chalet extends AppModel {

	public $name = 'Chalet';
	public $useTable = 'chalets';
	public $belongsTo = [
			'TipoChalet'             => [ 'foreignKey' => 'tipo_chalet_id' ],
			'EstadoConservacion'     => [ 'foreignKey' => 'estado_conservacion_id' ],
			'TipoCalefaccion'        => [ 'foreignKey' => 'tipo_calefaccion_id' ],
			'TipoAguaCaliente'       => [ 'foreignKey' => 'tipo_agua_caliente_id' ],
			'TipoAA'                 => [ 'foreignKey' => 'tipo_aa_id' ],
			'InteriorExterior'       => [ 'foreignKey' => 'interior_exterior_id' ],
			'TipoOrientacion'        => [ 'foreignKey' => 'tipo_orientacion_id' ],
			'TipoEquipamiento'       => [ 'foreignKey' => 'tipo_equipamiento_id' ],
			'TipoTendedero'          => [ 'foreignKey' => 'tipo_tendedero_id' ],
			'CalificacionEnergetica' => [ 'foreignKey' => 'calificacion_energetica_id' ],
			'CalificacionEmisiones'  => [ 'foreignKey' => 'calificacion_emisiones_id' ]
	];
}
