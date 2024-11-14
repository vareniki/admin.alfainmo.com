<?php

// app/Model/Local.php

class Local extends AppModel {

	public $name = 'Local';
	public $useTable = 'locales';
	public $belongsTo = [
			'EstadoConservacion' => [ 'foreignKey' => 'estado_conservacion_id' ],
			'TipoCalefaccion' => [ 'foreignKey' => 'tipo_calefaccion_id' ],
			'TipoAguaCaliente' => [ 'foreignKey' => 'tipo_agua_caliente_id' ],
			'TipoAA' => [ 'foreignKey' => 'tipo_aa_id' ],
			'LocalizacionLocal' => [ 'foreignKey' => 'localizacion_local_id' ],
			'CalificacionEnergetica' => [ 'foreignKey' => 'calificacion_energetica_id' ],
			'CalificacionEmisiones' => [ 'foreignKey' => 'calificacion_emisiones_id' ]
	];
}
