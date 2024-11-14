<?php

// app/Model/Garaje.php

/**
 * Description of Garaje
 *
 * @author dmonje
 */
class Garaje extends AppModel {

	public $name = 'Garaje';
	public $useTable = 'garajes';
	public $belongsTo = [
			'TipoGaraje' => [ 'foreignKey' => 'tipo_garaje_id' ],
			'EstadoConservacion' => [ 'foreignKey' => 'estado_conservacion_id' ]
	];
}
