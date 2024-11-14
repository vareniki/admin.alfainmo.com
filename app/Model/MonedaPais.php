<?php

// app/Model/MonedaPais.php

class MonedaPais extends AppModel {

	public $name = 'MonedaPais';
	public $useTable = 'monedas_pais';

	public $belongsTo = [
			'Pais' => [ 'foreignKey' => 'pais_id' ],
			'TipoMoneda' => [ 'foreignKey' => 'tipo_moneda_id' ]
	];
}
