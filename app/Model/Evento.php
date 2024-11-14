<?php

// app/Model/Evento.php

class Evento extends AppModel {

	public $name = 'Evento';
	public $useTable = 'eventos';
	public $belongsTo = [
			'TipoEvento' => [ 'foreignKey' => 'tipo_evento_id' ],
			'Agencia' => [ 'foreignKey' => 'agencia_id' ],
			'Agente' => [ 'foreignKey' => 'agente_id' ],
			'Inmueble' => [ 'foreignKey' => 'inmueble_id' ],
			'Propietario' => [ 'foreignKey' => 'propietario_id' ],
			'Demandante' => [ 'foreignKey' => 'demandante_id' ]
	];

}
