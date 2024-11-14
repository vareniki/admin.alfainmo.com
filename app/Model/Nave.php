<?php

// app/Model/Nave.php

class Nave extends AppModel {

	public $name = 'Nave';
	public $useTable = 'naves';
	public $belongsTo = [
			'PlantaPiso' => ['foreignKey' => 'piso'],
			'EstadoConservacion' => ['foreignKey' => 'estado_conservacion_id'],
			'TipoCalefaccion' => ['foreignKey' => 'tipo_calefaccion_id'],
			'TipoAguaCaliente' => ['foreignKey' => 'tipo_agua_caliente_id'],
			'TipoAA' => ['foreignKey' => 'tipo_aa_id'],
			'CalificacionEnergetica' => ['foreignKey' => 'calificacion_energetica_id'],
			'CalificacionEmisiones' => ['foreignKey' => 'calificacion_emisiones_id']
	];
}
