<?php

// app/Model/Oficina.php

class Oficina extends AppModel {

	public $name = 'Oficina';
	public $useTable = 'oficinas';
	public $belongsTo = [
			'TipoOficina' => [ 'foreignKey' => 'tipo_oficina_id' ],
			'PlantaPiso' => [ 'foreignKey' => 'piso' ],
			'EstadoConservacion' => [ 'foreignKey' => 'estado_conservacion_id' ],
			'TipoCalefaccion' => [ 'foreignKey' => 'tipo_calefaccion_id' ],
			'TipoAguaCaliente' => [ 'foreignKey' => 'tipo_agua_caliente_id' ],
			'TipoAA' => [ 'foreignKey' => 'tipo_aa_id' ],
			'InteriorExterior' => [ 'foreignKey' => 'interior_exterior_id' ],
			'TipoOrientacion' => [ 'foreignKey' => 'tipo_orientacion_id' ],
			'TipoCableado' => [ 'foreignKey' => 'tipo_cableado_id' ],
			'CalificacionEnergetica' => [ 'foreignKey' => 'calificacion_energetica_id' ],
			'CalificacionEmisiones' => [ 'foreignKey' => 'calificacion_emisiones_id' ]
	];

}
